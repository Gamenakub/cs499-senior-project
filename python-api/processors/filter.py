from typing import List
from schemas import Article, ClassificationResult


def filter_articles(
    articles: List[Article],
    results: List[ClassificationResult],
) -> List[Article]:

    relevance_map = {
        r.article_url: r.relevant
        for r in results
    }

    output: List[Article] = []

    for article in articles:

        if not article.article_url:
            article.relevant = False
            output.append(article)
            continue

        article.relevant = relevance_map.get(article.article_url, False)

        output.append(article)

    return output