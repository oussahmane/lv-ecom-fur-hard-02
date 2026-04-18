<template>
  <button
    :type="type"
    :disabled="disabled || loading"
    :class="[
      'inline-flex items-center justify-center rounded-xl px-5 py-2.5 text-xs font-black uppercase tracking-widest transition-all focus:outline-none focus:ring-0 disabled:opacity-50 disabled:cursor-not-allowed active:scale-95',
      variant === 'primary' ? 'bg-app-accent text-white hover:opacity-90 shadow-lg shadow-app-accent/20 border border-app-accent/50' : '',
      variant === 'secondary' ? 'bg-slate-500/10 text-slate-500 hover:text-app-foreground hover:bg-slate-500/20 border border-app-border' : '',
      variant === 'ghost' ? 'bg-transparent text-slate-500 hover:bg-slate-500/10 border border-transparent hover:border-app-border' : '',
      variant === 'danger' ? 'bg-rose-600/10 text-rose-500 hover:bg-rose-600 hover:text-white border border-rose-500/20' : '',
      size === 'sm' ? 'px-3 py-1.5 text-[10px]' : '',
      size === 'lg' ? 'px-8 py-4 text-sm' : '',
      'group relative overflow-hidden'
    ]"
  >
    <span v-if="loading" class="mr-2 h-4 w-4 animate-spin rounded-full border-2 border-current border-t-transparent"></span>
    <slot name="left-icon"></slot>
    <slot></slot>
    <slot name="right-icon"></slot>
  </button>
</template>

<script setup>
defineProps({
  type: { type: String, default: 'button' },
  variant: { type: String, default: 'primary' },
  size: { type: String, default: 'md' },
  disabled: { type: Boolean, default: false },
  loading: { type: Boolean, default: false },
})
</script>
