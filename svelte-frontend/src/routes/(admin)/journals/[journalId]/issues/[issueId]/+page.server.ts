import type { PageServerLoad } from './$types';
import apiClient from '$lib/server/api-client.server';

export const load: PageServerLoad = async ({ params }) => {
  const journalId = params.journalId;
  const issueId = params.issueId;

  try {
        const response = await apiClient.get(`/journals/${journalId}/issues/${issueId}/articles`);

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
        return {
		            journal: [],
                name: { en: '', th: '' },
                id: '',
                articles: []
		        };
    }
};