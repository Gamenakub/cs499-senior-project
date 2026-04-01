import type { PageServerLoad } from './$types';
import apiClient from '$lib/server/api-client.server';

function extractPayload(searchData: any) {
	const p = searchData?.payload ?? {};

	return {
		query: p.query ?? '',
		authors: p.authors ?? [],
		yearFrom: p.year_from ?? null,
		yearTo: p.year_to ?? null,
		journalId: p.journal_id ?? null,
		issueId: p.issue_id ?? null
	};
}

function extractSuggested(searchData: any) {
	return {
		broader: searchData?.broader_topics ?? [],
		narrower: searchData?.narrower_topics ?? []
	};
}

export const load: PageServerLoad = async ({ params, url }) => {
	const { sessionId } = params;

	if (!sessionId) {
		return {
			articles: [],
			page: 1,
			totalPages: 1,
			query: '',
			sessionId: null,
			suggested: null,
			journals: []
		};
	}

	const page = Math.max(1, Number(url.searchParams.get('page') ?? 1));

	try {
		// 🔥 parallel load
		const [searchRes, resultsRes, journalsRes] = await Promise.all([
			apiClient.get(`/search/${sessionId}`),
			apiClient.get(`/search/${sessionId}/results`, {
				params: { page, pagesize: 10 }
			}),
			apiClient.get('/journals')
		]);

		const searchData = searchRes.data?.data ?? {};
		const results = resultsRes.data;

		const payload = extractPayload(searchData);
		const suggested = extractSuggested(searchData);

		const list = Array.isArray(results?.data) ? results.data : [];

		const articles = list.map((item: any) => {
			const a = item.article ?? {};

			return {
				id: a.article_id,
				title: a.title ?? {},
				abstract: a.abstract ?? {},
				authors: (a.authors ?? []).map((author: any) => ({
					name: author.name ?? {},
					order: author.order ?? 0
				})),
				keywords: a.keywords ?? []
			};
		});

		const currentFilters = JSON.stringify({
			query: payload.query,
			authors: payload.authors,
			yearFrom: payload.yearFrom,
			yearTo: payload.yearTo,
			journalId: payload.journalId,
			issueId: payload.issueId
		});

		return {
			articles,
			page: results.meta?.current_page ?? 1,
			totalPages: results.meta?.last_page ?? 1,

			query: payload.query,
			authors: payload.authors,
			yearFrom: payload.yearFrom,
			yearTo: payload.yearTo,
			journalId: payload.journalId,
			issueId: payload.issueId,

			sessionId,
			previousFilters: currentFilters,
			suggested,
			journals: journalsRes.data?.journals ?? []
		};

	} catch (err) {
		console.error('HISTORY LOAD ERROR:', err);

		return {
			articles: [],
			page: 1,
			totalPages: 1,
			query: '',
			sessionId: null,
			suggested: null,
			journals: []
		};
	}
};