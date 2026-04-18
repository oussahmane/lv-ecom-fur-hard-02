import api, { getCsrfCookie } from './api';

export const authService = {
  async login(credentials) {
    // await getCsrfCookie(); // Uncomment if using session-based auth
    const response = await api.post('/login', credentials);
    return response.data;
  },

  async register(userData) {
    const response = await api.post('/register', userData);
    return response.data;
  },

  async logout() {
    await api.post('/logout');
  },

  async getProfile() {
    const response = await api.get('/user');
    return response.data;
  },

  async updateProfile(data) {
    const response = await api.put('/user/profile-information', data);
    return response.data;
  },
};
