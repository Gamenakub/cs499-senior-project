import { json } from '@sveltejs/kit';
import apiClient, { withAuth } from '$lib/server/api-client.server';

export async function POST({ params, cookies }) {
	const token = cookies.get('token');

	if (!token) {
		return json({ message: 'Unauthorized' }, { status: 401 });
	}	

	try {
		const res = await apiClient.post(`/favorites/${params.id}`, {}, withAuth(token));

		return json(res.data);
	} catch (err: any) {
		return json(
			{ message: err?.response?.data?.message || 'Failed to add favorite' },
			{ status: err?.response?.status || 500 }
		);
	}
}

export async function DELETE({ params }) {
	try {
		const res = await apiClient.delete(`/favorites/${params.id}`);

		return json(res.data);
	} catch (err: any) {
		return json(
			{ message: err?.response?.data?.message || 'Failed to remove favorite' },
			{ status: err?.response?.status || 500 }
		);
	}
}

export async function GET({ params }) {
	try {
		const res = await apiClient.get(
			`/articles/${params.id}/is-favorite`
		);

		return json(res.data);

	} catch (err: any) {
		return json(
			{ is_favorite: false },
			{ status: err?.response?.status || 500 }
		);
	}
}