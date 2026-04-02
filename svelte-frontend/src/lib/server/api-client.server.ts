import axios from 'axios';
import { LARAVEL_API_URL } from '$env/static/private';

const apiClient = axios.create({
    baseURL: `${LARAVEL_API_URL}/api`,
    headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'Authorization': 'Bearer 7|4kL3p7SyGWWR7LxwGtEOd0p01SdcsXzFCejJNGEHacf26a0d'
    },
});

export default apiClient;