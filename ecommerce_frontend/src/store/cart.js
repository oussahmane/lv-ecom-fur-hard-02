import { defineStore } from 'pinia';
import { cartService } from '../services/cartService';
import { useAuthStore } from './auth';

export const useCartStore = defineStore('cart', {
  state: () => ({
    items: JSON.parse(localStorage.getItem('cart_items')) || [],
    loading: false,
    error: null,
  }),

  getters: {
    totalItems: (state) => state.items.reduce((sum, item) => sum + item.quantity, 0),
    totalPrice: (state) => state.items.reduce((sum, item) => sum + (parseFloat(item.product?.price || 0) * item.quantity), 0),
    cartItems: (state) => state.items,
  },

  actions: {
    async fetchCartSync() {
      const authStore = useAuthStore();
      if (!authStore.isAuthenticated) return;

      this.loading = true;
      try {
        const cart = await cartService.getCart();
        this.items = cart.items || [];
        this.saveLocally();
      } catch (error) {
        console.error('Failed to sync cart:', error);
      } finally {
        this.loading = false;
      }
    },

    async addItem(product, quantity = 1) {
      const authStore = useAuthStore();
      
      if (authStore.isAuthenticated) {
        this.loading = true;
        try {
          await cartService.addToCart(product.id, quantity);
          await this.fetchCartSync();
        } catch (error) {
          console.error('Failed to add to cart:', error);
        } finally {
          this.loading = false;
        }
      } else {
        const existingItem = this.items.find(i => i.product.id === product.id);
        if (existingItem) {
          existingItem.quantity += quantity;
        } else {
          this.items.push({ product, quantity });
        }
        this.saveLocally();
      }
    },

    async updateQuantity(productId, quantity) {
      const authStore = useAuthStore();
      const item = this.items.find(i => (i.product?.id || i.product_id) === productId);
      if (!item) return;

      if (authStore.isAuthenticated) {
        this.loading = true;
        try {
          // item.id is the pivot table ID from the API
          await cartService.updateQuantity(item.id, quantity);
          await this.fetchCartSync();
        } catch (error) {
          console.error('Failed to update quantity:', error);
        } finally {
          this.loading = false;
        }
      } else {
        if (quantity <= 0) {
          this.removeItem(productId);
        } else {
          item.quantity = quantity;
          this.saveLocally();
        }
      }
    },

    async removeItem(productId) {
      const authStore = useAuthStore();
      const item = this.items.find(i => (i.product?.id || i.product_id) === productId);
      if (!item) return;

      if (authStore.isAuthenticated) {
        this.loading = true;
        try {
          await cartService.removeFromCart(item.id);
          await this.fetchCartSync();
        } catch (error) {
          console.error('Failed to remove item:', error);
        } finally {
          this.loading = false;
        }
      } else {
        this.items = this.items.filter(i => i.product.id !== productId);
        this.saveLocally();
      }
    },

    async clearCart() {
      const authStore = useAuthStore();
      if (authStore.isAuthenticated) {
        try {
          await cartService.clearCart();
        } catch (error) {
          console.error('Failed to clear cart:', error);
        }
      }
      this.items = [];
      this.saveLocally();
    },

    saveLocally() {
      localStorage.setItem('cart_items', JSON.stringify(this.items));
    },
  },
});
