import { json, redirect } from '@sveltejs/kit';
import apiClient, { withAuth } from '$lib/server/api-client.server';

export async function POST({ params, cookies }) {
	const token = cookies.get('token');

	if (!token) {
		return redirect(303, '/login');
	}

	try {
		const res = await apiClient.post(`/favorites/${params.id}`, {}, withAuth(token));

		return json(res.data);
	} catch (err: any) {
		if (err.response?.status === 401 || err.response?.status === 403) {
			cookies.delete('token', { path: '/' });
			throw redirect(303, '/login');
		}
		return json(
			{ message: err?.response?.data?.message || 'Failed to add favorite' },
			{ status: err?.response?.status || 500 }
		);
	}
}

export async function DELETE({ params, cookies }) {
	const token = cookies.get('token');

	if (!token) {
		return redirect(303, '/login');
	}

	try {
		const res = await apiClient.delete(`/favorites/${params.id}`, withAuth(token));

		return json(res.data);
	} catch (err: any) {
		if (err.response?.status === 401 || err.response?.status === 403) {
			cookies.delete('token', { path: '/' });
			throw redirect(303, '/login');
		}

		return json(
			{ message: err?.response?.data?.message || 'Failed to remove favorite' },
			{ status: err?.response?.status || 500 }
		);
	}
}

export async function GET({ params, cookies }) {
	const token = cookies.get('token');

	if (!token) {
		return redirect(303, '/login');
	}

	try {
		const res = await apiClient.get(
			`/articles/${params.id}/is-favorite`,
			withAuth(token)
		);

		return json(res.data);

	} catch (err: any) {
		if (err.response?.status === 401 || err.response?.status === 403) {
			cookies.delete('token', { path: '/' });
			throw redirect(303, '/login');
		}

		return json(
			{ is_favorite: false },
			{ status: err?.response?.status || 500 }
		);
	}
}