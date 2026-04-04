import { json } from '@sveltejs/kit';
import apiClient, { withAuth } from '$lib/server/api-client.server';

export async function GET({ params, cookies }) {
	const token = cookies.get('token');

	if (!token) {
		return json({ message: 'Unauthorized' }, { status: 401 });
	}

	const res = await apiClient.get(`/journals/${params.id}`, withAuth(token));

	return json({
		issues: res.data?.issues ?? []
	});
}