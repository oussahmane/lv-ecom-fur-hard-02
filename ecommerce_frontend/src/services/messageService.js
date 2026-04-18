import api from './api';

const messageService = {
  /**
   * Send a contact message.
   * @param {Object} data - { name, email, subject, message }
   */
  async sendMessage(data) {
    try {
      const response = await api.post('/messages', data);
      return response.data;
    } catch (error) {
      throw error.response?.data || error.message;
    }
  },

  /**
   * Fetch messages (Admin).
   */
  async getMessages() {
    try {
      const response = await api.get('/admin/messages');
      return response.data.data;
    } catch (error) {
      throw error.response?.data || error.message;
    }
  },

  /**
   * Delete a message (Admin).
   */
  async deleteMessage(id) {
    try {
      const response = await api.delete(`/admin/messages/${id}`);
      return response.data;
    } catch (error) {
      throw error.response?.data || error.message;
    }
  },

  /**
   * Update message status (Admin).
   */
  async updateStatus(id, status) {
    try {
      const response = await api.patch(`/admin/messages/${id}/status`, { status });
      return response.data;
    } catch (error) {
      throw error.response?.data || error.message;
    }
  }
};

export default messageService;
