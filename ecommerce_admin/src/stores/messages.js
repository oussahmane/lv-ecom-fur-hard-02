import { defineStore } from 'pinia'
import axios from '@/api/axios'

export const useMessageStore = defineStore('messages', {
  state: () => ({
    messages: [],
    loading: false,
    error: null,
  }),

  actions: {
    async fetchMessages() {
      this.loading = true
      this.error = null
      try {
        const response = await axios.get('/admin/messages')
        this.messages = response.data.data
      } catch (err) {
        this.error = err.response?.data?.message || 'Failed to fetch messages'
      } finally {
        this.loading = false
      }
    },

    async updateMessageStatus(id, status) {
      try {
        const response = await axios.patch(`/admin/messages/${id}/status`, { status })
        const index = this.messages.findIndex(m => m.id === id)
        if (index !== -1) {
          this.messages[index] = response.data.data
        }
      } catch (err) {
        throw err.response?.data?.message || 'Failed to update status'
      }
    },

    async deleteMessage(id) {
      try {
        await axios.delete(`/admin/messages/${id}`)
        this.messages = this.messages.filter(m => m.id !== id)
      } catch (err) {
        throw err.response?.data?.message || 'Failed to delete message'
      }
    }
  }
})
