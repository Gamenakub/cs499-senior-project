import type { PageServerLoad } from './$types';
import apiClient, { withAuth } from '$lib/server/api-client.server';
import { error, redirect } from '@sveltejs/kit';

export const load: PageServerLoad = async ({ params, cookies }) => {
	const token = cookies.get('token');
	
	if (!token) {
		throw redirect(303, '/login');
	}

	const articleId = params.id;

	try {

		const articleRes = await apiClient.get(`/articles/${articleId}`, withAuth(token));
		const a = articleRes.data.data;

		let isFavorite = false;

		try {
			const favRes = await apiClient.get(
				`/articles/${articleId}/is-favorite`,
				withAuth(token)
			);
			isFavorite = favRes.data?.is_favorite ?? false;
		} catch (err: any) {
			if (err.response?.status === 401 || err.response?.status === 403) {
            	cookies.delete('token', { path: '/' });
            	throw redirect(303, '/login');
        	}

		}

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

				is_favorite: isFavorite
			},

			journal: a.journal ?? null,
			issue: a.issue ?? null
		};

	} catch (err: any) {
		if (err.response?.status === 401 || err.response?.status === 403) {
            cookies.delete('token', { path: '/' });
            throw redirect(303, '/login');
        }
		throw error(404, 'Article not found');
	}
};