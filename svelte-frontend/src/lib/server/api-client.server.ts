import axios from 'axios';
import { LARAVEL_API_URL } from '$env/static/private';

const apiClient = axios.create({
    baseURL: `${LARAVEL_API_URL}/api`,
    headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
    },
});

export const withAuth = (token: string | undefined) => {
    if (!token) return {};
    return {
        headers: {
            Authorization: `Bearer ${token}`
        }
    };
};

export default apiClient;