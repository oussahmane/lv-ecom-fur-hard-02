<script setup>
import { computed } from 'vue';
import { useProductStore } from '../store/products';
import { 
  Mail, 
  Phone, 
  MapPin, 
  Facebook, 
  Instagram, 
  Twitter, 
  ShieldCheck, 
  Truck, 
  CreditCard,
  ChevronRight,
  Globe,
  ExternalLink,
  Award,
  Clock
} from 'lucide-vue-next';

const productStore = useProductStore();
const currentYear = new Date().getFullYear();

const topCategories = computed(() => {
  return productStore.categories.slice(0, 5);
});
</script>

<template>
  <footer class="bg-white border-t border-brand-border pt-16 pb-8 font-sans mt-auto">
    <div class="container mx-auto px-6 md:px-12">
      <!-- Main Footer Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
        
        <!-- Brand & About -->
        <div class="space-y-6">
          <router-link to="/" class="flex flex-col leading-none">
            <span class="text-2xl font-heading font-black tracking-tighter text-brand-primary">
              pexilio<span class="text-brand-accent font-black">quinc</span>
            </span>
          </router-link>
          <p class="text-[14px] text-brand-secondary leading-relaxed max-w-xs">
            Votre partenaire de confiance pour la quincaillerie d'ameublement de haute qualité. Nous livrons l'excellence technique dans les 48 wilayas d'Algérie.
          </p>
          <div class="flex items-center gap-4 pt-2">
            <a href="https://facebook.com" target="_blank" class="w-10 h-10 rounded-full border border-brand-border flex items-center justify-center text-brand-primary hover:bg-brand-accent hover:text-white hover:border-brand-accent transition-all duration-300">
              <Facebook :size="18" />
            </a>
            <a href="https://instagram.com" target="_blank" class="w-10 h-10 rounded-full border border-brand-border flex items-center justify-center text-brand-primary hover:bg-brand-accent hover:text-white hover:border-brand-accent transition-all duration-300">
              <Instagram :size="18" />
            </a>
            <a href="https://twitter.com" target="_blank" class="w-10 h-10 rounded-full border border-brand-border flex items-center justify-center text-brand-primary hover:bg-brand-accent hover:text-white hover:border-brand-accent transition-all duration-300">
              <Twitter :size="18" />
            </a>
          </div>
        </div>

        <!-- Shop & Categories -->
        <div>
          <h3 class="text-[13px] font-bold text-brand-primary uppercase tracking-widest mb-6 pb-2 border-b-2 border-brand-accent/20 inline-block">Boutique</h3>
          <ul class="space-y-3">
            <li v-for="cat in topCategories" :key="cat.id">
              <router-link :to="{ name: 'Products', query: { category: cat.id } }" class="text-[14px] text-brand-secondary hover:text-brand-accent hover:translate-x-1 transition-all flex items-center gap-2 group">
                <ChevronRight :size="12" class="opacity-0 group-hover:opacity-100 transition-opacity" />
                {{ cat.name }}
              </router-link>
            </li>
            <li>
              <router-link to="/products" class="text-[14px] font-bold text-brand-accent hover:underline flex items-center gap-2 mt-4">
                Voir tout le catalogue
                <ExternalLink :size="14" />
              </router-link>
            </li>
          </ul>
        </div>

        <!-- Support & Help -->
        <div>
          <h3 class="text-[13px] font-bold text-brand-primary uppercase tracking-widest mb-6 pb-2 border-b-2 border-brand-accent/20 inline-block">Aide & Support</h3>
          <ul class="space-y-3">
            <li>
              <router-link to="/about" class="text-[14px] text-brand-secondary hover:text-brand-accent flex items-center gap-2">À propos de nous</router-link>
            </li>
            <li>
              <router-link to="/faq" class="text-[14px] text-brand-secondary hover:text-brand-accent flex items-center gap-2">Foire aux questions (FAQ)</router-link>
            </li>
            <li>
              <router-link to="/contact" class="text-[14px] text-brand-secondary hover:text-brand-accent flex items-center gap-2">Contactez-nous</router-link>
            </li>
            <li>
              <router-link to="/contact" class="text-[14px] text-brand-secondary hover:text-brand-accent flex items-center gap-2">Délais de Livraison</router-link>
            </li>
            <li class="pt-4">
              <div class="flex items-center gap-3 text-brand-primary font-bold text-[14px]">
                <Phone :size="16" class="text-brand-accent" />
                +213 (0) 550 12 34 56
              </div>
              <div class="flex items-center gap-3 text-brand-primary font-bold text-[14px] mt-2">
                <Mail :size="16" class="text-brand-accent" />
                contact@pexilioquinc.dz
              </div>
            </li>
          </ul>
        </div>

        <!-- Trust Information -->
        <div class="bg-slate-50/50 p-6 rounded-lg border border-brand-border space-y-6">
           <h3 class="text-[13px] font-bold text-brand-primary uppercase tracking-widest mb-2">Pourquoi nous choisir ?</h3>
           
           <div class="flex items-start gap-4">
              <div class="bg-white p-2 rounded-md shadow-sm border border-brand-border text-brand-accent">
                <Truck :size="18" />
              </div>
              <div>
                <p class="text-[13px] font-bold text-brand-primary">Livraison 48 Wilayas</p>
                <p class="text-[11px] text-brand-secondary">Expédition rapide à domicile.</p>
              </div>
           </div>

           <div class="flex items-start gap-4">
              <div class="bg-white p-2 rounded-md shadow-sm border border-brand-border text-emerald-600">
                <ShieldCheck :size="18" />
              </div>
              <div>
                <p class="text-[13px] font-bold text-brand-primary">Paiement à la Livraison</p>
                <p class="text-[11px] text-brand-secondary">Payez seulement à réception.</p>
              </div>
           </div>

           <div class="flex items-start gap-4">
              <div class="bg-white p-2 rounded-md shadow-sm border border-brand-border text-amber-600">
                <Award :size="18" />
              </div>
              <div>
                <p class="text-[13px] font-bold text-brand-primary">Qualité Garantie</p>
                <p class="text-[11px] text-brand-secondary">Composants industriels certifiés.</p>
              </div>
           </div>
        </div>
      </div>

      <!-- Region & Certification -->
      <div class="py-10 border-t border-brand-border flex flex-col lg:flex-row items-center justify-between gap-8">
        <div class="flex items-center gap-6">
           <div class="flex items-center gap-2 text-[13px] text-brand-primary font-bold">
              <Globe :size="16" class="text-brand-accent" />
              Algérie (Français)
           </div>
           <div class="h-4 w-px bg-brand-border"></div>
           <div class="flex items-center gap-2 text-[12px] text-brand-secondary">
              <ShieldCheck :size="16" class="text-emerald-500" />
              Site web sécurisé SSL
           </div>
        </div>
        
        <!-- Regional/Trust Logos (Abstracted as Icons) -->
        <div class="flex items-center gap-10 opacity-40 grayscale hover:grayscale-0 transition-all duration-500">
           <div class="flex items-center gap-2 font-bold text-brand-primary text-[14px]">
              <Cpu :size="20" />
              Industrial-Tech
           </div>
           <div class="flex items-center gap-2 font-bold text-brand-primary text-[14px]">
              <ShieldCheck :size="20" />
              Verified-Pro
           </div>
           <div class="flex items-center gap-2 font-bold text-brand-primary text-[14px]">
              <Clock :size="20" />
              FastLogistics
           </div>
        </div>
      </div>

      <!-- Legal Status Base (eBay style copyright) -->
      <div class="pt-8 border-t border-brand-border text-center lg:text-left">
         <div class="flex flex-col lg:flex-row justify-between items-center gap-4 text-[11px] text-brand-secondary">
            <div class="space-x-3">
              <span>Copyright &copy; 1995-{{ currentYear }} pexilioquinc Inc. Tous droits réservés.</span>
            </div>
            <div class="flex flex-wrap justify-center gap-4 font-medium underline">
              <router-link to="/accessibility" class="hover:text-brand-accent">Accessibilité</router-link>
              <router-link to="/terms" class="hover:text-brand-accent">Conditions d'utilisation</router-link>
              <router-link to="/privacy" class="hover:text-brand-accent">Confidentialité</router-link>
              <router-link to="/payments" class="hover:text-brand-accent">Conditions des paiements</router-link>
              <router-link to="/cookies" class="hover:text-brand-accent">Paramètres des cookies</router-link>
            </div>
         </div>
         <p class="mt-6 text-[10px] text-slate-400 max-w-3xl mx-auto lg:mx-0 leading-relaxed">
           Les marques déposées et les marques de commerce mentionnées appartiennent à leurs propriétaires respectifs. pexilioquinc n'est pas affilié à une marque de distribution à moins que cela ne soit explicitement spécifié dans la description du produit.
         </p>
      </div>
    </div>
  </footer>
</template>

<style scoped>
/* Smooth transitions for links */
footer a {
  transition: all 0.2s ease;
}
</style>
