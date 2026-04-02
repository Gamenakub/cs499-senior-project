import axios from 'axios';
import { LARAVEL_API_URL } from '$env/static/private';

const apiClient = axios.create({
    baseURL: `${LARAVEL_API_URL}/api`,
    headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'Authorization': 'Bearer 2|z30bPVEOzH55G8e4mJHRE08gKKsKNxbgHnmNlNiz5887f3e5'
    },
});

export default apiClient;