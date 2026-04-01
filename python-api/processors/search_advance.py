import os
from neo4j_client import Neo4jClient
from processors.search import semantic_search

neo4j = Neo4jClient(
    os.getenv("NEO4J_URI"),
    os.getenv("NEO4J_USER"),
    os.getenv("NEO4J_PASSWORD"),
    index_name="topic_embedding_index",
)

def filter_articles(params):

    query = """
    MATCH (a:Article)
    OPTIONAL MATCH (i:Issue)-[:containsArticle]->(a)
    OPTIONAL MATCH (j:Journal)-[:hasIssue]->(i)
    """

    if params.get("authors"):
        query += """
        MATCH (a)<-[:writes]-(au:Author)
        """

    query += """
    WHERE a.status = "include"
    """

    cypher_params = {}

    if params.get("year_from"):
        query += """
        AND date(a.published_at) >= date($year_from + "-01-01")
        """
        cypher_params["year_from"] = str(params["year_from"])

    if params.get("year_to"):
        query += """
        AND date(a.published_at) <= date($year_to + "-12-31")
        """
        cypher_params["year_to"] = str(params["year_to"])

    if params.get("journal_id"):
        query += " AND j.id = $journal_id"
        cypher_params["journal_id"] = params["journal_id"]

    if params.get("issue_id"):
        query += " AND i.id = $issue_id"
        cypher_params["issue_id"] = params["issue_id"]

    if params.get("authors"):
        query += """
        AND ANY(x IN $authors
                WHERE toLower(au.name) CONTAINS toLower(x))
        """
        cypher_params["authors"] = params["authors"]

    query += """
    RETURN DISTINCT
        a.article_id AS article_id,
        a.embedding AS embedding,
        a.title_en AS title_en,
        a.title_th AS title_th,
        a.abstract_en AS abstract_en,
        a.abstract_th AS abstract_th,
        a.keywords AS keywords
    """

    with neo4j.driver.session() as session:
        return session.run(query, **cypher_params).data()


def search_advance(req):

    params = req.model_dump()

    candidates = filter_articles(params)

    if not candidates:
        return {
            "results": [],
            "narrower_topics": [],
            "broader_topics": []
        }

    query = params.get("query")

    if not query:
        return {
            "results": [(1.0, c) for c in candidates],
            "narrower_topics": [],
            "broader_topics": []
        }

    return semantic_search(
        query=query,
        k=len(candidates),
        candidates=candidates
    )