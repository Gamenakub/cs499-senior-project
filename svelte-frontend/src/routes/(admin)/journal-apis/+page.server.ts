import type { PageServerLoad, Actions } from './$types';
import apiClient from '$lib/server/api-client.server';
import { fail } from '@sveltejs/kit';

export const load: PageServerLoad = async () => {
    try {
        const res = await apiClient.get('/journal-apis');

        return {
            apis: res.data.data ?? res.data
        };
    } catch (e) {
        return {
            apis: []
        };
    }
};

export const actions: Actions = {
    sync: async ({ request }) => {
        const formData = await request.formData();
        const id = formData.get('id');

        try {
            await apiClient.post(`/journal-apis/${id}/sync`);
        } catch (err: any) {
            return fail(500, {
                message: 'Sync failed'
            });
        }

        return { success: true };
    }
};