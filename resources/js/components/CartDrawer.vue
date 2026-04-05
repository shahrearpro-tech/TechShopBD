<template>
  <div 
    v-if="isOpen" 
    class="fixed inset-0 z-50 overflow-hidden" 
    aria-labelledby="slide-over-title" 
    role="dialog" 
    aria-modal="true"
  >
    <div class="absolute inset-0 overflow-hidden">
      <!-- Background overlay -->
      <div 
        @click="closeDrawer"
        class="absolute inset-0 bg-gray-500 bg-opacity-75 transition-opacity backdrop-blur-sm" 
        aria-hidden="true"
      ></div>

      <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
        <div class="pointer-events-auto w-screen max-w-md transform transition ease-in-out duration-500 sm:duration-700">
          <div class="flex h-full flex-col overflow-y-scroll bg-white shadow-2xl">
            <div class="flex-1 overflow-y-auto px-4 py-6 sm:px-6">
              <div class="flex items-start justify-between">
                <h2 class="text-2xl font-black text-gray-900" id="slide-over-title">Shopping Cart</h2>
                <div class="ml-3 flex h-7 items-center">
                  <button 
                    @click="closeDrawer"
                    type="button" 
                    class="relative -m-2 p-2 text-gray-400 hover:text-gray-500 transition"
                  >
                    <span class="absolute -inset-0.5"></span>
                    <span class="sr-only">Close panel</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                  </button>
                </div>
              </div>

              <div class="mt-8">
                <div class="flow-root">
                  <ul role="list" class="-my-6 divide-y divide-gray-200" v-if="items.length > 0">
                    <li v-for="item in items" :key="item.id" class="flex py-6">
                      <div class="h-24 w-24 flex-shrink-0 overflow-hidden rounded-md border border-gray-200">
                        <img :src="productImage(item.product)" :alt="item.product.name" class="h-full w-full object-cover object-center">
                      </div>

                      <div class="ml-4 flex flex-1 flex-col">
                        <div>
                          <div class="flex justify-between text-base font-bold text-gray-900">
                            <h3>{{ item.product.name }}</h3>
                            <p class="ml-4">${{ (item.price * item.quantity).toFixed(2) }}</p>
                          </div>
                          <p class="mt-1 text-sm text-gray-500">{{ item.product.brand?.name }}</p>
                        </div>
                        <div class="flex flex-1 items-end justify-between text-sm">
                          <div class="flex items-center space-x-2">
                             <button @click="updateQuantity(item.id, item.quantity - 1)" class="w-6 h-6 flex items-center justify-center bg-gray-100 rounded hover:bg-gray-200 disabled:opacity-50" :disabled="item.quantity <= 1">-</button>
                             <span class="font-bold">{{ item.quantity }}</span>
                             <button @click="updateQuantity(item.id, item.quantity + 1)" class="w-6 h-6 flex items-center justify-center bg-gray-100 rounded hover:bg-gray-200">+</button>
                          </div>

                          <div class="flex">
                            <button @click="removeItem(item.id)" type="button" class="font-bold text-red-600 hover:text-red-500">Remove</button>
                          </div>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div v-else class="text-center py-20">
                     <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                     </svg>
                     <p class="mt-4 text-gray-500 font-medium">Your cart is empty</p>
                  </div>
                </div>
              </div>
            </div>

            <div class="border-t border-gray-200 px-4 py-6 sm:px-6" v-if="items.length > 0">
              <div class="flex justify-between text-base font-black text-gray-900">
                <p>Subtotal</p>
                <p>${{ subtotal.toFixed(2) }}</p>
              </div>
              <p class="mt-0.5 text-sm text-gray-500">Shipping and taxes calculated at checkout.</p>
              <div class="mt-6 flex flex-col gap-3">
                <router-link 
                  to="/checkout" 
                  @click="closeDrawer"
                  class="flex items-center justify-center rounded-2xl border border-transparent bg-gray-900 px-6 py-4 text-xs font-black uppercase tracking-widest text-white shadow-xl hover:bg-indigo-600 transition-all duration-300 active:scale-95"
                >
                  Checkout
                </router-link>
                
                <router-link 
                  to="/cart" 
                  @click="closeDrawer"
                  class="flex items-center justify-center rounded-2xl border border-gray-200 bg-white px-6 py-4 text-xs font-black uppercase tracking-widest text-gray-900 hover:border-indigo-600 transition-all duration-300 active:scale-95"
                >
                  View Full Cart
                </router-link>
              </div>

              <div class="mt-6 flex justify-center text-center text-sm text-gray-500">
                <p>
                  or
                  <button @click="closeDrawer" type="button" class="font-bold text-indigo-600 hover:text-indigo-500">
                    Continue Shopping
                    <span aria-hidden="true"> &rarr;</span>
                  </button>
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { useCartStore } from '../stores/cart';

const cartStore = useCartStore();

const isOpen = computed(() => cartStore.isDrawerOpen);
const items = computed(() => cartStore.items);
const subtotal = computed(() => cartStore.subtotal);

const closeDrawer = () => {
    cartStore.setDrawerOpen(false);
};

const updateQuantity = (id, quantity) => {
    cartStore.updateQuantity(id, quantity);
};

const removeItem = (id) => {
    cartStore.removeFromCart(id);
};

const productImage = (product) => {
  if (product.images && product.images.length > 0) {
    const imageUrl = product.images[0].image_path || product.images[0].image_url;
    if (imageUrl && imageUrl.startsWith('http')) return imageUrl;
    return `/storage/${imageUrl}`;
  }
  return 'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" width="400" height="400"%3E%3Crect fill="%23f0f0f0" width="400" height="400"/%3E%3Ctext fill="%23999" font-family="sans-serif" font-size="24" dy="10.5" font-weight="bold" x="50%25" y="50%25" text-anchor="middle"%3ENo Image%3C/text%3E%3C/svg%3E';
};
</script>
