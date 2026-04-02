import type { Actions, PageServerLoad } from './$types';
import apiClient from '$lib/server/api-client.server';
import { fail, redirect } from '@sveltejs/kit';

export const load: PageServerLoad = async () => {
    return {};
};

export const actions: Actions = {
    default: async ({ request }) => {
        const formData = await request.formData();

        const data = {
            name: formData.get('name'),
            endpoint: formData.get('endpoint'),
            query_parameter: formData.get('query_parameter'),
            description: formData.get('description')
        };

        try {
            await apiClient.post('/journal-apis', data);
        } catch (err: any) {
            if (err?.response?.status === 422) {
                return fail(422, {
                    errors: err.response.data.errors,
                    values: data
                });
            }

            return fail(500, {
                message: 'Server error',
                values: data
            });
        }

        throw redirect(302, '/journal-apis');
    }
};