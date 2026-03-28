import axios from 'axios';
import { LARAVEL_API_URL } from '$env/static/private';

const apiClient = axios.create({
    baseURL: `${LARAVEL_API_URL}/api`,
    headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'Authorization': 'Bearer 2|sBJibPo14HiR8tNCoNai6rKUd6lY6LMc45wEu9iEb4d9c644'
    },
});

export default apiClient;