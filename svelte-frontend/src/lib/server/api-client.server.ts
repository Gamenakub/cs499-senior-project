import axios from 'axios';
import { LARAVEL_API_URL } from '$env/static/private';

const apiClient = axios.create({
    baseURL: `${LARAVEL_API_URL}/api`,
    headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'Authorization': 'Bearer 1|eWcl91zE2o67GpS5cO8kg7UAVfR6i3lFYnrybuoa61748dd9'
    },
});

export default apiClient;