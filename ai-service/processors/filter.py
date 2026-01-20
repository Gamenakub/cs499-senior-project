from typing import List
from schemas import Article, ClassificationResult

def filter_articles(
    articles: List[Article],
    results: List[ClassificationResult],
) -> List[Article]:

    relevance_map = {
        r.title.strip(): r.relevant
        for r in results
    }

    output: List[Article] = []

    for article in articles:
        if not article.title:
            article.relevant = False
            output.append(article)
            continue

        title = article.title[0].strip()

        article.relevant = relevance_map.get(title, False)
        output.append(article)

    return output
