from sentence_transformers import SentenceTransformer
from neo4j_client import Neo4jClient

class GraphMapper:

    def __init__(self, neo4j_client: Neo4jClient, model_name: str):
        self.neo4j = neo4j_client
        self.model = SentenceTransformer(model_name)

    def map_keywords(self, keywords):
        mapped = {}

        embeddings = self.model.encode(keywords)

        for kw, embedding in zip(keywords, embeddings):
            results = self.neo4j.search_similar(embedding.tolist())
            mapped[kw] = results

        return mapped

