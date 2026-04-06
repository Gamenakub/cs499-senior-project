import { json, redirect } from '@sveltejs/kit';
import apiClient, { withAuth } from '$lib/server/api-client.server';

export async function GET({ params, cookies }) {
    const token = cookies.get('token');

    if (!token) {
        throw redirect(303, '/login');
    }

    try {
        const res = await apiClient.get(
            `/search/${params.id}/progress`,
            withAuth(token)
        );

        return json(res.data);
    } catch (err: any) {
        if (err.response?.status === 401 || err.response?.status === 403) {
            cookies.delete('token', { path: '/' });
            throw redirect(303, '/login');
        }

        return json({ stage: null, progress: 0, message: 'error' });
    }
}