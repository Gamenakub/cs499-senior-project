import type { PageServerLoad } from './$types';
import apiClient from '$lib/server/api-client.server';

export const load: PageServerLoad = async ({ params }) => {

    try {
        const response = await apiClient.get(`/journals/${params.journalId}`); 
    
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
        return {
		            name: { en: '', th: '' },
		            issues: []
		        };
    }
}
