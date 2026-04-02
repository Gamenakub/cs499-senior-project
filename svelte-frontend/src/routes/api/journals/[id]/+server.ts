import { json } from '@sveltejs/kit';
import apiClient from '$lib/server/api-client.server';

export async function GET({ params }) {
	const res = await apiClient.get(`/journals/${params.id}`);

	return json({
		issues: res.data?.issues ?? []
	});
}