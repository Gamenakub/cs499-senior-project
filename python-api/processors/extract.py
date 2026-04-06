import json
from typing import List
from gemini_client import safe_generate, clean_json_output
from schemas import Article

def extract_keywords(
    article: Article,
    prompt_template: str,
    key_manager,
) -> List[str]:

    payload = json.dumps(
        {
            "title": article.title_en or article.title_th,
            "description": article.abstract_en or article.abstract_th,
            "keywords": article.subject,
        },
        ensure_ascii=False,
        indent=2,
    )

    prompt = prompt_template.format(article=payload)

    response = safe_generate(prompt, key_manager)
    if response is None:
        return []

    try:
        cleaned = clean_json_output(response.text)
        parsed = json.loads(cleaned)

        if isinstance(parsed, list):
            return [kw.strip().lower() for kw in parsed]

    except Exception:
        print("Keyword extraction failed")

    return []
