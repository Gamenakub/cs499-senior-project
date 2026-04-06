import { redirect } from '@sveltejs/kit';
import type { PageServerLoad } from './$types';
import apiClient, { withAuth } from '$lib/server/api-client.server'

export const load: PageServerLoad = async ({ cookies }) => {

    const token = cookies.get('token');
    
    if (!token) {
        throw redirect(303, '/login');
    }

    try {
        const response = await apiClient.get('/journals', withAuth(token));
    
        if (response.status === 200) {
            return {
		            journals: response.data.journals,
                    stats: response.data.stats
		        };
        }

        return {
		            journals: [],
                    stats: []
		        };

    } catch (err: any) {
        if (err.response?.status === 401 || err.response?.status === 403) {
            cookies.delete('token', { path: '/' });
            throw redirect(303, '/login');
        }
        
        throw err;
    }
}
