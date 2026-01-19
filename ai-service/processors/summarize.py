from typing import List
from schemas import Article, SummarizedArticle

def summarize_articles(articles: List[Article]) -> List[SummarizedArticle]:
    return [
        SummarizedArticle(
            title=a.title[0],
            description=a.description[0],
            subject=a.subject,
        )
        for a in articles
    ]
