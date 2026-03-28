import type { Actions, PageServerLoad } from './$types';
import { fail } from '@sveltejs/kit';
import apiClient from '$lib/server/api-client.server';

export const load: PageServerLoad = async () => {
	return {
		articles: [],
		page: 1,
		totalPages: 1,
		query: '',
		sessionId: null, // ✅ เพิ่ม
		suggested: {
			broader: ['Topic 1', 'Topic 2', 'Topic 3'],
			narrower: ['Topic A', 'Topic B', 'Topic C']
		}
	};
};

export const actions: Actions = {
	default: async ({ request }) => {
		console.log('SEARCH HIT ✅');

		const formData = await request.formData();
		const query = formData.get('query')?.toString();
		const page = Number(formData.get('page') ?? 1);
		const sessionIdFromForm = formData.get('sessionId')?.toString();
    const previousQuery = formData.get('previousQuery')?.toString();

		if (!query) {
			return fail(400, { message: 'Query is required' });
		}

		try {
      let sessionId = sessionIdFromForm;

      // ✅ ถ้า query เปลี่ยน → reset session
      if (!sessionId || previousQuery !== query) {
        const searchRes = await apiClient.post('/search', { query });
        sessionId = searchRes.data.id;
      }

			// ✅ ใช้ session เดิมตลอด
			const resultsRes = await apiClient.get(
				`/search/${sessionId}/results?page=${page}&pageSize=10`
			);

			const results = resultsRes.data;

			const articles = results.data.map((item: any) => {
				const a = item.article;

				return {
					id: a.id,
					title: a.title ?? { en: '', th: '' },
					abstract: a.abstract ?? { en: '', th: '' },
					authors: (a.authors ?? []).map((author: any) => ({
						name: {
							en: author.name?.en ?? '',
							th: author.name?.th ?? null
						},
						order: author.order ?? 0
					})),
					keywords: a.keywords ?? []
				};
			});

			return {
				articles,
				page: results.current_page,
				totalPages: results.last_page,
				query,
        previousQuery: query,
				sessionId,
				suggested: {
					broader: ['Topic 1', 'Topic 2', 'Topic 3'],
					narrower: ['Topic A', 'Topic B', 'Topic C']
				}
			};

		} catch (error) {
			console.error(error);
			return fail(500, { message: 'Search failed' });
		}
	}
};