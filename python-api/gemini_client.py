import json
import time
import re
import os
from dotenv import load_dotenv
from google import genai
from google.genai.errors import ServerError

load_dotenv()

API_KEYS = os.getenv("API_KEYS").split(",")
MODEL = os.getenv("GEMINI_MODEL", "gemini-2.5-flash")

class GeminiKeyManager:
    def __init__(self, api_keys):
        self.api_keys = api_keys
        self.index = 0
        self.client = self._create_client()

    def _create_client(self):
        key = self.api_keys[self.index]
        print(f"Using API key #{self.index + 1}")
        return genai.Client(api_key=key)

    def rotate_key(self):
        self.index += 1
        if self.index >= len(self.api_keys):
            raise RuntimeError("All API keys exhausted")
        self.client = self._create_client()


def extract_retry_delay(error_msg: str, default=15):
    m = re.search(r"retryDelay': '(\d+)s'", error_msg)
    return int(m.group(1)) if m else default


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
                time.sleep(wait)
                continue
            raise

        except Exception as e:
            msg = str(e)
            if "GenerateRequestsPerMinutePerProjectPerModel" in msg:
                wait = extract_retry_delay(msg, 20)
                time.sleep(wait)
                attempt = 0
                continue

            key_manager.rotate_key()
            attempt = 0
            time.sleep(5)

import time
import re
from google import genai
from google.genai.errors import ServerError

class GeminiKeyManager:

    def __init__(self, api_keys):
        self.api_keys = api_keys
        self.index = 0
        self.client = self._create_client()

    def _create_client(self):
        return genai.Client(api_key=self.api_keys[self.index])

    def rotate_key(self):
        self.index += 1
        if self.index >= len(self.api_keys):
            raise RuntimeError("All API keys exhausted")
        self.client = self._create_client()

def safe_generate_json(prompt, key_manager):

    while True:
        try:
            response = key_manager.client.models.generate_content(
                model="gemini-2.5-flash",
                contents=prompt,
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
            time.sleep(5)

        except Exception:
            key_manager.rotate_key()
            time.sleep(3)

def clean_json_output(text: str):
    text = text.strip()
    if text.startswith("```"):
        text = text.replace("```json", "").replace("```", "").strip()

    start = text.find("[")
    end = text.rfind("]")
    if start != -1 and end != -1:
        return text[start:end + 1]

    return text
