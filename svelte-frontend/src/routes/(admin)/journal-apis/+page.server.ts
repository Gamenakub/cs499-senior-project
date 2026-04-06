import type { PageServerLoad, Actions } from './$types';
import apiClient, { withAuth } from '$lib/server/api-client.server';
import { fail, redirect } from '@sveltejs/kit';

export const load: PageServerLoad = async ({ cookies }) => {
    const token = cookies.get('token');

    if (!token) {
        throw redirect(303, '/login');
    }

    try {
        const res = await apiClient.get('/journal-apis', withAuth(token));

        return {
            apis: res.data.data ?? res.data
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
    sync: async ({ request, cookies }) => {
        const token = cookies.get('token');

        if (!token) {
            throw redirect(303, '/login');
        }

        const formData = await request.formData();
        const id = formData.get('id');

        try {
            const res = await apiClient.post(`/journal-apis/${id}/sync`, {}, withAuth(token));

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
                message: 'Sync failed'
            });
        }
    }
};