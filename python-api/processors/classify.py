import json
from typing import List
from schemas import SummarizedArticle, ClassificationResult
from gemini_client import GeminiKeyManager, safe_generate, clean_json_output

CHUNK_SIZE = 5


def classify_articles(
    articles: List[SummarizedArticle],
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
                    "title": a.title,
                    "abstract": a.description,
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
                    ClassificationResult(
                        article_url=batch[i].article_url,
                        relevant=relevant,
                    )
                )

        except Exception:
            print("Gemini JSON parse error — batch skipped")

    return results