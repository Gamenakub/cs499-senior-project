import type { PageServerLoad } from './$types';
import apiClient from '$lib/server/api-client.server';

export const load: PageServerLoad = async ({ url, depends }) => {
  // ✅ บอก SvelteKit ว่า query นี้สำคัญ
  depends('app:search-history');

  const page = Math.max(1, Number(url.searchParams.get('page') ?? 1));
  const pageSize = Math.max(1, Number(url.searchParams.get('pagesize') ?? 10));

  try {
    const response = await apiClient.get(
      `/search-history?page=${page}&pagesize=${pageSize}`
    );

    const histories = response.data?.data ?? [];
    const meta = response.data?.meta ?? null;

    // ✅ collect journal ids (unique)
    const journalIds = [
      ...new Set(
        histories
          .map((h) => h.payload?.journal_id)
          .filter(Boolean)
      )
    ];

    // ✅ fetch journals in parallel
    const journalResponses = await Promise.all(
      journalIds.map((id) =>
        apiClient.get(`/journals/${id}`).catch(() => null)
      )
    );

    // ✅ map journal_id -> journal data
    const journalMap: Record<string, any> = {};
    for (const res of journalResponses) {
      if (res?.data) {
        journalMap[res.data.id] = res.data;
      }
    }

    return {
      histories,
      meta,
      journalMap
    };

  } catch (err) {
    console.error('LOAD HISTORY ERROR:', err);

    return {
      histories: [],
      meta: null,
      journalMap: {}
    };
  }
};