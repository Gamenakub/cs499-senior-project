from pydantic import BaseModel, Field
from typing import List, Optional, Dict

class Article(BaseModel):
    id: Optional[str] = None
    issueId: Optional[str] = None

    title: Dict[str, Optional[str]]
    abstract: Dict[str, Optional[str]]

    authors: List[dict] = []
    keywords: List[str] = []

    doi: Optional[str] = None
    article_url: Optional[str] = None

    status: Optional[str] = None
    published_at: Optional[str] = None
    paper_url: Optional[str] = None
    sync_status: Optional[str] = None

class SummarizedArticle(BaseModel):
    title: str
    description: str
    subject: List[str]

class ClassificationResult(BaseModel):
    title: str
    relevant: bool
