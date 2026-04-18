<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue';
import { useRouter } from 'vue-router';
import { useProductStore } from '../store/products';
import ProductCard from '../components/ProductCard.vue';
import SkeletonLoader from '../components/SkeletonLoader.vue';
import { 
  ArrowRight, 
  ShieldCheck, 
  Truck, 
  Settings, 
  CreditCard,
  ChevronRight,
  ChevronLeft,
  Zap,
  Cpu,
  Package,
  Layers,
  Award,
  Sparkles,
  ArrowUpRight,
  Clock
} from 'lucide-vue-next';

const router = useRouter();
const productStore = useProductStore();

// Category Rows Logic
const categoryRows = ref([]); // Array of { category, products, loading }
const rowRefs = ref({});

// Hero Carousel Logic (eBay Thematic)
const activeSlide = ref(0);
const heroSlides = [
  {
    title: "Le plein d'outillage pro",
    subtitle: "Découvrez notre sélection de quincaillerie technique pour tous vos projets.",
    image: "https://images.unsplash.com/photo-1542013936693-884638332954?auto=format&fit=crop&w=1200&q=80",
    buttonText: "Acheter maintenant",
    color: "#0053a0"
  },
  {
    title: "Livraison rapide 48 Wilayas",
    subtitle: "Votre matériel livré en toute sécurité à travers toute l'Algérie.",
    image: "https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1200&q=80",
    buttonText: "Voir les détails",
    color: "#0053a0"
  },
  {
    title: "Qualité Industrielle",
    subtitle: "Composants certifiés pour une durabilité et une précision maximales.",
    image: "https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=1200&q=80",
    buttonText: "Explorer",
    color: "#0053a0"
  }
];

let carouselInterval;

const startCarousel = () => {
  carouselInterval = setInterval(() => {
    activeSlide.value = (activeSlide.value + 1) % heroSlides.length;
  }, 6000);
};

const goToSlide = (index) => {
  activeSlide.value = index;
  clearInterval(carouselInterval);
  startCarousel();
};

const fetchCategorySections = async () => {
  if (productStore.categories.length === 0) {
    await productStore.fetchCategories();
  }

  const topCategories = productStore.categories.slice(0, 5);
  categoryRows.value = topCategories.map(cat => ({
    category: cat,
    products: [],
    loading: true
  }));

  await Promise.all(categoryRows.value.map(async (row) => {
    row.products = await productStore.fetchCategoryProducts(row.category.id, 12);
    row.loading = false;
  }));
};

onMounted(async () => {
  await productStore.fetchFeaturedProducts();
  await fetchCategorySections();
  startCarousel();
});

onUnmounted(() => {
  clearInterval(carouselInterval);
});

const scrollRow = (categoryId, direction) => {
  const container = rowRefs.value[categoryId];
  if (!container) return;
  const scrollAmount = container.offsetWidth * 0.8;
  container.scrollBy({
    left: direction === 'left' ? -scrollAmount : scrollAmount,
    behavior: 'smooth'
  });
};

const getCategoryImage = (imageUrl) => {
  if (!imageUrl) return 'https://images.unsplash.com/photo-1594913210337-299f07f893d5?auto=format&fit=crop&w=200&q=80';
  if (imageUrl.startsWith('http')) return imageUrl;
  const baseUrl = import.meta.env.VITE_API_URL.replace(/\/api\/?$/, '');
  return `${baseUrl}/storage/${imageUrl.replace(/^\//, '')}`;
};
</script>

<template>
  <div class="space-y-12 mb-20 mt-4 font-sans bg-slate-50 relative">
    
    <!-- Hero Auto-Carousel (Vibrant Blue Style) -->
    <section class="container mx-auto px-6 md:px-12 relative overflow-hidden group">
      <div 
        class="rounded-lg overflow-hidden flex flex-col md:flex-row min-h-[420px] shadow-lg transition-all duration-700 ease-in-out relative border border-white/10"
        :style="{ backgroundColor: heroSlides[activeSlide].color }"
      >
        <!-- Slide Content -->
        <Transition name="fade" mode="out-in">
          <div :key="activeSlide" class="flex flex-col md:flex-row w-full h-full min-h-[420px]">
            <div class="p-10 md:p-16 text-white flex flex-col justify-center w-full md:w-1/2 z-10 transition-all duration-500">
              <h1 class="text-4xl md:text-5xl font-black font-heading mb-4 leading-tight drop-shadow-sm">
                {{ heroSlides[activeSlide].title }}
              </h1>
              <p class="text-[17px] mb-8 font-medium text-white/90 max-w-md leading-relaxed">
                {{ heroSlides[activeSlide].subtitle }}
              </p>
              <div>
                <router-link to="/products" class="inline-block bg-white text-brand-primary font-bold py-3.5 px-10 rounded-full hover:bg-slate-100 transition-all shadow-xl hover:scale-105 active:scale-95 text-[16px]">
                  {{ heroSlides[activeSlide].buttonText }}
                </router-link>
              </div>
            </div>
            <div class="w-full md:w-1/2 h-[300px] md:h-auto relative overflow-hidden">
               <Transition name="scale">
                 <img 
                   :key="activeSlide"
                   :src="heroSlides[activeSlide].image" 
                   :alt="heroSlides[activeSlide].title" 
                   class="h-full w-full object-cover object-center absolute inset-0 transition-transform duration-[5s] hover:scale-110"
                 >
               </Transition>
               <!-- Subtle overlay gradient to blend with left side on desktop -->
               <div class="hidden md:block absolute inset-0 bg-gradient-to-r from-inherit via-transparent to-transparent"></div>
            </div>
          </div>
        </Transition>

        <!-- Slide Indicators (Small eBay dots) -->
        <div class="absolute bottom-6 left-10 md:left-14 flex gap-2">
          <button 
            v-for="(slide, index) in heroSlides" :key="index"
            @click="goToSlide(index)"
            class="h-2 rounded-full transition-all duration-300"
            :class="activeSlide === index ? 'w-8 bg-brand-primary' : 'w-2 bg-brand-primary/20'"
          ></button>
        </div>
      </div>
    </section>

    <!-- Circular Categories (eBay Pure Aesthetic) -->
    <section class="container mx-auto px-6 md:px-12 text-center pb-4">
      <div class="flex gap-4 md:gap-10 overflow-x-auto pb-4 hide-scrollbar justify-start md:justify-center">
        <div 
          v-for="cat in productStore.categories" 
          :key="cat.id"
          class="flex flex-col items-center gap-2 cursor-pointer group shrink-0 w-24 md:w-32"
          @click="router.push({ name: 'Products', query: { category: cat.id } })"
        >
          <div class="w-20 h-20 md:w-28 md:h-28 rounded-full bg-[#f3f3f3] flex items-center justify-center overflow-hidden border border-transparent group-hover:border-brand-accent/30 p-1 transition-all">
            <img 
              :src="getCategoryImage(cat.image_url)" 
              :alt="cat.name"
              class="w-full h-full object-cover rounded-full"
            />
          </div>
          <span class="text-[13px] font-bold text-brand-primary group-hover:underline leading-tight">{{ cat.name }}</span>
        </div>
      </div>
    </section>

    <!-- Dynamic Category Rows (Carousels) -->
    <template v-for="row in categoryRows" :key="row.category.id">
      <section v-if="row.products.length > 0 || row.loading" class="container mx-auto px-6 md:px-12 group/row relative">
        <!-- Row Header (Clean eBay Header) -->
        <div class="flex items-center justify-between border-b border-brand-border pb-3 mb-6">
            <h2 class="text-xl md:text-2xl font-bold text-brand-primary tracking-tight">
               Focus sur {{ row.category.name }}
            </h2>
            <router-link 
                :to="{ name: 'Products', query: { category: row.category.id } }" 
                class="text-[13px] text-brand-accent hover:underline font-bold"
            >
                Tout voir
                <ArrowRight :size="14" class="inline ml-1" />
            </router-link>
        </div>

        <div class="relative overflow-visible">
          <!-- Navigation Arrows (Blue simple circles) -->
          <button 
            @click="scrollRow(row.category.id, 'left')"
            class="absolute left-[-16px] top-[40%] -translate-y-1/2 z-20 bg-white border border-brand-border rounded-full p-2.5 shadow-md hover:shadow-lg transition-all opacity-0 group-row-hover:opacity-100 hidden md:flex items-center justify-center text-brand-accent"
          >
            <ChevronLeft :size="20" />
          </button>
          
          <button 
            @click="scrollRow(row.category.id, 'right')"
            class="absolute right-[-16px] top-[40%] -translate-y-1/2 z-20 bg-white border border-brand-border rounded-full p-2.5 shadow-md hover:shadow-lg transition-all opacity-0 group-row-hover:opacity-100 hidden md:flex items-center justify-center text-brand-accent"
          >
            <ChevronRight :size="20" />
          </button>

          <!-- Horizontal Scrollable Row -->
          <div 
            :ref="(el) => { if (el) rowRefs[row.category.id] = el }"
            class="flex gap-4 md:gap-5 overflow-x-auto pb-6 hide-scrollbar snap-x scroll-smooth"
          >
            <template v-if="row.loading">
                <div v-for="i in 5" :key="i" class="w-[180px] md:w-[240px] shrink-0 space-y-3">
                   <SkeletonLoader height="240px" className="rounded-sm" />
                   <SkeletonLoader height="1rem" width="85%" />
                   <SkeletonLoader height="1.2rem" width="40%" />
                </div>
            </template>
            <template v-else>
                <div 
                    v-for="product in row.products" 
                    :key="product.id"
                    class="w-[180px] md:w-[240px] shrink-0 snap-start"
                >
                    <ProductCard :product="product" className="h-full border-none shadow-none hover:shadow-md transition-shadow bg-white rounded-none p-1" />
                </div>
            </template>
          </div>
        </div>
      </section>
    </template>

    <!-- Professional Support Banner (Simplified eBay Pro) -->
    <section class="container mx-auto px-6 md:px-12 py-8">
        <div class="bg-[#f7f7f7] rounded-sm p-8 md:p-12 flex flex-col md:flex-row items-center justify-between gap-8 border border-brand-border shadow-sm">
            <div class="max-w-xl space-y-4">
                <div class="flex items-center gap-2 text-brand-accent font-bold text-[14px]">
                    <ShieldCheck :size="18" />
                    CERTIFIÉ QUINC-PRO
                </div>
                <h3 class="text-2xl md:text-3xl font-bold text-brand-primary tracking-tight">Support technique & Volumes</h3>
                <p class="text-[14px] text-brand-secondary leading-normal">Nos experts accompagnent les professionnels de l'ameublement dans la gestion de leurs stocks et chantiers.</p>
            </div>
            <router-link to="/contact" class="bg-brand-primary text-white font-bold py-3 px-10 rounded-sm hover:opacity-90 transition-opacity text-[15px] whitespace-nowrap shadow-sm">
                Contacter un expert
            </router-link>
        </div>
    </section>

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
.fade-enter-active, .fade-leave-active { transition: opacity 0.4s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>
