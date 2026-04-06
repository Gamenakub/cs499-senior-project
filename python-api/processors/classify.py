import json
from typing import List
from schemas import Article, ClassificationResult
from gemini_client import GeminiKeyManager, safe_generate, clean_json_output

CHUNK_SIZE = 5


def classify_articles(
    articles: List[Article],
    prompt_template: str,
    key_manager: GeminiKeyManager,
) -> List[ClassificationResult]:

    results: List[ClassificationResult] = []

    batches = [
        articles[i:i + CHUNK_SIZE]
        for i in range(0, len(articles), CHUNK_SIZE)
    ]

    for batch in batches:

        payload = json.dumps(
            [
                {
                    "article_id": a.article_id,
                    "title": a.title_en or a.title_th,
                    "abstract": a.abstract_en or a.abstract_th,
                    "keywords": a.subject,
                }
                for a in batch
            ],
            ensure_ascii=False,
            indent=2,
        )

        prompt = prompt_template.format(articles=payload)

        response = safe_generate(prompt, key_manager)

        if response is None:
            continue

        try:
            cleaned = clean_json_output(response.text)
            parsed = json.loads(cleaned)

            for i, r in enumerate(parsed):

                relevant = str(r).strip().lower() == "yes"

                results.append(
                    {
                        "article_id": batch[j].article_id,
                        "relevant": str(r).strip().lower() == "yes"
                    }
                )

        except Exception:
            print("Gemini JSON parse error — batch skipped")

    return results