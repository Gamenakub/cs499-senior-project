from typing import List
from schemas import Article, SummarizedArticle


def summarize_articles(articles: List[Article]) -> List[SummarizedArticle]:

    summarized = []

    for a in articles:

        title = a.title_en or a.title_th or ""
        abstract = a.abstract_en or a.abstract_th or ""

        if not a.article_url:
            continue

        summarized.append(
            SummarizedArticle(
                article_url=a.article_url,
                title=title,
                description=abstract,
                subject=a.subject,
            )
        )

    return summarized