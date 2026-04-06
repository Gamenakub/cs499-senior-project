import { redirect, fail } from '@sveltejs/kit';
import type { PageServerLoad, Actions } from './$types';
import apiClient, { withAuth } from '$lib/server/api-client.server';

export const load: PageServerLoad = async ({ cookies, params }) => {
    const token = cookies.get('token');

    if (!token) {
        throw redirect(303, '/login');
    }

    try {
        const res = await apiClient.get(`/users/${params.id}`, withAuth(token));

        return {
            user: res.data.data
        };
    } catch (err: any) {
        if (err.response?.status === 401 || err.response?.status === 403) {
            cookies.delete('token', { path: '/' });
            throw redirect(303, '/login');
        }

        if (err.response?.status === 404) {
            throw redirect(303, '/users');
        }

        throw err;
    }
};

export const actions: Actions = {
    toggleBan: async ({ cookies, params }) => {
        const token = cookies.get('token');

        if (!token) {
            throw redirect(303, '/login');
        }

        try {
            await apiClient.patch(
                `/users/${params.id}/toggle-ban`,
                {},
                withAuth(token)
            );

            return { success: true };
        } catch (err: any) {
            return fail(err.response?.status || 500, {
                error: err.response?.data?.message || 'Something went wrong'
            });
        }
    }
};