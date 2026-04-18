<template>
  <Transition name="fade">
    <div v-if="modelValue" class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
      <div 
        class="bg-app-card border border-app-border rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden animate-in zoom-in duration-300"
        @click.stop
      >
        <div class="px-6 py-4 border-b border-app-border flex items-center justify-between bg-slate-500/5">
          <h3 class="text-xl font-bold text-app-foreground">{{ title }}</h3>
          <button @click="$emit('update:modelValue', false)" class="p-2 hover:bg-slate-500/10 rounded-xl transition-colors text-slate-500 hover:text-app-foreground">
            <X class="h-6 w-6" />
          </button>
        </div>
        
        <div class="p-6">
          <slot></slot>
        </div>

        <div v-if="$slots.footer" class="px-6 py-4 border-t border-app-border bg-slate-500/5 flex justify-end gap-3">
          <slot name="footer"></slot>
        </div>
      </div>
    </div>
  </Transition>
</template>

<script setup>
import { X } from 'lucide-vue-next'
defineProps({
  modelValue: Boolean,
  title: { type: String, default: 'Modal Title' }
})
defineEmits(['update:modelValue'])
</script>

<style scoped>
.fade-enter-active, .fade-leave-active { transition: opacity 0.3s; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>
