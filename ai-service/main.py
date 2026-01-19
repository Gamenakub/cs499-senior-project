from fastapi import FastAPI
from typing import List
from schemas import Article
from processors.summarize import summarize_articles
from processors.filter import filter_relevant_articles
from processors.classify import classify_articles
from gemini_client import GeminiKeyManager
from pathlib import Path
import os

app = FastAPI()

PROMPT = Path("summarize_prompt.txt").read_text(encoding="utf-8")
KEY_MANAGER = GeminiKeyManager(
    api_keys=os.getenv("GEMINI_API_KEYS").split(",")
)

@app.post("/analyze")
def analyze(articles: List[Article]):
    summarized = summarize_articles(articles)

    classified = classify_articles(
        summarized,
        prompt_template=PROMPT,
        key_manager=KEY_MANAGER,
    )

    relevant_articles = filter_relevant_articles(
        articles,
        classified,
    )

    return {
        "total": len(articles),
        "relevant": len(relevant_articles),
        "articles": relevant_articles,
    }
