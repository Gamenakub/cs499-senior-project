import os
import numpy as np
from typing import Set, Dict
from sentence_transformers import SentenceTransformer

from neo4j_client import Neo4jClient
from gemini_client import GeminiKeyManager, safe_generate_json

THRESHOLD = 0.95
MAX_KEYWORD_ROUND = 1
MAX_PARENT_EXPANSION = 0

bi_encoder = SentenceTransformer(
    "sentence-transformers/paraphrase-multilingual-mpnet-base-v2"
)

def semantic_search(query: str, k=20, candidates=None):

    extract_prompt = open("prompts/extract_prompt.txt", encoding="utf-8").read()
    expand_prompt = open("prompts/expand_prompt.txt", encoding="utf-8").read()

    key_manager = GeminiKeyManager(
        os.getenv("API_KEYS").split(",")
    )

    neo4j = Neo4jClient(
        os.getenv("NEO4J_URI"),
        os.getenv("NEO4J_USER"),
        os.getenv("NEO4J_PASSWORD"),
        index_name="topic_embedding_index",
    )

    keywords = safe_generate_json(
        extract_prompt.format(article=query),
        key_manager,
    ) or [query.lower()]

    print("\n[DEBUG] Keywords:", keywords)

    unresolved_keywords = keywords.copy()
    resolved_topics: Set[str] = set()

    round_count = 0

    while unresolved_keywords and round_count < MAX_KEYWORD_ROUND:

        next_unresolved = []

        embeddings = bi_encoder.encode(
            unresolved_keywords,
            normalize_embeddings=True
        )

        for kw, emb in zip(unresolved_keywords, embeddings):

            print(f"\n[DEBUG] Searching topics for: {kw}")

            results = neo4j.search_similar_topics(emb.tolist())

            matched = [
                r for r in results
                if r["score"] >= THRESHOLD
            ]

            if matched:
                print("[DEBUG] Matched topics:")
                for r in matched[:5]:
                    print(f"  {r['label']} ({r['score']:.4f})")

                for m in matched:
                    final_label = neo4j.resolve_preferential_equivalent(m["label"])
                    resolved_topics.add(final_label)

            else:
                expanded_terms = safe_generate_json(
                    expand_prompt.format(keyphrase=kw),
                    key_manager,
                )
                print(f"[DEBUG] Expand '{kw}' ->", expanded_terms)

                if expanded_terms:
                    next_unresolved.extend(expanded_terms)

        unresolved_keywords = list(set(next_unresolved))
        round_count += 1

    print("\n[DEBUG] Resolved topics:", resolved_topics)

    if not resolved_topics:
        neo4j.close()
        return []

    specific_topics = neo4j.filter_parent_topics(list(resolved_topics))

    all_articles: Dict[str, dict] = {}

    for batch in neo4j.get_articles(specific_topics):
        for art in batch:
            all_articles[art["article_id"]] = art

    print("[DEBUG] Total articles:", len(all_articles))

    if candidates is not None:
        article_list = candidates
    else:
        if not all_articles:
            return []
        article_list = list(all_articles.values())

    query_embedding = bi_encoder.encode(
        query.lower(),
        normalize_embeddings=True
    )

    corpus_embeddings = np.array([
        a["embedding"] for a in article_list
    ])

    scores = np.dot(corpus_embeddings, query_embedding)

    ranked = sorted(
        zip(scores, article_list),
        key=lambda x: x[0],
        reverse=True
    )

    print(f"\n[DEBUG] Top {k} results:")
    for score, art in ranked[:k]:
        title = art.get("title_en") or art.get("title_th") or "N/A"
        print(f"{score:.4f} - {title}")

    narrower_topics = []
    broader_topics = []

    if query.strip():
        narrower_topics = neo4j.get_narrower_topics(specific_topics, limit=3)
        broader_topics = neo4j.get_broader_topics(specific_topics, limit=3)

    neo4j.close()

    print("specific topics:", specific_topics)
    print("narrow topics:", narrower_topics)
    print("broader topics:", broader_topics)

    return {
        "results": ranked,
        "narrower_topics": narrower_topics,
        "broader_topics": broader_topics
    }