import { fail, redirect } from '@sveltejs/kit';
import apiClient from '$lib/server/api-client.server';
import type { Actions, PageServerLoad } from './$types';

export const load: PageServerLoad = async () => {
    throw redirect(303, '/login');
};