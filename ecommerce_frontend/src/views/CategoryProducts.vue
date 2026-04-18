<script setup>
import { ref, onMounted, watch, onUnmounted, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { productService, categoryService } from '../services/productService';
import ProductCard from '../components/ProductCard.vue';
import SkeletonLoader from '../components/SkeletonLoader.vue';
import { 
  Search, 
  SlidersHorizontal, 
  ChevronDown, 
  X,
  Loader2,
  PackageSearch,
  LayoutGrid,
  Filter,
  Layers,
  ChevronRight,
  Zap,
  CheckCircle2
} from 'lucide-vue-next';

const route = useRoute();
const router = useRouter();

const products = ref([]);
const categories = ref([]);
const loading = ref(false);
const loadingMore = ref(false);
const page = ref(1);
const hasMore = ref(true);

const search = ref(route.query.search || '');
const selectedCategory = ref(route.query.category || '');
const sortBy = ref(route.query.sort || 'newest');
const minPrice = ref(route.query.min_price || '');
const maxPrice = ref(route.query.max_price || '');

const fetchCategories = async () => {
    try {
        const res = await categoryService.getCategories();
        categories.value = res.data || res;
    } catch (err) {
        console.error('Error categories:', err);
    }
};

const fetchProducts = async (isNew = true) => {
  if (isNew) {
    loading.value = true;
    page.value = 1;
    products.value = [];
    hasMore.value = true;
  } else {
    loadingMore.value = true;
  }

  try {
    const params = {
      page: page.value,
      search: search.value,
      category_id: selectedCategory.value,
      sort: sortBy.value,
      min_price: minPrice.value,
      max_price: maxPrice.value,
      limit: 12
    };

    const res = await productService.getProducts(params);
    const newProducts = res.data || res;
    
    if (newProducts.length < 12) {
      hasMore.value = false;
    }

    if (isNew) {
      products.value = newProducts;
    } else {
      products.value = [...products.value, ...newProducts];
    }
  } catch (error) {
    console.error('Error fetch products:', error);
  } finally {
    loading.value = false;
    loadingMore.value = false;
  }
};

const loadMore = () => {
  if (!loadingMore.value && hasMore.value) {
    page.value++;
    fetchProducts(false);
  }
};

// Intersection Observer for Infinite Scroll
const observerRef = ref(null);
let observer = null;

onMounted(() => {
  fetchCategories();
  fetchProducts();

  observer = new IntersectionObserver((entries) => {
    if (entries[0].isIntersecting && hasMore.value && !loading.value && !loadingMore.value) {
      loadMore();
    }
  }, { threshold: 0.1 });

  if (observerRef.value) {
    observer.observe(observerRef.value);
  }
});

onUnmounted(() => {
  if (observer) observer.disconnect();
});

watch(() => route.query, (newQuery) => {
  search.value = newQuery.search || '';
  selectedCategory.value = newQuery.category || '';
  sortBy.value = newQuery.sort || 'newest';
  minPrice.value = newQuery.min_price || '';
  maxPrice.value = newQuery.max_price || '';
  fetchProducts(true);
});

const applyFilters = () => {
  router.push({
    name: 'Products',
    query: {
      search: search.value,
      category: selectedCategory.value,
      sort: sortBy.value,
      min_price: minPrice.value,
      max_price: maxPrice.value
    }
  });
};

const selectCategory = (id) => {
  selectedCategory.value = id;
  applyFilters();
};

const resetFilters = () => {
  search.value = '';
  selectedCategory.value = '';
  sortBy.value = 'newest';
  minPrice.value = '';
  maxPrice.value = '';
  applyFilters();
};

const currentCategoryName = computed(() => {
  if (!selectedCategory.value) return 'Toutes les Catégories';
  const cat = categories.value.find(c => c.id == selectedCategory.value);
  return cat ? cat.name : 'Catégorie';
});

const nestedCategories = computed(() => {
  if (!categories.value || categories.value.length === 0) return [];
  
  // Find root categories (no parent_id or parent_id is null/0)
  const roots = categories.value.filter(c => !c.parent_id);
  
  return roots.map(root => {
    return {
      ...root,
      children: categories.value.filter(c => c.parent_id === root.id)
    };
  });
});
</script>

<template>
  <div class="container mx-auto px-6 md:px-12 py-6 font-sans">
    
    <!-- Top Bar: Result Count & Breadcrumbs -->
    <div class="mb-4 text-[13px] text-brand-secondary">
       <span class="font-bold text-brand-primary cursor-pointer hover:underline" @click="resetFilters">Quincaillerie</span>
       <span v-if="selectedCategory" class="mx-1">></span>
       <span v-if="selectedCategory" class="font-bold text-brand-primary">{{ currentCategoryName }}</span>
    </div>

    <!-- Catalog Header -->
    <section class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-brand-border pb-4 mb-6">
      <div>
        <h1 class="text-2xl font-bold font-heading text-brand-primary leading-tight">
          {{ currentCategoryName }}
        </h1>
        <p class="text-[13px] text-brand-secondary mt-1">
          <span class="font-bold border-b border-brand-primary text-brand-primary">{{ products.length }}</span> résultats
        </p>
      </div>

      <!-- Sort -->
      <div class="flex items-center gap-2">
        <label class="text-[13px] font-bold text-brand-primary">Trier par :</label>
        <div class="relative group/sort">
            <select 
              v-model="sortBy"
              @change="applyFilters"
              class="w-full bg-white border border-brand-border rounded-sm py-2 px-3 pl-4 pr-8 focus:ring-2 focus:ring-brand-accent/30 outline-none transition-shadow appearance-none cursor-pointer font-bold text-[13px] text-brand-primary"
            >
              <option value="newest">Nouveautés</option>
              <option value="price_asc">Prix : Croissant</option>
              <option value="price_desc">Prix : Décroissant</option>
              <option value="popular">Meilleure correspondance</option>
            </select>
            <ChevronDown class="absolute right-2 top-1/2 -translate-y-1/2 text-brand-primary pointer-events-none" :size="16" />
        </div>
      </div>
    </section>

    <div class="flex flex-col lg:flex-row gap-8 items-start">
      
      <!-- eBay-style Sidebar -->
      <aside class="w-full lg:w-64 flex-shrink-0 flex flex-col gap-6">
        
        <!-- Category Filter -->
        <div class="space-y-3">
           <h2 class="text-[16px] font-bold text-brand-primary">Parcourir les catégories</h2>
           <div class="flex flex-col gap-2 text-[13px] text-brand-primary">
              <button 
               @click="resetFilters"
               class="text-left w-full hover:underline"
               :class="{ 'text-brand-accent': !selectedCategory }"
              >
                Toutes catégories
              </button>
              
              <div v-for="parent in nestedCategories" :key="parent.id" class="space-y-1">
                <button 
                 @click="selectCategory(parent.id)"
                 class="text-left w-full hover:underline"
                 :class="{ 'text-brand-accent': selectedCategory == parent.id }"
                >
                  {{ parent.name }}
                </button>
                
                <!-- Child Categories -->
                <div v-if="parent.children && parent.children.length > 0" class="flex flex-col gap-2 ml-3 mt-1 pb-1">
                   <button 
                    v-for="child in parent.children" 
                    :key="child.id"
                    @click="selectCategory(child.id)"
                    class="text-left w-full hover:underline transition-colors"
                    :class="{ 'text-brand-accent': selectedCategory == child.id }"
                   >
                     {{ child.name }}
                   </button>
                </div>
              </div>
           </div>
        </div>

        <!-- Filter Sections (Mockup for design) -->

        <div class="border-t border-brand-border pt-4 space-y-3">
           <div class="flex items-center justify-between">
              <h2 class="text-[16px] font-bold text-brand-primary">Prix</h2>
              <button 
                v-if="minPrice || maxPrice" 
                @click="minPrice = ''; maxPrice = ''; applyFilters()"
                class="text-[12px] text-brand-accent hover:underline font-bold"
              >
                Effacer
              </button>
           </div>
           <div class="flex flex-col gap-2">
              <div class="flex items-center gap-2 text-[13px]">
                 <input 
                  type="number" 
                  v-model="minPrice" 
                  @keyup.enter="applyFilters"
                  placeholder="DA Min" 
                  class="w-full border border-brand-border rounded-sm p-2 outline-none focus:border-brand-primary"
                 >
                 <span>à</span>
                 <input 
                  type="number" 
                  v-model="maxPrice" 
                  @keyup.enter="applyFilters"
                  placeholder="DA Max" 
                  class="w-full border border-brand-border rounded-sm p-2 outline-none focus:border-brand-primary"
                 >
              </div>
              <button 
                @click="applyFilters"
                class="w-full bg-brand-primary text-white py-2 rounded-sm text-[13px] font-bold hover:bg-opacity-90 transition-all"
              >
                Filtrer par prix
              </button>
           </div>
        </div>
        
      </aside>

      <!-- Main Product Area -->
      <div class="flex-1 w-full min-w-0">
        <!-- Skeleton Loading -->
        <div v-if="loading && page === 1" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
          <div v-for="i in 12" :key="i" class="space-y-4">
             <SkeletonLoader height="200px" />
             <SkeletonLoader height="1rem" width="80%" />
             <SkeletonLoader height="1.5rem" width="50%" />
          </div>
        </div>

        <!-- Products List -->
        <div v-else-if="products.length > 0" class="space-y-12">
          <!-- Switch to closer grid for eBay style search results -->
          <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 gap-y-8">
            <ProductCard v-for="product in products" :key="product.id" :product="product" />
          </div>

          <!-- Infinite Scroll Trigger -->
          <div ref="observerRef" class="py-12 flex flex-col items-center gap-4">
            <div v-if="loadingMore" class="flex items-center justify-center">
               <Loader2 class="animate-spin text-brand-secondary" :size="32" />
            </div>
            <div v-else-if="!hasMore" class="text-brand-secondary text-[14px]">
               Plus de résultats.
            </div>
          </div>
        </div>

        <!-- Empty State -->
        <div v-else class="py-20 flex flex-col justify-center gap-4 items-center">
          <PackageSearch class="text-brand-border" :size="80" />
          <div class="text-center space-y-2">
            <h2 class="text-2xl font-bold font-heading text-brand-primary">Aucun résultat exact trouvé</h2>
            <p class="text-[15px] font-light text-brand-secondary max-w-md">Enregistrez cette recherche pour recevoir des alertes par e-mail et des notifications lorsque de nouveaux articles sont disponibles.</p>
          </div>
          <button 
            @click="resetFilters"
            class="mt-4 bg-white border border-brand-accent text-brand-accent font-bold px-8 py-2 rounded-full hover:bg-slate-50 transition-colors"
          >
            Effacer les filtres
          </button>
        </div>
      </div>
      
    </div>
  </div>
</template>
