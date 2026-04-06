import type { Actions } from './$types';
import apiClient, {withAuth} from '$lib/server/api-client.server';
import { fail, redirect } from '@sveltejs/kit';

export const actions: Actions = {
    default: async ({ request, cookies }) => {
        const token = cookies.get('token');

        if (!token) {
            throw redirect(303, '/login');
        }

        const formData = await request.formData();

        const data = {
            name: formData.get('name'),
            endpoint: formData.get('endpoint'),
            query_parameter: formData.get('query_parameter'),
            description: formData.get('description')
        };

        try {
            await apiClient.post('/journal-apis', data, withAuth(token));
        } catch (err: any) {
            if (err.response?.status === 401 || err.response?.status === 403) {
                cookies.delete('token', { path: '/' });
                throw redirect(303, '/login');
            }

            else if (err?.response?.status === 422) {
                return fail(422, {
                    errors: err.response.data.errors,
                    values: data
                });
            }

            throw err;
        }

        throw redirect(302, '/journal-apis');
    }
};