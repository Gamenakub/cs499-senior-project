import { redirect } from '@sveltejs/kit';

export const load = async ({ locals, cookies }) => {
    if (!locals.user) {
        cookies.delete('token', { path: '/' });
        throw redirect(303, '/login');
    }

    if (locals.user.role !== 'user') {
        throw redirect(303, '/journals');
    }

    return {};
};