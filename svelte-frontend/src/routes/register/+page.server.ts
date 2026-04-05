import { fail, redirect } from '@sveltejs/kit';
import apiClient from '$lib/server/api-client.server';
import type { Actions } from './$types';

export const actions: Actions = {
    default: async ({ request }) => {
        const formData = await request.formData();

        const name = formData.get('name');
        const email = formData.get('email');
        const password = formData.get('password');
        const confirmPassword = formData.get('confirmPassword');

        // ✅ check confirm password ก่อนยิง API
        if (password !== confirmPassword) {
            return fail(400, {
                message: 'Passwords do not match.',
                name,
                email
            });
        }

        try {
            await apiClient.post('/register', {
                name,
                email,
                password,
                password_confirmation: confirmPassword
            });
        } catch (err: any) {
            return fail(400, {
                message: err?.response?.data?.message ?? 'Registration failed.',
                name,
                email
            });
        }

        throw redirect(303, '/email-verified?already=0');
    }
};