<template>
  <div class="flex h-screen overflow-hidden">
    <!-- Persistent Sidebar (Remains Dark like WordPress) -->
    <aside 
      class="hidden lg:flex lg:flex-col bg-sidebar-bg border-r border-white/5 transition-all duration-300 shadow-2xl z-50 overflow-hidden"
      :class="{ 'w-64': !isCollapsed, 'w-20': isCollapsed }"
    >
      <div class="h-20 px-6 flex items-center gap-3 border-b border-white/5 bg-sidebar-bg">
        <div class="h-9 w-9 bg-sidebar-active-bg rounded-lg flex items-center justify-center flex-shrink-0 shadow-lg shadow-sidebar-active-bg/20">
          <LayoutDashboard class="h-5 w-5 text-sidebar-active" />
        </div>
        <div v-if="!isCollapsed" class="flex flex-col whitespace-nowrap animate-in fade-in slide-in-from-left-4">
          <span class="font-black text-xs uppercase tracking-[0.3em] text-white">QUINC-TECH</span>
          <span class="text-[9px] font-bold text-sidebar-foreground uppercase tracking-widest">Admin Panel</span>
        </div>
      </div>

      <nav class="flex-1 px-3 space-y-1.5 py-6 overflow-y-auto scrollbar-hide">
        <RouterLink 
          v-for="item in menuItems" 
          :key="item.name"
          :to="item.to"
          class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all group relative border border-transparent"
          :class="[
            $route.name === item.name 
              ? 'bg-sidebar-active-bg text-sidebar-active shadow-xl shadow-sidebar-active-bg/20' 
              : 'text-sidebar-foreground hover:text-white hover:bg-sidebar-hover'
          ]"
        >
          <component :is="item.icon" class="h-4 w-4 transition-transform group-hover:scale-110" />
          <span v-if="!isCollapsed" class="text-xs font-bold uppercase tracking-widest">{{ item.label }}</span>
          
          <!-- Active Indicator -->
          <div v-if="$route.name === item.name && !isCollapsed" class="absolute right-2 h-1.5 w-1.5 rounded-full bg-white shadow-lg"></div>
        </RouterLink>
      </nav>

      <div class="p-4 border-t border-white/5">
        <button 
          @click="isCollapsed = !isCollapsed"
          class="w-full flex items-center justify-center h-10 rounded-lg hover:bg-white/5 text-sidebar-foreground hover:text-white transition-all shadow-inner"
        >
          <component :is="isCollapsed ? ChevronRight : ChevronLeft" class="h-4 w-4" />
        </button>
      </div>
    </aside>

    <!-- Mobile Drawer (Conditional) -->
    <Transition name="slide">
      <div 
        v-if="isMobileMenuOpen" 
        class="fixed inset-0 z-60 lg:hidden"
      >
        <div class="absolute inset-0 bg-slate-950/90 backdrop-blur-md" @click="isMobileMenuOpen = false"></div>
        <aside class="absolute left-0 top-0 bottom-0 w-72 bg-slate-950 border-r border-white/5 flex flex-col shadow-2xl">
          <div class="h-20 px-6 flex items-center justify-between border-b border-white/5">
            <div class="flex items-center gap-3">
              <div class="h-9 w-9 bg-blue-600 rounded-lg flex items-center justify-center">
                <LayoutDashboard class="h-5 w-5 text-white" />
              </div>
              <span class="font-black text-xs uppercase tracking-[0.3em] text-white">QUINC-TECH</span>
            </div>
            <button @click="isMobileMenuOpen = false" class="p-2 rounded-lg bg-slate-900 border border-white/5 text-slate-400">
              <X class="h-4 w-4" />
            </button>
          </div>
          <nav class="flex-1 p-4 space-y-2">
            <RouterLink 
              v-for="item in menuItems" 
              :key="item.name"
              :to="item.to"
              @click="isMobileMenuOpen = false"
              class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all border border-transparent"
              :class="[
                $route.name === item.name 
                  ? 'bg-blue-600 text-white shadow-xl shadow-blue-600/20' 
                  : 'text-slate-500 hover:bg-slate-900'
              ]"
            >
              <component :is="item.icon" class="h-5 w-5" />
              <span class="text-sm font-bold uppercase tracking-widest">{{ item.label }}</span>
            </RouterLink>
          </nav>
        </aside>
      </div>
    </Transition>

    <!-- Main Content AREA -->
    <main class="flex-1 flex flex-col min-w-0 overflow-hidden relative bg-app-bg text-app-foreground">
      <!-- Topbar -->
      <header class="h-20 bg-white border-b border-app-border px-8 flex items-center justify-between z-40">
        <div class="flex items-center gap-4">
          <button @click="isMobileMenuOpen = true" class="lg:hidden p-2 rounded-lg bg-slate-100 border border-app-border">
            <Menu class="h-5 w-5" />
          </button>
          <div class="flex flex-col">
            <h1 class="text-sm font-bold uppercase tracking-[0.2em] flex items-center gap-2">
              <div class="h-1.5 w-1.5 rounded-full bg-app-accent"></div>
              {{ currentRouteLabel }}
            </h1>
            <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">Control Center / {{ currentRouteLabel }}</p>
          </div>
        </div>

        <div class="flex items-center gap-6">

          <!-- Stats badge (Simplified) -->
          <div class="hidden md:flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-500/5 text-slate-500 border border-app-border text-[9px] font-bold uppercase tracking-widest">
            System Online
          </div>

          <!-- User Menu -->
          <div class="flex items-center gap-4 border-l border-app-border pl-6">
            <div class="text-right hidden sm:block">
              <p class="text-[10px] font-black uppercase tracking-widest text-app-foreground">{{ authStore.user?.name || 'Administrator' }}</p>
              <p class="text-[8px] text-slate-500 font-bold uppercase tracking-widest mt-0.5">Admin Panel</p>
            </div>
            <div class="h-9 w-9 rounded-full bg-slate-500/10 border border-app-border flex items-center justify-center overflow-hidden transition-all group cursor-pointer hover:border-app-accent">
              <User class="h-4 w-4 text-slate-400 group-hover:text-app-accent transition-colors" />
            </div>
            <button @click="handleLogout" class="p-2 rounded-lg hover:bg-rose-500/10 text-slate-400 hover:text-rose-600 transition-all">
              <LogOut class="h-4 w-4" />
            </button>
          </div>
        </div>
      </header>

      <!-- Content -->
      <div class="flex-1 overflow-y-auto p-6 md:p-8 custom-scrollbar relative">
        
        <RouterView v-slot="{ Component }">
          <Transition name="fade" mode="out-in">
            <component :is="Component" />
          </Transition>
        </RouterView>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { 
  LayoutDashboard, 
  Package, 
  FolderTree, 
  ShoppingCart, 
  Users, 
  Settings, 
  ChevronLeft, 
  ChevronRight,
  LogOut,
  User,
  Menu,
  X,
  Bell,
  MessageSquare,
} from 'lucide-vue-next'

const route = useRoute()
const router = useRouter()
const authStore = useAuthStore()

const isCollapsed = ref(false)
const isMobileMenuOpen = ref(false)

const menuItems = [
  { name: 'Dashboard', label: 'Overview', to: '/', icon: LayoutDashboard },
  { name: 'Categories', label: 'Categories', to: '/categories', icon: FolderTree },
  { name: 'Products', label: 'Products', to: '/products', icon: Package },
  { name: 'Orders', label: 'Orders', to: '/orders', icon: ShoppingCart },
  { name: 'Messages', label: 'Messages', to: '/messages', icon: MessageSquare },
]

const currentRouteLabel = computed(() => {
  const item = menuItems.find(i => i.name === route.name)
  return item ? item.label : 'Dashboard'
})

const handleLogout = async () => {
  await authStore.logout()
}
</script>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
  width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
  background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
  background: #ccd0d4;
  border-radius: 10px;
}

.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.2s ease, transform 0.2s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
  transform: translateY(10px);
}

.slide-enter-active,
.slide-leave-active {
  transition: transform 0.3s ease;
}
.slide-enter-from,
.slide-leave-to {
  transform: translateX(-100%);
}
</style>
