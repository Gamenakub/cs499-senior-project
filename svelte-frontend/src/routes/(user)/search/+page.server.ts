import type { Actions, PageServerLoad } from './$types';
import { fail, redirect } from '@sveltejs/kit';
import apiClient, { withAuth } from '$lib/server/api-client.server';

function extractSuggested(searchData: any) {
    return {
        broader: searchData?.broader_topics ?? [],
        narrower: searchData?.narrower_topics ?? []
    };
}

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

export const load: PageServerLoad = async ({ cookies }) => {
    const token = cookies.get('token');

    if (!token) {
        throw redirect(303, '/login');
    }

    try {
        const journalsRes = await apiClient.get('/journals', withAuth(token));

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
    } catch (err: any) {
        if (err.response?.status === 401 || err.response?.status === 403) {
            cookies.delete('token', { path: '/' });
            throw redirect(303, '/login');
        }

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
    default: async ({ request, cookies }) => {
        const token = cookies.get('token');

        if (!token) {
            throw redirect(303, '/login');
        }

        const formData = await request.formData();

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

        const payload = buildPayload({
            query,
            authors,
            yearFrom,
            yearTo,
            journalId,
            issueId
        });

        const currentFilters = JSON.stringify({
            query,
            authors,
            yearFrom,
            yearTo,
            journalId,
            issueId
        });

        if (!sessionId || previousFilters !== currentFilters) {
            const searchRes = await apiClient.post('/search', payload, withAuth(token));
            const searchData = searchRes.data?.data ?? {};
            const newSessionId = searchData.id;

            throw redirect(303, `/history/${newSessionId}`);
        }

        try {
            let suggested = null;

            const searchRes = await apiClient.get(`/search/${sessionId}`, withAuth(token));
            const searchData = searchRes.data?.data ?? {};

            suggested = extractSuggested(searchData);

            const backendState = extractPayload(searchData);

            query = backendState.query;
            authors = backendState.authors;
            yearFrom = backendState.yearFrom;
            yearTo = backendState.yearTo;
            journalId = backendState.journalId;
            issueId = backendState.issueId;

            const resultsRes = await apiClient.get(
                `/search/${sessionId}/results`,
                {
                    ...withAuth(token),
                    params: { page, pagesize: 10 }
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

            const journalsRes = await apiClient.get('/journals', withAuth(token));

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
        } catch (err: any) {
            if (err.response?.status === 401 || err.response?.status === 403) {
                cookies.delete('token', { path: '/' });
                throw redirect(303, '/login');
            }

            return fail(500, {
                message: 'Search failed',
                query,
                sessionId: null,
                journals: []
            });
        }
    }
};