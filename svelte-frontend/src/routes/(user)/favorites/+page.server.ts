import type { PageServerLoad } from './$types';
import apiClient from '$lib/server/api-client.server';

export const load: PageServerLoad = async () => {
  try {
    const response = await apiClient.get('/my-favorites');

    if (response.status === 200) {
      return {
        articles: response.data.data ?? []
      };
    }

    return {
      articles: []
    };
  } catch (err) {
    return {
      articles: []
    };
  }
};