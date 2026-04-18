import api from './api';

export const orderService = {
  async getOrders() {
    const response = await api.get('/orders');
    return response.data;
  },

  async getOrder(id) {
    const response = await api.get(`/orders/${id}`);
    return response.data;
  },

  async placeOrder(orderData) {
    const response = await api.post('/orders/checkout', orderData);
    return response.data;
  },

  async getAddresses() {
    const response = await api.get('/addresses');
    return response.data;
  },

  async createAddress(addressData) {
    const response = await api.post('/addresses', addressData);
    return response.data;
  },

  async updateAddress(id, addressData) {
    const response = await api.put(`/addresses/${id}`, addressData);
    return response.data;
  },

  async deleteAddress(id) {
    await api.delete(`/addresses/${id}`);
  },
};
