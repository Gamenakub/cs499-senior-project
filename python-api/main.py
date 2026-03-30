from fastapi import FastAPI
from typing import List
from schemas import Article, SearchRequest, SearchResult
from processors.summarize import summarize_articles
from processors.filter import filter_articles
from processors.classify import classify_articles
from processors.extract import extract_keywords
from processors.graph_mapper import GraphMapper
from gemini_client import GeminiKeyManager
from neo4j_client import Neo4jClient
from pathlib import Path
from mapper import map_to_laravel
from processors.search import semantic_search
import os
from processors.search_advance import search_advance

app = FastAPI()

PROMPT = Path("summarize_prompt.txt").read_text(encoding="utf-8")
EXTRACT_PROMPT = Path("prompts/extract_prompt.txt").read_text(encoding="utf-8")

KEY_MANAGER = GeminiKeyManager(
    api_keys=os.getenv("API_KEYS").split(",")
)

NEO4J_CLIENT = Neo4jClient(
    uri=os.getenv("NEO4J_URI"),
    user=os.getenv("NEO4J_USER"),
    password=os.getenv("NEO4J_PASSWORD"),
    index_name="topic_embedding_index",
)
GRAPH_MAPPER = None
@app.on_event("startup")
def load_model():
    global GRAPH_MAPPER

    GRAPH_MAPPER = GraphMapper(
        neo4j_client=NEO4J_CLIENT,
        model_name="sentence-transformers/paraphrase-multilingual-mpnet-base-v2",
    )

    print("Model loaded successfully")

@app.post("/analyze")
def analyze(articles: List[Article]):
    summarized = summarize_articles(articles)

    classified = classify_articles(
        summarized,
        prompt_template=PROMPT,
        key_manager=KEY_MANAGER,
    )

    relevant_articles = filter_articles(
        articles,
        classified,
    )

    return relevant_articles

@app.post("/graph/save")
def save_to_graph(articles: List[Article]):

    total_processed = 0
    total_mapped = 0

    for article in articles:

        total_processed += 1

        embedding = GRAPH_MAPPER.model.encode(
            article.title[0] + " " + article.description[0] + " " + article.subject
        ).tolist()

        NEO4J_CLIENT.upsert_article(
            article_url=article.relation[0],
            title=article.title[0],
            abstract=article.description[0],
            keywords=article.subject,
            embedding=embedding
        )

        keywords = extract_keywords(
            article,
            prompt_template=EXTRACT_PROMPT,
            key_manager=KEY_MANAGER,
        )

        if not keywords:
            continue

        mapped = GRAPH_MAPPER.map_keywords(keywords)

        for kw, topics in mapped.items():

            if not topics:
                continue

            top_topic = topics[0]

            if top_topic["score"] >= 0.9:
                NEO4J_CLIENT.create_article_topic_rel(
                    article.relation[0],
                    top_topic["label"],
                )
                total_mapped += 1

    return {
        "processed_articles": total_processed,
        "created_relationships": total_mapped,
        "relationship_type": "HAS_TOPIC",
        "database": "neo4j",
        "status": "graph_persist_completed",
    }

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