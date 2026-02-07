import axios from 'axios';

// Define axios instance
const axiosInstance = axios.create({
    baseURL: '/',
    headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    },
    withCredentials: true,
    withXSRFToken: true,
});

// Request interceptor
axiosInstance.interceptors.request.use(
    (config) => {
        // Get CSRF token from meta tag or cookie to prevent CSRF attacks
        const token = document.head.querySelector<HTMLMetaElement>(
            'meta[name="csrf-token"]',
        )?.content;

        if (token) {
            config.headers['X-CSRF-TOKEN'] = token;
        }

        return config;
    },
    (error) => {
        return Promise.reject(error);
    },
);

// Response interceptor
axiosInstance.interceptors.response.use(
    (response) => {
        return response;
    },
    (error) => {
        // Handle common errors
        if (error.response) {
            switch (error.response.status) {
                case 401:
                    // Unauthorized - redirect to login
                    window.location.href = '/login';
                    break;
                case 403:
                    // Forbidden
                    console.error('Access forbidden');
                    break;
                case 419:
                    // CSRF token mismatch - reload page
                    window.location.reload();
                    break;
                case 422:
                    // Validation error - pass through to caller
                    break;
                case 500:
                    console.error('Server error');
                    break;
            }
        }

        return Promise.reject(error);
    },
);

export default axiosInstance;
