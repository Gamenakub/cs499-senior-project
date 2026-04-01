import type { PageServerLoad } from './$types';
import apiClient from '$lib/server/api-client.server';

export const load: PageServerLoad = async () => {

    try {
        const response = await apiClient.get('/journals');
    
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
        return {
		            journals: [],
                    stats: []
		        };
    }
}
