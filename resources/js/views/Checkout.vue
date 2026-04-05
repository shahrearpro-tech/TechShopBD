<template>
  <div class="min-h-screen bg-gray-50 py-12">
    <div class="container mx-auto px-4 max-w-screen-2xl">
      <div class="flex items-center mb-8">
        <router-link to="/cart" class="flex items-center text-gray-500 hover:text-indigo-600 transition mr-4">
            <i class="bi bi-arrow-left mr-2"></i>
            Back to Cart
        </router-link>
        <h1 class="text-3xl md:text-4xl font-black text-gray-900 tracking-tight">Checkout</h1>
      </div>
      
      <div class="flex flex-col lg:flex-row gap-12">
         <!-- Checkout Form -->
         <div class="flex-1">
            <form @submit.prevent="placeOrder" class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-200/50 p-8 md:p-12 border border-gray-100">
               
               <!-- Shipping Section -->
               <div class="mb-10">
                   <div class="flex items-center mb-6">
                       <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 mr-4 font-black">1</div>
                       <h2 class="text-2xl font-black text-gray-900">Shipping Details</h2>
                   </div>
                   
                   <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pl-0 md:pl-14">
                      <div class="space-y-2">
                         <label class="block text-sm font-bold text-gray-700 uppercase tracking-wide">Full Name</label>
                         <input type="text" v-model="form.name" class="w-full px-5 py-4 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 outline-none transition-all font-medium" placeholder="e.g. John Doe" required>
                      </div>
                      <div class="space-y-2">
                         <label class="block text-sm font-bold text-gray-700 uppercase tracking-wide">Phone Number</label>
                         <input type="tel" v-model="form.phone" class="w-full px-5 py-4 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 outline-none transition-all font-medium" placeholder="+880 1XXX-XXXXXX" required>
                      </div>
                      <div class="md:col-span-2 space-y-2">
                         <label class="block text-sm font-bold text-gray-700 uppercase tracking-wide">Delivery Address</label>
                         <textarea v-model="form.address" rows="3" class="w-full px-5 py-4 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 outline-none transition-all font-medium resize-none" placeholder="Street address, apartment, suite, etc." required></textarea>
                      </div>
                      <div class="space-y-2">
                         <label class="block text-sm font-bold text-gray-700 uppercase tracking-wide">City</label>
                         <input type="text" v-model="form.city" class="w-full px-5 py-4 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 outline-none transition-all font-medium" placeholder="Dhaka" required>
                      </div>
                      <div class="space-y-2">
                         <label class="block text-sm font-bold text-gray-700 uppercase tracking-wide">Postal Code</label>
                         <input type="text" v-model="form.postal_code" class="w-full px-5 py-4 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 outline-none transition-all font-medium" placeholder="1234" required>
                      </div>
                   </div>
               </div>
               
               <!-- Payment Section -->
               <div class="mb-10">
                   <div class="flex items-center mb-6">
                       <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 mr-4 font-black">2</div>
                       <h2 class="text-2xl font-black text-gray-900">Payment Method</h2>
                   </div>
                   
                   <div class="space-y-4 pl-0 md:pl-14">
                      <label 
                        class="flex items-center p-6 border-2 rounded-2xl cursor-pointer transition-all hover:bg-gray-50 group relative overflow-hidden"
                        :class="form.payment_method === 'cod' ? 'border-indigo-600 bg-indigo-50/50' : 'border-gray-200'"
                      >
                         <div class="flex items-center justify-center w-6 h-6 border-2 rounded-full mr-4 transition-colors"
                             :class="form.payment_method === 'cod' ? 'border-indigo-600 bg-indigo-600' : 'border-gray-300'">
                             <div class="w-2.5 h-2.5 bg-white rounded-full" v-if="form.payment_method === 'cod'"></div>
                         </div>
                         <input type="radio" v-model="form.payment_method" value="cod" class="hidden">
                         
                         <div class="flex-1">
                             <div class="flex items-center justify-between">
                                 <span class="font-bold text-lg text-gray-900">Cash on Delivery</span>
                                 <i class="bi bi-cash-stack text-2xl text-gray-400 group-hover:text-indigo-600 transition-colors"></i>
                             </div>
                             <p class="text-sm text-gray-500 mt-1">Pay when you receive your products at your doorstep.</p>
                         </div>
                      </label>

                      <label 
                        class="flex items-center p-6 border-2 rounded-2xl cursor-pointer transition-all hover:bg-gray-50 group relative overflow-hidden"
                        :class="form.payment_method === 'online' ? 'border-indigo-600 bg-indigo-50/50' : 'border-gray-200'"
                      >
                         <div class="flex items-center justify-center w-6 h-6 border-2 rounded-full mr-4 transition-colors"
                             :class="form.payment_method === 'online' ? 'border-indigo-600 bg-indigo-600' : 'border-gray-300'">
                             <div class="w-2.5 h-2.5 bg-white rounded-full" v-if="form.payment_method === 'online'"></div>
                         </div>
                         <input type="radio" v-model="form.payment_method" value="online" class="hidden">
                         
                         <div class="flex-1">
                             <div class="flex items-center justify-between">
                                 <span class="font-bold text-lg text-gray-900">Online Payment</span>
                                 <div class="flex space-x-2">
                                     <i class="bi bi-credit-card-2-front text-2xl text-gray-400 group-hover:text-indigo-600 transition-colors"></i>
                                 </div>
                             </div>
                             <p class="text-sm text-gray-500 mt-1">Pay securely via SSLCommerz (Bkash, Nagad, Cards).</p>
                         </div>
                      </label>
                   </div>
               </div>
               
               <!-- Submit Button (Desktop) -->
               <div class="hidden lg:block pl-14">
                   <button 
                      type="submit" 
                      class="w-full bg-gray-900 text-white font-black text-lg py-5 rounded-2xl hover:bg-indigo-600 transition-all duration-300 shadow-xl hover:shadow-indigo-500/30 transform hover:-translate-y-1 disabled:opacity-70 disabled:cursor-not-allowed flex items-center justify-center space-x-3"
                      :disabled="processing"
                   >
                      <span v-if="processing" class="animate-spin h-5 w-5 border-2 border-white border-t-transparent rounded-full px-1"></span>
                      <span>{{ processing ? 'Processing Order...' : 'Confirm Order' }}</span>
                      <i v-if="!processing" class="bi bi-arrow-right"></i>
                   </button>
                   <p class="text-center text-xs text-gray-400 mt-4 flex items-center justify-center">
                       <i class="bi bi-shield-lock-fill mr-1.5"></i>
                       Your data is encrypted and secure.
                   </p>
               </div>
            </form>
         </div>
         
         <!-- Order Summary -->
         <div class="w-full lg:w-[450px]">
            <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-200/50 p-8 border border-gray-100 sticky top-24">
               <h3 class="text-2xl font-black text-gray-900 mb-6 flex items-center">
                   <i class="bi bi-bag-check-fill text-indigo-600 mr-3"></i>
                   Order Summary
               </h3>
               
               <div class="space-y-4 mb-6 max-h-[400px] overflow-y-auto pr-2 custom-scrollbar">
                  <div v-for="item in cartItems" :key="item.id" class="flex items-start py-4 border-b border-gray-50 last:border-0 group">
                     <div class="h-20 w-20 bg-gray-50 rounded-2xl overflow-hidden flex-shrink-0 border border-gray-100 p-2 group-hover:bg-white transition-colors duration-300">
                         <img 
                            :src="getImageUrl(item.product)" 
                            @error="handleImageError"
                            class="w-full h-full object-contain transform group-hover:scale-110 transition-transform duration-700 ease-out" 
                            :alt="item.product?.name"
                         >
                     </div>
                     <div class="ml-4 flex-1">
                         <h4 class="font-bold text-gray-900 text-sm line-clamp-2 leading-tight mb-2 group-hover:text-indigo-600 transition-colors duration-300">{{ item.product?.name }}</h4>
                         <div class="flex justify-between items-center">
                             <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest bg-gray-50 px-2 py-0.5 rounded-lg border border-gray-100 group-hover:border-indigo-100 group-hover:text-indigo-600 transition-all duration-300">Qty: {{ item.quantity }}</span>
                             <span class="font-black text-gray-900 text-base tracking-tight">${{ ((item.price || 0) * (item.quantity || 0)).toFixed(2) }}</span>
                         </div>
                     </div>
                  </div>
               </div>
               
               <div class="bg-gray-50 rounded-2xl p-6 space-y-3">
                  <div class="flex justify-between text-sm">
                     <span class="text-gray-600 font-medium">Subtotal</span>
                     <span class="font-bold text-gray-900">${{ (subtotal || 0).toFixed(2) }}</span>
                  </div>
                  <div class="flex justify-between text-sm">
                     <span class="text-gray-600 font-medium">Shipping & Handling</span>
                     <span class="font-bold text-gray-900">$5.00</span>
                  </div>
                  <div class="border-t border-gray-200 pt-3 mt-3">
                      <div class="flex justify-between text-xl font-black">
                         <span class="text-gray-900">Total</span>
                         <span class="text-indigo-600">${{ ((subtotal || 0) + 5).toFixed(2) }}</span>
                      </div>
                      <p class="text-xs text-gray-400 mt-1 text-right">Including VAT</p>
                  </div>
               </div>

               <!-- Mobile Helper Button -->
               <div class="lg:hidden mt-6">
                   <button 
                      @click="placeOrder"
                      class="w-full bg-gray-900 text-white font-black text-lg py-5 rounded-2xl hover:bg-indigo-600 transition-all duration-300 shadow-xl disabled:opacity-70 disabled:cursor-not-allowed flex items-center justify-center space-x-3"
                      :disabled="processing"
                   >
                      <span v-if="processing" class="animate-spin h-5 w-5 border-2 border-white border-t-transparent rounded-full px-1"></span>
                      <span>{{ processing ? 'Processing...' : 'Confirm Order' }}</span>
                   </button>
               </div>
            </div>
         </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref, computed, onMounted } from 'vue';
import { useCartStore } from '../stores/cart';
import { useRouter } from 'vue-router';
import axios from 'axios';

const cartStore = useCartStore();
const router = useRouter();

const cartItems = computed(() => cartStore.items);
const subtotal = computed(() => cartStore.subtotal);

const processing = ref(false);
const form = reactive({
  name: '',
  phone: '',
  address: '',
  city: '',
  postal_code: '',
  payment_method: 'cod'
});

onMounted(async () => {
  // Ensure cart is loaded
  if (cartStore.items.length === 0) {
     await cartStore.fetchCart();
  }
  
  // Redirect if cart empty
  if (cartStore.items.length === 0) {
      router.push('/products');
  }
});

const placeOrder = async () => {
  processing.value = true;
  try {
     const orderData = {
        ...form,
        items: cartItems.value.map(item => ({
           id: item.product_id, // Ensure this matches backend expectation (product_id vs id)
           quantity: item.quantity
        })),
        total: subtotal.value + 5 // Include shipping logic
     };
     
     const response = await axios.post('/api/orders', orderData);
     
     // Success
     await cartStore.clearCart(); // Wait for clear
     
     // Navigate to Thank You page with Order ID
     const orderId = response.data.order_id || response.data.order_number || response.data.id;
     router.push({ name: 'ThankYou', query: { order_id: orderId } });
     
  } catch (error) {
     console.error('Order failed:', error);
     alert('Failed to place order. Please check your details and try again.');
  } finally {
     processing.value = false;
  }
};
</script>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
  width: 4px;
}
.custom-scrollbar::-webkit-scrollbar-track {
  background: #f1f1f1; 
}
.custom-scrollbar::-webkit-scrollbar-thumb {
  background: #cbd5e1; 
  border-radius: 4px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
  background: #94a3b8; 
}
</style>
