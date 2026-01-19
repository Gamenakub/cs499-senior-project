from typing import List
from schemas import Article, ClassificationResult

def filter_articles(
    articles: List[Article],
    results: List[ClassificationResult],
) -> List[Article]:

    titles = {
        r.title.strip()
        for r in results
    }

    return [
        a
        for a in articles
        if a.title and a.title[0].strip() in titles
    ]
