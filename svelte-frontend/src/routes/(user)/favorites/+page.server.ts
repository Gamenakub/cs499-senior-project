import type { PageServerLoad } from './$types';
import apiClient, { withAuth } from '$lib/server/api-client.server';
import { redirect } from '@sveltejs/kit';

export const load: PageServerLoad = async ({ cookies }) => {
  const token = cookies.get('token');

  if (!token) {
    throw redirect(303, '/login');
  }

  try {
    const response = await apiClient.get('/my-favorites', withAuth(token));

    if (response.status === 200) {
      return {
        articles: response.data.data ?? []
      };
    }

    return {
      articles: []
    };
  } catch (err: any) {
    if (err.response?.status === 401 || err.response?.status === 403) {
        cookies.delete('token', { path: '/' });
        throw redirect(303, '/login');
    }
    return {
      articles: []
    };
  }
};