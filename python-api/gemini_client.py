import os
import time
import re
from dotenv import load_dotenv
from google import genai
from google.genai.errors import ServerError

load_dotenv()

API_KEYS = os.getenv("API_KEYS", "").split(",")
MODEL = os.getenv("GEMINI_MODEL", "gemini-2.5-flash")

class GeminiKeyManager:
    def __init__(self, api_keys):
        if not api_keys or api_keys == [""]:
            raise ValueError("API_KEYS is empty")

        self.api_keys = api_keys
        self.index = 0
        self.client = self._create_client()

    def _create_client(self):
        key = self.api_keys[self.index]
        print(f"[Gemini] Using API key #{self.index + 1}")
        return genai.Client(api_key=key)

    def rotate_key(self):
        self.index += 1
        if self.index >= len(self.api_keys):
            raise RuntimeError("All Gemini API keys exhausted")
        self.client = self._create_client()

def extract_retry_delay(error_msg: str, default=15):
    match = re.search(r"retryDelay': '(\d+)s'", error_msg)
    return int(match.group(1)) if match else default


def clean_json_output(text: str):
    """Fallback สำหรับกรณีไม่ได้ใช้ response_schema"""
    text = text.strip()

    if text.startswith("```"):
        text = text.replace("```json", "").replace("```", "").strip()

    start = text.find("[")
    end = text.rfind("]")

    return text[start:end + 1] if start != -1 and end != -1 else text

def safe_generate(prompt: str, key_manager: GeminiKeyManager):
    attempt = 0

    while True:
        attempt += 1

        try:
            return key_manager.client.models.generate_content(
                model=MODEL,
                contents=[prompt],
            )

        except ServerError as e:
            if getattr(e, "code", None) == 503:
                wait = min(5 * attempt, 60)
                print(f"[Gemini] 503 → retry in {wait}s")
                time.sleep(wait)
                continue
            raise

        except Exception as e:
            msg = str(e)

            if "GenerateRequestsPerMinute" in msg:
                wait = extract_retry_delay(msg, 20)
                print(f"[Gemini] Rate limit → sleep {wait}s")
                time.sleep(wait)
                attempt = 0
                continue

            print("[Gemini] Error → rotating key")
            key_manager.rotate_key()
            attempt = 0
            time.sleep(3)

def safe_generate_json(prompt: str, key_manager: GeminiKeyManager):
    attempt = 0

    while True:
        attempt += 1

        try:
            response = key_manager.client.models.generate_content(
                model=MODEL,
                contents=[prompt],
                config={
                    "temperature": 0,
                    "response_mime_type": "application/json",
                    "response_schema": {
                        "type": "array",
                        "items": {"type": "string"}
                    }
                }
            )

            return response.parsed

        except ServerError:
            wait = min(5 * attempt, 60)
            print(f"[Gemini] ServerError → retry in {wait}s")
            time.sleep(wait)

        except Exception as e:
            msg = str(e)

            if "GenerateRequestsPerMinute" in msg:
                wait = extract_retry_delay(msg, 20)
                print(f"[Gemini] Rate limit → sleep {wait}s")
                time.sleep(wait)
                attempt = 0
                continue

            print("[Gemini] Error → rotating key")
            key_manager.rotate_key()
            attempt = 0
            time.sleep(3)