<script setup>
import { ref, onMounted } from 'vue';
import { useAuthStore } from './store/auth';
import { useCartStore } from './store/cart';
import Header from './components/Header.vue';
import Footer from './components/Footer.vue';
import CartDrawer from './components/CartDrawer.vue';

const authStore = useAuthStore();
const cartStore = useCartStore();

const isCartOpen = ref(false);

onMounted(async () => {
  if (authStore.isAuthenticated) {
    await authStore.fetchProfile();
    await cartStore.fetchCartSync();
  }
});
</script>

<template>
  <div class="min-h-screen flex flex-col font-sans bg-slate-50">
    <Header @open-cart="isCartOpen = true" />
    <CartDrawer :is-open="isCartOpen" @close="isCartOpen = false" />

    <main class="flex-grow pb-20">
      <router-view v-slot="{ Component }">
        <transition name="page" mode="out-in">
          <component :is="Component" />
        </transition>
      </router-view>
    </main>

    <Footer />
  </div>
</template>

<style scoped>
.page-enter-active,
.page-leave-active {
  transition: opacity 0.3s ease, transform 0.3s ease;
}

.page-enter-from {
  opacity: 0;
  transform: translateY(10px);
}

.page-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}
</style>
