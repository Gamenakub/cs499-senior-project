export type ArticleStatus = 'included' | 'excluded';

export type Article = {
  id: number;
  issueId: number;

  title: {
    en: string;
    th: string;
  };

  abstract: {
    en: string;
    th: string;
  };

  authors: {
    id: number;
    name: {
      en: string;
      th: string;
    };
    order: number;
  }[];

  keywords: string[];

  doi?: string | null;
  article_url?: string | null;

  status: ArticleStatus;

  updated_at: string;
};

/* -------------------------------------------------- */
/* MOCK DATA */
/* -------------------------------------------------- */

let mockArticles: Article[] = [
  {
    id: 1,
    issueId: 1,
    title: {
      en: "Deep Learning for Medical Image Analysis",
      th: "การเรียนรู้เชิงลึกสำหรับการวิเคราะห์ภาพทางการแพทย์"
    },
    abstract: {
      en: "This paper explores AI applications in healthcare systems...",
      th: "บทความนี้ศึกษาการประยุกต์ใช้ AI ในระบบสาธารณสุข..."
    },
    authors: [
      {
        id: 1,
        name: { en: "John Smith", th: "จอห์น สมิธ" },
        order: 1
      },
      {
        id: 2,
        name: { en: "Jane Doe", th: "เจน โด" },
        order: 2
      }
    ],
    keywords: ["AI", "Healthcare", "Machine Learning"],
    doi: "10.1234/dlmi.2024.001",
    article_url: "https://example.com/articles/1",
    status: "included",
    updated_at: new Date().toISOString()
  },
  {
    id: 2,
    issueId: 1,
    title: {
      en: "Blockchain in Financial Systems",
      th: "บล็อกเชนในระบบการเงิน"
    },
    abstract: {
      en: "An analysis of blockchain integration in banking...",
      th: "การวิเคราะห์การประยุกต์ใช้บล็อกเชนในภาคธนาคาร..."
    },
    authors: [
      {
        id: 3,
        name: { en: "Michael Tan", th: "ไมเคิล ตัน" },
        order: 1
      }
    ],
    keywords: ["Blockchain", "Finance"],
    doi: null,
    article_url: null,
    status: "excluded",
    updated_at: new Date().toISOString()
  }
];

/* -------------------------------------------------- */
/* READ */
/* -------------------------------------------------- */

export async function getArticlesByIssueId(issueId: number) {
  return mockArticles.filter((a) => a.issueId === issueId);
}

export async function getArticleById(articleId: number) {
  return mockArticles.find((a) => a.id === articleId) ?? null;
}

/* -------------------------------------------------- */
/* WRITE */
/* -------------------------------------------------- */

export async function toggleArticleStatus(articleId: number) {
  const article = mockArticles.find((a) => a.id === articleId);

  if (!article) return null;

  article.status =
    article.status === 'included' ? 'excluded' : 'included';

  article.updated_at = new Date().toISOString();

  return article;
}

export async function updateArticle(
  articleId: number,
  data: Partial<Omit<Article, 'id' | 'issueId'>>
) {
  const article = mockArticles.find((a) => a.id === articleId);
  if (!article) return null;

  Object.assign(article, data);
  article.updated_at = new Date().toISOString();

  return article;
}

/* -------------------------------------------------- */
/* DEBUG HELPER (optional) */
/* -------------------------------------------------- */

export async function getAllArticles() {
  return mockArticles;
}
