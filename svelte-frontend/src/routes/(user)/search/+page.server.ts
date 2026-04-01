import type { Actions, PageServerLoad } from './$types';
import { fail } from '@sveltejs/kit';
import apiClient from '$lib/server/api-client.server';

/**
 * 🔧 helper: extract suggested topics
 */
function extractSuggested(searchData: any) {
	return {
		broader: searchData?.broader_topics ?? [],
		narrower: searchData?.narrower_topics ?? []
	};
}

/**
 * 🔧 helper: extract payload (source of truth)
 */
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

/**
 * 🔧 helper: build payload for API
 */
function buildPayload({
	query,
	authors,
	yearFrom,
	yearTo,
	journalId,
	issueId
}: any) {
	const payload: any = {};

	if (query) payload.query = query;
	if (authors?.length) payload.authors = authors;
	if (yearFrom) payload.year_from = yearFrom;
	if (yearTo) payload.year_to = yearTo;
	if (journalId) payload.journal_id = journalId;
	if (issueId) payload.issue_id = issueId;

	return payload;
}

export const load: PageServerLoad = async () => {
	try {
		const journalsRes = await apiClient.get('/journals');

		return {
			articles: [],
			page: 1,
			totalPages: 1,
			query: '',
			sessionId: null,
			previousFilters: null,
			suggested: null,
			authors: [],
			yearFrom: null,
			yearTo: null,
			journalId: null,
			issueId: null,
			journals: journalsRes.data?.journals ?? []
		};
	} catch (error) {
		console.error('LOAD ERROR:', error);

		return {
			articles: [],
			page: 1,
			totalPages: 1,
			query: '',
			sessionId: null,
			previousFilters: null,
			suggested: null,
			authors: [],
			yearFrom: null,
			yearTo: null,
			journalId: null,
			issueId: null,
			journals: []
		};
	}
};

export const actions: Actions = {
	default: async ({ request }) => {
		const formData = await request.formData();

		// 🔥 normalize input
		let query = formData.get('query')?.toString().trim() || '';
		let page = Number(formData.get('page') ?? 1);

		let sessionId = formData.get('sessionId')?.toString() || null;
		const previousFilters =
			formData.get('previousFilters')?.toString() || null;

		let authors = formData.getAll('authors').map(String).filter(Boolean);

		const yearFromRaw = formData.get('year_from')?.toString();
		const yearToRaw = formData.get('year_to')?.toString();

		let journalId = formData.get('journal_id')?.toString() || null;
		let issueId = formData.get('issue_id')?.toString() || null;

		let yearFrom =
			yearFromRaw && !isNaN(Number(yearFromRaw))
				? Number(yearFromRaw)
				: null;

		let yearTo =
			yearToRaw && !isNaN(Number(yearToRaw))
				? Number(yearToRaw)
				: null;

		const hasQuery = !!query;
		const hasFilters =
			authors.length || yearFrom || yearTo || journalId || issueId;

		if (!hasQuery && !hasFilters) {
			return fail(400, {
				message: 'Please enter keyword or select at least one filter'
			});
		}

		try {
			let suggested = null;

			// 🔥 build payload
			const payload = buildPayload({
				query,
				authors,
				yearFrom,
				yearTo,
				journalId,
				issueId
			});

			// 🔥 compare filters
			const currentFilters = JSON.stringify({
				query,
				authors,
				yearFrom,
				yearTo,
				journalId,
				issueId
			});

			let searchData: any = {};

			/**
			 * 🔥 NEW SEARCH
			 */
			if (!sessionId || previousFilters !== currentFilters) {
				const searchRes = await apiClient.post('/search', payload);
				searchData = searchRes.data?.data ?? {};

				sessionId = searchData.id;
				page = 1;
			} else {
				/**
				 * 🔥 EXISTING SESSION
				 */
				const searchRes = await apiClient.get(`/search/${sessionId}`);
				searchData = searchRes.data?.data ?? {};
			}

			/**
			 * ✅ extract suggested
			 */
			suggested = extractSuggested(searchData);

			/**
			 * 🔥 IMPORTANT: sync form state from backend
			 */
			const backendState = extractPayload(searchData);

			query = backendState.query;
			authors = backendState.authors;
			yearFrom = backendState.yearFrom;
			yearTo = backendState.yearTo;
			journalId = backendState.journalId;
			issueId = backendState.issueId;

			/**
			 * 🔥 GET RESULTS
			 */
			const resultsRes = await apiClient.get(
				`/search/${sessionId}/results`,
				{
					params: {
						page,
						pagesize: 10
					}
				}
			);

			const results = resultsRes.data;

			if (!results?.data) {
				throw new Error('Invalid results response');
			}

			const articles = results.data.map((item: any) => {
				const a = item.article ?? {};

				return {
					id: a.article_id,
					title: a.title ?? { en: '', th: '' },
					abstract: a.abstract ?? { en: '', th: '' },
					authors: (a.authors ?? []).map((author: any) => ({
						name: {
							en: author.name?.en ?? '',
							th: author.name?.th ?? ''
						},
						order: author.order ?? 0
					})),
					keywords: a.keywords ?? []
				};
			});

			/**
			 * 🔥 reload journals (กัน state หาย)
			 */
			const journalsRes = await apiClient.get('/journals');

			return {
				articles,
				page: results.meta?.current_page ?? 1,
				totalPages: results.meta?.last_page ?? 1,
				query,
				sessionId,
				previousFilters: currentFilters,
				suggested,
				authors,
				yearFrom,
				yearTo,
				journalId,
				issueId,
				journals: journalsRes.data?.journals ?? []
			};
		} catch (error) {
			console.error('SEARCH ERROR:', error);

			return fail(500, {
				message: 'Search failed',
				query,
				sessionId: null,
				journals: []
			});
		}
	}
};