import type { PageServerLoad } from './$types';
import apiClient, { withAuth } from '$lib/server/api-client.server';
import { redirect } from '@sveltejs/kit';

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

    const journalIds = [
      ...new Set(
        histories
          .map((h) => h?.payload?.journal_id)
          .filter((id): id is string => Boolean(id))
      )
    ];

    const journalResponses = await Promise.allSettled(
      journalIds.map((id) => apiClient.get(`/journals/${id}`, withAuth(token)))
    );

    const journalMap: Record<string, any> = {};

    for (const res of journalResponses) {
      if (res.status === 'fulfilled' && res.value?.data) {
        journalMap[res.value.data.id] = res.value.data;
      }
    }

    return {
      histories,
      meta,
      journalMap,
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
      journalMap: {},
      page: 1,
      pageSize: 10
    };
  }
};