import type { Actions, PageServerLoad } from './$types';
import apiClient, {withAuth} from '$lib/server/api-client.server';
import { fail, redirect } from '@sveltejs/kit';

export const load: PageServerLoad = async ({ params, cookies }) => {
    const token = cookies.get('token');

    if (!token) {
        throw redirect(303, '/login');
    }

    try {
        const res = await apiClient.get(`/journal-apis/${params.id}/articles`, withAuth(token));
        
        return {
            journalApi: res.data.journal_api,
            articles: res.data.articles ?? []
        };
    } catch (err: any) {
        if (err.response?.status === 401 || err.response?.status === 403) {
            cookies.delete('token', { path: '/' });
            throw redirect(303, '/login');
        }       

        throw err;
    }
};

export const actions: Actions = {
    save: async ({ params, cookies }) => {
        const token = cookies.get('token');

        if (!token) {
            throw redirect(303, '/login');
        }

        try {
            const res = await apiClient.post(
                `/journal-apis/${params.id}/articles/save`,
                {},
                withAuth(token)
            );

            return {
                success: true,
                message: res.data.message
            };
        } catch (err: any) {
            if (err.response?.status === 401 || err.response?.status === 403) {
                cookies.delete('token', { path: '/' });
                throw redirect(303, '/login');
            }

            return fail(500, {
                message: err?.response?.data?.message || 'Error saving'
            });
        }
    }
};