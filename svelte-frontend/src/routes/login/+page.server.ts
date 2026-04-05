import { fail, redirect } from '@sveltejs/kit';
import apiClient from '$lib/server/api-client.server';
import type { Actions } from './$types';

export const actions: Actions = {
    default: async ({ request, cookies }) => {
        const formData = await request.formData();
        const email = formData.get('email');
        const password = formData.get('password');

        try {
            const response = await apiClient.post('/login', { email, password });
            
            const token = response.data.token;
            const user = response.data.user;

            cookies.set('token', token, {
                path: '/',
                httpOnly: true,
                sameSite: 'lax',
                secure: process.env.NODE_ENV === 'production', 
                maxAge: 60 * 60 * 24 * 7
            });
            
            const userBase64 = Buffer.from(JSON.stringify(user)).toString('base64');
            cookies.set('user_info', userBase64, { 
                path: '/', 
                maxAge: 60 * 60 * 24 * 7 
            });

            if (user.is_verified === false) {
                cookies.delete('token', { path: '/' });
                cookies.delete('user_info', { path: '/' });

                return fail(403, {
                    message: 'Please verify your email before logging in.',
                });
            }

        } catch (err: any) {
            if (err.response?.status === 401 && err.response?.data?.message === 'You are banned') {
                return fail(403, { message: 'Your account has been banned. Please contact support for more information.'});
            }
            return fail(401, { message: 'The email or password is incorrect.'});
        }
        
        throw redirect(303, '/journals');
    }
};