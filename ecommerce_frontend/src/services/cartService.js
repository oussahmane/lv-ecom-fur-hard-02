import api from './api';

export const cartService = {
  async getCart() {
    const response = await api.get('/cart');
    return response.data;
  },

  async addToCart(product_id, quantity = 1) {
    const response = await api.post('/cart', { product_id, quantity });
    return response.data;
  },

  async updateQuantity(item_id, quantity) {
    const response = await api.put(`/cart/${item_id}`, { quantity });
    return response.data;
  },

  async removeFromCart(item_id) {
    const response = await api.delete(`/cart/${item_id}`);
    return response.data;
  },

  async clearCart() {
    const response = await api.delete('/cart');
    return response.data;
  },
};
