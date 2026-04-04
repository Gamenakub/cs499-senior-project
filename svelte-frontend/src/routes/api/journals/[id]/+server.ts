import { json, redirect } from '@sveltejs/kit';
import apiClient, { withAuth } from '$lib/server/api-client.server';

export async function GET({ params, cookies }) {
	const token = cookies.get('token');

	if (!token) {
		return redirect(303, '/login');
	}

	try {
		const res = await apiClient.get(`/journals/${params.id}`, withAuth(token));

		return json({
			issues: res.data?.issues ?? []
		});
	} catch (err: any) {
		if (err.response?.status === 401 || err.response?.status === 403) {
			cookies.delete('token', { path: '/' });
			throw redirect(303, '/login');
		}
	}
}