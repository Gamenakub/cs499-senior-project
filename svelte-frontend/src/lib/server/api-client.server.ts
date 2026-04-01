import axios from 'axios';
import { LARAVEL_API_URL } from '$env/static/private';

const apiClient = axios.create({
    baseURL: `${LARAVEL_API_URL}/api`,
    headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'Authorization': 'Bearer 1|YN9PZUVRCBKRwkfQa7GWFFQUO7JwJoEzOH09qb346b1da9a1'
    },
});

export default apiClient;