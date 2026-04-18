<template>
  <div class="space-y-6 max-w-7xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div>
        <h2 class="text-3xl font-bold text-app-foreground tracking-tight">Product inventory</h2>
        <p class="text-slate-500 dark:text-slate-400 mt-1">Manage and track your furniture hardware stock.</p>
      </div>
      <Button @click="openCreateModal" class="shadow-lg shadow-app-accent/20">
        <template #left-icon><Plus class="h-5 w-5 mr-2" /></template>
        Add New Product
      </Button>
    </div>

    <!-- Filters & Search -->
    <div class="bg-app-card p-4 rounded-2xl border border-app-border flex flex-col md:flex-row gap-4 items-center shadow-sm">
      <div class="relative flex-1 w-full">
        <Search class="absolute left-4 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-500" />
        <input 
          v-model="searchQuery"
          type="text" 
          placeholder="Search by name, SKU or slug..."
          class="w-full pl-12 pr-4 py-3 bg-slate-500/5 border border-app-border rounded-xl text-app-foreground focus:border-app-accent/50 focus:ring-0 outline-none transition-all placeholder:text-slate-600 text-xs font-medium"
        >
      </div>
      <div class="flex items-center gap-3 bg-slate-500/5 px-4 py-1.5 rounded-xl border border-app-border w-full md:w-auto">
        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest whitespace-nowrap">Category:</span>
        <select v-model="categoryFilter" class="bg-transparent border-none text-slate-500 dark:text-slate-300 text-xs font-bold uppercase tracking-wider rounded-xl px-2 py-2 focus:ring-0 outline-none cursor-pointer">
          <option value="">All Categories</option>
          <option v-for="cat in categoryStore.categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
        </select>
      </div>
    </div>

    <!-- Table -->
    <div class="bg-app-card rounded-3xl border border-app-border overflow-hidden shadow-sm">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-slate-500/5 border-b border-app-border">
              <th class="px-6 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Product</th>
              <th class="px-6 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Category</th>
              <th class="px-6 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Price</th>
              <th class="px-6 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Stock Status</th>
              <th class="px-6 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-app-border">
            <tr v-if="productStore.loading" v-for="i in 5" :key="i" class="animate-pulse">
              <td v-for="j in 5" :key="j" class="px-6 py-6">
                <div class="h-4 bg-slate-800 rounded-md opacity-20"></div>
              </td>
            </tr>
            
            <tr 
              v-else 
              v-for="product in filteredProducts" 
              :key="product.id"
              class="hover:bg-app-accent/5 transition-all group cursor-default"
            >
              <td class="px-6 py-6 border-r border-app-border lg:border-none">
                <div class="flex items-center gap-4">
                  <div class="h-16 w-16 rounded-2xl bg-app-bg overflow-hidden border border-app-border flex-shrink-0 group-hover:scale-105 group-hover:border-app-accent/30 transition-all duration-300 shadow-inner">
                    <img 
                      :src="getImageUrl(product.image_url)" 
                      class="h-full w-full object-cover" 
                      @error="handleImageError"
                    />
                  </div>
                  <div class="flex flex-col">
                    <h3 class="text-sm font-bold text-app-foreground group-hover:text-app-accent transition-colors tracking-tight">{{ product.name }}</h3>
                    <div class="flex items-center gap-2 mt-1">
                       <span class="text-[9px] text-slate-400 font-mono tracking-tighter uppercase">ID: {{ product.id }}</span>
                       <span class="text-[9px] text-slate-400">•</span>
                       <span class="text-[9px] text-slate-500 font-medium lowercase tracking-tight italic">{{ product.slug }}</span>
                    </div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-6 whitespace-nowrap">
                <span v-if="product.category" class="px-3 py-1.5 rounded-lg bg-emerald-500/5 text-emerald-600 dark:text-emerald-500/80 font-bold text-[9px] uppercase tracking-widest border border-emerald-500/10 group-hover:bg-emerald-500/10 transition-colors inline-block max-w-[140px] truncate">
                  {{ product.category.name }}
                </span>
                <span v-else class="text-[10px] font-bold text-slate-400 uppercase italic">Uncategorized</span>
              </td>
              <td class="px-6 py-6">
                <div class="flex items-baseline gap-1">
                   <span class="text-sm font-bold text-app-foreground tracking-tight">{{ formatPrice(product.price) }}</span>
                   <span class="text-[9px] text-slate-500 font-bold uppercase">DA</span>
                </div>
              </td>
              <td class="px-6 py-6 whitespace-nowrap">
                <div class="flex items-center gap-3">
                  <div :class="`h-2 w-2 rounded-full flex-shrink-0 ${getStockColor(product.stock_quantity).split(' ')[0]}`"></div>
                  <div class="flex flex-col">
                    <span :class="`text-[10px] font-bold uppercase tracking-wider ${getStockTextColor(product.stock_quantity)}`">{{ product.stock_quantity }} Units</span>
                    <span class="text-[8px] text-slate-500 font-bold uppercase tracking-tighter">In Stock</span>
                  </div>
                </div>
              </td>
              <td class="px-6 py-6 text-right">
                <div class="flex items-center justify-end gap-2">
                  <button @click="editProduct(product)" class="p-2.5 bg-app-bg hover:bg-app-accent/10 text-slate-400 hover:text-app-accent rounded-xl border border-app-border transition-all hover:scale-105" title="Modifier">
                    <Edit2 class="h-4 w-4" />
                  </button>
                  <button @click="confirmDelete(product)" class="p-2.5 bg-app-bg hover:bg-rose-500/10 text-slate-400 hover:text-rose-500 rounded-xl border border-app-border transition-all hover:scale-105" title="Supprimer">
                    <Trash2 class="h-4 w-4" />
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      <div v-if="!productStore.loading && filteredProducts.length === 0" class="flex flex-col items-center justify-center p-32 text-slate-500">
        <div class="h-20 w-20 rounded-full bg-slate-500/5 flex items-center justify-center mb-6 border border-app-border">
          <Package class="h-10 w-10 opacity-10" />
        </div>
        <h3 class="text-xs font-bold text-slate-500 uppercase tracking-[0.3em]">No items found</h3>
        <p class="text-[10px] text-slate-600 mt-2 uppercase font-medium">Try adjusting your filters or add a new product</p>
      </div>
    </div>

<!-- Create/Edit Modal -->
    <Modal v-model="isModalOpen" :title="editingId ? 'Edit Product' : 'New Product'">
      <form @submit.prevent="saveProduct" class="space-y-6 pt-2">
        <div v-if="productStore.error" class="bg-rose-600/20 border border-rose-500/50 text-rose-400 p-4 rounded-xl flex items-start gap-3">
          <AlertTriangle class="h-5 w-5 shrink-0" />
          <p class="text-sm font-medium">{{ productStore.error }}</p>
        </div>

        <div class="grid grid-cols-2 gap-4">
          <Input v-model="form.name" label="Product Name" placeholder="e.g., Hinges Heavy Duty" required class="col-span-2 md:col-span-1" />
          <div class="space-y-1.5 col-span-2 md:col-span-1">
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest px-1">Category</label>
            <select v-model="form.category_id" class="w-full bg-app-bg border border-app-border text-app-foreground text-sm rounded-xl px-4 py-2.5 focus:border-app-accent outline-none transition-all shadow-inner" required>
              <option :value="null" disabled>Select category</option>
              <option v-for="cat in categoryStore.categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
            </select>
          </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
          <Input v-model="form.price" label="Price (DA)" type="number" step="0.01" placeholder="0.00" required />
          <Input v-model="form.stock_quantity" label="Stock Level" type="number" placeholder="0" />
        </div>

        <div class="space-y-4">
          <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest px-1">Product Images</label>
          <div class="flex flex-wrap gap-4">
             <div 
               v-for="(preview, index) in imagePreviews" 
               :key="index" 
               class="relative h-24 w-24 rounded-2xl bg-app-bg border border-app-border overflow-hidden group shadow-inner"
             >
               <img :src="preview" class="h-full w-full object-cover" />
               <button @click="removeImage(index)" type="button" class="absolute top-1 right-1 p-1 bg-rose-500 rounded-full opacity-0 group-hover:opacity-100 transition-opacity">
                 <X class="h-3 w-3 text-white" />
               </button>
             </div>
             <label class="h-24 w-24 rounded-2xl border-2 border-dashed border-app-border hover:border-app-accent/50 flex flex-col items-center justify-center cursor-pointer transition-all bg-slate-500/5 group shadow-inner">
               <Upload class="h-6 w-6 text-slate-400 group-hover:text-app-accent transition-colors" />
               <span class="text-[10px] uppercase font-bold text-slate-500 mt-1">Upload</span>
               <input type="file" @change="handleFileUpload" multiple class="hidden" accept="image/*" />
             </label>
          </div>
        </div>

        <div class="flex justify-end gap-3 pt-6 border-t border-app-border">
          <Button variant="secondary" @click="isModalOpen = false" type="button">Cancel</Button>
          <Button type="submit" :loading="productStore.loading">
            {{ editingId ? 'Save Changes' : 'Publish Product' }}
          </Button>
        </div>
      </form>
    </Modal>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted, toRaw } from 'vue'
import { 
  Package, 
  Plus, 
  Search, 
  Edit2, 
  Trash2,
  Upload,
  X,
  AlertTriangle 
} from 'lucide-vue-next'
import { useProductStore } from '@/stores/products'
import { useCategoryStore } from '@/stores/categories'
import Button from '@/components/ui/Button.vue'
import Modal from '@/components/ui/Modal.vue'
import Input from '@/components/ui/Input.vue'

const productStore = useProductStore()
const categoryStore = useCategoryStore()

const searchQuery = ref('')
const categoryFilter = ref('')
const isModalOpen = ref(false)
const editingId = ref(null)
const imagePreviews = ref([])
const selectedFiles = ref([])

const form = reactive({
  name: '',
  price: 0,
  stock_quantity: 0,
  category_id: null,
})

onMounted(() => {
  productStore.fetchProducts()
  categoryStore.fetchCategories()
})

const filteredProducts = computed(() => {
  let result = productStore.products
  if (searchQuery.value) {
    const q = searchQuery.value.toLowerCase()
    result = result.filter(p => p.name.toLowerCase().includes(q) || p.slug.toLowerCase().includes(q))
  }
  if (categoryFilter.value) {
    result = result.filter(p => p.category_id === parseInt(categoryFilter.value))
  }
  return result
})

const openCreateModal = () => {
  editingId.value = null
  productStore.error = null
  form.name = ''
  form.price = 0
  form.stock_quantity = 0
  form.category_id = null
  imagePreviews.value = []
  selectedFiles.value = []
  isModalOpen.value = true
}

const editProduct = (product) => {
  editingId.value = product.id
  productStore.error = null
  form.name = product.name
  form.price = product.price
  form.stock_quantity = product.stock_quantity
  form.category_id = product.category_id
  imagePreviews.value = [getImageUrl(product.image_url)]
  isModalOpen.value = true
}

const handleFileUpload = (e) => {
  const files = Array.from(e.target.files)
  files.forEach(file => {
    selectedFiles.value.push(file)
    const reader = new FileReader()
    reader.onload = (e) => imagePreviews.value.push(e.target.result)
    reader.readAsDataURL(file)
  })
}

const removeImage = (index) => {
  imagePreviews.value.splice(index, 1)
  selectedFiles.value.splice(index, 1)
}

const saveProduct = async () => {
  const formData = { ...toRaw(form), images: toRaw(selectedFiles.value) }
  let success
  if (editingId.value) {
    success = await productStore.updateProduct(editingId.value, formData)
  } else {
    success = await productStore.createProduct(formData)
  }
  if (success) isModalOpen.value = false
}

const confirmDelete = async (product) => {
  if (confirm(`Are you sure you want to delete "${product.name}"?`)) {
    await productStore.deleteProduct(product.id)
  }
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

const getStockColor = (stock_quantity) => {
  if (stock_quantity <= 5) return 'bg-rose-500 shadow-lg shadow-rose-500/50 animate-pulse'
  if (stock_quantity <= 20) return 'bg-amber-500'
  return 'bg-emerald-500'
}

const getStockTextColor = (stock_quantity) => {
  if (stock_quantity <= 5) return 'text-rose-400 font-bold'
  if (stock_quantity <= 20) return 'text-amber-400'
  return 'text-emerald-400'
}

const formatPrice = (price) => {
  return parseFloat(price).toLocaleString('fr-DZ', { minimumFractionDigits: 2 })
}
</script>
