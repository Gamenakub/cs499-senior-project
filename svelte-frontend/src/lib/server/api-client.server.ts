import axios from 'axios';
import { LARAVEL_API_URL } from '$env/static/private';

const apiClient = axios.create({
    baseURL: `${LARAVEL_API_URL}/api`,
    headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'Authorization': 'Bearer 1|GOzD7zBOmx3BaPCruHoAJTopq6NVpBvkQktxHy5o0fc50f51'
    },
});

export default apiClient;