<script setup>
defineProps({
  type: {
    type: String,
    default: 'rect' // 'rect', 'circle', 'text'
  },
  height: {
    type: String,
    default: '1rem'
  },
  width: {
    type: String,
    default: '100%'
  },
  className: {
    type: String,
    default: ''
  }
});
</script>

<template>
  <div 
    :class="[
      'animate-pulse bg-slate-200/60',
      type === 'circle' ? 'rounded-full' : 'rounded-lg',
      className
    ]"
    :style="{ height, width }"
  ></div>
</template>

<style scoped>
@keyframes pulse {
  0%, 100% {
    opacity: 0.6;
    background-color: rgb(226 232 240 / 0.6);
  }
  50% {
    opacity: 0.2;
    background-color: rgb(241 245 249 / 0.4);
  }
}

.animate-pulse {
  animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}
</style>
