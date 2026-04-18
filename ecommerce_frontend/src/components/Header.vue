<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { useCartStore } from '../store/cart';
import { useProductStore } from '../store/products';
import { 
  Search, 
  ShoppingCart, 
  Menu as MenuIcon, 
  X, 
  ChevronDown,
  ChevronRight,
  Cpu,
  Heart,
  Activity,
  Box,
  Layers,
  Bell,
  Instagram,
  Facebook,
  Phone
} from 'lucide-vue-next';
import { Menu, MenuButton, MenuItems, MenuItem } from '@headlessui/vue';

const emit = defineEmits(['open-cart']);

const router = useRouter();
const cartStore = useCartStore();
const productStore = useProductStore();

const isMobileMenuOpen = ref(false);
const searchQuery = ref('');
const selectedCategory = ref('');

const cartCount = computed(() => cartStore.totalItems);

onMounted(async () => {
   if (productStore.categories.length === 0) {
      await productStore.fetchCategories();
   }
});

const handleSearch = () => {
  const query = {};
  if (searchQuery.value.trim()) query.search = searchQuery.value;
  if (selectedCategory.value) query.category = selectedCategory.value;
  
  if (Object.keys(query).length > 0) {
    router.push({ name: 'Products', query });
  } else {
    router.push({ name: 'Products' });
  }
  
  isMobileMenuOpen.value = false;
};



// Nested Categories for Menu
const nestedCategories = computed(() => {
  const all = productStore.categories;
  const roots = all.filter(c => !c.parent_id);
  return roots.map(root => ({
    ...root,
    children: all.filter(c => c.parent_id === root.id)
  }));
});

// Category Dropdown Logic (Hover & Click)
const isCategoryMenuOpen = ref(false);
let menuTimeout = null;

const openCategoryMenu = () => {
  if (menuTimeout) clearTimeout(menuTimeout);
  isCategoryMenuOpen.value = true;
};

const closeCategoryMenu = () => {
  menuTimeout = setTimeout(() => {
    isCategoryMenuOpen.value = false;
  }, 150);
};

const toggleCategoryMenu = () => {
  isCategoryMenuOpen.value = !isCategoryMenuOpen.value;
};
</script>

<template>
  <header class="bg-white border-b border-brand-border z-50 relative font-sans">
    <!-- Top Utility Bar -->
    <div class="hidden lg:block border-b border-brand-border bg-white">
      <div class="container mx-auto px-6 md:px-12 flex items-center justify-between h-8 text-[11px] text-brand-secondary">
        <div class="flex items-center gap-5">
          <a href="https://instagram.com" target="_blank" class="hover:text-brand-accent transition-colors flex items-center">
            <Instagram :size="14" />
          </a>
          <a href="https://facebook.com" target="_blank" class="hover:text-brand-accent transition-colors flex items-center">
            <Facebook :size="14" />
          </a>
          <div class="h-3 w-px bg-brand-border mx-1"></div>
          <router-link to="/faq" class="hover:underline">Aide & Contact</router-link>
        </div>
        <div class="flex items-center gap-4">
          <a href="tel:+213550123456" class="hover:underline font-bold text-brand-primary flex items-center gap-1.5">
            <Phone :size="12" />
            +213 (0) 550 12 34 56
          </a>
        </div>
      </div>
    </div>

    <!-- Main Header Area -->
    <div class="container mx-auto px-6 md:px-12 py-4">
      <div class="flex flex-col lg:flex-row lg:items-center gap-4 lg:gap-8">
        
        <!-- Logo -->
        <div class="flex items-center justify-between lg:w-auto">
          <router-link to="/" class="flex flex-col leading-none">
            <span class="text-3xl font-heading font-black tracking-tighter text-brand-primary">
              pexilio<span class="text-brand-accent font-black">quinc</span>
            </span>
          </router-link>
          
          <!-- Mobile triggers -->
          <div class="flex lg:hidden items-center gap-4">
            <button 
              @click="isMobileMenuOpen = !isMobileMenuOpen"
              class="text-brand-primary"
            >
              <Search :size="24" />
            </button>
            <button 
              @click="emit('open-cart')"
              class="relative text-brand-primary"
            >
              <ShoppingCart :size="24" />
              <span 
                v-if="cartCount > 0"
                class="absolute -top-2 -right-2 bg-brand-accent text-white text-[10px] font-bold h-5 w-5 flex items-center justify-center rounded-full"
              >
                {{ cartCount }}
              </span>
            </button>
            <button 
              @click="isMobileMenuOpen = !isMobileMenuOpen"
              class="text-brand-primary"
            >
              <MenuIcon v-if="!isMobileMenuOpen" :size="28" />
              <X v-else :size="28" />
            </button>
          </div>
        </div>

        <!-- Desktop Search & Category -->
        <div class="hidden lg:flex flex-1 items-center gap-2">
          <!-- Shop by Category -->
          <div class="text-[13px] text-brand-secondary flex items-center gap-1 cursor-pointer hover:text-brand-accent whitespace-nowrap group relative">
            Explorer par catégorie
            <ChevronDown :size="14" class="group-hover:rotate-180 transition-transform"/>
          </div>

          <!-- Search Bar -->
          <div class="flex-1 flex max-w-4xl mx-auto ml-4 relative">
            <div class="flex w-full border-2 border-brand-primary rounded-sm overflow-hidden focus-within:ring-2 focus-within:ring-brand-accent/30 transition-shadow">
              <Search class="absolute left-3 top-1/2 -translate-y-1/2 text-brand-secondary" :size="18" />
              <input 
                v-model="searchQuery"
                @keyup.enter="handleSearch"
                type="text" 
                placeholder="Rechercher tout"
                class="w-full py-2.5 pl-10 pr-4 outline-none text-[14px] text-brand-primary bg-white"
              />
              <select 
                v-model="selectedCategory"
                class="hidden md:block bg-brand-border/30 border-l border-brand-border text-[13px] text-brand-secondary outline-none px-4 max-w-[180px] w-auto whitespace-nowrap"
              >
                <option value="">Toutes catégories</option>
                <option v-for="cat in productStore.categories" :key="cat.id" :value="cat.id">
                  {{ cat.name }}
                </option>
              </select>
            </div>
            <button @click="handleSearch" class="bg-brand-accent hover:bg-blue-700 text-white px-8 py-2.5 ml-2 rounded-sm text-[15px] font-bold transition-colors">
              Rechercher
            </button>
          </div>
        </div>

        <!-- Desktop Right Actions -->
        <div class="hidden lg:flex items-center gap-6 text-brand-primary">
          <!-- Quick Search Icon -->
          <button @click="() => { /* Smooth focus onto search bar */ document.querySelector('input[type=text]')?.focus() }" class="hover:text-brand-accent transition-colors">
            <Search :size="24" />
          </button>

          <!-- Notifications/Alerts -->
          <button class="hover:text-brand-accent transition-colors"><Bell :size="24" /></button>
          
          <!-- Cart -->
          <button 
            @click="emit('open-cart')"
            class="relative hover:text-brand-accent transition-colors"
          >
            <ShoppingCart :size="24" />
            <span 
              v-if="cartCount > 0"
              class="absolute -top-2 -right-2 bg-brand-accent text-white text-[10px] font-bold h-5 w-5 flex items-center justify-center rounded-full"
            >
              {{ cartCount }}
            </span>
          </button>
        </div>
      </div>

      <!-- Mobile Search Overlay -->
      <div v-if="isMobileMenuOpen" class="lg:hidden pb-6 pt-4 space-y-4">
        <div class="flex w-full border-2 border-brand-primary rounded-sm overflow-hidden relative">
            <Search class="absolute left-3 top-1/2 -translate-y-1/2 text-brand-secondary" :size="18" />
            <input 
              v-model="searchQuery"
              @keyup.enter="handleSearch"
              type="text" 
              placeholder="Rechercher tout"
              class="w-full py-3 pl-10 pr-4 outline-none text-[14px] text-brand-primary bg-white"
            />
        </div>
        <div class="flex gap-2">
            <select 
              v-model="selectedCategory"
              class="bg-brand-border/30 border border-brand-border rounded-sm text-[13px] text-brand-secondary outline-none p-3 w-1/2"
            >
              <option value="">Toutes catégories</option>
              <option v-for="cat in productStore.categories" :key="cat.id" :value="cat.id">
                {{ cat.name }}
              </option>
            </select>
            <button @click="handleSearch" class="w-1/2 bg-brand-accent text-white py-3 rounded-sm font-bold">Rechercher</button>
        </div>

        <nav class="flex flex-col gap-2 pt-4 border-t border-brand-border">
          <router-link to="/" @click="isMobileMenuOpen = false" class="py-2 text-[15px] hover:underline text-brand-primary">Accueil</router-link>
          <router-link to="/products" @click="isMobileMenuOpen = false" class="py-2 text-[15px] hover:underline text-brand-primary">Boutique</router-link>
          
          <template v-if="productStore.categories.length > 0">
              <router-link 
                v-for="cat in productStore.categories.slice(0, 4)" 
                :key="cat.id" 
                :to="{ name: 'Products', query: { category: cat.id } }"
                @click="isMobileMenuOpen = false" 
                class="py-2 pl-4 text-[14px] hover:underline text-brand-secondary"
              >
                {{ cat.name }}
              </router-link>
          </template>
        </nav>
      </div>
    </div>
    
    <div class="hidden lg:block border-t border-brand-border border-b border-brand-border shadow-sm">
        <div class="container mx-auto px-6 md:px-12 flex items-center justify-center gap-6 lg:gap-10 h-14 text-[14px] font-bold text-brand-primary relative">
            <router-link to="/" class="hover:text-brand-accent transition-colors py-2 border-b-2 border-transparent" :class="{ 'border-brand-accent text-brand-accent': $route.path === '/' }">Accueil</router-link>
            
            <!-- Dynamic Categories Dropdown (Custom Hover + Click) -->
            <div 
              class="relative h-full"
              @mouseenter="openCategoryMenu"
              @mouseleave="closeCategoryMenu"
            >
              <button 
                @click="toggleCategoryMenu"
                class="inline-flex items-center gap-1 hover:text-brand-accent h-full py-2 border-b-2 border-transparent transition-colors focus:outline-none"
                :class="{ 'text-brand-accent border-brand-accent': isCategoryMenuOpen }"
              >
                Catégories
                <ChevronDown :size="16" class="transition-transform duration-300" :class="{ 'rotate-180': isCategoryMenuOpen }" />
              </button>

              <transition
                enter-active-class="transition duration-150 ease-out"
                enter-from-class="transform scale-95 opacity-0 -translate-y-2"
                enter-to-class="transform scale-100 opacity-100 translate-y-0"
                leave-active-class="transition duration-100 ease-in"
                leave-from-class="transform scale-100 opacity-100 translate-y-0"
                leave-to-class="transform scale-95 opacity-0 -translate-y-2"
              >
                <div 
                  v-if="isCategoryMenuOpen"
                  class="absolute left-0 mt-0 w-72 origin-top-left bg-white border border-brand-border shadow-md rounded-b-sm overflow-visible focus:outline-none z-[100]"
                >
                  <div class="p-2 grid grid-cols-1">
                    <div 
                      v-for="parent in nestedCategories" 
                      :key="parent.id"
                      class="group/item relative"
                    >
                      <router-link
                        :to="{ name: 'Products', query: { category: parent.id } }"
                        @click="isCategoryMenuOpen = false"
                        class="group flex w-full items-center justify-between p-3 text-[13px] font-medium transition-all text-brand-primary hover:bg-[#f7f7f7] hover:text-brand-accent border-l-4 border-transparent hover:border-brand-accent"
                      >
                        <span class="flex items-center">
                          {{ parent.name }}
                        </span>
                        <ChevronRight v-if="parent.children && parent.children.length > 0" :size="14" class="text-slate-400 group-hover/item:text-brand-accent transition-colors" />
                      </router-link>

                      <!-- Nested Submenu (eBay Style) -->
                      <div 
                        v-if="parent.children && parent.children.length > 0"
                        class="absolute left-[calc(100%-1px)] top-[-1px] w-72 bg-white border border-brand-border shadow-md rounded-r-sm p-4 opacity-0 invisible group-hover/item:opacity-100 group-hover/item:visible transition-all duration-150 z-[110] min-h-[101%]"
                      >
                        <h4 class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-4 pb-2 border-b border-slate-50">{{ parent.name }}</h4>
                        <div class="space-y-1">
                          <router-link
                            v-for="child in parent.children"
                            :key="child.id"
                            :to="{ name: 'Products', query: { category: child.id } }"
                            @click="isCategoryMenuOpen = false"
                            class="flex w-full items-center py-2 px-1 text-[13px] text-brand-primary hover:text-brand-accent hover:underline decoration-brand-accent/30 underline-offset-4"
                          >
                            {{ child.name }}
                          </router-link>
                        </div>
                      </div>
                    </div>
                    
                    <div class="border-t border-brand-border mt-1 pt-1">
                      <router-link
                        to="/products"
                        @click="isCategoryMenuOpen = false"
                        class="group flex w-full items-center justify-center p-3 text-[12px] font-bold text-brand-accent hover:underline"
                      >
                        Afficher toutes les catégories
                      </router-link>
                    </div>
                  </div>
                </div>
              </transition>
            </div>

            <router-link to="/products" class="hover:text-brand-accent transition-colors py-2 border-b-2 border-transparent" :class="{ 'border-brand-accent text-brand-accent': $route.path === '/products' }">Boutique</router-link>
            <router-link to="/about" class="hover:text-brand-accent transition-colors py-2 border-b-2 border-transparent" :class="{ 'border-brand-accent text-brand-accent': $route.path === '/about' }">À Propos</router-link>
            <router-link to="/contact" class="hover:text-brand-accent transition-colors py-2 border-b-2 border-transparent" :class="{ 'border-brand-accent text-brand-accent': $route.path === '/contact' }">Contactez-nous</router-link>
        </div>
    </div>
  </header>
</template>
