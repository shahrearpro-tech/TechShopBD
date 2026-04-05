<template>
  <div class="min-h-screen bg-gray-50 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 text-center">
      <div class="bg-white p-10 rounded-3xl shadow-xl border border-gray-100">
        <!-- Success Icon Animation -->
        <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-green-100 mb-8 animate-bounce">
          <svg class="h-12 w-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
          </svg>
        </div>

        <h2 class="text-3xl font-black text-gray-900 mb-2">Order Confirmed!</h2>
        <p class="text-gray-500 mb-8">
          Thank you for your purchase. Your order <span v-if="orderId" class="font-bold text-indigo-600">#{{ orderId }}</span> has been placed successfully.
        </p>

        <div class="space-y-4">
          <p class="text-sm text-gray-400">
            We've sent a confirmation email to your inbox. <br>
            We'll notify you when it ships!
          </p>

          <div class="flex flex-col space-y-3 pt-6">
            <router-link 
              to="/products" 
              class="w-full flex justify-center py-3 px-4 border border-transparent text-sm font-bold rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 shadow-lg shadow-indigo-100 transition-all"
            >
              Continue Shopping
            </router-link>
            
            <router-link 
              to="/" 
              class="w-full flex justify-center py-3 px-4 border border-gray-200 text-sm font-bold rounded-xl text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all"
            >
              Return Home
            </router-link>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();
const orderId = computed(() => route.query.order_id);
</script>
