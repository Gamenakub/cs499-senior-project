import type { PageServerLoad } from './$types';
import { error } from '@sveltejs/kit';
import { redirect } from '@sveltejs/kit';
import apiClient, { withAuth } from '$lib/server/api-client.server'


export const load: PageServerLoad = async ({ params, cookies }) => {
	const token = cookies.get('token');
	
	if (!token) {
		throw redirect(303, '/login');
	}

	try {
		const res = await apiClient.get(`/articles/${params.articleId}`, withAuth(token));
		const a = res.data.data;

		return {
			article: {
				id: a.article_id,
				title: a.title,
				abstract: a.abstract,

				authors: a.authors ?? [],
				keywords: a.keywords ?? [],

				doi: a.doi,
				article_url: a.article_url,
				published_at: a.published_at,
				paper_url: a.full_paper_url,

				status: a.status
			},

			journal: a.journal ?? null,
			issue: a.issue ?? null
		};

	} catch (err: any) {
		if (err.response?.status === 401 || err.response?.status === 403) {
			cookies.delete('token', { path: '/' });
			throw redirect(303, '/login');
		}
		
		if (err.response?.status === 404) {
			throw error(404, 'Article not found');
		}
		
		throw err;
	}
};