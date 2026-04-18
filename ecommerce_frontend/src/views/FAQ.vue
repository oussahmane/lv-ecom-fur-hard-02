<script setup>
import { HelpCircle, ChevronDown, MessageCircle } from 'lucide-vue-next';
import { ref } from 'vue';

const faqs = [
  {
    question: "Quels sont vos délais de livraison en Algérie ?",
    answer: "Nous assurons une livraison technique sécurisée sur tout le territoire national (48 wilayas). Pour Alger et Oran, le délai est de 24h à 48h. Pour le reste du pays, comptez 3 à 5 jours ouvrables selon l'accessibilité de la localité."
  },
  {
    question: "Quels modes de paiement acceptez-vous ?",
    answer: "Nous acceptons le paiement à la livraison (Cash on Delivery) pour les commandes standards. Pour les professionnels et les grosses commandes, nous acceptons le virement bancaire, le chèque certifié et le paiement par carte CIB/Edahabia via notre plateforme sécurisée."
  },
  {
    question: "Proposez-vous des tarifs dégressifs pour les professionnels ?",
    answer: "Oui, PexilioQuinc propose des tarifs 'Gold' et 'Platinum' pour les menuisiers, architectes et entreprises de BTP. Contactez notre service commercial avec votre registre du commerce pour activer votre compte professionnel."
  },
  {
    question: "Puis-je retourner un article s'il ne convient pas ?",
    answer: "Vous disposez de 7 jours après réception pour retourner un article dans son emballage d'origine. Veuillez noter que les articles déballés ou installés (vis, charnières montées) ne peuvent faire l'objet d'un retour pour des raisons de sécurité technique."
  },
  {
    question: "Comment suivre l'état de ma commande ?",
    answer: "Une fois votre commande validée, vous recevrez un SMS avec un lien de suivi. Vous pouvez également consulter l'historique dans votre espace client sur notre plateforme."
  },
];

const openIndex = ref(0);

const toggleFaq = (index) => {
  openIndex.value = openIndex.value === index ? null : index;
};
</script>

<template>
  <div class="container mx-auto px-6 md:px-12 py-10 font-sans min-h-[60vh]">
    
    <!-- Breadcrumbs -->
    <div class="mb-6 text-[13px] text-brand-secondary">
       <router-link to="/" class="font-bold text-brand-primary hover:underline">Accueil</router-link>
       <span class="mx-1">></span>
       <span class="font-bold text-brand-primary">Centre d'aide</span>
    </div>

    <!-- Page Title Area -->
    <section class="border-b border-brand-border pb-8 mb-10">
      <h1 class="text-3xl font-bold text-brand-primary tracking-tight mb-3">Questions Fréquentes & Support</h1>
      <p class="text-[15px] text-brand-secondary max-w-3xl leading-relaxed">
        Tout ce que vous devez savoir sur nos processus de commande, nos options de livraison sécurisée partout en Algérie, ainsi que nos garanties professionnelles pour la quincaillerie de bâtiment et d'ameublement.
      </p>
    </section>

    <div class="flex flex-col lg:flex-row gap-12 items-start">
      
      <!-- FAQ Questions List -->
      <div class="flex-1 w-full space-y-4">
        <div 
          v-for="(faq, index) in faqs" 
          :key="index"
          class="border border-brand-border rounded-sm bg-white overflow-hidden transition-all duration-200"
          :class="{ 'border-slate-300 shadow-sm': openIndex === index }"
        >
          <button 
            @click="toggleFaq(index)"
            class="w-full text-left py-5 px-6 flex items-center justify-between gap-4 focus:outline-none group"
          >
            <span class="text-[17px] font-bold text-brand-primary group-hover:text-brand-accent transition-colors leading-tight">
              {{ faq.question }}
            </span>
            <div 
              class="text-brand-secondary transition-all duration-300 transform"
              :class="{ 'rotate-180 text-brand-accent scale-110': openIndex === index }"
            >
               <ChevronDown :size="20" />
            </div>
          </button>
          
          <div 
            v-show="openIndex === index"
            class="px-6 pb-6 pt-1"
          >
             <div class="h-px bg-slate-100 w-full mb-4"></div>
             <p class="text-[15px] text-brand-secondary leading-relaxed max-w-3xl">
               {{ faq.answer }}
             </p>
          </div>
        </div>
      </div>

      <!-- Dynamic eBay-style Help Sidebar -->
      <aside class="w-full lg:w-80 flex-shrink-0 animate-in fade-in slide-in-from-right-4 duration-700">
         <div class="bg-slate-50 border border-brand-border rounded-sm p-8 space-y-6">
            <div class="flex flex-col items-center text-center space-y-3">
               <div class="h-12 w-12 bg-white rounded-full border border-brand-border flex items-center justify-center text-brand-accent shadow-sm">
                  <HelpCircle :size="24" />
               </div>
               <h3 class="text-[18px] font-bold text-brand-primary">Besoin d'aide supplémentaire ?</h3>
               <p class="text-[13px] text-brand-secondary leading-relaxed">
                  Notre équipe technique est prête à répondre à toutes vos interrogations spécifiques.
               </p>
            </div>
            
            <div class="space-y-3 pt-2">
               <router-link to="/contact" class="w-full bg-brand-primary text-white font-bold py-3 rounded-sm flex items-center justify-center gap-2 hover:bg-opacity-95 transition-all text-[14px]">
                  <MessageCircle :size="18" /> Envoyer un message
               </router-link>
               <p class="text-[11px] text-center text-brand-secondary italic">
                  Réponse moyenne sous 2 heures ouvrables.
               </p>
            </div>
         </div>

         <!-- Trust Badge -->
         <div class="mt-6 border border-brand-border rounded-sm p-4 flex items-center gap-3">
            <div class="bg-green-50 text-green-600 p-2 rounded-full">
               <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <div class="text-[12px]">
               <p class="font-bold text-brand-primary">Paiement 100% Sécurisé</p>
               <p class="text-brand-secondary">Cash on delivery & Virement</p>
            </div>
         </div>
      </aside>
    </div>

  </div>
</template>
