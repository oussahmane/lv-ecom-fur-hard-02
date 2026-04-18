<template>
  <div class="min-h-screen flex items-center justify-center bg-slate-50 dark:bg-slate-950 px-4">
    <div class="max-w-md w-full space-y-8 glass p-8 rounded-2xl shadow-xl animate-fade-in">
      <div class="text-center">
        <div class="mx-auto h-12 w-12 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg">
          <LayoutDashboard class="h-8 w-8" />
        </div>
        <h2 class="mt-6 text-3xl font-extrabold text-slate-900 dark:text-white">Admin Console</h2>
        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">
          Furniture Hardware Management
        </p>
      </div>
      
      <form class="mt-8 space-y-6" @submit.prevent="handleLogin">
        <div class="space-y-4">
          <Input 
            v-model="form.email" 
            label="Email Address" 
            type="email" 
            placeholder="admin@hardware.com" 
            required
            :error="authStore.error"
          >
            <template #icon>
              <Mail class="h-5 w-5" />
            </template>
          </Input>
          
          <Input 
            v-model="form.password" 
            label="Password" 
            type="password" 
            placeholder="••••••••" 
            required
          >
            <template #icon>
              <Lock class="h-5 w-5" />
            </template>
          </Input>
        </div>

        <div class="flex items-center justify-between">
          <div class="flex items-center">
            <input id="remember-me" name="remember-me" type="checkbox" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-slate-300 rounded" />
            <label for="remember-me" class="ml-2 block text-sm text-slate-900 dark:text-slate-300">
              Remember me
            </label>
          </div>

          <div class="text-sm">
            <a href="#" class="font-medium text-blue-600 hover:text-blue-500">
              Forgot password?
            </a>
          </div>
        </div>

        <div>
          <Button 
            type="submit" 
            class="w-full" 
            :loading="authStore.loading"
          >
            Sign in to Dashboard
          </Button>
        </div>
      </form>
      
      <div class="text-center text-xs text-slate-500 dark:text-slate-600">
        &copy; 2026 Furniture Hardware Admin. All rights reserved.
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { LayoutDashboard, Mail, Lock } from 'lucide-vue-next'
import Input from '@/components/ui/Input.vue'
import Button from '@/components/ui/Button.vue'

const router = useRouter()
const authStore = useAuthStore()

const form = reactive({
  email: 'admin@hardware.com',
  password: 'password',
})

const handleLogin = async () => {
  const success = await authStore.login(form.email, form.password)
  if (success) {
    router.push({ name: 'Dashboard' })
  }
}
</script>

<style scoped>
.animate-fade-in {
  animation: fadeIn 0.5s ease-out;
}
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
