import os
from neo4j_client import Neo4jClient
from processors.search import semantic_search

neo4j = Neo4jClient(
    os.getenv("NEO4J_URI"),
    os.getenv("NEO4J_USER"),
    os.getenv("NEO4J_PASSWORD"),
    index_name="topic_embedding_index",
)

def apply_filters(results, params):

    def match(article):
        if params.get("year_from"):
            if not article.get("published_at"):
                return False
            if int(article["published_at"][:4]) < params["year_from"]:
                return False

        if params.get("year_to"):
            if not article.get("published_at"):
                return False
            if int(article["published_at"][:4]) > params["year_to"]:
                return False

        if params.get("authors"):
            article_authors = article.get("authors", [])
            if not any(
                any(a.lower() in aa.lower() for aa in article_authors)
                for a in params["authors"]
            ):
                return False

        if params.get("journal_id"):
            if article.get("journal_id") != params["journal_id"]:
                return False

        if params.get("issue_id"):
            if article.get("issue_id") != params["issue_id"]:
                return False

        return True

    return [
        (score, art)
        for score, art in results
        if match(art)
    ]


def search_advance(req):

    params = req.model_dump()
    query = params.get("query")

    if query:
        result = semantic_search(query=query)
        ranked = result["results"]
        filtered = apply_filters(ranked, params)

        return {
            "results": filtered,
            "narrower_topics": result.get("narrower_topics", []),
            "broader_topics": result.get("broader_topics", [])
        }

    else:
        articles = neo4j.filter_articles(params)

        return {
            "results": [(1.0, a) for a in articles],
            "narrower_topics": [],
            "broader_topics": []
        }