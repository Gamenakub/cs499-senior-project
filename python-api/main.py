from fastapi import FastAPI
from typing import List, Dict, Any, Set
from schemas import Article, SearchRequest, SearchResult, ClassificationResult
from processors.summarize import summarize_articles
from processors.filter import filter_articles
from processors.classify import classify_articles
from processors.extract import extract_keywords
from processors.graph_mapper import GraphMapper
from gemini_client import GeminiKeyManager, safe_generate_json, clean_json_output
from neo4j_client import Neo4jClient
from pathlib import Path
from mapper import map_to_laravel
from processors.search import semantic_search
import os
from processors.search_advance import search_advance
from sentence_transformers import SentenceTransformer
import json

app = FastAPI()

CLASSIFY_PROMPT = Path("prompts/classify_prompt.txt").read_text(encoding="utf-8")
EXTRACT_PROMPT = Path("prompts/extract_prompt.txt").read_text(encoding="utf-8")
EXPAND_PROMPT = Path("prompts/expand_prompt.txt").read_text(encoding="utf-8")

KEY_MANAGER = GeminiKeyManager(
    api_keys=os.getenv("API_KEYS").split(",")
)

NEO4J_CLIENT = Neo4jClient(
    uri=os.getenv("NEO4J_URI"),
    user=os.getenv("NEO4J_USER"),
    password=os.getenv("NEO4J_PASSWORD"),
    index_name="topic_embedding_index",
)

MODEL = None
GRAPH_MAPPER = None

@app.on_event("startup")
def load_model():
    global GRAPH_MAPPER, MODEL

    GRAPH_MAPPER = GraphMapper(
        neo4j_client=NEO4J_CLIENT,
        model_name="sentence-transformers/paraphrase-multilingual-mpnet-base-v2",
    )

    MODEL = SentenceTransformer(
        "sentence-transformers/paraphrase-multilingual-mpnet-base-v2"
    )

    print("Models loaded")

@app.post("/analyze", response_model=List[ClassificationResult])
def analyze(articles: List[Article]):

    results = []
    CHUNK_SIZE = 5
    print(articles)

    for i in range(0, len(articles), CHUNK_SIZE):

        batch = articles[i:i + CHUNK_SIZE]

        payload = [
            {
                "title": a.title_en or a.title_th,
                "abstract": a.abstract_en or a.abstract_th,
                "keywords": a.subject,
            }
            for a in batch
        ]

        prompt = CLASSIFY_PROMPT.format(
            articles=json.dumps(payload, ensure_ascii=False)
        )

        parsed = safe_generate_json(prompt, KEY_MANAGER)
        print("BATCH SIZE:", len(batch))
        print("PARSED:", parsed)
        if not parsed:
            continue

        for j, r in enumerate(parsed):
            print(batch[j])
            if j >= len(batch):
                break

            article_url = batch[j].article_url

            if not article_url:
                continue

            results.append(
                ClassificationResult(
                    article_id=batch[j].article_id,
                    relevant=str(r).strip().lower() == "yes"
                )
            )

    return results

@app.post("/search", response_model=SearchResult)
def search(req: SearchRequest):

    data = semantic_search(req.query, req.k)

    results = data["results"]

    return {
        "results": [
            {
                "id": article["article_id"],
                "score": float(score)
            }
            for score, article in results
        ],
        "narrower_topics": data["narrower_topics"],
        "broader_topics": data["broader_topics"]
    }

@app.post("/search-advance", response_model=SearchResult)
def search_advance_api(req: SearchRequest):

    data = search_advance(req)

    results = data["results"]

    return {
        "results": [
            {
                "id": article["article_id"],
                "score": float(score)
            }
            for score, article in results
        ],
        "narrower_topics": data["narrower_topics"],
        "broader_topics": data["broader_topics"]
    }

@app.post("/topics/analyze")
def analyze_topics(payload: Dict[str, Any]):

    articles = payload.get("articles", [])
    results = []

    for raw in articles:

        article = Article(**raw)

        topics, keywords = map_article_topics_full(
            article=article,
            neo4j=NEO4J_CLIENT,
            model=MODEL,
            key_manager=KEY_MANAGER,
            extract_prompt=EXTRACT_PROMPT,
            expand_prompt=EXPAND_PROMPT
        )

        for t in topics:
            NEO4J_CLIENT.create_article_topic_rel(
                article.article_url,
                t
            )

        results.append({
            "article_id": article.article_id,
            "topics": topics,
            "llm_keywords": keywords
        })

    return {
        "status": "ok",
        "count": len(results),
        "results": results
    }

def expand_single_keyword(keyword: str, prompt_template: str, key_manager):
    prompt = prompt_template.format(keyphrase=keyword)

    print("\n  🔵 [EXPAND] INPUT:", keyword)

    print("  CALLING LLM...")
    response = safe_generate_json(prompt, key_manager)
    print("  LLM DONE")

    if response is None:
        print("  ❌ EXPAND FAILED (None)")
        return []

    if isinstance(response, list):
        expanded = [
            k.strip().lower()
            for k in response[:5]
            if isinstance(k, str)
        ]

        print("  🟢 EXPANDED TERMS:", expanded)
        return expanded

    print("  ❌ EXPAND INVALID FORMAT:", response)
    return []

def map_article_topics_full(
    article,
    neo4j,
    model,
    key_manager,
    extract_prompt,
    expand_prompt,
):
    mapped_topics: Set[str] = set()

    print("\n==============================")
    print(f"ARTICLE: {article.article_id}")
    print("==============================")

    existing_topics = neo4j.get_existing_article_topics(
        article.article_url
    )
    print("EXISTING TOPICS:", existing_topics)

    keywords = extract_keywords(
        article,
        extract_prompt,
        key_manager
    )

    print("\n[EXTRACT KEYWORDS]")
    print(keywords)

    if not keywords:
        return [], []

    # ------------------------
    # KEYWORD MATCHING
    # ------------------------
    for kw in keywords:
        print(f"\n--- KEYWORD: {kw} ---")

        emb = model.encode([kw])[0]
        results = neo4j.search_similar_topics(emb.tolist())

        matched = False

        print("Top candidates:")
        for r in results[:5]:
            print(f"  -> {r['label']} | score={r['score']:.4f}")

        for r in results:
            if r["score"] >= 0.9:

                resolved = neo4j.resolve_preferential_equivalent(
                    r["label"]
                )

                print(f"  ✅ MATCHED: {kw} → {resolved} ({r['score']:.4f})")

                if resolved.lower() in existing_topics:
                    print("  ⛔ SKIP (already exists)")
                    continue

                mapped_topics.add(resolved)
                matched = True

        # ------------------------
        # EXPANSION
        # ------------------------
        if not matched:
            print(f"  ⚠️ NO DIRECT MATCH → EXPAND: {kw}")

            expanded_terms = expand_single_keyword(
                kw,
                prompt_template=expand_prompt,
                key_manager=key_manager,
            )

            for ex in expanded_terms:
                print(f"\n    🔶 EXPANDED TERM: {ex}")

                emb_ex = model.encode([ex])[0]
                results_ex = neo4j.search_similar_topics(
                    emb_ex.tolist()
                )

                print("    Candidates:")
                for r in results_ex[:5]:
                    print(f"      -> {r['label']} | score={r['score']:.4f}")

                found_expand_match = False

                for r in results_ex:
                    if r["score"] >= 0.9:

                        resolved = neo4j.resolve_preferential_equivalent(
                            r["label"]
                        )

                        print(f"      ✅ MATCHED (EXPAND): {ex} → {resolved} ({r['score']:.4f})")

                        if resolved.lower() in existing_topics:
                            print("      ⛔ SKIP (already exists)")
                            continue

                        mapped_topics.add(resolved)
                        found_expand_match = True

                if not found_expand_match:
                    print(f"      ❌ NO MATCH FROM EXPAND: {ex}")

    # ------------------------
    # SUBJECT MATCHING
    # ------------------------
    print("\n[SUBJECT MATCHING]")

    for subj in article.subject or []:

        subj = subj.strip().lower()
        if not subj:
            continue

        print(f"\n--- SUBJECT: {subj} ---")

        emb = model.encode([subj])[0]
        results = neo4j.search_similar_topics(emb.tolist())

        print("Top candidates:")
        for r in results[:5]:
            print(f"  -> {r['label']} | score={r['score']:.4f}")

        for r in results:
            if r["score"] >= 0.9:

                resolved = neo4j.resolve_preferential_equivalent(
                    r["label"]
                )

                print(f"  ✅ MATCHED (SUBJECT): {subj} → {resolved} ({r['score']:.4f})")

                if resolved.lower() in existing_topics:
                    print("  ⛔ SKIP (already exists)")
                    continue

                mapped_topics.add(resolved)

    # ------------------------
    # FINAL FILTER
    # ------------------------
    if mapped_topics:
        print("\n[BEFORE FILTER]", mapped_topics)

        mapped_topics = set(
            neo4j.filter_child_topics(list(mapped_topics))
        )

        print("[AFTER FILTER]", mapped_topics)

    print("\n[FINAL TOPICS]", mapped_topics)
    print("==============================\n")

    return list(mapped_topics), keywords