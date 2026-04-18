import { defineStore } from 'pinia';
import { authService } from '../services/authService';

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: JSON.parse(localStorage.getItem('user')) || null,
    token: localStorage.getItem('token') || null,
    loading: false,
    error: null,
  }),

  getters: {
    isAuthenticated: (state) => !!state.token,
    userRole: (state) => state.user?.role || 'customer',
  },

  actions: {
    async login(credentials) {
      this.loading = true;
      this.error = null;
      try {
        const { user, token } = await authService.login(credentials);
        this.setUser(user, token);
        return user;
      } catch (error) {
        this.error = error.response?.data?.message || 'Identifiants incorrects';
        throw error;
      } finally {
        this.loading = false;
      }
    },

    async register(userData) {
      this.loading = true;
      this.error = null;
      try {
        const { user, token } = await authService.register(userData);
        this.setUser(user, token);
        return user;
      } catch (error) {
        this.error = error.response?.data?.message || 'Erreur lors de l’inscription';
        throw error;
      } finally {
        this.loading = false;
      }
    },

    setUser(user, token) {
      this.user = user;
      this.token = token;
      localStorage.setItem('user', JSON.stringify(user));
      localStorage.setItem('token', token);
    },

    async logout() {
      try {
        await authService.logout();
      } catch (error) {
        console.error('Logout failed:', error);
      } finally {
        this.user = null;
        this.token = null;
        localStorage.removeItem('user');
        localStorage.removeItem('token');
      }
    },

    async fetchProfile() {
      try {
        const user = await authService.getProfile();
        this.user = user;
        localStorage.setItem('user', JSON.stringify(user));
      } catch (error) {
        if (error.response?.status === 401) {
          this.logout();
        }
      }
    },
  },
});
