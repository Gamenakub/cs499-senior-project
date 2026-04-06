import { redirect } from '@sveltejs/kit';
import type { PageServerLoad } from './$types';
import apiClient, { withAuth } from '$lib/server/api-client.server'

export const load: PageServerLoad = async ({ params, cookies }) => {
    
    const token = cookies.get('token');
    
    if (!token) {
        throw redirect(303, '/login');
    }

    try {
        const response = await apiClient.get(`/journals/${params.journalId}`, withAuth(token)); 
    
        if (response.status === 200) {
            return {
		            name: response.data.name,
                    id: response.data.id,
		            issues: response.data.issues
		        };
        }

        return {
		            name: { en: '', th: '' },
		            issues: []
		        };
    } catch (err: any) {
        if (err.response?.status === 401 || err.response?.status === 403) {
            cookies.delete('token', { path: '/' });
            throw redirect(303, '/login');
        }
        
        throw err;
    }
}
