from neo4j import GraphDatabase
from typing import List, Set


class Neo4jClient:

    def __init__(self, uri, user, password, index_name):
        self.driver = GraphDatabase.driver(uri, auth=(user, password))
        self.index_name = index_name

    def close(self):
        self.driver.close()

    def search_similar_topics(self, embedding):
        query = f"""
        CALL db.index.vector.queryNodes(
            '{self.index_name}',
            15000,
            $embedding
        )
        YIELD node, score
        RETURN node.rdfs__label AS label, score
        ORDER BY score DESC
        """
        with self.driver.session() as session:
            return session.run(query, embedding=embedding).data()

    def resolve_preferential_equivalent(self, label):
        query = """
        MATCH (a:Topic)
        WHERE toLower(a.rdfs__label) = toLower($label)
        OPTIONAL MATCH (a)-[:preferentialEquivalent]->(b:Topic)
        RETURN coalesce(b.rdfs__label, a.rdfs__label) AS final_label
        LIMIT 1
        """
        with self.driver.session() as session:
            r = session.run(query, label=label).single()
            return r["final_label"] if r else label

    def filter_parent_topics(self, labels: List[str]):
        query = """
        UNWIND $labels AS lbl
        MATCH (t:Topic)
        WHERE toLower(t.rdfs__label) = toLower(lbl)
        WITH collect(t) AS nodes
        UNWIND nodes AS n
        WITH n, nodes
        WHERE NOT EXISTS {
            MATCH (parent:Topic)-[:superTopicOf*1..]->(n)
            WHERE parent IN nodes
        }
        RETURN n.rdfs__label AS label
        """
        with self.driver.session() as session:
            result = session.run(query, labels=labels).data()
            return [r["label"] for r in result]

    def filter_child_topics(self, labels: List[str]):
        query = """
        UNWIND $labels AS lbl
        MATCH (t:Topic)
        WHERE toLower(t.rdfs__label) = toLower(lbl)
        WITH collect(t) AS nodes
        UNWIND nodes AS n
        WITH n, nodes
        WHERE NOT EXISTS {
            MATCH (n)-[:superTopicOf*1..]->(child:Topic)
            WHERE child IN nodes
        }
        RETURN n.rdfs__label AS label
        """
        with self.driver.session() as session:
            result = session.run(query, labels=labels).data()
            return [r["label"] for r in result]


    def get_existing_article_topics(self, article_url: str) -> Set[str]:
        query = """
        MATCH (a:Article {article_url: $url})<-[:topicOf]-(t:Topic)
        RETURN toLower(t.rdfs__label) AS label
        """
        with self.driver.session() as session:
            result = session.run(query, url=article_url).data()
            return {r["label"] for r in result}

    def create_article_topic_rel(self, article_url: str, topic_label: str):
        query = """
        MATCH (a:Article {article_url: $url})
        MATCH (t:Topic)
        WHERE toLower(t.rdfs__label) = toLower($label)
        MERGE (t)-[:topicOf]->(a)
        """
        with self.driver.session() as session:
            session.run(query, url=article_url, label=topic_label)

    def upsert_article_graph(self, article, topics, keyphrases, llm_keyphrases):
        query = """
        MERGE (a:Article {article_url: $article_url})
        ON CREATE SET a.article_id = randomUUID()
        SET a.title_en = $title_en,
            a.title_th = $title_th,
            a.abstract_en = $abstract_en,
            a.abstract_th = $abstract_th,
            a.doi = $doi,
            a.issn = $issn,
            a.full_paper_url = $full_paper_url,
            a.status = $status,
            a.published_at = $published_at,
            a.keywords = $keywords,
            a.keyphrases = $keyphrases,
            a.llm_keyphrases = $llm_keyphrases,
            a.sync_status = "saved",
            a.name =
                CASE
                    WHEN $title_en IS NOT NULL AND trim($title_en) <> "" THEN $title_en
                    WHEN $title_th IS NOT NULL AND trim($title_th) <> "" THEN $title_th
                    ELSE NULL
                END

        WITH a

        UNWIND $authors AS author
        MERGE (au:Author {name: author.name, language: author.language})
        ON CREATE SET au.id = randomUUID()
        MERGE (au)-[r:writes]->(a)
        SET r.order = author.order

        MERGE (j:Journal {name: $journal})
        ON CREATE SET j.id = randomUUID()
        SET j.name_en = $journal_en,
            j.name_th = $journal_th

        MERGE (i:Issue {name: $issue})
        ON CREATE SET i.id = randomUUID()
        SET i.name_en = $issue_en,
            i.name_th = $issue_th

        MERGE (j)-[:hasIssue]->(i)
        MERGE (i)-[:containsArticle]->(a)

        WITH a
        WHERE $published_at IS NOT NULL

        WITH a, substring($published_at, 0, 4) AS year
        MERGE (y:Year {value: year})
        MERGE (y)-[:publicationYearOf]->(a)

        WITH a
        UNWIND $topics AS t
        MATCH (topic:Topic)
        WHERE toLower(topic.rdfs__label) = toLower(t)
        MERGE (topic)-[:topicOf]->(a)
        """
        authors = []
        max_len = max(len(article.authors_en), len(article.authors_th))

        for idx in range(max_len):
            order = idx + 1

            if idx < len(article.authors_en) and article.authors_en[idx]:
                authors.append({
                    "name": article.authors_en[idx],
                    "language": "en",
                    "order": order
                })

            if idx < len(article.authors_th) and article.authors_th[idx]:
                authors.append({
                    "name": article.authors_th[idx],
                    "language": "th",
                    "order": order
                })

        with self.driver.session() as session:
            session.run(
                query,
                journal=article.journal_en or article.journal_th,
                issue=article.issue_en or article.issue_th,
                journal_en=article.journal_en,
                journal_th=article.journal_th,
                issue_en=article.issue_en,
                issue_th=article.issue_th,
                article_url=article.article_url,
                title_en=article.title_en,
                title_th=article.title_th,
                abstract_en=article.abstract_en,
                abstract_th=article.abstract_th,
                doi=article.doi,
                issn=article.issn,
                full_paper_url=article.full_paper_url,
                status=article.status,
                published_at=article.published_at,
                keywords=article.subject,
                keyphrases=keyphrases,
                llm_keyphrases=llm_keyphrases,
                authors=authors
            )

            for topic in topics:
                session.run(
                    """
                    MATCH (a:Article {article_url: $url})
                    MATCH (t:Topic)
                    WHERE toLower(t.rdfs__label) = toLower($label)
                    MERGE (t)-[:topicOf]->(a)
                    """,
                    url=article.article_url,
                    label=topic
                )

            for author in authors:
                session.run(
                    """
                    MATCH (a:Article {article_url: $url})
                    MERGE (au:Author {name: $name, language: $language})
                    ON CREATE SET au.id = randomUUID()
                    MERGE (au)-[r:writes]->(a)
                    SET r.order = $order
                    """,
                    url=article.article_url,
                    name=author["name"],
                    language=author["language"],
                    order=author["order"]
                )

    def get_parent_topics(self, labels):
        query = """
        UNWIND $labels AS lbl
        MATCH (parent:Topic)-[:superTopicOf]->(child:Topic)
        WHERE toLower(child.rdfs__label) = toLower(lbl)
        RETURN DISTINCT parent.rdfs__label AS label
        """
        with self.driver.session() as session:
            return [r["label"] for r in session.run(query, labels=labels).data()]

    def get_narrower_topics(self, topic_labels, limit=3):
        query = """
        UNWIND $labels AS label
        MATCH (t:Topic)
        WHERE toLower(t.rdfs__label) = toLower(label)
        MATCH (t)<-[:superTopicOf]-(parent:Topic)
        MATCH (parent)-[:superTopicOf]->(child:Topic)
        WHERE NOT toLower(child.rdfs__label) IN [x IN $labels | toLower(x)]
        WITH DISTINCT child
        OPTIONAL MATCH (child)-[:topicOf]->(a:Article)
        WITH child, COUNT(a) AS article_count
        WHERE article_count >= 5
        ORDER BY article_count DESC
        LIMIT $limit
        RETURN child.rdfs__label AS topic, article_count
        """
        with self.driver.session() as session:
            result = session.run(query, labels=topic_labels, limit=limit)
            return [r["topic"] for r in result]

    def get_broader_topics(self, topic_labels, limit=3):
        query = """
        UNWIND $labels AS label
        MATCH (t:Topic)
        WHERE toLower(t.rdfs__label) = toLower(label)
        MATCH (t)<-[:superTopicOf]-(parent:Topic)
        WHERE NOT toLower(parent.rdfs__label) IN [x IN $labels | toLower(x)]
        WITH DISTINCT parent
        OPTIONAL MATCH (parent)-[:topicOf]->(a:Article)
        WITH parent, COUNT(a) AS article_count
        WHERE article_count >= 5
        ORDER BY article_count DESC
        LIMIT $limit
        RETURN parent.rdfs__label AS topic, article_count
        """
        with self.driver.session() as session:
            result = session.run(query, labels=topic_labels, limit=limit)
            return [r["topic"] for r in result]

    def get_articles(self, labels, batch_size=5000):
        query = """
        MATCH (root:Topic)
        WHERE toLower(root.rdfs__label) = toLower($label)
        MATCH (root)-[:superTopicOf*0..]->(desc:Topic)
        MATCH (desc)-[:topicOf]->(a:Article)
        OPTIONAL MATCH (i:Issue)-[:containsArticle]->(a)
        OPTIONAL MATCH (j:Journal)-[:hasIssue]->(i)
        OPTIONAL MATCH (a)<-[:writes]-(au:Author)
        WITH a, i, j, collect(au.name) AS authors
        WHERE a.status = "include"
        RETURN DISTINCT
            elementId(a) AS id,
            a.article_id AS article_id,
            i.id AS issue_id,
            j.id AS journal_id,
            a.published_at AS published_at,
            a.title_en AS title_en,
            a.title_th AS title_th,
            a.abstract_en AS abstract_en,
            a.abstract_th AS abstract_th,
            a.keywords AS keywords,
            a.embedding AS embedding,
            a.article_url AS article_url,
            authors
        """
        with self.driver.session() as session:
            for label in labels:
                result = session.run(query, label=label)
                batch = []
                for record in result:
                    batch.append(record.data())
                    if len(batch) >= batch_size:
                        yield batch
                        batch = []
                if batch:
                    yield batch

    def filter_articles(self, params):
        cypher_params = {}

        if params.get("issue_id"):
            query = """
            MATCH (i:Issue {id: $issue_id})-[:containsArticle]->(a:Article)
            OPTIONAL MATCH (j:Journal)-[:hasIssue]->(i)
            """
            cypher_params["issue_id"] = params["issue_id"]

        elif params.get("journal_id"):
            query = """
            MATCH (j:Journal {id: $journal_id})-[:hasIssue]->(i:Issue)
            MATCH (i)-[:containsArticle]->(a:Article)
            """
            cypher_params["journal_id"] = params["journal_id"]

        else:
            query = """
            MATCH (a:Article)
            OPTIONAL MATCH (i:Issue)-[:containsArticle]->(a)
            OPTIONAL MATCH (j:Journal)-[:hasIssue]->(i)
            """

        if params.get("authors"):
            query += """
            MATCH (a)<-[:writes]-(au:Author)
            """
        else:
            query += """
            OPTIONAL MATCH (a)<-[:writes]-(au:Author)
            """

        query += """
        WITH a, i, j, collect(au.name) AS authors
        WHERE a.status = "include"
        """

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

        if params.get("authors"):
            query += """
            AND ANY(x IN $authors
                WHERE ANY(a IN authors WHERE toLower(a) CONTAINS toLower(x)))
            """
            cypher_params["authors"] = params["authors"]

        query += """
        RETURN DISTINCT
            elementId(a) AS id,
            a.article_id AS article_id,
            i.id AS issue_id,
            j.id AS journal_id,
            a.published_at AS published_at,
            a.title_en AS title_en,
            a.title_th AS title_th,
            a.abstract_en AS abstract_en,
            a.abstract_th AS abstract_th,
            a.keywords AS keywords,
            a.embedding AS embedding,
            a.article_url AS article_url,
            authors
        """

        with self.driver.session() as session:
            return session.run(query, **cypher_params).data()