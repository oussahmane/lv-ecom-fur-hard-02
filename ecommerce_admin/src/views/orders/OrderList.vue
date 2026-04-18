<template>
  <div class="space-y-6 max-w-7xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div>
        <h2 class="text-3xl font-bold text-app-foreground tracking-tight">Order management</h2>
        <p class="text-slate-500 dark:text-slate-400 mt-1">Track and process customer orders in real-time.</p>
      </div>
      <div class="flex items-center gap-3">
        <div class="px-4 py-2 rounded-xl bg-app-accent/10 border border-app-accent/20 text-app-accent text-sm font-bold animate-pulse">
           {{ activeOrdersCount }} Processing
        </div>
      </div>
    </div>

    <!-- Filters -->
    <div class="bg-app-card p-4 rounded-2xl border border-app-border flex flex-col md:flex-row gap-4 items-center overflow-x-auto scrollbar-hide shadow-sm">
      <div class="flex items-center gap-2 p-1 bg-slate-500/5 rounded-xl border border-app-border">
        <button 
          v-for="status in statuses" 
          :key="status.value"
          @click="statusFilter = status.value"
          :class="[
            'px-5 py-2 rounded-lg text-[10px] font-bold uppercase tracking-widest transition-all',
            statusFilter === status.value 
              ? 'bg-app-accent text-white shadow-lg' 
              : 'text-slate-500 hover:text-app-foreground'
          ]"
        >
          {{ status.label }}
        </button>
      </div>
      <div class="hidden md:block h-6 w-px bg-app-border mx-2"></div>
      <div class="relative flex-1">
        <Search class="absolute left-4 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-500" />
        <input 
          v-model="searchQuery"
          type="text" 
          placeholder="Search by customer or ID..."
          class="w-full pl-12 pr-4 py-3 bg-slate-500/5 border border-app-border rounded-xl text-app-foreground focus:border-app-accent/50 focus:ring-0 outline-none placeholder:text-slate-600 text-xs font-medium"
        >
      </div>
    </div>

    <!-- Table -->
    <div class="bg-app-card rounded-3xl border border-app-border overflow-hidden shadow-sm">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-slate-500/5 border-b border-app-border">
              <th class="px-6 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Order Ref</th>
              <th class="px-6 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Customer Details</th>
              <th class="px-6 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Date</th>
              <th class="px-6 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Total</th>
              <th class="px-6 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] text-center">Status</th>
              <th class="px-6 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-app-border">
            <tr 
              v-for="order in filteredOrders" 
              :key="order.id"
              class="hover:bg-app-accent/5 transition-all group cursor-pointer"
              @click="viewOrder(order)"
            >
              <td class="px-6 py-6">
                <span class="px-2 py-1 rounded bg-app-bg text-app-accent font-mono text-[10px] font-bold border border-app-border tracking-wider group-hover:border-app-accent/30 transition-all">#{{ order.id }}</span>
              </td>
              <td class="px-6 py-6 font-mono">
                <div class="flex items-center gap-4">
                  <div class="h-10 w-10 rounded-xl bg-app-bg border border-app-border flex items-center justify-center text-[10px] font-bold text-slate-500 uppercase tracking-tighter">
                    {{ (order.customer_name || order.customer?.name || 'G').split(' ').map(n => n[0]).join('').substring(0, 2) }}
                  </div>
                  <div class="flex flex-col">
                    <p class="text-sm font-bold text-app-foreground group-hover:text-app-accent transition-colors tracking-tight">{{ order.customer_name || order.customer?.name || 'Guest Customer' }}</p>
                    <div class="flex items-center gap-2 mt-1">
                      <span class="text-[9px] text-slate-500 font-bold uppercase tracking-widest">{{ order.items?.length || 0 }} Items</span>
                      <span v-if="order.city" class="text-[9px] text-slate-400">•</span>
                      <p v-if="order.city" class="text-[9px] text-slate-500 font-bold uppercase tracking-widest">{{ order.city }}</p>
                      <MapPin v-if="extractCoordinates(order.shipping_address || order.address)" class="h-2.5 w-2.5 text-app-accent opacity-60 ml-1" />
                    </div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-6">
                <p class="text-xs text-slate-500 font-bold uppercase tracking-widest">{{ formatDate(order.created_at) }}</p>
              </td>
              <td class="px-6 py-6">
                <div class="flex items-baseline gap-1">
                   <p class="text-sm font-bold text-app-foreground">{{ formatPrice(order.total_price) }}</p>
                   <span class="text-[9px] text-slate-500 font-bold uppercase">DA</span>
                </div>
              </td>
              <td class="px-6 py-6 text-center">
                <span :class="`px-3 py-1.5 rounded-lg text-[9px] font-bold uppercase tracking-[0.15em] border border-opacity-30 shadow-sm ${statusStyles[order.status]}`">
                  {{ order.status }}
                </span>
              </td>
              <td class="px-6 py-6" @click.stop>
                <div class="flex items-center justify-end gap-3">
                  <button @click="viewOrder(order)" class="p-2.5 rounded-xl bg-app-bg hover:bg-slate-500/10 border border-app-border text-app-accent transition-all hover:scale-105 active:scale-95" title="View details">
                    <Eye class="h-4 w-4" />
                  </button>
                  <select 
                    @change="updateStatus(order, $event.target.value)"
                    class="bg-app-bg border border-app-border text-[9px] font-bold uppercase tracking-widest text-slate-500 rounded-xl px-3 py-2.5 focus:border-app-accent outline-none transition-all cursor-pointer hover:bg-slate-500/5"
                  >
                    <option value="" disabled selected>STATUS</option>
                    <option v-for="s in statusOptions" :key="s" :value="s">{{ s.toUpperCase() }}</option>
                  </select>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      <div v-if="!orderStore.loading && filteredOrders.length === 0" class="flex flex-col items-center justify-center p-32 text-slate-500">
        <div class="h-20 w-20 rounded-full bg-slate-500/5 flex items-center justify-center mb-6 border border-app-border">
          <ShoppingCart class="h-10 w-10 opacity-10" />
        </div>
        <h3 class="text-xs font-bold text-slate-500 uppercase tracking-[0.3em]">No orders found</h3>
        <p class="text-[10px] text-slate-600 mt-2 uppercase font-medium">Try adjusting your filters</p>
      </div>
    </div>

    <!-- Order Detail Modal -->
    <div v-if="selectedOrder" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm animate-in fade-in duration-300">
      <div class="bg-app-card w-full max-w-2xl rounded-3xl overflow-hidden border border-app-border shadow-2xl flex flex-col max-h-[90vh] animate-in zoom-in-95 duration-300">
        <!-- Modal Header -->
        <div class="p-6 border-b border-app-border flex items-center justify-between bg-slate-500/5">
          <div>
            <div class="flex items-center gap-2">
              <h3 class="text-xl font-bold text-app-foreground">Order #{{ selectedOrder.id }}</h3>
              <span :class="`px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-tight shadow-sm border border-opacity-30 ${statusStyles[selectedOrder.status]}`">
                  {{ selectedOrder.status }}
              </span>
            </div>
            <p class="text-xs text-slate-500 flex items-center gap-2 mt-1">
              <Clock class="h-3 w-3" />
              Placed on {{ formatDate(selectedOrder.created_at) }}
            </p>
          </div>
          <button @click="selectedOrder = null" class="h-10 w-10 rounded-xl bg-app-bg hover:bg-slate-500/10 text-slate-500 hover:text-app-foreground transition-all flex items-center justify-center border border-app-border group">
            <X class="h-5 w-5 group-hover:rotate-90 transition-transform duration-300" />
          </button>
        </div>

        <!-- Modal Body -->
        <div class="p-0 overflow-y-auto scrollbar-hide flex-1">
          <!-- Order Metadata (WordPress Style) -->
          <div class="grid grid-cols-1 md:grid-cols-2">
            <!-- Left Column: Customer & Billing -->
            <div class="p-8 border-r border-app-border space-y-6">
              <div>
                <h4 class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] mb-4 flex items-center gap-2">
                  <User class="h-3 w-3 text-app-accent" />
                  Customer Information
                </h4>
                <div class="space-y-4">
                  <div class="flex flex-col gap-1">
                    <span class="text-[10px] text-slate-500 font-medium">Full Name</span>
                    <span class="text-sm font-bold text-app-foreground">{{ selectedOrder.customer_name || selectedOrder.customer?.name || 'Guest Customer' }}</span>
                  </div>
                  <div class="flex flex-col gap-1">
                    <span class="text-[10px] text-slate-500 font-medium">Email</span>
                    <span class="text-sm text-slate-500 dark:text-slate-300 font-medium">{{ selectedOrder.customer_email || selectedOrder.customer?.email || 'N/A' }}</span>
                  </div>
                  <div class="flex flex-col gap-1">
                    <span class="text-[10px] text-slate-500 font-medium">Phone Number</span>
                    <span class="text-sm text-app-accent font-bold font-mono">{{ selectedOrder.customer_phone || selectedOrder.customer?.phone || 'N/A' }}</span>
                  </div>
                </div>
              </div>

              <div class="pt-6 border-t border-app-border">
                <h4 class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] mb-4 flex items-center gap-2">
                  <Package class="h-3 w-3 text-purple-500" />
                  Order Details
                </h4>
                <div class="grid grid-cols-2 gap-4">
                  <div class="bg-slate-500/5 p-3 rounded-xl border border-app-border">
                    <span class="block text-[9px] text-slate-500 uppercase font-bold mb-1">Items</span>
                    <span class="text-sm font-bold text-app-foreground">{{ selectedOrder.items?.length || 0 }}</span>
                  </div>
                  <div class="bg-slate-500/5 p-3 rounded-xl border border-app-border">
                    <span class="block text-[9px] text-slate-500 uppercase font-bold mb-1">City</span>
                    <span class="text-sm font-bold text-app-foreground uppercase">{{ selectedOrder.city || 'Alger' }}</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Right Column: Shipping & Map -->
            <div class="p-8 bg-slate-500/5 flex flex-col">
              <h4 class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] mb-4 flex items-center gap-2">
                <Globe class="h-3 w-3 text-orange-500" />
                Shipping & Location
              </h4>
              
              <div class="flex-1 space-y-6">
                <div class="flex flex-col gap-2">
                  <span class="text-[10px] text-slate-500 font-medium">Delivery Address</span>
                  <div class="p-4 rounded-xl bg-app-bg border border-app-border text-sm text-app-foreground leading-relaxed min-h-[80px]">
                    {{ selectedOrder.shipping_address || selectedOrder.address || 'Address not specified' }}
                  </div>
                </div>

                <!-- Coordination / GPS Block -->
                <div v-if="extractCoordinates(selectedOrder.shipping_address || selectedOrder.address)" class="space-y-3">
                  <div class="flex items-center justify-between">
                    <span class="text-[10px] text-slate-500 font-medium">GPS Coordinates</span>
                    <span class="px-2 py-0.5 rounded text-[9px] font-bold bg-emerald-500/10 text-emerald-600 dark:text-emerald-500 border border-emerald-500/20">VALID</span>
                  </div>
                  
                  <div class="flex items-center gap-3 p-4 rounded-2xl bg-app-accent/5 border border-app-accent/10 group hover:border-app-accent/30 transition-all">
                    <div class="h-10 w-10 rounded-xl bg-app-accent/10 flex items-center justify-center text-app-accent">
                      <MapPin class="h-5 w-5" />
                    </div>
                    <div class="flex-1 min-w-0">
                      <p class="text-[10px] text-slate-500 font-bold uppercase truncate">Emplacement Précis</p>
                      <p class="text-xs font-mono text-app-accent truncate">{{ extractCoordinates(selectedOrder.shipping_address || selectedOrder.address).lat }}, {{ extractCoordinates(selectedOrder.shipping_address || selectedOrder.address).lng }}</p>
                    </div>
                  </div>

                  <a 
                    :href="getMapUrl(selectedOrder.shipping_address || selectedOrder.address)" 
                    target="_blank"
                    class="flex items-center justify-center gap-3 w-full py-4 px-6 rounded-2xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold uppercase transition-all shadow-xl shadow-blue-600/20 group"
                  >
                    Google Maps
                    <ChevronRight class="h-4 w-4 group-hover:translate-x-1 transition-transform" />
                  </a>
                </div>
                
                <div v-else class="p-4 rounded-xl border border-dashed border-app-border flex flex-col items-center justify-center gap-2">
                  <MapPin class="h-5 w-5 text-slate-400" />
                  <p class="text-[10px] text-slate-600 font-bold uppercase">No GPS coordinates available</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Items Table (Full Width) -->
          <div class="px-8 pb-8 pt-4">
            <h4 class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] mb-4">Ordered Products</h4>
            <div class="rounded-2xl border border-white/5 overflow-hidden">
              <table class="w-full text-left border-collapse">
                <thead>
                  <tr class="bg-white/5">
                    <th class="px-4 py-3 text-[10px] font-bold text-slate-500 uppercase">Product</th>
                    <th class="px-4 py-3 text-[10px] font-bold text-slate-500 uppercase text-center">Qty</th>
                    <th class="px-4 py-3 text-[10px] font-bold text-slate-500 uppercase text-right">Price</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                  <tr v-for="item in selectedOrder.items" :key="item.id" class="group">
                    <td class="px-4 py-4">
                      <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-lg overflow-hidden border border-white/5 flex-shrink-0">
                          <img 
                            :src="getImageUrl(item.product?.image_url)" 
                            class="h-full w-full object-cover group-hover:scale-110 transition-transform duration-200" 
                            @error="handleImageError"
                          />
                        </div>
                        <span class="text-sm font-medium text-slate-200">{{ item.product?.name }}</span>
                      </div>
                    </td>
                    <td class="px-4 py-4 text-center">
                      <span class="text-sm text-slate-400">x{{ item.quantity }}</span>
                    </td>
                    <td class="px-4 py-4 text-right">
                      <p class="text-sm font-bold text-white">{{ formatPrice(item.price) }}</p>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Modal Footer -->
        <div class="p-6 bg-slate-500/5 border-t border-app-border">
          <div class="flex items-center justify-between">
            <p class="text-slate-500 font-medium">Order Total</p>
            <p class="text-2xl font-bold text-app-foreground">{{ formatPrice(selectedOrder.total_price) }} <span class="text-sm text-slate-500 uppercase">DA</span></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { ShoppingCart, Search, ChevronRight, Eye, X, Clock, User, Package, Globe, MapPin } from 'lucide-vue-next'
import { useOrderStore } from '@/stores/orders'

const orderStore = useOrderStore()
const searchQuery = ref('')
const statusFilter = ref('all')
const selectedOrder = ref(null)

const statuses = [
  { label: 'All', value: 'all' },
  { label: 'Pending', value: 'pending' },
  { label: 'Confirmed', value: 'confirmed' },
  { label: 'Shipped', value: 'shipped' },
  { label: 'Delivered', value: 'delivered' },
]

const statusOptions = ['pending', 'confirmed', 'shipped', 'delivered', 'cancelled']

const statusStyles = {
  pending: 'bg-amber-500/10 text-amber-500 border-amber-500',
  confirmed: 'bg-blue-500/10 text-blue-500 border-blue-500',
  shipped: 'bg-purple-500/10 text-purple-500 border-purple-500',
  delivered: 'bg-emerald-500/10 text-emerald-500 border-emerald-500',
  cancelled: 'bg-rose-500/10 text-rose-500 border-rose-500',
}

onMounted(() => {
  orderStore.fetchOrders()
})

const activeOrdersCount = computed(() => {
  return orderStore.orders.filter(o => ['pending', 'confirmed', 'shipped'].includes(o.status)).length
})

const filteredOrders = computed(() => {
  let result = orderStore.orders
  if (statusFilter.value !== 'all') {
    result = result.filter(o => o.status === statusFilter.value)
  }
  if (searchQuery.value) {
    const q = searchQuery.value.toLowerCase()
    result = result.filter(o => 
      (o.customer_name && o.customer_name.toLowerCase().includes(q)) ||
      (o.customer?.name && o.customer.name.toLowerCase().includes(q)) || 
      o.id.toString().includes(q) ||
      (o.city && o.city.toLowerCase().includes(q))
    )
  }
  return result.sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
})

const updateStatus = async (order, newStatus) => {
  if (confirm(`Change status of order #${order.id} to ${newStatus}?`)) {
    const success = await orderStore.updateStatus(order.id, newStatus)
    if (success && selectedOrder.value?.id === order.id) {
        selectedOrder.value.status = newStatus
    }
  }
}

const viewOrder = (order) => {
    selectedOrder.value = order
}

const PLACEHOLDER_SVG = 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAiIGhlaWdodD0iMTAwIiB2aWV3Qm94PSIwIDAgMjQgMjQiIGZpbGw9Im5vbmUiIHN0cm9rZT0iIzMzNDExNCIgc3Ryb2tlLXdpZHRoPSIyIiBzdHJva2UtbGluZWNhcD0icm91bmQiIHN0cm9rZS1saW5lam9pbj0icm91bmQiPjxyZWN0IHg9IjMiIHk9IjMiIHdpZHRoPSIxOCIgaGVpZ2h0PSIxOCIgcng9IjIiIHJ5PSIyIi8+PGNpcmNsZSBjeD0iOC41IiBjeT0iOC41IiByPSIxLjUiLz48cG9seWdvbiBwb2ludHM9IjIxIDE1IDE2IDEwIDUgMjEgMjEgMjEiLz48L3N2Zz4='

const getImageUrl = (url) => {
  if (!url) return PLACEHOLDER_SVG
  if (url.startsWith('http')) return url
  return url.startsWith('/') ? url : `/storage/${url}`
}

const handleImageError = (e) => {
  if (e.target.dataset.triedFallback) return
  e.target.dataset.triedFallback = 'true'
  e.target.src = PLACEHOLDER_SVG
}

const formatDate = (dateString) => {
  if (!dateString) return ''
  return new Date(dateString).toLocaleDateString('fr-DZ', {
    day: '2-digit',
    month: 'short',
    year: 'numeric'
  })
}

const formatPrice = (price) => {
  return parseFloat(price || 0).toLocaleString('fr-DZ', { minimumFractionDigits: 2 })
}

const extractCoordinates = (address) => {
  if (!address) return null
  // Match patterns like [Coordonnées GPS: 36.75, 3.05] or just "36.75, 3.05"
  const regex = /(-?\d+\.\d+),\s*(-?\d+\.\d+)/
  const match = address.match(regex)
  if (match) {
    return { lat: match[1], lng: match[2] }
  }
  return null
}

const getMapUrl = (address) => {
  const coords = extractCoordinates(address)
  if (coords) {
    return `https://www.google.com/maps/search/?api=1&query=${coords.lat},${coords.lng}`
  }
  return '#'
}
</script>
