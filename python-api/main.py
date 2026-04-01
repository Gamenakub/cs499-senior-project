from fastapi import FastAPI
from typing import List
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

#     for i in range(0, len(articles), CHUNK_SIZE):
    for i in range(0, 5, CHUNK_SIZE):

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

@app.post("/graph/save")
def save_to_graph(articles: List[Article]):

    from processors.extract import extract_keywords
    from processors.expand import expand_single_keyword

    total = 0

    for article in articles:

        if NEO4J_CLIENT.article_exists(article.article_url):
            continue

        total += 1

        keywords = extract_keywords(article, EXTRACT_PROMPT, KEY_MANAGER)

        if not keywords:
            NEO4J_CLIENT.upsert_article_graph(article, [], [], [])
            continue

        mapped_topics = set()
        existing_topics = NEO4J_CLIENT.get_existing_article_topics(article.article_url)

        for kw in keywords:

            emb = MODEL.encode([kw])[0]
            results = NEO4J_CLIENT.search_similar_topics(emb.tolist())

            matched = False

            for r in results:
                if r["score"] >= 0.9:
                    resolved = NEO4J_CLIENT.resolve_preferential_equivalent(r["label"])

                    if resolved.lower() in existing_topics:
                        continue

                    mapped_topics.add(resolved)
                    matched = True

            if not matched:
                expanded = expand_single_keyword(kw, EXPAND_PROMPT, KEY_MANAGER)

                for ex in expanded:
                    emb = MODEL.encode([ex])[0]
                    results = NEO4J_CLIENT.search_similar_topics(emb.tolist())

                    for r in results:
                        if r["score"] >= 0.9:
                            resolved = NEO4J_CLIENT.resolve_preferential_equivalent(r["label"])
                            mapped_topics.add(resolved)

        if article.subject:
            for subj in article.subject:
                emb = MODEL.encode([subj])[0]
                results = NEO4J_CLIENT.search_similar_topics(emb.tolist())

                for r in results:
                    if r["score"] >= 0.9:
                        resolved = NEO4J_CLIENT.resolve_preferential_equivalent(r["label"])
                        mapped_topics.add(resolved)

        if mapped_topics:
            filtered = NEO4J_CLIENT.filter_parent_topics(list(mapped_topics))

            NEO4J_CLIENT.upsert_article_graph(
                article,
                filtered,
                filtered,
                keywords,
            )

    return {"processed": total}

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