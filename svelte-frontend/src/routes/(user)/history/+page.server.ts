import type { PageServerLoad } from './$types';
import apiClient, { withAuth } from '$lib/server/api-client.server';
import { redirect } from '@sveltejs/kit';

function joinLang(obj: any) {
  return obj?.en || obj?.th || '-';
}

export const load: PageServerLoad = async ({ url, cookies }) => {
  const token = cookies.get('token');

  if (!token) {
    throw redirect(303, '/login');
  }

  const rawPage = Number(url.searchParams.get('page'));
  const page = !isNaN(rawPage) && rawPage > 0 ? rawPage : 1;

  const rawPageSize = Number(url.searchParams.get('pagesize'));
  const pageSize =
    !isNaN(rawPageSize) && rawPageSize > 0 && rawPageSize <= 50
      ? rawPageSize
      : 10;

  try {
    const response = await apiClient.get(
      `/search-history?page=${page}&pagesize=${pageSize}`,
      withAuth(token)
    );

    const histories = response.data?.data ?? [];
    const meta = response.data?.meta ?? null;

    // 👉 extract journal ids
    const journalIds = [
      ...new Set(
        histories
          .map((h) => h?.payload?.journal_id)
          .filter((id): id is string => Boolean(id))
      )
    ];

    // 👉 fetch journals
    const journalResponses = await Promise.allSettled(
      journalIds.map((id) =>
        apiClient.get(`/journals/${id}`, withAuth(token))
      )
    );

    const journalMap: Record<string, any> = {};

    for (const res of journalResponses) {
      if (res.status === 'fulfilled') {
        const j = res.value?.data;
        if (j?.id) {
          journalMap[j.id] = j;
        }
      }
    }

    const enrichedHistories = histories.map((h) => {
      const p = h.payload || {};
      const journal = journalMap[p.journal_id];

      let journalName = null;
      let issueName = null;

      if (journal) {
        journalName = joinLang(journal.name);

        if (p.issue_id) {
          const issue = journal.issues?.find(
            (i: any) => i.id === p.issue_id
          );
          if (issue) {
            issueName = joinLang(issue.name);
          }
        }
      }

      return {
        ...h,
        display: {
          query: p.query ?? null,
          journalName,
          issueName,
          yearFrom: p.year_from ?? null,
          yearTo: p.year_to ?? null,
          authors: p.authors ?? []
        }
      };
    });

    return {
      histories: enrichedHistories,
      meta,
      page,
      pageSize
    };

  } catch (err: any) {
    if (err.response?.status === 401 || err.response?.status === 403) {
      cookies.delete('token', { path: '/' });
      throw redirect(303, '/login');
    }

    return {
      histories: [],
      meta: null,
      page: 1,
      pageSize: 10
    };
  }
};