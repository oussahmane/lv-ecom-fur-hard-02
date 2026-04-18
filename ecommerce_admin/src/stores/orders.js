import { defineStore } from 'pinia'
import api from '@/api/axios'

export const useOrderStore = defineStore('orders', {
  state: () => ({
    orders: [],
    loading: false,
    error: null,
  }),

  actions: {
    async fetchOrders() {
      this.loading = true
      try {
        const response = await api.get('/admin/orders')
        this.orders = response.data.data || response.data
      } catch (err) {
        this.error = 'Failed to fetch orders'
        console.error(err)
      } finally {
        this.loading = false
      }
    },

    async updateStatus(id, status) {
      this.loading = true
      try {
        const response = await api.patch(`/admin/orders/${id}/status`, { status })
        const index = this.orders.findIndex(o => o.id === id)
        if (index !== -1) this.orders[index].status = status
        return true
      } catch (err) {
        this.error = 'Failed to update order status'
        return false
      } finally {
        this.loading = false
      }
    }
  }
})
