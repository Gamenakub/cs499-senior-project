from pydantic import BaseModel
from typing import List

class Article(BaseModel):
    title: List[str]
    description: List[str]
    publisher: List[str]
    date: List[str]
    language: List[str]
    format: List[str]
    creator: List[str]
    subject: List[str]
    type: List[str]
    identifier: List[str]
    source: List[str]
    relation: List[str]
    relevant: Optional[bool]

class SummarizedArticle(BaseModel):
    title: str
    description: str
    subject: List[str]

class ClassificationResult(BaseModel):
    title: str
    relevant: bool
