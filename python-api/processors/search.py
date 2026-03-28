import os
import numpy as np
import re
from typing import List, Set, Dict
from sentence_transformers import SentenceTransformer
from rank_bm25 import BM25Okapi
from pythainlp.tokenize import word_tokenize

from neo4j_client import Neo4jClient
from gemini_client import GeminiKeyManager, safe_generate_json

THRESHOLD = 0.8
MAX_KEYWORD_ROUND = 3
MAX_PARENT_EXPANSION = 1
ALPHA = 0.7

bi_encoder = SentenceTransformer(
    "sentence-transformers/paraphrase-multilingual-mpnet-base-v2"
)

def multilingual_tokenize(text: str) -> List[str]:

    if not text:
        return []

    text = text.lower()
    thai_tokens = word_tokenize(text, engine="newmm")

    final_tokens = []

    for token in thai_tokens:
        if re.search(r"[a-z]", token):
            final_tokens.extend(re.findall(r"[a-z0-9]+", token))
        else:
            token = token.strip()
            if token:
                final_tokens.append(token)

    return final_tokens

def normalize(x):
    x = np.array(x)
    if x.max() == x.min():
        return np.zeros_like(x)
    return (x - x.min()) / (x.max() - x.min())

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
        extract_prompt.format(query=query),
        key_manager,
    ) or [query.lower()]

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

            results = neo4j.search_similar_topics(emb.tolist())

            matched = [
                r for r in results
                if r["score"] >= THRESHOLD
            ]

            if matched:
                for m in matched:
                    final_label = neo4j.resolve_equivalent(m["label"])
                    resolved_topics.add(final_label)
            else:
                expanded_terms = safe_generate_json(
                    expand_prompt.format(keyphrase=kw),
                    key_manager,
                )
                if expanded_terms:
                    next_unresolved.extend(expanded_terms)

        unresolved_keywords = list(set(next_unresolved))
        round_count += 1

    if not resolved_topics:
        neo4j.close()
        return []

    specific_topics = neo4j.filter_specific_topics(list(resolved_topics))

    current_topics = specific_topics
    all_articles: Dict[str, dict] = {}

    for batch in neo4j.get_articles(current_topics):
        for art in batch:
            all_articles[art["article_id"]] = art

    expand_round = 0

    while len(all_articles) < k and expand_round < MAX_PARENT_EXPANSION:

        parents = neo4j.get_parent_topics(current_topics)

        if not parents:
            break

        current_topics = parents

        for batch in neo4j.get_articles(current_topics):
            for art in batch:
                all_articles[art["id"]] = art

        expand_round += 1

    neo4j.close()

    if candidates is not None:
        article_list = candidates
        print(len(candidates))
        print(candidates[:3])
    else:
        if not all_articles:
            return []
        article_list = list(all_articles.values())

    query_embedding = bi_encoder.encode(
        query,
        normalize_embeddings=True
    )

    corpus_embeddings = np.array([
        a["embedding"] for a in article_list
    ])

    dense_scores = np.dot(corpus_embeddings, query_embedding)

    corpus_texts = []

    for art in article_list:

        keywords_text = " ".join(art.get("keywords") or [])

        text = " ".join([
            art.get("title_en") or "",
            art.get("title_th") or "",
            (art.get("abstract_en") or "")[:3000],
            (art.get("abstract_th") or "")[:3000],
            keywords_text
        ])

        corpus_texts.append(text)

    tokenized_corpus = [
        multilingual_tokenize(doc)
        for doc in corpus_texts
    ]

    bm25 = BM25Okapi(tokenized_corpus)
    tokenized_query = multilingual_tokenize(query)

    bm25_scores = bm25.get_scores(tokenized_query)

    dense_scores = normalize(dense_scores)
    bm25_scores = normalize(bm25_scores)

    final_scores = ALPHA * dense_scores + (1 - ALPHA) * bm25_scores

    ranked = sorted(
        zip(final_scores, article_list),
        key=lambda x: x[0],
        reverse=True
    )

    return ranked[:k]