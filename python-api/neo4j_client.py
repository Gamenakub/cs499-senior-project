from neo4j import GraphDatabase

class Neo4jClient:

    def __init__(self, uri, user, password, index_name):
        self.driver = GraphDatabase.driver(uri, auth=(user, password))
        self.index_name = index_name

    def close(self):
        self.driver.close()

    def search_similar_topics(self, embedding):

        query = f"""
        MATCH (t:Topic)
        WITH count(t) AS total

        CALL db.index.vector.queryNodes(
            '{self.index_name}',
            total,
            $embedding
        )
        YIELD node, score

        RETURN node.rdfs__label AS label, score
        ORDER BY score DESC
        """

        with self.driver.session() as session:
            return session.run(query, embedding=embedding).data()

    def resolve_equivalent(self, label):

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

    def filter_specific_topics(self, labels):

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

        # 👉 เริ่มจาก issue เลย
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

        # authors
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