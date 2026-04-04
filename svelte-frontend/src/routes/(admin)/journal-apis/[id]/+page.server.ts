import type { PageServerLoad, Actions } from './$types';
import apiClient, { withAuth } from '$lib/server/api-client.server';
import { redirect } from '@sveltejs/kit';

export const load: PageServerLoad = async ({ params, cookies }) => {
    const token = cookies.get('token');

    if (!token) {
        throw redirect(303, '/login');
    }

    try {
        const res = await apiClient.get(`/journal-apis/${params.id}`, withAuth(token));

        return {
            journalApi: res.data.data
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
    delete: async ({ params, cookies }) => {
        const token = cookies.get('token');

        if (!token) {
            throw redirect(303, '/login');
        }

        try {
            await apiClient.delete(`/journal-apis/${params.id}`, withAuth(token));
        } catch (err: any) {
            if (err.response?.status === 401 || err.response?.status === 403) {
                cookies.delete('token', { path: '/' });
                throw redirect(303, '/login');
            }

            throw err; 
        }

        throw redirect(302, '/journal-apis');
    }
};