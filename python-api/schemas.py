from pydantic import BaseModel, Field
from typing import List, Optional, Dict

from pydantic import BaseModel
from typing import List, Optional, Dict

class Article(BaseModel):
    id: Optional[str] = None
    article_id: Optional[str] = None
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

class SearchRequest(BaseModel):
    query: Optional[str] = None
    k: int = 20

    year_from: Optional[int] = None
    year_to: Optional[int] = None
    authors: Optional[List[str]] = None
    journal_id: Optional[str] = None
    issue_id: Optional[str] = None

class SearchItem(BaseModel):
    id: str
    score: float

class SearchResult(BaseModel):
    results: List[SearchItem]
    narrower_topics: List[str]
    broader_topics: List[str]
