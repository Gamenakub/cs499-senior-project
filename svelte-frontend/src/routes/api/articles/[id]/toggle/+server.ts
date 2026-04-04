import { json } from '@sveltejs/kit';
import apiClient,{ withAuth }  from '$lib/server/api-client.server';

export async function PATCH({ params, cookies }) {
	const token = cookies.get('token');

	if (!token) {
		return json({ message: 'Unauthorized' }, { status: 401 });
	}
	
	const res = await apiClient.patch(`/articles/${params.id}/toggle`, {}, withAuth(token));

	return json(res.data);
}