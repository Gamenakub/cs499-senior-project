from pydantic import BaseModel
from typing import List

class Article(BaseModel):
    title: List[str]
    description: List[str]
    subject: List[str]

class SummarizedArticle(BaseModel):
    title: str
    description: str
    subject: List[str]

class ClassificationResult(BaseModel):
    title: str
    relevant: bool
