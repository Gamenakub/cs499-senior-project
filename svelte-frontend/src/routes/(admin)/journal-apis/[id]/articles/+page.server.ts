import type { Actions, PageServerLoad } from './$types';
import apiClient from '$lib/server/api-client.server';
import { fail } from '@sveltejs/kit';

export const load: PageServerLoad = async ({ params }) => {
    const res = await apiClient.get(`/journal-apis/${params.id}/articles`);

    return {
        journalApi: res.data.journal_api,
        articles: res.data.articles ?? []
    };
};

export const actions: Actions = {
    save: async ({ params }) => {
        try {
            const res = await apiClient.post(
                `/journal-apis/${params.id}/articles/save`
            );

            return {
                success: true,
                message: res.data.message
            };
        } catch (err: any) {
            return fail(500, {
                message: err?.response?.data?.message || 'Error saving'
            });
        }
    }
};