<template>
  <div class="space-y-8 animate-in fade-in duration-700">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div>
        <h2 class="text-3xl font-bold text-white tracking-tight italic uppercase">Customer <span class="text-blue-500 not-italic">Messages</span></h2>
        <p class="text-slate-400 mt-1">Manage and respond to customer inquiries from the storefront.</p>
      </div>
      <div class="flex items-center gap-3">
        <div class="px-4 py-2 bg-slate-900 border border-slate-800 rounded-xl flex items-center gap-2 text-sm">
          <span class="h-2 w-2 rounded-full bg-blue-500 animate-pulse"></span>
          <span class="text-slate-300 font-medium">{{ unreadCount }} Unread Inquiries</span>
        </div>
      </div>
    </div>

    <!-- Messages Table -->
    <div class="glass rounded-3xl overflow-hidden border border-slate-800">
      <div class="p-6 border-b border-slate-800 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-4">
           <div class="relative group">
              <Search class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-500 group-focus-within:text-blue-400 transition-colors" />
              <input 
                v-model="searchQuery"
                type="text" 
                placeholder="Search messages..." 
                class="bg-slate-950 border border-slate-800 rounded-xl py-2 pl-10 pr-4 text-sm text-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500/50 transition-all w-64"
              />
           </div>
           <select 
             v-model="statusFilter"
             class="bg-slate-950 border border-slate-800 rounded-xl py-2 px-4 text-sm text-slate-300 outline-none focus:border-blue-500/50"
           >
             <option value="all">All Status</option>
             <option value="unread">Unread</option>
             <option value="read">Read</option>
             <option value="replied">Replied</option>
           </select>
        </div>
        
        <button 
          @click="messageStore.fetchMessages" 
          class="p-2.5 rounded-xl bg-slate-900 border border-slate-800 text-slate-400 hover:text-white hover:bg-slate-800 transition-all"
        >
          <RefreshCcw :class="{ 'animate-spin': messageStore.loading }" class="h-5 w-5" />
        </button>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-slate-900/50">
              <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Contact</th>
              <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Subject</th>
              <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
              <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Date</th>
              <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-800">
            <tr v-if="messageStore.loading" class="animate-pulse">
              <td colspan="5" class="px-6 py-12 text-center text-slate-500">Loading messages from server...</td>
            </tr>
            <tr v-else-if="filteredMessages.length === 0" class="group">
              <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                 <div class="flex flex-col items-center gap-3">
                    <MessageSquare class="h-12 w-12 opacity-10" />
                    <p>No messages found matching your criteria.</p>
                 </div>
              </td>
            </tr>
            <tr 
              v-else 
              v-for="msg in filteredMessages" 
              :key="msg.id" 
              class="hover:bg-white/[0.02] transition-colors group cursor-pointer"
              @click="selectedMessage = msg"
            >
              <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                  <div :class="`h-10 w-10 rounded-full flex items-center justify-center text-xs font-bold ${msg.status === 'unread' ? 'bg-blue-500 text-white shadow-lg shadow-blue-500/20' : 'bg-slate-800 text-slate-400'}`">
                    {{ msg.name.split(' ').map(n => n[0]).join('') }}
                  </div>
                  <div>
                    <p class="text-sm font-semibold text-white group-hover:text-blue-400 transition-colors">{{ msg.name }}</p>
                    <p class="text-xs text-slate-500">{{ msg.email }}</p>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4">
                <p class="text-sm text-slate-300 line-clamp-1 max-w-xs">{{ msg.subject }}</p>
              </td>
              <td class="px-6 py-4">
                <span :class="`px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-tight ${statusStyles[msg.status]}`">
                  {{ msg.status }}
                </span>
              </td>
              <td class="px-6 py-4 text-sm text-slate-500">{{ formatDate(msg.created_at) }}</td>
              <td class="px-6 py-4 text-right">
                <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-all" @click.stop>
                   <button 
                     @click="selectedMessage = msg"
                     class="p-2 rounded-lg bg-slate-800 text-slate-400 hover:text-white"
                   >
                     <Eye class="h-4 w-4" />
                   </button>
                   <button 
                     @click="handleDelete(msg.id)"
                     class="p-2 rounded-lg bg-red-500/10 text-red-500 hover:bg-red-500 hover:text-white"
                   >
                     <Trash2 class="h-4 w-4" />
                   </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Message Detail Modal -->
    <Transition name="fade">
      <div v-if="selectedMessage" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-md" @click="selectedMessage = null"></div>
        <div class="glass max-w-2xl w-full rounded-[2.5rem] overflow-hidden border border-slate-800 relative shadow-2xl animate-in zoom-in duration-300">
          <div class="p-8 border-b border-slate-800 flex items-center justify-between">
            <h3 class="text-xl font-bold text-white">Full Message Details</h3>
            <button @click="selectedMessage = null" class="p-2 rounded-xl bg-slate-800 text-slate-400 hover:text-white">
              <X class="h-6 w-6" />
            </button>
          </div>
          
          <div class="p-8 space-y-8">
            <div class="grid grid-cols-2 gap-8">
              <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 mb-1">From</p>
                <div class="p-4 rounded-2xl bg-slate-900/50 border border-slate-800">
                   <p class="text-sm font-bold text-white">{{ selectedMessage.name }}</p>
                   <p class="text-xs text-slate-400 mt-1">{{ selectedMessage.email }}</p>
                </div>
              </div>
              <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 mb-1">Date Received</p>
                <div class="p-4 rounded-2xl bg-slate-900/50 border border-slate-800">
                   <p class="text-sm font-bold text-white">{{ formatDateFull(selectedMessage.created_at) }}</p>
                </div>
              </div>
            </div>

            <div>
              <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 mb-1">Subject</p>
              <p class="text-lg font-bold text-white leading-snug">{{ selectedMessage.subject }}</p>
            </div>

            <div>
              <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 mb-1">Message Content</p>
              <div class="p-6 rounded-3xl bg-slate-900 border border-slate-800 min-h-[150px] leading-relaxed text-slate-300">
                {{ selectedMessage.message }}
              </div>
            </div>

            <div class="flex items-center gap-4 pt-4 border-t border-slate-800">
               <div class="flex items-center gap-2">
                 <p class="text-[10px] font-black uppercase tracking-widest text-slate-500">Update Status:</p>
                 <div class="flex items-center gap-2">
                   <button 
                     v-for="s in ['read', 'replied']" 
                     :key="s"
                     @click="handleStatusUpdate(selectedMessage.id, s)"
                     :class="`px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all ${selectedMessage.status === s ? statusStyles[s] : 'bg-slate-800 text-slate-400 hover:bg-slate-700'}`"
                   >
                     {{ s }}
                   </button>
                 </div>
               </div>
               
               <a 
                 :href="`mailto:${selectedMessage.email}?subject=Re: ${selectedMessage.subject}`"
                 class="ml-auto flex items-center gap-2 bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 px-8 rounded-full text-sm transition-all shadow-xl shadow-blue-600/20"
               >
                 <Mail :size="18" /> Quick Reply
               </a>
            </div>
          </div>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useMessageStore } from '@/stores/messages'
import { 
  Search, 
  RefreshCcw, 
  MessageSquare, 
  Trash2, 
  Eye, 
  X,
  Mail
} from 'lucide-vue-next'

const messageStore = useMessageStore()
const searchQuery = ref('')
const statusFilter = ref('all')
const selectedMessage = ref(null)

onMounted(() => {
  messageStore.fetchMessages()
})

const unreadCount = computed(() => {
  return messageStore.messages.filter(m => m.status === 'unread').length
})

const filteredMessages = computed(() => {
  let msgs = [...messageStore.messages]
  
  if (statusFilter.value !== 'all') {
    msgs = msgs.filter(m => m.status === statusFilter.value)
  }
  
  if (searchQuery.value.trim()) {
    const q = searchQuery.value.toLowerCase()
    msgs = msgs.filter(m => 
      m.name.toLowerCase().includes(q) || 
      m.email.toLowerCase().includes(q) || 
      m.subject.toLowerCase().includes(q) || 
      m.message.toLowerCase().includes(q)
    )
  }
  
  return msgs
})

const formatDate = (date) => {
  return new Date(date).toLocaleDateString()
}

const formatDateFull = (date) => {
  return new Date(date).toLocaleString()
}

const statusStyles = {
  unread: 'bg-blue-500/10 text-blue-500 border border-blue-500/20',
  read: 'bg-slate-500/10 text-slate-400 border border-slate-500/20',
  replied: 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20',
}

const handleStatusUpdate = async (id, status) => {
  try {
    await messageStore.updateMessageStatus(id, status)
    if (selectedMessage.value?.id === id) {
      selectedMessage.value.status = status
    }
  } catch (err) {
    alert(err)
  }
}

const handleDelete = async (id) => {
  if (confirm('Are you sure you want to delete this message permanently?')) {
    try {
      await messageStore.deleteMessage(id)
      if (selectedMessage.value?.id === id) {
        selectedMessage.value = null
      }
    } catch (err) {
      alert(err)
    }
  }
}
</script>

<style scoped>
.glass {
  background: rgba(15, 23, 42, 0.6);
  backdrop-filter: blur(12px);
  border: 1px solid rgba(255, 255, 255, 0.1);
}

.fade-enter-active, .fade-leave-active { transition: opacity 0.3s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>
