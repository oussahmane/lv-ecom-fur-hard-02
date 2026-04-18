<script setup>
import { ref, onMounted, computed, watch, onBeforeUnmount } from 'vue';
import { useRouter } from 'vue-router';
import { useCartStore } from '../store/cart';
import { orderService } from '../services/orderService';
import L from 'leaflet';
import { 
  CreditCard, 
  MapPin, 
  Truck, 
  ArrowRight, 
  ShieldCheck, 
  Loader2,
  Package,
  CheckCircle2,
  Box,
  Truck as TruckIcon,
  Phone,
  User,
  Mail,
  Home as HomeIcon,
  Building2,
  Map as MapIcon,
  Navigation,
  RefreshCw
} from 'lucide-vue-next';
import { useToast } from 'vue-toastification';

const router = useRouter();
const cartStore = useCartStore();
const toast = useToast();

const placingOrder = ref(false);
const isDetectingLocation = ref(false);
const isReverseGeocoding = ref(false);

const map = ref(null);
const marker = ref(null);
const mapContainer = ref(null);

const form = ref({
    nom: '',
    email: '',
    telephone: '',
    wilaya: '',
    baladia: '',
    adresse: '',
    lat: null,
    lng: null
});

const cartItems = computed(() => cartStore.cartItems);
const totalPrice = computed(() => cartStore.totalPrice);
const totalItems = computed(() => cartStore.totalItems);

// Leaflet Icon Fix for Vite
const fixLeafletIcons = () => {
  delete L.Icon.Default.prototype._getIconUrl;
  L.Icon.Default.mergeOptions({
    iconRetinaUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon-2x.png',
    iconUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon.png',
    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png',
  });
};

const initMap = () => {
  if (map.value) return;

  fixLeafletIcons();
  
  // Default to Algiers center
  const initialLat = 36.7538;
  const initialLng = 3.0588;

  map.value = L.map('delivery-map', {
    scrollWheelZoom: false,
    zoomControl: true
  }).setView([initialLat, initialLng], 13);

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
  }).addTo(map.value);

  // Initial Marker
  marker.value = L.marker([initialLat, initialLng], {
    draggable: true
  }).addTo(map.value);

  // Map Click Event
  map.value.on('click', (e) => {
    updateMarker(e.latlng.lat, e.latlng.lng);
  });

  // Marker Drag Event
  marker.value.on('dragend', () => {
    const position = marker.value.getLatLng();
    updateMarker(position.lat, position.lng);
  });
};

const updateMarker = (lat, lng) => {
  if (marker.value) {
    marker.value.setLatLng([lat, lng]);
  }
  form.value.lat = lat;
  form.value.lng = lng;
  reverseGeocode(lat, lng);
};

const reverseGeocode = async (lat, lng) => {
  isReverseGeocoding.value = true;
  try {
    const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`, {
        headers: {
            'Accept-Language': 'fr'
        }
    });
    const data = await response.json();
    
    if (data.address) {
      // Logic for algerian addresses
      form.value.wilaya = data.address.state || data.address.province || data.address.region || '';
      form.value.baladia = data.address.suburb || data.address.town || data.address.city_district || data.address.village || data.address.municipality || '';
      
      const road = data.address.road || '';
      const neighborhood = data.address.neighbourhood || '';
      form.value.adresse = [neighborhood, road].filter(Boolean).join(', ');
    }
  } catch (error) {
    console.error('Reverse geocoding error:', error);
  } finally {
    isReverseGeocoding.value = false;
  }
};

const detectLocation = () => {
  if (!navigator.geolocation) {
    toast.error("La géolocalisation n'est pas supportée par votre navigateur.");
    return;
  }

  isDetectingLocation.value = true;
  navigator.geolocation.getCurrentPosition(
    (position) => {
      const { latitude, longitude } = position.coords;
      updateMarker(latitude, longitude);
      map.value.setView([latitude, longitude], 16);
      isDetectingLocation.value = false;
    },
    (error) => {
      console.error('Geolocation error:', error);
      toast.error("Impossible de récupérer votre position.");
      isDetectingLocation.value = false;
    }
  );
};

onMounted(() => {
    if (cartItems.value.length === 0) {
        router.push({ name: 'Home' });
        return;
    }
    initMap();
});

onBeforeUnmount(() => {
    if (map.value) {
        map.value.remove();
        map.value = null;
    }
});

const handlePlaceOrder = async () => {
    if (!form.value.nom || !form.value.telephone || !form.value.wilaya || !form.value.baladia) {
        toast.error('Veuillez remplir les informations obligatoires (Nom, Téléphone, Wilaya, Baladia).');
        return;
    }

    placingOrder.value = true;
    try {
        let coordString = '';
        if (form.value.lat && form.value.lng) {
            coordString = ` [Coordonnées GPS: ${form.value.lat.toFixed(6)}, ${form.value.lng.toFixed(6)}]`;
        }

        const orderData = {
            customer_name: form.value.nom,
            customer_email: form.value.email || `guest_${Date.now()}@quinc.dz`, 
            customer_phone: form.value.telephone,
            city: form.value.wilaya,
            shipping_address: `${form.value.baladia} - ${form.value.adresse || 'Sans adresse précise'}${coordString}`,
            items: cartItems.value.map(item => ({
                product_id: item.product?.id || item.product_id,
                quantity: item.quantity
            }))
        };

        await orderService.placeOrder(orderData);
        
        toast.success('Commande confirmée avec succès !');
        cartStore.clearCart();
        router.push({ name: 'Home' }); 
    } catch (err) {
        console.error('Order error:', err);
        toast.error(err.response?.data?.message || 'Erreur lors de la validation de la commande.');
    } finally {
        placingOrder.value = false;
    }
};
</script>

<template>
  <div class="bg-slate-50 min-h-screen">
    <div class="container mx-auto px-4 md:px-12 py-10 lg:py-16">
      <!-- Breadcrumb -->
      <div class="flex items-center gap-2 text-[13px] text-brand-secondary mb-10">
        <router-link to="/" class="hover:text-brand-accent transition-all duration-300">Accueil</router-link>
        <span class="opacity-30">/</span>
        <span class="text-brand-primary font-bold">Panier</span>
        <span class="opacity-30">/</span>
        <span class="text-brand-primary font-bold">Validation</span>
      </div>

      <div class="flex flex-col lg:flex-row gap-10 items-start">
        <!-- Main Form Area (eBay Style) -->
        <div class="flex-1 space-y-8 w-full max-w-3xl">
          <div class="flex items-center justify-between">
            <h1 class="text-3xl font-bold text-brand-primary mb-2">Finaliser votre commande</h1>
            <div class="p-2 bg-emerald-50 text-emerald-700 text-[11px] font-bold uppercase tracking-widest rounded-md border border-emerald-100 flex items-center gap-2">
               <ShieldCheck :size="14" />
               Achat Sécurisé
            </div>
          </div>
          
          <!-- Map Selection Card (New) -->
          <div class="bg-white rounded-sm border border-brand-border shadow-sm overflow-hidden group">
            <div class="bg-slate-50 px-6 py-4 border-b border-brand-border flex items-center justify-between">
              <div class="flex items-center gap-3">
                <MapIcon class="text-brand-primary" :size="20" />
                <h2 class="font-bold text-brand-primary">Indiquez votre emplacement sur la carte</h2>
              </div>
              <button 
                @click="detectLocation"
                :disabled="isDetectingLocation"
                class="bg-white hover:bg-brand-accent hover:text-white text-brand-primary border border-brand-border px-4 py-2 rounded-sm text-[11px] font-bold uppercase flex items-center gap-2 transition-all shadow-sm active:scale-95 disabled:opacity-50"
              >
                <Loader2 v-if="isDetectingLocation" class="animate-spin" :size="14" />
                <Navigation v-else :size="14" />
                Utiliser ma position
              </button>
            </div>
            
            <div class="relative h-[350px] bg-slate-100">
                <div id="delivery-map" class="h-full w-full z-10"></div>
                <div v-if="isReverseGeocoding" class="absolute inset-0 z-20 bg-white/40 backdrop-blur-[1px] flex items-center justify-center">
                    <div class="bg-white p-4 rounded-xl shadow-2xl border border-slate-100 flex items-center gap-3 animate-bounce">
                        <RefreshCw class="animate-spin text-brand-accent" :size="20" />
                        <span class="text-[11px] font-bold text-brand-primary uppercase tracking-widest">Identification...</span>
                    </div>
                </div>
            </div>
            
            <div class="bg-blue-50/50 p-4 border-t border-brand-border flex items-start gap-3">
                <div class="bg-white p-2 rounded-md border border-brand-border shadow-sm text-brand-accent">
                    <ShieldCheck :size="16" />
                </div>
                <p class="text-[11px] text-brand-secondary leading-relaxed">
                    <b>Astuce:</b> Déplacez le marqueur bleu exactement sur votre domicile pour une livraison ultra-précise. Les champs d'adresse ci-dessous se mettront à jour automatiquement.
                </p>
            </div>
          </div>

          <!-- Delivery Information -->
          <div class="bg-white rounded-sm border border-brand-border shadow-sm overflow-hidden">
            <div class="bg-slate-50 px-6 py-4 border-b border-brand-border flex items-center gap-3">
              <User class="text-brand-primary" :size="20" />
              <h2 class="font-bold text-brand-primary">Coordonnées personnelles</h2>
            </div>
            
            <div class="p-8 space-y-6">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nom -->
                <div class="space-y-1.5">
                  <label class="text-[13px] font-bold text-brand-primary uppercase tracking-wide">Nom Complet *</label>
                  <div class="relative">
                    <User :size="16" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
                    <input 
                      v-model="form.nom"
                      type="text" 
                      placeholder="Ex: Mohamed Amine"
                      class="w-full border-2 border-brand-border rounded-sm py-2.5 pl-10 pr-4 focus:border-brand-accent outline-none text-[14px] transition-colors bg-white font-medium"
                    />
                  </div>
                </div>

                <!-- Téléphone -->
                <div class="space-y-1.5">
                  <label class="text-[13px] font-bold text-brand-primary uppercase tracking-wide">Numéro de Téléphone *</label>
                  <div class="relative">
                    <Phone :size="16" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
                    <input 
                      v-model="form.telephone"
                      type="tel" 
                      placeholder="Ex: 0550 12 34 56"
                      class="w-full border-2 border-brand-border rounded-sm py-2.5 pl-10 pr-4 focus:border-brand-accent outline-none text-[14px] transition-colors bg-white font-medium"
                    />
                  </div>
                </div>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Email -->
                <div class="space-y-1.5">
                  <label class="text-[13px] font-bold text-brand-primary uppercase tracking-wide">Email (Optionnel)</label>
                  <div class="relative">
                    <Mail :size="16" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
                    <input 
                      v-model="form.email"
                      type="email" 
                      placeholder="votre@email.com"
                      class="w-full border-2 border-brand-border rounded-sm py-2.5 pl-10 pr-4 focus:border-brand-accent outline-none text-[14px] transition-colors bg-white font-medium"
                    />
                  </div>
                </div>

                <!-- Wilaya -->
                <div class="space-y-1.5">
                  <label class="text-[13px] font-bold text-brand-primary uppercase tracking-wide">Wilaya (Province) *</label>
                  <div class="relative">
                    <Building2 :size="16" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
                    <input 
                      v-model="form.wilaya"
                      type="text" 
                      placeholder="Ex: Alger, Oran..."
                      class="w-full border-2 border-brand-border rounded-sm py-2.5 pl-10 pr-4 focus:border-brand-accent outline-none text-[14px] transition-colors bg-white font-medium"
                    />
                  </div>
                </div>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Baladia -->
                <div class="space-y-1.5">
                  <label class="text-[13px] font-bold text-brand-primary uppercase tracking-wide">Commune (Baladia) *</label>
                  <div class="relative">
                    <MapIcon :size="16" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
                    <input 
                      v-model="form.baladia"
                      type="text" 
                      placeholder="Nom de votre commune"
                      class="w-full border-2 border-brand-border rounded-sm py-2.5 pl-10 pr-4 focus:border-brand-accent outline-none text-[14px] transition-colors bg-white font-medium"
                    />
                  </div>
                </div>

                <!-- Adresse -->
                <div class="space-y-1.5">
                  <label class="text-[13px] font-bold text-brand-primary uppercase tracking-wide">Adresse précise (Optionnel)</label>
                  <div class="relative">
                    <HomeIcon :size="16" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
                    <input 
                      v-model="form.adresse"
                      type="text" 
                      placeholder="N° rue, Bâtiment, Quartier"
                      class="w-full border-2 border-brand-border rounded-sm py-2.5 pl-10 pr-4 focus:border-brand-accent outline-none text-[14px] transition-colors bg-white font-medium"
                    />
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Shipping Summary -->
          <div class="bg-white rounded-sm border border-brand-border shadow-sm overflow-hidden">
            <div class="bg-slate-50 px-6 py-4 border-b border-brand-border flex items-center gap-3">
              <TruckIcon class="text-brand-primary" :size="20" />
              <h2 class="font-bold text-brand-primary">Mode d'Expédition</h2>
            </div>
            <div class="p-6">
              <div class="flex items-center gap-4 p-5 border-2 border-brand-accent bg-blue-50/20 rounded-md">
                <div class="bg-white p-4 rounded-xl border border-brand-border shadow-sm text-brand-accent">
                   <Package :size="28" />
                </div>
                <div>
                  <p class="font-bold text-brand-primary text-[16px]">Livraison Express à Domicile</p>
                  <p class="text-[12px] text-brand-secondary">Délais estimés: 24-72h après validation</p>
                </div>
                <div class="ml-auto text-right">
                   <span class="text-emerald-600 font-black text-[18px]">GRATUIT</span>
                   <p class="text-[11px] text-slate-400 line-through opacity-60">Estimation val: 600 DA</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Payment -->
          <div class="bg-white rounded-sm border border-brand-border shadow-sm overflow-hidden">
            <div class="bg-slate-50 px-6 py-4 border-b border-brand-border flex items-center gap-3">
              <CreditCard class="text-brand-primary" :size="20" />
              <h2 class="font-bold text-brand-primary">Mode de Paiement</h2>
            </div>
            <div class="p-6">
               <div class="flex items-center gap-4 p-5 border-2 border-brand-accent bg-blue-50/20 rounded-md">
                 <div class="bg-white p-4 rounded-xl border border-brand-border shadow-sm text-brand-accent">
                    <CheckCircle2 :size="28" />
                 </div>
                 <div>
                   <p class="font-bold text-brand-primary text-[16px]">Paiement à la Livraison (POD)</p>
                   <p class="text-[12px] text-brand-secondary">Contrôle du contenu avant paiement autorisé.</p>
                 </div>
                 <div class="ml-auto">
                    <div class="bg-brand-accent text-white p-1 rounded-full">
                        <CheckCircle2 :size="20" />
                    </div>
                 </div>
               </div>
            </div>
          </div>
        </div>

        <!-- Order Summary Side Card -->
        <aside class="w-full lg:w-[400px] space-y-6">
          <div class="bg-white rounded-sm border border-brand-border shadow-md p-8 sticky top-28">
            <h2 class="text-xl font-bold text-brand-primary border-b border-brand-border pb-6 mb-6 uppercase tracking-tight">Récapitulatif <span class="text-brand-secondary">({{ totalItems }} Articles)</span></h2>
            
            <div class="space-y-5 max-h-[350px] overflow-y-auto mb-8 pr-2 scrollbar-hide">
              <div v-for="item in cartItems" :key="item.product?.id || item.product_id" class="flex gap-5 items-center group/item hover:bg-slate-50 p-2 rounded-lg transition-all">
                <div class="h-20 w-20 bg-white border border-brand-border rounded-md p-2 shrink-0 shadow-sm group-hover/item:border-brand-accent transition-colors">
                   <img 
                    :src="item.product?.images?.[0]?.url || item.product?.images?.[0] || 'https://images.unsplash.com/photo-1590659664531-92576cc09569?auto=format&fit=crop&w=150&q=80'" 
                    class="h-full w-full object-contain"
                   />
                </div>
                <div class="flex-1 min-w-0">
                  <p class="font-bold text-[14px] text-brand-primary truncate leading-snug">{{ item.product?.name }}</p>
                  <p class="text-[11px] text-brand-secondary font-medium uppercase tracking-widest mt-1">Quantité: {{ item.quantity }}</p>
                </div>
                <div class="text-right">
                    <p class="text-[15px] font-bold text-brand-primary">{{ Math.round(parseFloat(item.product?.price || 0) * item.quantity) }}</p>
                    <p class="text-[10px] text-brand-secondary font-bold">DA</p>
                </div>
              </div>
            </div>

            <div class="space-y-4 pt-6 border-t border-brand-border mb-8 text-[14px]">
               <div class="flex justify-between text-brand-secondary font-medium">
                 <span>Sous-total Panier</span>
                 <span class="text-brand-primary font-bold">{{ Math.round(totalPrice) }} DA</span>
               </div>
               <div class="flex justify-between text-brand-secondary font-medium">
                 <span>Logistique & Livraison</span>
                 <span class="text-emerald-600 font-bold uppercase tracking-wider">Gratuit</span>
               </div>
               <div class="flex justify-between text-brand-primary font-black text-[22px] pt-6 border-t border-brand-border items-end">
                 <div class="flex flex-col">
                    <span class="text-[10px] text-brand-secondary uppercase tracking-[0.2em] font-bold mb-1">Total Net à payer</span>
                    <span>Total</span>
                 </div>
                 <div class="text-right">
                    <span>{{ Math.round(totalPrice) }}</span>
                    <span class="text-[13px] ml-1 opacity-40">DA</span>
                 </div>
               </div>
            </div>

            <button 
              @click="handlePlaceOrder"
              :disabled="placingOrder"
              class="w-full bg-brand-accent hover:bg-blue-700 text-white py-5 rounded-sm font-bold flex items-center justify-center gap-4 transition-all duration-300 disabled:opacity-50 active:scale-95 shadow-lg shadow-brand-accent/20 text-[16px] uppercase tracking-widest"
            >
              <Loader2 v-if="placingOrder" class="animate-spin" :size="22" />
              <template v-else>
                Confirmer l'Ordre
                <ArrowRight :size="22" />
              </template>
            </button>

            <div class="mt-8 flex flex-col gap-4 text-[11px] text-brand-secondary bg-slate-50 p-5 rounded-md border border-brand-border">
               <div class="flex items-center gap-3">
                 <ShieldCheck :size="18" class="text-emerald-500 shrink-0" />
                 <span><b>Transaction Sécurisée</b> - Aucune donnée de paiement stockée.</span>
               </div>
               <div class="flex items-center gap-3">
                 <Truck :size="18" class="text-brand-accent shrink-0" />
                 <span><b>Garantie Réception</b> - Vérifiez votre colis avant tout paiement.</span>
               </div>
            </div>
          </div>
        </aside>
      </div>
    </div>
  </div>
</template>

<style scoped>
.scrollbar-hide::-webkit-scrollbar {
  display: none;
}
.scrollbar-hide {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
/* Ensure the map container has a height and isn't hidden by transitions if any */
#delivery-map {
  min-height: 350px;
  cursor: crosshair;
}

/* Leaflet control style override */
:deep(.leaflet-control-attribution) {
    font-size: 8px !important;
}
:deep(.leaflet-bar) {
    border: none !important;
    box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1) !important;
}
</style>
