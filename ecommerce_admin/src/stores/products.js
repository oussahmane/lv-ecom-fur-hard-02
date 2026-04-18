import { defineStore } from 'pinia'
import api from '@/api/axios'

export const useProductStore = defineStore('products', {
  state: () => ({
    products: [],
    pagination: {},
    loading: false,
    error: null,
  }),

  actions: {
    async fetchProducts(params = {}) {
      this.loading = true
      try {
        const response = await api.get('/products', { params })
        this.products = response.data.data || response.data
        this.pagination = response.data.meta || {}
      } catch (err) {
        this.error = 'Failed to fetch products'
        console.error(err)
      } finally {
        this.loading = false
      }
    },

    async createProduct(data) {
      this.loading = true
      try {
        const formData = new FormData()
        Object.keys(data).forEach(key => {
          if (key === 'images' && Array.isArray(data[key])) {
            data[key].forEach((image, index) => {
              formData.append(`images[${index}]`, image)
            })
          } else {
            formData.append(key, data[key])
          }
        })
        
        const response = await api.post('/products', formData)
        const newProduct = response.data.data || response.data
        this.products.unshift(newProduct)
        return true
      } catch (err) {
        this.error = err.response?.data?.message || 'Failed to create product'
        return false
      } finally {
        this.loading = false
      }
    },

    async updateProduct(id, data) {
      this.loading = true
      try {
        // Axios put doesn't handle FormData well in some Laravel setups unless we use POST with _method=PUT
        const formData = new FormData()
        formData.append('_method', 'PUT')
        Object.keys(data).forEach(key => {
          if (key === 'images' && Array.isArray(data[key])) {
             // Handle new images
          } else {
            formData.append(key, data[key])
          }
        })

        const response = await api.post(`/products/${id}`, formData)
        const updatedProduct = response.data.data || response.data
        const index = this.products.findIndex(p => p.id === id)
        if (index !== -1) this.products[index] = updatedProduct
        return true
      } catch (err) {
        this.error = err.response?.data?.message || 'Failed to update product'
        return false
      } finally {
        this.loading = false
      }
    },

    async deleteProduct(id) {
      this.loading = true
      try {
        await api.delete(`/products/${id}`)
        this.products = this.products.filter(p => p.id !== id)
        return true
      } catch (err) {
        this.error = 'Failed to delete product'
        return false
      } finally {
        this.loading = false
      }
    }
  }
})
