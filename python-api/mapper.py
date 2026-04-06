def map_to_laravel(article: dict):
    return {
        "id": article.get("id"),
        "issueId": article.get("issue_id"),

        "title": {
            "en": article.get("title_en"),
            "th": article.get("title_th"),
        },

        "abstract": {
            "en": article.get("abstract_en"),
            "th": article.get("abstract_th"),
        },

        "authors": [],
        "keywords": article.get("keywords") or [],

        "doi": None,
        "article_url": article.get("article_url"),

        "status": "include",
        "published_at": None,
        "paper_url": None,
        "sync_status": "synced",
    }