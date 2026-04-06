import { redirect } from '@sveltejs/kit';
import type { PageServerLoad } from './$types';
import apiClient, { withAuth } from '$lib/server/api-client.server'

export const load: PageServerLoad = async ({ params, cookies }) => {
  const token = cookies.get('token');

  if (!token) {
    throw redirect(303, '/login');
  }
  
  const journalId = params.journalId;
  const issueId = params.issueId;

  try {
        const response = await apiClient.get(`/journals/${journalId}/issues/${issueId}/articles`, withAuth(token));

        if (response.status === 200) {
            return {
              journal: response.data.journal,
              name: response.data.name,
              id: response.data.id,
              articles: response.data.articles,
            };
        }

        return {
		            journal: [],
                name: { en: '', th: '' },
                id: '',
                articles: []
		        };
            
    } catch (err: any) {
        if (err.response?.status === 401 || err.response?.status === 403) {
            cookies.delete('token', { path: '/' });
            throw redirect(303, '/login');
        }
        
        throw err;
    }
};