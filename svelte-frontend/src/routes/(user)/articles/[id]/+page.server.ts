import type { PageServerLoad } from './$types';
import apiClient from '$lib/server/api-client.server';
import { error } from '@sveltejs/kit';

export const load: PageServerLoad = async ({ params }) => {
	try {
		const res = await apiClient.get(`/articles/${params.id}`);
		const a = res.data.data;

		// helper แปลง string | object -> { en, th }
		function normalizeLang(val: any) {
			if (!val) return { en: '', th: '' };
			if (typeof val === 'string') return { en: val, th: '' };
			return {
				en: val.en ?? '',
				th: val.th ?? ''
			};
		}

		const article = {
			id: a.id,

			title: normalizeLang(a.title),
			abstract: normalizeLang(a.abstract),

			authors: (a.authors ?? []).map((author: any) => ({
				name: normalizeLang(author.name),
				order: author.order ?? 0
			})),

			keywords: Array.isArray(a.keywords) ? a.keywords : [],

			doi: a.doi ?? null,
			article_url: a.article_url ?? null,
			published_at: a.published_at ?? null,
			paper_url: a.paper_url ?? null
		};

		// ✅ ใช้ journal จาก API
		const journal = {
			id: a.journal?.id ?? null,
			name: normalizeLang(a.journal?.name)
		};

		// ✅ ใช้ issue จาก API
		const issue = {
			id: a.issue?.id ?? null,
			name: normalizeLang(a.issue?.name)
		};

		return {
			article,
			journal,
			issue
		};

	} catch (err) {
		console.error(err);
		throw error(404, 'Article not found');
	}
};