<template>
  <div class="space-y-8 max-w-7xl mx-auto">
    <!-- Welcome Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 animate-in fade-in slide-in-from-top-10 duration-700">
      <div>
        <h2 class="text-3xl font-bold text-app-foreground tracking-tight">System Dashboard</h2>
        <p class="text-slate-500 dark:text-slate-400 mt-1">Real-time overview of your Furniture Hardware performance.</p>
      </div>
      <div class="flex items-center gap-3">
        <div class="flex -space-x-2">
          <div v-for="i in 3" :key="i" class="h-8 w-8 rounded-full border-2 border-app-bg bg-app-card flex items-center justify-center text-[10px] font-bold text-slate-500 shadow-sm">
            {{ ['JD', 'AS', 'MK'][i-1] }}
          </div>
        </div>
        <span class="text-xs text-slate-500 font-medium">+2 other admins active</span>
      </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <div 
        v-for="(stat, index) in computedStats" 
        :key="stat.label"
        class="bg-app-card border border-app-border p-6 rounded-2xl hover:border-app-accent/30 transition-all duration-300 group cursor-default shadow-sm"
        :class="`animate-in fade-in slide-in-from-bottom-${10 + index * 10} duration-700`"
      >
        <div class="flex items-center justify-between mb-4">
          <div :class="`p-2.5 rounded-xl ${stat.color} bg-opacity-10 text-xs font-bold ${stat.textColor} uppercase tracking-widest`">
            {{ stat.label }}
          </div>
          <div :class="`p-2 rounded-lg bg-slate-500/5 text-slate-500 group-hover:${stat.textColor} transition-colors`">
            <component :is="stat.icon" class="h-4 w-4" />
          </div>
        </div>
        <div class="space-y-1">
          <p class="text-2xl font-bold text-app-foreground tracking-tight">{{ stat.value }}</p>
          <div class="flex items-center justify-between">
            <div v-if="stat.trend" :class="`flex items-center gap-1 text-[10px] font-bold ${stat.trend > 0 ? 'text-emerald-500' : 'text-rose-500'}`">
              {{ stat.trend > 0 ? '+' : '' }}{{ stat.trend }}% vs last month
            </div>
            <div v-else class="text-[10px] text-slate-500 font-medium">Auto-synced data</div>
          </div>
        </div>
        <div class="mt-4 pt-4 border-t border-app-border">
           <div class="h-1 w-full bg-slate-200 dark:bg-slate-800 rounded-full overflow-hidden">
             <div :class="`h-full ${stat.bgColor}`" :style="{ width: (stat.progress || 100) + '%' }"></div>
           </div>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <!-- Recent Activity / Orders (WordPress Style Meta-Box) -->
      <div class="lg:col-span-2 bg-app-card rounded-3xl overflow-hidden border border-app-border flex flex-col min-h-[450px] shadow-sm">
        <div class="px-6 py-5 border-b border-app-border flex items-center justify-between bg-slate-500/5">
          <div class="flex items-center gap-3">
             <div class="h-8 w-1 bg-app-accent rounded-full"></div>
             <h3 class="text-sm font-bold text-app-foreground uppercase tracking-widest">Recent Orders</h3>
          </div>
          <RouterLink to="/orders" class="px-4 py-2 rounded-xl bg-slate-500/10 hover:bg-slate-500/20 border border-app-border text-[10px] font-bold text-slate-500 hover:text-app-foreground transition-all uppercase tracking-wider">
            View All
          </RouterLink>
        </div>
        <div class="flex-1 overflow-x-auto scrollbar-hide">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-slate-500/5 border-b border-app-border">
                <th class="px-6 py-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest">ID</th>
                <th class="px-6 py-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Client</th>
                <th class="px-6 py-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Statut</th>
                <th class="px-6 py-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest text-right">Montant</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-app-border">
              <tr v-if="orderStore.loading" class="animate-pulse">
                <td colspan="4" class="px-6 py-12 text-center text-slate-500 text-xs italic tracking-widest">Loading system data...</td>
              </tr>
              <tr v-else v-for="order in computedRecentOrders" :key="order.id" class="hover:bg-app-accent/5 transition-all group cursor-default">
                <td class="px-6 py-5">
                   <span class="px-2 py-1 rounded bg-app-bg text-app-accent font-mono text-[10px] font-bold border border-app-border">#{{ order.id }}</span>
                </td>
                <td class="px-6 py-5">
                  <div class="flex items-center gap-3">
                    <div class="h-8 w-8 rounded-lg bg-app-bg border border-app-border flex items-center justify-center text-[10px] font-bold text-slate-500 uppercase">
                      {{ (order.customer_name || order.customer?.name || 'G').split(' ').map(n => n[0]).join('').substring(0, 2) }}
                    </div>
                    <div class="flex flex-col">
                      <span class="text-sm font-bold text-app-foreground group-hover:text-app-accent transition-colors">{{ order.customer_name || order.customer?.name || 'Guest Customer' }}</span>
                      <span class="text-[9px] text-slate-500 font-medium uppercase">{{ formatDate(order.created_at) }}</span>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-5">
                  <span :class="`px-2.5 py-1.5 rounded-lg text-[9px] font-bold uppercase tracking-widest border border-opacity-20 ${statusStyles[order.status] || statusStyles['pending']}`">
                    {{ order.status }}
                  </span>
                </td>
                <td class="px-6 py-5 text-right font-mono">
                   <span class="text-sm font-bold text-app-foreground">{{ formatPrice(order.total_price) }}</span>
                   <span class="ml-1 text-[9px] text-slate-500 font-bold uppercase">DA</span>
                </td>
              </tr>
            </tbody>
          </table>
          <div v-if="!orderStore.loading && computedRecentOrders.length === 0" class="flex flex-col items-center justify-center p-20 text-slate-500">
            <div class="p-6 rounded-full bg-slate-500/10 mb-6 border border-app-border">
               <ShoppingCart class="h-10 w-10 opacity-10" />
            </div>
            <p class="text-xs uppercase font-bold tracking-[0.2em] text-slate-600">No recent orders</p>
          </div>
        </div>
      </div>

      <!-- Quick Actions / System Pulse (WordPress Meta-Box) -->
      <div class="flex flex-col gap-6">
        <div class="bg-app-card p-6 rounded-3xl border border-app-border shadow-sm space-y-6">
          <div class="flex items-center gap-3">
             <div class="h-6 w-1 bg-emerald-500 rounded-full"></div>
             <h3 class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">System Pulse</h3>
          </div>
          
          <div class="space-y-4">
            <div v-for="item in pulseItems" :key="item.label" class="group flex items-center justify-between p-4 rounded-2xl bg-slate-500/5 border border-app-border hover:border-app-accent/30 transition-all">
              <div class="flex items-center gap-3">
                <div :class="`h-9 w-9 rounded-xl flex items-center justify-center ${item.color} bg-opacity-10 border border-app-border`">
                   <component :is="item.icon" :class="`h-4 w-4 ${item.textColor}`" />
                </div>
                <div>
                  <p class="text-xs font-bold text-app-foreground">{{ item.label }}</p>
                  <p class="text-[9px] text-slate-500 uppercase font-bold tracking-wider">{{ item.sub }}</p>
                </div>
              </div>
              <div class="text-right">
                <p class="text-xs font-bold text-app-foreground font-mono">{{ item.value }}</p>
                <div v-if="item.change" class="flex items-center justify-end text-[9px] text-emerald-500 font-bold">
                  {{ item.change > 0 ? '+' : '' }}{{ item.change }}%
                </div>
              </div>
            </div>
          </div>

          <button class="w-full py-4 rounded-2xl bg-app-accent hover:opacity-90 text-white text-[10px] uppercase font-bold tracking-[0.2em] transition-all shadow-lg flex items-center justify-center gap-3 group">
            System Report
            <ArrowRight class="h-3 w-3 group-hover:translate-x-1 transition-transform" />
          </button>
        </div>

        <div class="bg-app-card p-5 rounded-2xl border border-app-border border-dashed flex items-center justify-between group cursor-pointer hover:bg-slate-500/5 transition-all">
           <div class="flex items-center gap-3">
              <Settings class="h-4 w-4 text-slate-500 group-hover:rotate-90 transition-transform duration-300" />
              <span class="text-xs font-bold text-slate-500 uppercase tracking-widest">Settings</span>
           </div>
           <ChevronRight class="h-4 w-4 text-slate-400" />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted } from 'vue'
import { useOrderStore } from '@/stores/orders'
import { useProductStore } from '@/stores/products'
import { 
  Users, 
  Package, 
  ShoppingCart, 
  DollarSign, 
  TrendingUp, 
  TrendingDown,
  ArrowUpRight,
  ArrowRight,
  Globe,
  Settings,
  ShieldCheck
} from 'lucide-vue-next'

const orderStore = useOrderStore()
const productStore = useProductStore()

onMounted(() => {
  orderStore.fetchOrders()
  productStore.fetchProducts()
})

const formatPrice = (price) => {
  return parseFloat(price || 0).toLocaleString('fr-DZ', { minimumFractionDigits: 2 })
}

const formatDate = (dateString) => {
  if (!dateString) return ''
  return new Date(dateString).toLocaleDateString('fr-DZ', {
    day: '2-digit', month: 'short', year: 'numeric'
  })
}

const computedStats = computed(() => {
  const activeOrders = orderStore.orders.filter(o => o.status !== 'cancelled')
  const revenue = activeOrders.reduce((sum, o) => sum + parseFloat(o.total_price || 0), 0)
  
  return [
    { label: 'Total Revenue', value: `${formatPrice(revenue)} DA`, progress: 75, icon: DollarSign, color: 'bg-emerald-500', textColor: 'text-emerald-400', bgColor: 'bg-emerald-500' },
    { label: 'Active Products', value: productStore.products.length, progress: 60, icon: Package, color: 'bg-blue-500', textColor: 'text-blue-400', bgColor: 'bg-blue-500' },
    { label: 'Total Sales', value: activeOrders.length, progress: 45, icon: ShoppingCart, color: 'bg-purple-500', textColor: 'text-purple-400', bgColor: 'bg-purple-500' },
    { label: 'Site Traffic', value: 'Tracking via API', progress: 0, icon: Globe, color: 'bg-amber-500', textColor: 'text-amber-400', bgColor: 'bg-amber-500' },
  ]
})

const computedRecentOrders = computed(() => {
  return orderStore.orders.slice(0, 5)
})

const statusStyles = {
  pending: 'bg-amber-500/10 text-amber-500 border border-amber-500/20',
  confirmed: 'bg-blue-500/10 text-blue-500 border border-blue-500/20',
  shipped: 'bg-purple-500/10 text-purple-500 border border-purple-500/20',
  delivered: 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20',
}

const pulseItems = [
  { label: 'Storage Health', sub: 'Server Cluster A', value: '98%', change: 0.2, icon: ShieldCheck, color: 'bg-emerald-500', textColor: 'text-emerald-400' },
  { label: 'API Latency', sub: 'Region: ME-South', value: '42ms', change: 1.4, icon: Settings, color: 'bg-blue-500', textColor: 'text-blue-400' },
  { label: 'Active Admins', sub: 'Across 3 Sessions', value: '05', change: 20, icon: Users, color: 'bg-purple-500', textColor: 'text-purple-400' },
]
</script>
