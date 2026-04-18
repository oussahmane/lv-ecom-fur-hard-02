<script setup>
import { ref, onMounted, computed, reactive } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { productService } from '../services/productService';
import { useCartStore } from '../store/cart';
import { 
  ShoppingCart, 
  ChevronLeft, 
  ChevronRight, 
  ShieldCheck, 
  Truck, 
  RotateCcw,
  Star,
  CheckCircle2,
  AlertCircle,
  Plus,
  Minus,
  Maximize2,
  Lock,
  ArrowRight,
  Info,
  Package,
  Award,
  Zap
} from 'lucide-vue-next';
import { useToast } from 'vue-toastification';

const route = useRoute();
const router = useRouter();
const cartStore = useCartStore();
const toast = useToast();

const product = ref(null);
const loading = ref(true);
const activeImageIndex = ref(0);
const quantity = ref(1);

// Zoom Logic
const isZoomed = ref(false);
const zoomPosition = reactive({ x: 0, y: 0 });

const handleMouseMove = (e) => {
  if (!isZoomed.value) return;
  const { left, top, width, height } = e.currentTarget.getBoundingClientRect();
  const x = ((e.pageX - left - window.scrollX) / width) * 100;
  const y = ((e.pageY - top - window.scrollY) / height) * 100;
  zoomPosition.x = x;
  zoomPosition.y = y;
};

const specs = computed(() => {
  if (!product.value) return [];
  // Technical specs for Algerian market (Precision & Material focus)
  return [
    { label: 'Matériau', value: 'Acier Trempé Haute Résistance' },
    { label: 'Finition', value: 'Zinc Rust-Proof' },
    { label: 'Origine', value: 'Importation Directe (Certifiée)' },
    { label: 'Type', value: product.value.category?.name || 'Composant Technique' },
    { label: 'Conformité', value: 'DIN / ISO 9001' }
  ];
});

const fetchProduct = async () => {
  try {
    const res = await productService.getProduct(route.params.id);
    product.value = res.data || res;
  } catch (error) {
    console.error('Error fetching product:', error);
    toast.error("Impossible de charger l'article");
  } finally {
    loading.value = false;
  }
};

onMounted(fetchProduct);

const images = computed(() => {
  const imgs = [];
  const baseUrl = import.meta.env.VITE_API_URL.replace(/\/api\/?$/, '');
  
  const formatPath = (path) => {
    if (!path) return null;
    if (path.startsWith('http')) return path;
    return `${baseUrl}/storage/${path.replace(/^(\/)?(storage\/|public\/)?/, '')}`;
  };

  if (product.value?.image_url) {
    const p = formatPath(product.value.image_url);
    if (p) imgs.push(p);
  }
  
  if (product.value?.images?.length > 0) {
    product.value.images.forEach(img => {
      const path = typeof img === 'string' ? img : (img.url || img.image_path);
      const p = formatPath(path);
      if (p) imgs.push(p);
    });
  }
  
  return imgs.length > 0 ? imgs : ['https://images.unsplash.com/photo-1590659664531-92576cc09569?auto=format&fit=crop&w=800&q=80'];
});

const addToCart = async (redirect = false) => {
  await cartStore.addItem(product.value, quantity.value);
  if (redirect) {
    router.push({ name: 'Checkout' });
  } else {
    toast.success(`${product.value.name} ajouté au panier !`);
  }
};

const incrementQty = () => {
  if (quantity.value < (product.value.stock || 99)) quantity.value++;
};

const decrementQty = () => {
  if (quantity.value > 1) quantity.value--;
};
</script>

<template>
  <div class="bg-white min-h-screen font-sans">
    <div class="container mx-auto px-6 md:px-12 py-8">
      
      <!-- Breadcrumb -->
      <nav class="flex items-center gap-2 text-[11px] text-brand-secondary uppercase tracking-widest mb-10">
        <router-link to="/" class="hover:text-brand-accent">Accueil</router-link>
        <ChevronRight :size="12" />
        <router-link :to="{ name: 'Products' }" class="hover:text-brand-accent">Boutique</router-link>
        <ChevronRight :size="12" />
        <span class="text-brand-primary font-bold">{{ product?.name || 'Détails' }}</span>
      </nav>

      <div v-if="loading" class="animate-pulse flex flex-col lg:flex-row gap-12">
        <div class="lg:w-1/2 aspect-square bg-slate-100 rounded-sm"></div>
        <div class="lg:w-1/2 space-y-6">
           <div class="h-10 bg-slate-100 rounded-sm w-3/4"></div>
           <div class="h-6 bg-slate-100 rounded-sm w-1/4"></div>
           <div class="h-40 bg-slate-50 rounded-sm w-full"></div>
        </div>
      </div>

      <div v-else-if="product" class="flex flex-col lg:flex-row gap-12 lg:gap-16 items-start">
        
        <!-- Left: Image Gallery with Zoom (WooCommerce Style) -->
        <div class="w-full lg:w-[550px] xl:w-[600px] flex flex-col gap-4">
          <div 
            class="relative aspect-square bg-white border border-brand-border rounded-sm overflow-hidden cursor-crosshair group"
            @mouseenter="isZoomed = true"
            @mouseleave="isZoomed = false"
            @mousemove="handleMouseMove"
          >
            <!-- Main Image (Fill Container) -->
            <img 
              :src="images[activeImageIndex]" 
              class="w-full h-full object-cover transition-opacity duration-300"
              :class="{ 'opacity-0': isZoomed }"
            />

            <!-- Zoomed Overlay -->
            <div 
              v-if="isZoomed"
              class="absolute inset-0 z-10 pointer-events-none overflow-hidden"
              :style="{
                backgroundImage: `url(${images[activeImageIndex]})`,
                backgroundPosition: `${zoomPosition.x}% ${zoomPosition.y}%`,
                backgroundSize: '250%',
                backgroundRepeat: 'no-repeat'
              }"
            ></div>

            <!-- Fullscreen trigger (Icon) -->
            <div class="absolute bottom-4 right-4 bg-white/80 p-2 rounded-sm border border-brand-border shadow-sm group-hover:scale-110 transition-transform">
               <Maximize2 :size="18" class="text-brand-primary" />
            </div>
          </div>

          <!-- Thumbnails -->
          <div v-if="images.length > 1" class="flex gap-3 overflow-x-auto pb-2 hide-scrollbar">
            <button 
              v-for="(img, i) in images" 
              :key="i"
              @click="activeImageIndex = i"
              class="w-20 h-20 shrink-0 border-2 rounded-sm overflow-hidden transition-all duration-300"
              :class="activeImageIndex === i ? 'border-brand-accent' : 'border-brand-border hover:border-slate-400'"
            >
              <img :src="img" class="w-full h-full object-cover" />
            </button>
          </div>
        </div>

        <!-- Right: Content & Purchase Area -->
        <div class="flex-1 space-y-8">
            <!-- Product Identity -->
            <div class="space-y-3">
              <span class="text-[11px] font-bold text-brand-accent uppercase tracking-widest">
                {{ product.category?.name || 'Visserie Technique' }}
              </span>
              <h1 class="text-3xl md:text-4xl font-bold text-brand-primary leading-tight tracking-tight">
                {{ product.name }}
              </h1>
              <div class="flex items-center gap-4 text-[13px] text-brand-secondary">
                  <div class="flex items-center gap-1 text-amber-500">
                    <Star v-for="i in 5" :key="i" :size="14" :fill="i <= 4 ? 'currentColor' : 'none'" />
                  </div>
                  <span class="underline">12 Avis clients</span>
                  <span class="text-slate-300">|</span>
                  <span class="flex items-center gap-1">Réf: <span class="font-bold text-brand-primary">#{product.id * 888}</span></span>
              </div>
            </div>

            <!-- Pricing & Status -->
            <div class="bg-slate-50/50 border border-brand-border p-6 rounded-sm space-y-4">
                <div class="flex items-baseline gap-2">
                    <span class="text-4xl font-black text-brand-primary tracking-tighter">{{ product.price }}</span>
                    <span class="text-xl font-bold text-brand-primary">DA</span>
                    <span class="text-[12px] bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded font-bold ml-2">En Stock</span>
                </div>
                <div class="flex items-center gap-2 text-brand-secondary text-[12px]">
                    <Clock :size="14" />
                    <span>Livraison prévue sous 24-72h</span>
                </div>
            </div>

            <!-- Features Quick Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex items-start gap-3 p-4 border border-brand-border rounded-sm bg-white hover:border-brand-accent transition-colors">
                    <Truck :size="20" class="text-brand-accent" />
                    <div class="space-y-0.5">
                        <p class="text-[13px] font-bold text-brand-primary">Livraison 48 Wilayas</p>
                        <p class="text-[11px] text-brand-secondary">Expédition technique sécurisée.</p>
                    </div>
                </div>
                <div class="flex items-start gap-3 p-4 border border-brand-border rounded-sm bg-white hover:border-brand-accent transition-colors">
                    <ShieldCheck :size="20" class="text-emerald-600" />
                    <div class="space-y-0.5">
                        <p class="text-[13px] font-bold text-brand-primary">Paiement à la Livraison</p>
                        <p class="text-[11px] text-brand-secondary">Vérifiez le colis avant de payer.</p>
                    </div>
                </div>
            </div>

            <!-- Quantity & Actions -->
            <div class="space-y-6 pt-4">
                <div class="flex items-center gap-8">
                    <div class="space-y-2">
                      <label class="text-[11px] font-bold text-brand-secondary uppercase tracking-widest">Quantité</label>
                      <div class="flex items-center bg-white border-2 border-brand-primary rounded-sm h-12">
                          <button @click="decrementQty" :disabled="quantity <= 1" class="px-3 h-full hover:bg-slate-50 transition-colors border-r border-brand-border disabled:opacity-20">
                              <Minus :size="16" />
                          </button>
                          <span class="w-14 text-center font-bold text-brand-primary">{{ quantity }}</span>
                          <button @click="incrementQty" class="px-3 h-full hover:bg-slate-50 transition-colors border-l border-brand-border">
                              <Plus :size="16" />
                          </button>
                      </div>
                    </div>
                    
                    <div v-if="product.stock < 10" class="text-[12px] text-amber-600 font-bold flex items-center gap-1 mt-auto pb-3">
                        <AlertCircle :size="14" />
                        Stock Limité !
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-4">
                    <button 
                        @click="addToCart(false)"
                        class="flex-1 bg-white border-2 border-brand-primary text-brand-primary hover:bg-slate-50 transition-all h-14 rounded-sm font-bold flex items-center justify-center gap-3 active:scale-[0.98]"
                    >
                        <ShoppingCart :size="20" />
                        Ajouter au Panier
                    </button>
                    <button 
                        @click="addToCart(true)"
                        class="flex-1 bg-brand-accent hover:bg-blue-700 text-white transition-all h-14 rounded-sm font-bold flex items-center justify-center gap-3 shadow-lg shadow-brand-accent/20 active:scale-[0.98]"
                    >
                        <Zap :size="20" />
                        Acheter maintenant
                    </button>
                </div>
            </div>

            <!-- Tabs/Description Section -->
            <div class="pt-10 border-t border-brand-border space-y-8">
                <div class="flex border-b border-brand-border">
                    <button class="px-6 py-3 text-[13px] font-bold text-brand-primary border-b-2 border-brand-accent uppercase tracking-widest">Fiche Technique</button>
                    <button class="px-6 py-3 text-[13px] font-bold text-brand-secondary border-b-2 border-transparent uppercase tracking-widest hover:text-brand-accent transition-colors">Description</button>
                </div>

                <!-- Technical Specs Table (eBay Style) -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2 gap-4">
                    <div v-for="spec in specs" :key="spec.label" class="flex items-center justify-between p-3 bg-slate-50 rounded-sm border border-brand-border">
                        <span class="text-[11px] font-bold text-brand-secondary uppercase">{{ spec.label }} :</span>
                        <span class="text-[13px] font-medium text-brand-primary">{{ spec.value }}</span>
                    </div>
                </div>

                <div class="prose prose-slate max-w-none text-[15px] leading-relaxed text-brand-secondary" v-html="product.description"></div>
            </div>
        </div>
      </div>
    </div>

    <!-- Related Certification Bar -->
    <div class="container mx-auto px-6 md:px-12 py-16 border-t border-brand-border mt-20">
        <div class="flex flex-wrap justify-between items-center gap-8 opacity-50 grayscale hover:grayscale-0 transition-all duration-500">
           <div class="flex items-center gap-3">
              <Award :size="32" class="text-brand-accent" />
              <div>
                  <p class="text-[13px] font-bold text-brand-primary uppercase">Certifié ISO 9001</p>
                  <p class="text-[11px] text-brand-secondary">Garantie qualité industrielle</p>
              </div>
           </div>
           <div class="flex items-center gap-3">
              <RotateCcw :size="32" class="text-brand-accent" />
              <div>
                  <p class="text-[13px] font-bold text-brand-primary uppercase">Retours Autorisés</p>
                  <p class="text-[11px] text-brand-secondary">Sous 7 jours après achat</p>
              </div>
           </div>
           <div class="flex items-center gap-3">
              <Package :size="32" class="text-brand-accent" />
              <div>
                  <p class="text-[13px] font-bold text-brand-primary uppercase">Packaging Sécurisé</p>
                  <p class="text-[11px] text-brand-secondary">Protection maximale du métal</p>
              </div>
           </div>
           <div class="flex items-center gap-3">
              <CheckCircle2 :size="32" class="text-emerald-500" />
              <div>
                  <p class="text-[13px] font-bold text-brand-primary uppercase">Paiement Garanti</p>
                  <p class="text-[11px] text-brand-secondary">À la livraison uniquement</p>
              </div>
           </div>
        </div>
    </div>
  </div>
</template>

<style scoped>
.hide-scrollbar::-webkit-scrollbar {
  display: none;
}
.hide-scrollbar {
  -ms-overflow-style: none;
  scrollbar-width: none;
}

/* Custom Zoom Styles */
.cursor-crosshair {
  cursor: crosshair;
}

/* Ensure the zoom overlay works seamlessly */
[style*="background-image"] {
  will-change: background-position;
}
</style>
