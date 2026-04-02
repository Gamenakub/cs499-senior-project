import type { PageServerLoad, Actions } from './$types';
import apiClient from '$lib/server/api-client.server';
import { redirect } from '@sveltejs/kit';

export const load: PageServerLoad = async ({ params }) => {
    const res = await apiClient.get(`/journal-apis/${params.id}`);

    return {
        journalApi: res.data.data
    };
};

export const actions: Actions = {
    delete: async ({ params }) => {
        await apiClient.delete(`/journal-apis/${params.id}`);
        throw redirect(302, '/journal-apis');
    }
};