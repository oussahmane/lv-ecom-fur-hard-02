<script setup>
import { Mail, Phone, MapPin, Send, Loader2, CheckCircle2 } from 'lucide-vue-next';
import { ref } from 'vue';
import messageService from '@/services/messageService';

const form = ref({
  name: '',
  email: '',
  subject: '',
  message: '',
});

const isLoading = ref(false);
const isSuccess = ref(false);
const errorMessage = ref('');

const submitForm = async () => {
  isLoading.value = true;
  errorMessage.value = '';
  isSuccess.value = false;

  try {
    await messageService.sendMessage(form.value);
    isSuccess.value = true;
    form.value = { name: '', email: '', subject: '', message: '' };
    
    setTimeout(() => {
      isSuccess.value = false;
    }, 5000);
  } catch (error) {
    if (error.errors) {
      errorMessage.value = Object.values(error.errors).flat().join(' ');
    } else {
      errorMessage.value = error.message || 'Une erreur est survenue lors de l\'envoi du message.';
    }
  } finally {
    isLoading.value = false;
  }
};
</script>

<template>
  <div class="font-sans min-h-screen bg-[#f7f7f7] py-12">
    <div class="container mx-auto px-6 md:px-12">
      
      <!-- Breadcrumb / Header -->
      <div class="mb-10">
        <h1 class="text-3xl font-bold text-brand-primary tracking-tight mb-2">Contactez-nous</h1>
        <p class="text-brand-secondary text-[14px]">Nous sommes là pour répondre à toutes vos questions techniques.</p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Contact Info Cards -->
        <div class="lg:col-span-1 space-y-4">
          <div class="bg-white border border-brand-border p-6 rounded-lg shadow-sm flex items-start gap-4">
            <div class="text-brand-accent pt-1">
              <MapPin :size="20" />
            </div>
            <div>
              <h4 class="text-[14px] font-bold text-brand-primary mb-1">Siège Social</h4>
              <p class="text-[14px] text-brand-secondary leading-normal">
                P237+H6P, Saoula<br />Alger, Algérie
              </p>
            </div>
          </div>

          <div class="bg-white border border-brand-border p-6 rounded-lg shadow-sm flex items-start gap-4">
            <div class="text-brand-accent pt-1">
              <Phone :size="20" />
            </div>
            <div>
              <h4 class="text-[14px] font-bold text-brand-primary mb-1">Téléphone</h4>
              <p class="text-[14px] text-brand-secondary leading-normal">
                +213 (0) 23 45 67 89<br />+213 (0) 560 12 34 56
              </p>
            </div>
          </div>

          <div class="bg-white border border-brand-border p-6 rounded-lg shadow-sm flex items-start gap-4">
            <div class="text-brand-accent pt-1">
              <Mail :size="20" />
            </div>
            <div>
              <h4 class="text-[14px] font-bold text-brand-primary mb-1">Email</h4>
              <p class="text-[14px] text-brand-accent hover:underline leading-normal cursor-pointer">
                contact@pexilioquinc.dz
              </p>
            </div>
          </div>
        </div>

        <!-- Contact Form -->
        <div class="lg:col-span-2 bg-white p-8 md:p-10 border border-brand-border rounded-lg shadow-sm">
          <h2 class="text-xl font-bold text-brand-primary mb-8 pb-4 border-b border-brand-border">Envoyez-nous un message</h2>
          
          <form @submit.prevent="submitForm" class="space-y-6">
            <!-- Alert Messages -->
            <div v-if="isSuccess" class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-md text-[14px] flex items-center gap-3">
               <CheckCircle2 class="text-emerald-500" :size="18" />
               <p>Votre message a été envoyé avec succès. Notre équipe vous contactera bientôt.</p>
            </div>

            <div v-if="errorMessage" class="bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-md text-[14px]">
               <p>{{ errorMessage }}</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="text-[13px] font-bold text-brand-primary mb-2 block">Nom Complet</label>
                <input 
                  type="text" 
                  v-model="form.name"
                  required
                  class="w-full bg-white border border-brand-border p-3 rounded-md outline-none focus:border-brand-accent transition-all text-[14px]"
                />
              </div>
              <div>
                <label class="text-[13px] font-bold text-brand-primary mb-2 block">Email</label>
                <input 
                  type="email" 
                  v-model="form.email"
                  required
                  class="w-full bg-white border border-brand-border p-3 rounded-md outline-none focus:border-brand-accent transition-all text-[14px]"
                />
              </div>
            </div>

            <div>
              <label class="text-[13px] font-bold text-brand-primary mb-2 block">Sujet</label>
              <input 
                type="text" 
                v-model="form.subject"
                required
                class="w-full bg-white border border-brand-border p-3 rounded-md outline-none focus:border-brand-accent transition-all text-[14px]"
              />
            </div>

            <div>
              <label class="text-[13px] font-bold text-brand-primary mb-2 block">Message</label>
              <textarea 
                v-model="form.message"
                required
                class="w-full bg-white border border-brand-border p-3 rounded-md outline-none focus:border-brand-accent transition-all text-[14px] min-h-[150px]"
              ></textarea>
            </div>
            
            <div class="flex justify-start pt-2">
              <button 
                type="submit"
                :disabled="isLoading"
                class="bg-brand-accent hover:bg-blue-700 disabled:opacity-50 text-white py-3 px-10 rounded-full font-bold text-[14px] flex items-center gap-2 transition-all shadow-sm"
              >
                <template v-if="isLoading">
                   <Loader2 class="animate-spin" :size="18" /> Envoi...
                </template>
                <template v-else>
                   Envoyer
                </template>
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Map Section -->
      <div class="mt-12 bg-white border border-brand-border rounded-lg shadow-sm overflow-hidden h-[450px]">
        <iframe 
          src="https://maps.google.com/maps?q=36.70402195690329,3.0130686535803277&t=&z=15&ie=UTF8&iwloc=&output=embed" 
          width="100%" 
          height="100%" 
          style="border:0;" 
          allowfullscreen="" 
          loading="lazy" 
          referrerpolicy="no-referrer-when-downgrade"
        ></iframe>
      </div>
    </div>
  </div>
</template>
