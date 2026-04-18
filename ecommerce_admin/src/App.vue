<template>
  <div class="min-h-screen font-sans bg-app-bg text-app-foreground">
    <RouterView />
  </div>
</template>

<script setup>
import { onMounted } from 'vue'

// Hardcode light mode class for classic WordPress look
onMounted(() => {
  document.documentElement.classList.remove('dark')
})
</script>

<style>
/* Global navigation transitions */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
