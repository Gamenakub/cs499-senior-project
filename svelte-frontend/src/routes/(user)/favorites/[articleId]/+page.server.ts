import type { PageServerLoad } from './$types';
import apiClient from '$lib/server/api-client.server';
import { error } from '@sveltejs/kit';

export const load: PageServerLoad = async ({ params }) => {
	const articleId = params.articleId;

	try {
		// ยิง article ก่อน (critical)
		const articleRes = await apiClient.get(`/articles/${articleId}`);
		const a = articleRes.data.data;

		// ยิง favorite แยก (optional)
		let isFavorite = false;

		try {
			const favRes = await apiClient.get(
				`/articles/${articleId}/is-favorite`
			);
			isFavorite = favRes.data?.is_favorite ?? false;
		} catch (e) {
			console.warn('favorite failed (ignored)');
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

	} catch (err) {
		console.error(err);
		throw error(404, 'Article not found');
	}
};