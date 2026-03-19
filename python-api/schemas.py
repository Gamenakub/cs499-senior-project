from pydantic import BaseModel, Field
from typing import List, Optional

class Article(BaseModel):
    title: List[str] = Field(default_factory=list)
    description: List[str] = Field(default_factory=list)
    publisher: List[str] = Field(default_factory=list)
    date: List[str] = Field(default_factory=list)
    language: List[str] = Field(default_factory=list)
    format: List[str] = Field(default_factory=list)
    creator: List[str] = Field(default_factory=list)
    subject: List[str] = Field(default_factory=list)
    type: List[str] = Field(default_factory=list)
    identifier: List[str] = Field(default_factory=list)
    source: List[str] = Field(default_factory=list)
    relation: List[str] = Field(default_factory=list)
    relevant: Optional[bool] = None

class SummarizedArticle(BaseModel):
    title: str
    description: str
    subject: List[str]

class ClassificationResult(BaseModel):
    title: str
    relevant: bool
