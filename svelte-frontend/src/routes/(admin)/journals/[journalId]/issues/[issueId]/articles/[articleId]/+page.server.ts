import type { PageServerLoad } from './$types';
import apiClient from '$lib/server/api-client.server';
import { error } from '@sveltejs/kit';

export const load: PageServerLoad = async ({ params }) => {
	try {
		const res = await apiClient.get(`/articles/${params.articleId}`);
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

				// ✅ ใส่อันนี้เข้าไป
				status: a.status
			},

			journal: a.journal ?? null,
			issue: a.issue ?? null
		};

	} catch (err) {
		console.error(err);
		throw error(404, 'Article not found');
	}
};