import axios from 'axios';

const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL,
  withCredentials: true,
  headers: {
    'Accept': 'application/json',
    'Content-Type': 'application/json',
  },
});

// CSRF cookie for Sanctum
export async function getCsrfCookie() {
  const sanctumUrl = import.meta.env.VITE_API_URL.replace('/api', '/sanctum/csrf-cookie');
  await axios.get(sanctumUrl, { withCredentials: true });
}

api.interceptors.request.use((config) => {
  const token = localStorage.getItem('token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      localStorage.removeItem('token');
      localStorage.removeItem('user');
      // Potential redirect logic if needed
    }
    return Promise.reject(error);
  }
);

export default api;
