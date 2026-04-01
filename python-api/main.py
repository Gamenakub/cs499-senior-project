from fastapi import FastAPI
from typing import List, Dict, Any
from schemas import Article, SearchRequest, SearchResult, ClassificationResult
from processors.summarize import summarize_articles
from processors.filter import filter_articles
from processors.classify import classify_articles
from processors.extract import extract_keywords
from processors.graph_mapper import GraphMapper
from gemini_client import GeminiKeyManager, safe_generate_json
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
    journal_api_id = payload.get("journal_api_id")

    print("=== START LLM TOPIC MAPPING ===")
    print("articles:", len(articles))

    results = []

    for raw in articles:

        article = Article(**raw)

        print("\nProcessing:", article.article_url)

        keywords = extract_keywords(
            article,
            EXTRACT_PROMPT,
            KEY_MANAGER
        )

        if not keywords:
            print("No keywords → skip")
            continue

        mapped_topics: Set[str] = set()

        existing_topics = NEO4J_CLIENT.get_existing_article_topics(
            article.article_url
        )

        for kw in keywords:

            print("Keyword:", kw)

            emb = MODEL.encode([kw])[0]
            results_sim = NEO4J_CLIENT.search_similar_topics(
                emb.tolist()
            )

            matched = False

            for r in results_sim:
                if r["score"] >= 0.95:

                    resolved = NEO4J_CLIENT.resolve_preferential_equivalent(
                        r["label"]
                    )

                    if resolved.lower() in existing_topics:
                        continue

                    mapped_topics.add(resolved)
                    matched = True

            if not matched:
                expanded = expand_single_keyword(
                    kw,
                    EXPAND_PROMPT,
                    KEY_MANAGER
                )

                for ex in expanded:

                    emb_ex = MODEL.encode([ex])[0]
                    results_ex = NEO4J_CLIENT.search_similar_topics(
                        emb_ex.tolist()
                    )

                    for r in results_ex:
                        if r["score"] >= 0.95:

                            resolved = NEO4J_CLIENT.resolve_preferential_equivalent(
                                r["label"]
                            )

                            if resolved.lower() in existing_topics:
                                continue

                            mapped_topics.add(resolved)

        for subj in article.subject or []:

            emb = MODEL.encode([subj])[0]
            results_subj = NEO4J_CLIENT.search_similar_topics(
                emb.tolist()
            )

            for r in results_subj:
                if r["score"] >= 0.95:

                    resolved = NEO4J_CLIENT.resolve_preferential_equivalent(
                        r["label"]
                    )

                    if resolved.lower() in existing_topics:
                        continue

                    mapped_topics.add(resolved)

        if mapped_topics:
            filtered = NEO4J_CLIENT.filter_parent_topics(
                list(mapped_topics)
            )

            for topic in filtered:
                NEO4J_CLIENT.create_article_topic_rel(
                    article.article_url,
                    topic
                )

        results.append({
            "article_id": article.article_id,
            "topics": list(mapped_topics)
        })

    print("=== DONE ===")

    return {
        "status": "ok",
        "count": len(results),
        "results": results
    }
def expand_single_keyword(keyword: str, prompt_template: str, key_manager):
    prompt = prompt_template.format(keyphrase=keyword)

    response = safe_generate_json(prompt, key_manager)

    if response is None:
        return []

    try:
        cleaned = clean_json_output(response.text)
        expanded = json.loads(cleaned)

        if isinstance(expanded, list):
            return [
                k.strip().lower()
                for k in expanded[:3]
                if isinstance(k, str)
            ]
    except Exception:
        print("Expansion failed:", keyword)

    return []