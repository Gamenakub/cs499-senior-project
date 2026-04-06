import type { PageServerLoad } from './$types';
import apiClient, { withAuth } from '$lib/server/api-client.server';
import { redirect } from '@sveltejs/kit';

function extractPayload(searchData: any) {
    const p = searchData?.payload ?? {};

    return {
        query: p.query ?? '',
        authors: p.authors ?? [],
        yearFrom: p.year_from ?? null,
        yearTo: p.year_to ?? null,
        journalId: p.journal_id ?? null,
        issueId: p.issue_id ?? null,
    };
}

function extractSuggested(searchData: any) {
    return {
        broader: searchData?.broader_topics ?? [],
        narrower: searchData?.narrower_topics ?? []
    };
}

export const load: PageServerLoad = async ({ params, url, cookies }) => {
    const token = cookies.get('token');

    if (!token) {
        throw redirect(303, '/login');
    }

    const { sessionId } = params;

    if (!sessionId) {
        return {
            articles: [],
            page: 1,
            totalPages: 1,
            query: '',
            sessionId: null,
            suggested: null,
            journals: [],
            status: null
        };
    }

    const page = Math.max(1, Number(url.searchParams.get('page') ?? 1));

    try {
        const [searchRes, resultsRes, journalsRes] = await Promise.all([
            apiClient.get(`/search/${sessionId}`, withAuth(token)),
            apiClient.get(`/search/${sessionId}/results`, {
                ...withAuth(token),
                params: { page, pagesize: 10 }
            }),
            apiClient.get('/journals', withAuth(token)),
        ]);

        const searchData = searchRes.data?.data ?? {};
        const results = resultsRes.data;

        const payload = extractPayload(searchData);
        const suggested = extractSuggested(searchData);

        let issues: any[] = [];

        if (payload.journalId) {
            const issueRes = await apiClient.get(
                `/journals/${payload.journalId}`,
                withAuth(token)
            );

            issues = issueRes.data?.issues ?? [];
        }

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
            searchDate: searchData?.created_at ?? null,

            sessionId,
            previousFilters: currentFilters,
            suggested,
            journals: journalsRes.data?.journals ?? [],
            issues,

            status: searchData.status ?? 'processing'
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
            suggested: null,
            journals: [],
            status: null
        };
    }
};