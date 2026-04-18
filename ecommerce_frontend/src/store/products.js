import { defineStore } from 'pinia';
import { productService, categoryService } from '../services/productService';

export const useProductStore = defineStore('products', {
  state: () => ({
    products: [],
    categories: [],
    loading: false,
    error: null,
  }),

  actions: {
    async fetchCategories() {
      try {
        const res = await categoryService.getCategories();
        this.categories = res.data || res;
      } catch (error) {
        console.error('Error fetching categories:', error);
      }
    },

    async fetchFeaturedProducts() {
      this.loading = true;
      try {
        const res = await productService.getProducts({ featured: 1, limit: 8 });
        this.products = res.data || res;
      } finally {
        this.loading = false;
      }
    },

    async fetchCategoryProducts(categoryId, limit = 10) {
      try {
        const res = await productService.getProducts({ category: categoryId, limit });
        return res.data || res;
      } catch (error) {
        console.error(`Error fetching products for category ${categoryId}:`, error);
        return [];
      }
    },
  },
});
