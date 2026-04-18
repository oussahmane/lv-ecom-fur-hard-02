<template>
  <div class="space-y-6 max-w-7xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div>
        <h2 class="text-3xl font-bold text-app-foreground tracking-tight">Category Catalog</h2>
        <p class="text-slate-500 dark:text-slate-400 mt-1">Organize your furniture hardware collections.</p>
      </div>
      <Button @click="openCreateModal" class="shadow-lg shadow-app-accent/20">
        <template #left-icon><Plus class="h-5 w-5 mr-2" /></template>
        Add New Category
      </Button>
    </div>

    <!-- Filters & Search -->
    <div class="bg-app-card p-4 rounded-2xl border border-app-border flex flex-col md:flex-row gap-4 items-center shadow-sm">
      <div class="relative flex-1 w-full">
        <Search class="absolute left-4 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-500" />
        <input 
          v-model="searchQuery"
          type="text" 
          placeholder="Search categories..."
          class="w-full pl-12 pr-4 py-3 bg-slate-500/5 border border-app-border rounded-xl text-app-foreground focus:border-app-accent/50 focus:ring-0 outline-none transition-all placeholder:text-slate-600 text-xs font-medium"
        >
      </div>
      <div class="flex items-center gap-3 bg-slate-500/5 px-4 py-1.5 rounded-xl border border-app-border w-full md:w-auto">
        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest whitespace-nowrap">Parent:</span>
        <select v-model="parentFilter" class="bg-transparent border-none text-slate-500 dark:text-slate-300 text-xs font-bold uppercase tracking-wider rounded-xl px-2 py-2 focus:ring-0 outline-none cursor-pointer">
          <option value="">All Categories</option>
          <option v-for="cat in parentCategories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
        </select>
      </div>
    </div>

    <!-- Table -->
    <div class="bg-app-card rounded-3xl border border-app-border overflow-hidden shadow-sm">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-slate-500/5 border-b border-app-border">
              <th class="px-6 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Visual</th>
              <th class="px-6 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Category Name</th>
              <th class="px-6 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Identifier (Slug)</th>
              <th class="px-6 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Parent Structure</th>
              <th class="px-6 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-app-border">
            <tr v-if="categoryStore.loading" v-for="i in 5" :key="i" class="animate-pulse">
              <td v-for="j in 5" :key="j" class="px-6 py-6">
                <div class="h-4 bg-slate-800 rounded-md opacity-20"></div>
              </td>
            </tr>
            
            <tr 
              v-else 
              v-for="category in filteredCategories" 
              :key="category.id"
              class="hover:bg-app-accent/5 transition-all group cursor-default"
            >
              <td class="px-6 py-6">
                <div class="h-14 w-14 rounded-2xl bg-app-bg overflow-hidden border border-app-border flex-shrink-0 group-hover:scale-105 group-hover:border-app-accent/30 transition-all duration-300 shadow-inner">
                  <img 
                    :src="getImageUrl(category.image_url)" 
                    class="h-full w-full object-cover" 
                  />
                </div>
              </td>
              <td class="px-6 py-6">
                <div class="flex items-center gap-3">
                  <div :class="`h-10 w-10 rounded-xl flex items-center justify-center border border-app-border transition-all ${category.parent_id ? 'bg-app-bg text-slate-400' : 'bg-app-accent/10 text-app-accent font-bold shadow-sm'}`">
                    <FolderTree v-if="!category.parent_id" class="h-5 w-5" />
                    <ChevronRight v-else class="h-4 w-4" />
                  </div>
                  <div class="flex flex-col">
                    <span class="text-sm font-bold text-app-foreground group-hover:text-app-accent transition-colors tracking-tight">{{ category.name }}</span>
                    <span class="text-[9px] text-slate-500 font-bold uppercase tracking-widest mt-0.5">{{ category.parent_id ? 'Sub-category' : 'Primary Section' }}</span>
                  </div>
                </div>
              </td>
              <td class="px-6 py-6">
                <code class="text-[10px] px-2.5 py-1.5 bg-app-bg text-slate-500 font-bold rounded-lg border border-app-border font-mono tracking-tighter">{{ category.slug }}</code>
              </td>
              <td class="px-6 py-6">
                <div v-if="category.parent" class="flex items-center gap-3">
                   <div class="h-6 w-6 rounded-lg bg-app-bg flex items-center justify-center border border-app-border shadow-inner">
                      <FolderTree class="h-3 w-3 text-slate-400" />
                   </div>
                   <span class="text-xs font-bold text-slate-500 tracking-tight">{{ category.parent.name }}</span>
                </div>
                <div v-else class="flex items-center gap-2">
                   <div class="h-1.5 w-1.5 rounded-full bg-emerald-500 shadow-sm shadow-emerald-500/50"></div>
                   <span class="text-[10px] font-bold text-emerald-600 dark:text-emerald-500/60 uppercase tracking-widest">Root Level</span>
                </div>
              </td>
              <td class="px-6 py-6 text-right">
                <div class="flex items-center justify-end gap-2">
                  <button @click="editCategory(category)" class="p-2.5 bg-app-bg hover:bg-app-accent/10 text-slate-400 hover:text-app-accent rounded-xl border border-app-border transition-all hover:scale-105" title="Modifier">
                    <Edit2 class="h-4 w-4" />
                  </button>
                  <button @click="confirmDelete(category)" class="p-2.5 bg-app-bg hover:bg-rose-500/10 text-slate-400 hover:text-rose-500 rounded-xl border border-app-border transition-all hover:scale-105" title="Supprimer">
                    <Trash2 class="h-4 w-4" />
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      
      <div v-if="!categoryStore.loading && filteredCategories.length === 0" class="flex flex-col items-center justify-center p-32 text-slate-500">
        <div class="h-20 w-20 rounded-full bg-slate-500/5 flex items-center justify-center mb-6 border border-app-border">
          <Search class="h-10 w-10 opacity-10" />
        </div>
        <h3 class="text-xs font-bold text-slate-500 uppercase tracking-[0.3em]">No Categories</h3>
        <p class="text-[10px] text-slate-600 mt-2 uppercase font-medium">Start by creating a root category</p>
      </div>
    </div>

    <!-- Create/Edit Modal -->
    <Modal v-model="isModalOpen" :title="editingId ? 'Edit Category' : 'New Category'">
      <form @submit.prevent="saveCategory" class="space-y-6 pt-2">
        <div v-if="categoryStore.error" class="bg-rose-600/20 border border-rose-500/50 text-rose-400 p-4 rounded-xl flex items-start gap-3">
          <AlertTriangle class="h-5 w-5 shrink-0" />
          <p class="text-sm font-medium">{{ categoryStore.error }}</p>
        </div>

        <Input 
          v-model="form.name"
          label="Category Name"
          placeholder="e.g., Door Handles"
          required
        />
        
        <Input 
          v-model="form.slug"
          label="Custom Slug (Optional)"
          placeholder="e.g., door-handles"
        />

        <div class="space-y-2">
          <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest px-1">Parent Category</label>
          <select v-model="form.parent_id" class="w-full bg-app-bg border border-app-border text-app-foreground text-sm rounded-xl px-4 py-3 focus:border-app-accent outline-none transition-all shadow-inner">
            <option :value="null">None (Top Level)</option>
            <option v-for="cat in availableParents" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
          </select>
          <p class="text-[10px] text-slate-500 font-medium px-1 italic">Top level categories act as primary sections.</p>
        </div>

        <!-- Image Upload -->
        <div class="space-y-4">
          <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest px-1">Category Image</label>
          <div class="flex items-center gap-4">
             <div v-if="imagePreview" class="relative h-24 w-24 rounded-2xl bg-app-bg border border-app-border overflow-hidden group shadow-inner">
               <img :src="imagePreview" class="h-full w-full object-cover" />
               <button @click="removeImage" type="button" class="absolute top-1 right-1 p-1 bg-rose-500 rounded-full opacity-0 group-hover:opacity-100 transition-opacity">
                 <X class="h-3 w-3 text-white" />
               </button>
             </div>
             <label v-else class="h-24 w-24 rounded-2xl border-2 border-dashed border-app-border hover:border-app-accent/50 flex flex-col items-center justify-center cursor-pointer transition-all bg-slate-500/5 group shadow-inner">
               <Upload class="h-6 w-6 text-slate-400 group-hover:text-app-accent transition-colors" />
               <span class="text-[10px] uppercase font-bold text-slate-500 mt-1 text-center px-2">Upload image</span>
               <input type="file" @change="handleFileUpload" class="hidden" accept="image/*" />
             </label>
          </div>
        </div>

        <div class="flex justify-end gap-3 pt-6 border-t border-app-border">
          <Button variant="secondary" @click="isModalOpen = false" type="button">Cancel</Button>
          <Button type="submit" :loading="categoryStore.loading">
            {{ editingId ? 'Update Category' : 'Create Category' }}
          </Button>
        </div>
      </form>
    </Modal>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted, toRaw } from 'vue'
import { 
  FolderTree, 
  Plus, 
  Search, 
  ChevronRight, 
  Edit2, 
  Trash2,
  AlertTriangle,
  Upload,
  X,
  Image as ImageIcon
} from 'lucide-vue-next'
import { useCategoryStore } from '@/stores/categories'
import Button from '@/components/ui/Button.vue'
import Modal from '@/components/ui/Modal.vue'
import Input from '@/components/ui/Input.vue'

const categoryStore = useCategoryStore()

const searchQuery = ref('')
const parentFilter = ref('')
const isModalOpen = ref(false)
const editingId = ref(null)

const form = reactive({
  name: '',
  slug: '',
  parent_id: null,
  image_file: null
})

const imagePreview = ref(null)

onMounted(() => {
  categoryStore.fetchCategories()
})

const parentCategories = computed(() => {
  return categoryStore.categories.filter(c => !c.parent_id)
})

const availableParents = computed(() => {
  if (editingId.value) {
    return categoryStore.categories.filter(c => c.id !== editingId.value && !c.parent_id)
  }
  return categoryStore.categories.filter(c => !c.parent_id)
})

const filteredCategories = computed(() => {
  let result = categoryStore.categories
  
  if (searchQuery.value) {
    const q = searchQuery.value.toLowerCase()
    result = result.filter(c => c.name.toLowerCase().includes(q) || c.slug.toLowerCase().includes(q))
  }
  
  if (parentFilter.value) {
    result = result.filter(c => c.parent_id === parseInt(parentFilter.value) || c.id === parseInt(parentFilter.value))
  }
  
  return result.sort((a, b) => (a.parent_id || 0) - (b.parent_id || 0))
})

const openCreateModal = () => {
  editingId.value = null
  categoryStore.error = null
  form.name = ''
  form.slug = ''
  form.parent_id = null
  form.image_file = null
  imagePreview.value = null
  isModalOpen.value = true
}

const editCategory = (category) => {
  editingId.value = category.id
  categoryStore.error = null
  form.name = category.name
  form.slug = category.slug
  form.parent_id = category.parent_id
  form.image_file = null
  imagePreview.value = category.image_url ? getImageUrl(category.image_url) : null
  isModalOpen.value = true
}

const handleFileUpload = (e) => {
  const file = e.target.files[0]
  if (!file) return
  
  form.image_file = file
  const reader = new FileReader()
  reader.onload = (e) => imagePreview.value = e.target.result
  reader.readAsDataURL(file)
}

const removeImage = () => {
  form.image_file = null
  imagePreview.value = null
}

const saveCategory = async () => {
  let success
  const formData = toRaw(form)
  
  if (editingId.value) {
    success = await categoryStore.updateCategory(editingId.value, formData)
  } else {
    success = await categoryStore.createCategory(formData)
  }
  
  if (success) {
    isModalOpen.value = false
  }
}

const confirmDelete = async (category) => {
  if (confirm(`Are you sure you want to delete "${category.name}"?`)) {
    await categoryStore.deleteCategory(category.id)
  }
}

const PLACEHOLDER_SVG = 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAiIGhlaWdodD0iMTAwIiB2aWV3Qm94PSIwIDAgMjQgMjQiIGZpbGw9Im5vbmUiIHN0cm9rZT0iIzMzNDExNCIgc3Ryb2tlLXdpZHRoPSIyIiBzdHJva2UtbGluZWNhcD0icm91bmQiIHN0cm9rZS1saW5lam9pbj0icm91bmQiPjxyZWN0IHg9IjMiIHk9IjMiIHdpZHRoPSIxOCIgaGVpZ2h0PSIxOCIgcng9IjIiIHJ5PSIyIi8+PGNpcmNsZSBjeD0iOC41IiBjeT0iOC41IiByPSIxLjUiLz48cG9seWdvbiBwb2ludHM9IjIxIDE1IDE2IDEwIDUgMjEgMjEgMjEiLz48L3N2Zz4='

const getImageUrl = (url) => {
  if (!url) return PLACEHOLDER_SVG
  if (url.startsWith('http')) return url
  return url.startsWith('/') ? url : `/storage/${url}`
}
</script>
