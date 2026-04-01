from pydantic import BaseModel, Field
from typing import List, Optional, Dict

from pydantic import BaseModel
from typing import List, Optional, Dict

class Article(BaseModel):
    article_id: str = None
    title_en: Optional[str] = None
    title_th: Optional[str] = None
    abstract_en: Optional[str] = None
    abstract_th: Optional[str] = None
    authors_en: List[str] = []
    authors_th: List[str] = []
    published_at: Optional[str] = None
    subject: List[str] = []
    doi: Optional[str] = None
    journal_en: Optional[str] = None
    journal_th: Optional[str] = None
    issue_en: Optional[str] = None
    issue_th: Optional[str] = None
    issn: Optional[str] = None
    article_url: Optional[str] = None
    full_paper_url: Optional[str] = None
    status: Optional[bool] = None


class ClassificationResult(BaseModel):
    article_id: str
    relevant: bool

class SummarizedArticle(BaseModel):
    title: str
    description: str
    subject: List[str]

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
