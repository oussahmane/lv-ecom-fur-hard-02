import { defineStore } from 'pinia'
import api from '@/api/axios'

export const useCategoryStore = defineStore('categories', {
  state: () => ({
    categories: [],
    loading: false,
    error: null,
  }),

  actions: {
    async fetchCategories() {
      this.loading = true
      try {
        const response = await api.get('/categories')
        this.categories = response.data.data || response.data
      } catch (err) {
        this.error = 'Failed to fetch categories'
        console.error(err)
      } finally {
        this.loading = false
      }
    },

    async createCategory(data) {
      this.loading = true
      try {
        const formData = new FormData()
        Object.keys(data).forEach(key => {
          if (data[key] !== null && data[key] !== undefined) {
            formData.append(key, data[key])
          }
        })
        
        const response = await api.post('/categories', formData)
        const newCategory = response.data.data || response.data
        this.categories.push(newCategory)
        return true
      } catch (err) {
        this.error = err.response?.data?.message || 'Failed to create category'
        return false
      } finally {
        this.loading = false
      }
    },

    async updateCategory(id, data) {
      this.loading = true
      try {
        const formData = new FormData()
        Object.keys(data).forEach(key => {
          if (data[key] !== null && data[key] !== undefined) {
            formData.append(key, data[key])
          }
        })
        // Use POST with _method: 'PUT' for multipart form data updates in Laravel
        formData.append('_method', 'PUT')
        
        const response = await api.post(`/categories/${id}`, formData)
        const updatedCategory = response.data.data || response.data
        const index = this.categories.findIndex(c => c.id === id)
        if (index !== -1) this.categories[index] = updatedCategory
        return true
      } catch (err) {
        this.error = err.response?.data?.message || 'Failed to update category'
        return false
      } finally {
        this.loading = false
      }
    },

    async deleteCategory(id) {
      this.loading = true
      try {
        await api.delete(`/categories/${id}`)
        this.categories = this.categories.filter(c => c.id !== id)
        return true
      } catch (err) {
        this.error = 'Failed to delete category'
        return false
      } finally {
        this.loading = false
      }
    }
  }
})
