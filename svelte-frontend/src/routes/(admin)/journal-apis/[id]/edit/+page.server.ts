import type { Actions, PageServerLoad } from './$types';
import apiClient, {withAuth} from '$lib/server/api-client.server';
import { fail, redirect } from '@sveltejs/kit';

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
    default: async ({ request, params, cookies }) => {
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
            await apiClient.put(`/journal-apis/${params.id}`, data, withAuth(token));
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

            return fail(500, {
                message: 'Server error',
                values: data
            });
        }

        throw redirect(302, `/journal-apis/${params.id}`);
    }
};