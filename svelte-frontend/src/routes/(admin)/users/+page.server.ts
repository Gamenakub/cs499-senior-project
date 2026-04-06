import { redirect } from '@sveltejs/kit';
import type { PageServerLoad } from './$types';
import apiClient, { withAuth } from '$lib/server/api-client.server';

export const load: PageServerLoad = async ({ cookies }) => {
    const token = cookies.get('token');

    if (!token) {
        throw redirect(303, '/login');
    }

    try {
        const res = await apiClient.get('/users', withAuth(token));

        return {
            users: res.data.data ?? []
        };
    } catch (err: any) {
        if (err.response?.status === 401 || err.response?.status === 403) {
            cookies.delete('token', { path: '/' });
            throw redirect(303, '/login');
        }

        throw err;
    }
};