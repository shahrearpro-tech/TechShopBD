<template>
  <div class="min-h-screen bg-gray-50 py-16">
    <div class="container mx-auto px-4">
      <div class="mb-16">
        <h1 class="text-6xl font-black text-gray-900 tracking-tighter mb-2">Your Bag</h1>
        <p class="text-gray-500 font-medium text-lg">Review your selections before completing order.</p>
      </div>

      <div v-if="loading" class="text-center py-32">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-gray-100 border-t-indigo-600"></div>
        <p class="mt-6 text-gray-500 font-bold uppercase tracking-widest text-[10px]">Retrieving Selections...</p>
      </div>

      <div v-else-if="items.length === 0" class="text-center py-32 bg-white rounded-[3rem] shadow-sm border border-gray-100 px-6">
        <div class="bg-gray-50 inline-block p-8 rounded-[2.5rem] mb-8 border border-gray-100">
          <svg class="h-16 w-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
          </svg>
        </div>
        <h2 class="text-4xl font-black text-gray-900 mb-4 tracking-tight">Nothing here yet.</h2>
        <p class="text-gray-500 mb-12 max-w-md mx-auto leading-relaxed">Your shopping bag is currently empty. Start building your custom machine or explore our workstation hardware.</p>
        <div class="flex flex-col sm:flex-row justify-center gap-4">
          <router-link to="/pc-builder" class="px-10 py-5 bg-gray-900 text-white font-black text-xs uppercase tracking-[0.2em] rounded-2xl hover:bg-indigo-600 transition-all duration-300 shadow-xl active:scale-95">
            PC Builder
          </router-link>
          <router-link to="/products" class="px-10 py-5 bg-white border-2 border-gray-100 text-gray-900 font-black text-xs uppercase tracking-[0.2em] rounded-2xl hover:border-gray-900 transition-all duration-300 active:scale-95">
            Hardware Store
          </router-link>
        </div>
      </div>

      <div v-else class="grid grid-cols-1 lg:grid-cols-12 gap-16">
        <!-- Cart Items -->
        <div class="lg:col-span-8 space-y-8">
          <div 
            v-for="item in items" 
            :key="item.id" 
            class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 p-8 hover:shadow-2xl hover:shadow-indigo-500/5 transition-all duration-500 group"
          >
            <div class="flex flex-col md:flex-row items-center gap-10">
              <!-- Product Image -->
              <div class="w-48 h-48 bg-gray-50 rounded-3xl flex items-center justify-center p-8 flex-shrink-0 border border-gray-100 transition-colors group-hover:bg-white duration-500 overflow-hidden">
                <img 
                  :src="getImageUrl(item.product)" 
                  @error="handleImageError"
                  class="max-w-full max-h-full object-contain transform group-hover:scale-110 transition-transform duration-700 ease-out"
                  :alt="item.product?.name"
                >
              </div>

              <!-- Product Info -->
              <div class="flex-1 min-w-0 text-center md:text-left">
                <div class="mb-2">
                  <span class="text-[10px] font-black text-indigo-500 uppercase tracking-widest">{{ item.product?.category?.name || 'Hardware' }}</span>
                </div>
                <router-link :to="'/products/' + item.product_id" class="block group-hover:text-indigo-600 transition-colors duration-300">
                  <h3 class="font-black text-2xl text-gray-900 mb-3 line-clamp-2 leading-tight tracking-tight">
                    {{ item.product ? item.product.name : 'Unknown Component' }}
                  </h3>
                </router-link>
                <div class="flex flex-wrap justify-center md:justify-start items-center gap-4 text-sm font-medium text-gray-400">
                  <p>Unit Cost: <span class="text-gray-900 font-black">${{ parseFloat(item.price || 0).toFixed(2) }}</span></p>
                  <span class="w-1 h-1 bg-gray-200 rounded-full"></span>
                  <p>Manufacturer: <span class="text-gray-900 font-black">{{ item.product?.brand?.name || 'GENERIC' }}</span></p>
                </div>
              </div>

              <!-- Quantity & Total -->
              <div class="flex flex-col items-center md:items-end gap-6 flex-shrink-0 pt-6 md:pt-0 border-t md:border-t-0 border-gray-50 w-full md:w-auto">
                <div class="text-center md:text-right">
                  <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Extended Total</p>
                  <p class="text-3xl font-black text-gray-900 tracking-tighter">${{ ((item.price || 0) * (item.quantity || 0)).toFixed(2) }}</p>
                </div>

                <div class="flex items-center gap-4 bg-gray-50 p-2 rounded-2xl border border-gray-100">
                  <button 
                    @click="updateQty(item, -1)" 
                    class="w-10 h-10 flex items-center justify-center hover:bg-white hover:text-indigo-600 font-black text-lg rounded-xl transition-all duration-300 shadow-sm hover:shadow-md disabled:opacity-20"
                    :disabled="item.quantity <= 1"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M20 12H4" /></svg>
                  </button>
                  <span class="font-black text-lg min-w-[30px] text-center text-gray-900">{{ item.quantity }}</span>
                  <button 
                    @click="updateQty(item, 1)" 
                    class="w-10 h-10 flex items-center justify-center hover:bg-white hover:text-indigo-600 font-black text-lg rounded-xl transition-all duration-300 shadow-sm hover:shadow-md"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" /></svg>
                  </button>
                </div>

                <button 
                  @click="removeItem(item.id)" 
                  class="flex items-center gap-2 text-gray-300 hover:text-rose-500 font-black text-[10px] uppercase tracking-widest transition-colors duration-300"
                >
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                  </svg>
                  <span>Decommission</span>
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-4">
          <div class="bg-gray-900 rounded-[3rem] shadow-2xl p-10 sticky top-12 border border-gray-800">
            <h3 class="text-3xl font-black text-white mb-10 tracking-tighter border-b border-white/5 pb-6">Final Assessment</h3>
            
            <div class="space-y-6 mb-10 text-sm font-medium">
              <div class="flex justify-between items-center text-gray-400">
                <span>Hardware Subtotal</span>
                <span class="text-white font-black">${{ (subtotal || 0).toFixed(2) }}</span>
              </div>
              <div class="flex justify-between items-center text-gray-400">
                <span>Logistic Fees</span>
                <span class="text-indigo-400 font-black">Calculated at Checkout</span>
              </div>
              <div class="flex justify-between items-center text-gray-400">
                <span>Sales Tax</span>
                <span class="text-white font-black italic">VAT Included</span>
              </div>
            </div>

            <div class="bg-white/5 backdrop-blur-md rounded-3xl p-8 mb-10 border border-white/5 shadow-inner">
              <div class="flex justify-between items-center">
                <p class="text-[10px] font-black text-indigo-400 uppercase tracking-widest leading-none mb-1">Account Payable</p>
                <div class="text-right">
                  <span class="text-4xl font-black text-white tracking-tighter">
                    ${{ (subtotal || 0).toFixed(2) }}
                  </span>
                </div>
              </div>
            </div>

            <router-link 
              to="/checkout" 
              class="block w-full bg-indigo-600 text-white text-center font-black text-xs uppercase tracking-[0.2em] py-5 rounded-2xl hover:bg-indigo-500 transition-all duration-300 shadow-[0_10px_20px_-5px_rgba(79,70,229,0.5)] active:scale-95 mb-4"
            >
              Initiate Checkout
            </router-link>

            <router-link 
              to="/products" 
              class="block w-full bg-white/5 text-white/60 text-center font-black text-[10px] uppercase tracking-widest py-5 rounded-2xl border border-white/5 hover:bg-white/10 hover:text-white transition-all duration-300"
            >
              Continue Sourcing
            </router-link>

            <!-- Trust Badges -->
            <div class="mt-12 pt-10 border-t border-white/5 space-y-6">
              <div class="flex items-center gap-4 text-[10px] font-black text-gray-500 uppercase tracking-widest">
                <div class="bg-emerald-500/10 p-2 rounded-xl border border-emerald-500/20">
                  <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                  </svg>
                </div>
                <span>Free global logistics over $100</span>
              </div>
              <div class="flex items-center gap-4 text-[10px] font-black text-gray-500 uppercase tracking-widest">
                <div class="bg-emerald-500/10 p-2 rounded-xl border border-emerald-500/20">
                  <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                  </svg>
                </div>
                <span>Encrypted architecture</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted } from 'vue';
import { useCartStore } from '../stores/cart';

const cartStore = useCartStore();

const items = computed(() => cartStore.items);
const loading = computed(() => cartStore.loading);
const subtotal = computed(() => cartStore.subtotal);

onMounted(() => {
  cartStore.fetchCart();
});

const updateQty = (item, change) => {
  const newQty = item.quantity + change;
  if (newQty > 0) {
    cartStore.updateQuantity(item.id, newQty);
  }
};

const removeItem = (id) => {
  if(confirm('Are you sure you want to remove this item?')) {
    cartStore.removeFromCart(id);
  }
};
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
