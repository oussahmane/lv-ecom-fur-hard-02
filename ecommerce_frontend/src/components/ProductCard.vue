<script setup>
import { computed } from 'vue';
import { ShoppingCart, Eye, Star, Zap, Heart } from 'lucide-vue-next';
import { useCartStore } from '../store/cart';
import { useToast } from 'vue-toastification';

const props = defineProps({
  product: {
    type: Object,
    required: true
  }
});

const cartStore = useCartStore();
const toast = useToast();

const primaryImage = computed(() => {
  let path = null;
  if (props.product.image_url) {
    path = props.product.image_url;
  } else if (props.product.images?.length > 0) {
    const img = props.product.images[0];
    path = typeof img === 'string' ? img : (img.url || img.image_path);
  }
  
  if (path) {
    if (path.startsWith('http')) return path;
    
    // Minimal fallback for local storage paths if they are still relative
    const baseUrl = import.meta.env.VITE_API_URL.replace(/\/api\/?$/, '');
    return `${baseUrl}/storage/${path.replace(/^(\/)?(storage\/|public\/)?/, '')}`;
  }

  // High-end hardware texture fallback
  return 'https://images.unsplash.com/photo-1558611848-73f7eb4001a1?auto=format&fit=crop&w=800&q=80';
});

const addToCart = async () => {
  await cartStore.addItem(props.product, 1);
  toast.success(`${props.product.name} ajouté au panier !`);
};
</script>

<template>
  <div class="group relative flex flex-col bg-white border border-brand-border rounded-md hover:shadow-md transition-shadow duration-200 overflow-hidden font-sans">
    
    <!-- Image Display -->
    <div class="relative w-full aspect-square bg-white border-b border-brand-border overflow-hidden">
      <img 
        :src="primaryImage" 
        :alt="product.name"
        class="w-full h-full object-cover"
      />
      
      <!-- Quick Action Overlay -->
      <div class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity">
        <button 
          @click.stop="addToCart"
          class="bg-white hover:bg-slate-100 text-brand-primary p-2 rounded-full shadow-sm border border-brand-border transition-colors"
          title="Ajouter au panier"
        >
          <ShoppingCart :size="18" />
        </button>
      </div>
      
      <!-- Watchlist Heart -->
      <div class="absolute top-3 left-3 bg-white/80 p-1.5 rounded-full border border-brand-border shadow-sm flex items-center gap-1 cursor-pointer hover:bg-white text-brand-secondary hover:text-red-500 transition-colors">
         <Heart :size="16" />
      </div>
    </div>

    <!-- Product Info -->
    <div class="p-4 flex flex-col flex-grow">
      <!-- Title -->
      <router-link :to="{ name: 'ProductDetail', params: { id: product.id } }" class="mb-1">
        <h3 class="text-[15px] font-bold text-[#191919] leading-snug group-hover:underline line-clamp-2 min-h-[2.75rem]">
          {{ product.name }}
        </h3>
      </router-link>

      <!-- Price Area -->
      <div class="mt-auto pt-2">
        <p class="text-[20px] font-bold text-[#191919] tracking-tight">
          {{ product.price }} DA
        </p>
        
        <!-- Stock Status -->
        <div class="mt-2 text-[12px] flex flex-wrap gap-x-3 gap-y-1">
          <span v-if="product.stock > 0" class="text-green-700 font-bold">En stock ({{ product.stock }})</span>
          <span v-else class="text-red-600 font-bold">Rupture de stock</span>
        </div>
      </div>
    </div>
  </div>
</template>
