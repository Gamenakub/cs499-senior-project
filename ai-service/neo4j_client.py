from neo4j import GraphDatabase
from typing import List

class Neo4jClient:
    def __init__(self, uri, user, password, index_name):
        self.driver = GraphDatabase.driver(
            uri,
            auth=(user, password),
        )
        self.index_name = index_name

    def close(self):
        self.driver.close()

    def search_similar(self, embedding, top_k=1):
        query = f"""
        CALL db.index.vector.queryNodes(
            '{self.index_name}',
            $top_k,
            $embedding
        )
        YIELD node, score
        RETURN node.rdfs__label AS label, score
        ORDER BY score DESC
        """

        with self.driver.session() as session:
            result = session.run(
                query,
                embedding=embedding,
                top_k=top_k,
            )
            return result.data()
    def create_article_topic_rel(self, article_url: str, topic_label: str):
        query = """
        MATCH (a:Article {article_url: $article_url})
        MATCH (t:ns0__Topic)
        WHERE toLower(t.rdfs__label) = toLower($label)
        MERGE (a)-[:HAS_TOPIC]->(t)
        """

        with self.driver.session() as session:
            session.run(
                query,
                article_url=article_url,
                label=topic_label,
            )

    def upsert_article(
        self,
        article_url: str,
        title: str,
        abstract: str,
        keywords: List[str],
        embedding: List[float]
    ):
        query = """
        MERGE (a:Article {article_url: $article_url})
        SET a.title = $title,
            a.abstract = $abstract,
            a.keywords = $keywords,
            a.embedding = $embedding
        """

        with self.driver.session() as session:
            session.run(
                query,
                article_url=article_url,
                title=title,
                abstract=abstract,
                keywords=keywords,
                embedding=embedding,
            )

