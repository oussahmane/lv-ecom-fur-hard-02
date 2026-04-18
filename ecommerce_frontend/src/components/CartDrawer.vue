<script setup>
import { computed } from 'vue';
import { useRouter } from 'vue-router';
import { useCartStore } from '../store/cart';
import { 
  X, 
  ShoppingBag, 
  Trash2, 
  Plus, 
  Minus, 
  ArrowRight,
  ShieldCheck,
  Package
} from 'lucide-vue-next';
import { 
  Dialog, 
  DialogPanel, 
  DialogTitle, 
  TransitionChild, 
  TransitionRoot 
} from '@headlessui/vue';

const props = defineProps({
  isOpen: Boolean
});

const emit = defineEmits(['close']);

const router = useRouter();
const cartStore = useCartStore();

const cartItems = computed(() => cartStore.cartItems);
const totalPrice = computed(() => cartStore.totalPrice);
const totalItems = computed(() => cartStore.totalItems);

const updateQuantity = async (productId, quantity) => {
  await cartStore.updateQuantity(productId, quantity);
};

const removeItem = async (productId) => {
  await cartStore.removeItem(productId);
};

const goToCheckout = () => {
  emit('close');
  router.push({ name: 'Checkout' });
};
</script>

<template>
  <TransitionRoot as="template" :show="isOpen">
    <Dialog as="div" class="relative z-[100]" @close="emit('close')">
      <TransitionChild
        as="template"
        enter="ease-in-out duration-500"
        enter-from="opacity-0"
        enter-to="opacity-100"
        leave="ease-in-out duration-500"
        leave-from="opacity-100"
        leave-to="opacity-0"
      >
        <div class="fixed inset-0 bg-black/40 transition-opacity" />
      </TransitionChild>

      <div class="fixed inset-0 overflow-hidden">
        <div class="absolute inset-0 overflow-hidden">
          <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
            <TransitionChild
              as="template"
              enter="transform transition ease-in-out duration-500 sm:duration-700"
              enter-from="translate-x-full"
              enter-to="translate-x-0"
              leave="transform transition ease-in-out duration-500 sm:duration-700"
              leave-from="translate-x-0"
              leave-to="translate-x-full"
            >
              <DialogPanel class="pointer-events-auto w-screen max-w-md">
                <div class="flex h-full flex-col bg-white shadow-xl">
                  <!-- Header -->
                  <div class="flex items-center justify-between px-6 py-4 border-b border-brand-border bg-white">
                    <div class="flex items-center gap-3">
                      <ShoppingBag class="text-brand-primary" :size="20" />
                      <div>
                        <DialogTitle class="text-[17px] font-bold text-brand-primary">Mon Panier ({{ totalItems }})</DialogTitle>
                      </div>
                    </div>
                    <button
                      type="button"
                      class="text-[13px] font-medium text-brand-accent hover:underline uppercase tracking-wide"
                      @click="emit('close')"
                    >
                      Fermer
                    </button>
                  </div>

                  <!-- Content -->
                  <div class="flex-1 overflow-y-auto px-4 py-4 space-y-4 scrollbar-hide bg-white">
                    <div v-if="cartItems.length === 0" class="h-full flex flex-col items-center justify-center text-center py-20 space-y-6">
                      <div class="p-8 bg-slate-50 rounded-full">
                        <ShoppingBag class="text-brand-border" :size="64" />
                      </div>
                      <div class="space-y-2">
                        <h3 class="text-xl font-bold text-brand-primary">Votre panier est vide</h3>
                        <p class="text-brand-secondary text-[13px]">Découvrez nos fers et accessoires d'exception.</p>
                      </div>
                      <button 
                        @click="emit('close'); router.push({ name: 'Products' })"
                        class="bg-brand-accent text-white px-8 py-2.5 rounded-sm font-bold hover:bg-blue-700 transition-all text-sm"
                      >
                        Voir la boutique
                      </button>
                    </div>
                    <div v-else class="space-y-4">
                      <transition-group name="list" tag="div" class="space-y-3">
                        <div v-for="item in cartItems" :key="item.product?.id || item.product_id" class="group flex gap-4 p-4 bg-white rounded-sm border border-brand-border relative transition-all">
                          <!-- Image -->
                          <div class="h-20 w-20 shrink-0 overflow-hidden rounded-sm bg-white border border-brand-border p-1">
                            <img 
                              :src="item.product?.images?.[0]?.url || item.product?.images?.[0] || 'https://images.unsplash.com/photo-1590659664531-92576cc09569?auto=format&fit=crop&w=300&q=80'" 
                              class="h-full w-full object-contain"
                            />
                          </div>

                          <!-- Details -->
                          <div class="flex flex-1 flex-col justify-between">
                            <div class="flex justify-between items-start gap-4">
                              <div class="flex-1">
                                <h4 class="font-bold text-brand-primary text-[14px] leading-tight line-clamp-2 hover:text-brand-accent hover:underline cursor-pointer">{{ item.product?.name }}</h4>
                                <p class="text-[12px] text-brand-secondary font-medium mt-1">{{ item.product?.category?.name || 'Général' }}</p>
                              </div>
                              <button @click="removeItem(item.product?.id || item.product_id)" class="text-brand-secondary hover:text-brand-primary transition-colors p-1" title="Retirer">
                                <Trash2 :size="16" />
                              </button>
                            </div>

                            <div class="flex items-center justify-between mt-2">
                              <!-- Quantity -->
                              <div class="flex items-center gap-2">
                                <span class="text-[12px] text-brand-secondary">Quantité:</span>
                                <div class="flex items-center border border-brand-border rounded-sm overflow-hidden h-8">
                                  <button @click="updateQuantity(item.product?.id || item.product_id, item.quantity - 1)" class="px-2 text-brand-primary hover:bg-slate-50 disabled:opacity-30 h-full border-r border-brand-border" :disabled="item.quantity <= 1">
                                    <Minus :size="12" />
                                  </button>
                                  <span class="text-[13px] font-bold text-brand-primary min-w-[30px] text-center">{{ item.quantity }}</span>
                                  <button @click="updateQuantity(item.product?.id || item.product_id, item.quantity + 1)" class="px-2 text-brand-primary hover:bg-slate-50 h-full border-l border-brand-border">
                                    <Plus :size="12" />
                                  </button>
                                </div>
                              </div>
                              <!-- Subtotal -->
                              <p class="font-bold text-brand-primary text-[15px]">{{ Math.round(parseFloat(item.product?.price || 0) * item.quantity) }} <span class="text-[11px] font-normal">DA</span></p>
                            </div>
                          </div>
                        </div>
                      </transition-group>
                    </div>
                  </div>

                  <!-- Footer -->
                  <div v-if="cartItems.length > 0" class="border-t border-brand-border px-6 py-6 space-y-6 bg-white shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
                    <div class="space-y-2 text-[14px]">
                      <div class="flex justify-between text-brand-secondary">
                        <span>Sous-total</span>
                        <span>{{ Math.round(totalPrice) }} DA</span>
                      </div>
                      <div class="flex justify-between text-brand-secondary">
                        <span>Livraison</span>
                        <span class="text-emerald-600 font-medium">Gratuite</span>
                      </div>
                      <div class="flex justify-between text-brand-primary font-bold pt-4 border-t border-brand-border text-[16px]">
                        <span>Total estimé</span>
                        <span>{{ Math.round(totalPrice) }} DA</span>
                      </div>
                    </div>

                    <div class="space-y-4">
                      <button 
                        @click="goToCheckout"
                        class="w-full bg-brand-accent hover:bg-blue-700 text-white py-3.5 rounded-sm font-bold flex items-center justify-center gap-2 transition-colors text-[15px] shadow-sm"
                      >
                        Passer à la caisse
                        <ArrowRight :size="18" />
                      </button>
                      
                      <div class="flex items-center justify-center gap-2 text-[11px] text-brand-secondary font-medium">
                        <ShieldCheck :size="14" class="text-emerald-500" />
                        Paiement sécurisé & Transaction protégée
                      </div>
                    </div>
                  </div>
                </div>
              </DialogPanel>
            </TransitionChild>
          </div>
        </div>
      </div>
    </Dialog>
  </TransitionRoot>
</template>

<style scoped>
.scrollbar-hide::-webkit-scrollbar {
  display: none;
}
.scrollbar-hide {
  -ms-overflow-style: none;
  scrollbar-width: none;
}

/* List Transitions */
.list-enter-active,
.list-leave-active {
  transition: all 0.5s ease;
}
.list-enter-from {
  opacity: 0;
  transform: translateX(30px);
}
.list-leave-to {
  opacity: 0;
  transform: translateX(-30px);
}
</style>
