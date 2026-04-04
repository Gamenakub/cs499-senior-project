import axios from 'axios';
import { LARAVEL_API_URL } from '$env/static/private';

const apiClient = axios.create({
    baseURL: `${LARAVEL_API_URL}/api`,
    headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'Authorization': 'Bearer 1|N2eEMbhHya2PYLV8HTE80tJFyj5qSoHrLrHfG0ot97240275'
    },
});

export default apiClient;