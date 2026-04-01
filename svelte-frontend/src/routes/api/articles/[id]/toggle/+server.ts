import { json } from '@sveltejs/kit';
import apiClient from '$lib/server/api-client.server';

export async function PATCH({ params }) {
	const res = await apiClient.patch(`/articles/${params.id}/toggle`);

	// ✅ ส่งทั้งก้อนกลับไป
	return json(res.data);
}