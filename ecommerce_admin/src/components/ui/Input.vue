<template>
  <div class="flex flex-col gap-1.5">
    <label v-if="label" class="text-[10px] font-bold text-slate-500 uppercase tracking-widest px-1">
      {{ label }}
    </label>
    <div class="relative group">
      <div v-if="$slots.icon" class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-slate-500 group-focus-within:text-blue-400 transition-colors">
        <slot name="icon"></slot>
      </div>
      <input
        :type="type"
        :value="modelValue"
        @input="$emit('update:modelValue', $event.target.value)"
        :placeholder="placeholder"
        :disabled="disabled"
        :class="[
          'block w-full rounded-2xl border-app-border transition-all focus:border-app-accent/50 focus:ring-0 text-xs font-medium placeholder:text-slate-500 bg-app-bg text-app-foreground shadow-inner',
          error ? 'border-rose-500/50 focus:border-rose-500' : '',
          $slots.icon ? 'pl-11' : 'pl-5',
          'py-3.5'
        ]"
      />
    </div>
    <p v-if="error" class="text-xs text-red-500 mt-1">{{ error }}</p>
  </div>
</template>

<script setup>
defineProps({
  modelValue: [String, Number],
  label: String,
  type: { type: String, default: 'text' },
  placeholder: String,
  error: String,
  disabled: Boolean,
})
defineEmits(['update:modelValue'])
</script>
