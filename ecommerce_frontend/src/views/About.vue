<script setup>
import { ShieldCheck, Truck, MapPin, ChevronRight, CheckCircle2 } from 'lucide-vue-next';

const stats = [
  { value: '15+', label: 'Ans d\'expertise' },
  { value: '5000+', label: 'Références' },
  { value: '48', label: 'Wilayas' },
  { value: '10k+', label: 'Clients pros' },
];
</script>

<template>
  <div class="font-sans bg-white pb-20">
    <!-- Hero Section (eBay Blue style) -->
    <section class="bg-[#0053a0] py-16 text-white">
      <div class="container mx-auto px-6 md:px-12">
        <div class="max-w-3xl">
          <h1 class="text-4xl md:text-5xl font-bold mb-6 tracking-tight">
            L'Excellence en Quincaillerie Technique
          </h1>
          <p class="text-[18px] font-light text-blue-100 leading-relaxed">
            Depuis plus de 15 ans, nous accompagnons les professionnels du bâtiment et de l'industrie en Algérie avec des solutions de fixation et de quincaillerie de haute précision.
          </p>
        </div>
      </div>
    </section>

    <!-- Stats -->
    <section class="container mx-auto px-6 md:px-12 -mt-8">
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
        <div v-for="stat in stats" :key="stat.label" class="bg-white p-6 rounded-lg shadow-md border border-brand-border text-center">
          <div class="text-3xl font-bold text-brand-accent mb-1">{{ stat.value }}</div>
          <div class="text-[13px] font-bold text-brand-secondary uppercase tracking-widest">{{ stat.label }}</div>
        </div>
      </div>
    </section>

    <!-- Mission & Vision -->
    <section class="container mx-auto px-6 md:px-12 py-20 flex flex-col lg:flex-row gap-16 items-center">
      <div class="w-full lg:w-1/2 space-y-8">
        <div class="inline-block px-3 py-1 bg-blue-50 text-brand-accent text-[12px] font-bold uppercase tracking-widest rounded-md">Notre Vision</div>
        <h2 class="text-3xl font-bold text-brand-primary tracking-tight leading-tight">
          Bâtir l'avenir avec des composants de qualité certifiée.
        </h2>
        <p class="text-[16px] text-brand-secondary leading-relaxed">
          PexilioQuinc n'est pas seulement une boutique en ligne. Nous sommes votre partenaire technique global. Nous sélectionnons rigoureusement chaque article selon les normes ISO pour garantir la durabilité de vos projets.
        </p>
        
        <div class="space-y-4">
           <div class="flex items-center gap-3">
              <CheckCircle2 class="text-emerald-500" :size="20" />
              <span class="text-[15px] font-bold text-brand-primary">Produits certifiés ISO & DIN</span>
           </div>
           <div class="flex items-center gap-3">
              <CheckCircle2 class="text-emerald-500" :size="20" />
              <span class="text-[15px] font-bold text-brand-primary">Support technique expert</span>
           </div>
           <div class="flex items-center gap-3">
              <CheckCircle2 class="text-emerald-500" :size="20" />
              <span class="text-[15px] font-bold text-brand-primary">Logistique nationale 48 wilayas</span>
           </div>
        </div>
      </div>
      <div class="w-full lg:w-1/2">
         <div class="rounded-lg overflow-hidden shadow-lg border border-brand-border">
            <img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1200&q=80" alt="Warehouse" class="w-full h-auto">
         </div>
      </div>
    </section>

    <!-- Features Section -->
    <section class="bg-[#f7f7f7] py-20 border-y border-brand-border">
       <div class="container mx-auto px-6 md:px-12">
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
             <div class="space-y-4">
                <div class="h-12 w-12 bg-white rounded-lg border border-brand-border flex items-center justify-center text-brand-accent shadow-sm">
                   <ShieldCheck :size="24" />
                </div>
                <h3 class="text-lg font-bold text-brand-primary">Qualité Garantie</h3>
                <p class="text-[14px] text-brand-secondary leading-relaxed">Chaque composant subit un contrôle qualité strict avant expédition.</p>
             </div>
             <div class="space-y-4">
                <div class="h-12 w-12 bg-white rounded-lg border border-brand-border flex items-center justify-center text-brand-accent shadow-sm">
                   <Truck :size="24" />
                </div>
                <h3 class="text-lg font-bold text-brand-primary">Livraison Express</h3>
                <p class="text-[14px] text-brand-secondary leading-relaxed">Bénéficiez de délais de livraison ultra-rapides sur tout le territoire national.</p>
             </div>
             <div class="space-y-4">
                <div class="h-12 w-12 bg-white rounded-lg border border-brand-border flex items-center justify-center text-brand-accent shadow-sm">
                   <MapPin :size="24" />
                </div>
                <h3 class="text-lg font-bold text-brand-primary">Ancrage Local</h3>
                <p class="text-[14px] text-brand-secondary leading-relaxed">Basés à Saoula, nous comprenons parfaitement les besoins du marché algérien.</p>
             </div>
          </div>
       </div>
    </section>

    <!-- Map Section -->
    <section class="container mx-auto px-6 md:px-12 py-20">
       <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
          <div class="space-y-6">
             <h2 class="text-2xl font-bold text-brand-primary tracking-tight">Notre Emplacement</h2>
             <p class="text-[15px] text-brand-secondary leading-relaxed">
                Notre centre logistique stratégiquement situé à Saoula nous permet d'assurer des expéditions quotidiennes vers les 48 wilayas avec une réactivité optimale.
             </p>
             <div class="flex items-center gap-3 text-brand-primary font-bold text-[14px]">
                <MapPin :size="18" class="text-brand-accent" />
                <span>P237+H6P, Saoula, Alger, Algérie</span>
             </div>
             <div class="pt-4">
                <router-link to="/contact" class="inline-flex items-center gap-2 text-brand-accent font-bold text-[14px] hover:underline">
                   Nous contacter <ChevronRight :size="16" />
                </router-link>
             </div>
          </div>
          <div class="bg-white p-2 rounded-lg border border-brand-border shadow-md h-[400px] overflow-hidden">
             <iframe 
               src="https://maps.google.com/maps?q=36.70402195690329,3.0130686535803277&t=&z=15&ie=UTF8&iwloc=&output=embed" 
               width="100%" 
               height="100%" 
               style="border:0;" 
               allowfullscreen="" 
               loading="lazy" 
               referrerpolicy="no-referrer-when-downgrade"
               class="rounded-md"
             ></iframe>
          </div>
       </div>
    </section>
  </div>
</template>
