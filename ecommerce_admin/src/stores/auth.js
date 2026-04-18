import { defineStore } from 'pinia'
import api from '@/api/axios'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: JSON.parse(localStorage.getItem('admin_user')) || null,
    token: localStorage.getItem('admin_token') || null,
    loading: false,
    error: null,
  }),

  getters: {
    isAuthenticated: (state) => !!state.token,
    isAdmin: (state) => state.user?.role === 'admin' || true, // Assuming admin role for now
  },

  actions: {
    async login(email, password) {
      this.loading = true
      this.error = null
      try {
        // First get CSRF cookie for Sanctum
        await api.get('/sanctum/csrf-cookie', { baseURL: '/' })
        
        const response = await api.post('/login', { email, password })
        const { user, access_token } = response.data
        
        this.user = user
        this.token = access_token
        
        localStorage.setItem('admin_user', JSON.stringify(user))
        localStorage.setItem('admin_token', access_token)
        
        return true
      } catch (err) {
        this.error = err.response?.data?.message || 'Login failed'
        return false
      } finally {
        this.loading = false
      }
    },

    async logout() {
      try {
        await api.post('/logout')
      } catch (err) {
        console.error('Logout failed', err)
      } finally {
        this.user = null
        this.token = null
        localStorage.removeItem('admin_user')
        localStorage.removeItem('admin_token')
        window.location.href = '/login'
      }
    },
  },
})
