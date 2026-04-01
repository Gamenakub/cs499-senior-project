export const load: PageServerLoad = async ({ params }) => {
  try {
    const res = await apiClient.get(`/articles/${params.articleId}`);
    const a = res.data?.data;

    if (!a) return empty();

    return {
      article: {
        id: a.article_id,

        // ✅ บังคับให้มี en/th เสมอ
        title: {
          en: a.title?.en ?? '',
          th: a.title?.th ?? ''
        },

        abstract: {
          en: a.abstract?.en ?? '',
          th: a.abstract?.th ?? ''
        },

        authors: a.authors ?? [],
        keywords: a.keywords ?? [],
        doi: a.doi ?? '',
        article_url: a.article_url ?? '',
        paper_url: a.full_paper_url ?? '',
        status: a.status ?? 'exclude'
      },

      journal: a.journal ?? null,
      issue: a.issue ?? null
    };

  } catch {
    return empty();
  }
};

function empty() {
  return {
    article: null,
    journal: null,
    issue: null
  };
}