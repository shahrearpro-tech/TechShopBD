<script setup>
import { ref, onMounted, computed } from 'vue';
import { useCartStore } from '../stores/cart';
import { useAuthStore } from '../stores/auth';
import { useRouter } from 'vue-router';

const mobileMenuOpen = ref(false);
const userMenuOpen = ref(false);
const cartStore = useCartStore();
const authStore = useAuthStore();
const router = useRouter();

const isAuthenticated = computed(() => authStore.isAuthenticated);
const user = computed(() => authStore.user);
const isAdmin = computed(() => authStore.isAdmin);

onMounted(() => {
  cartStore.fetchCart();
});

const handleLogout = async () => {
    await authStore.logout();
    router.push('/login');
};

const navLinks = [
  { name: 'Home', path: '/' },
  { name: 'Products', path: '/products' },
  { name: 'PC Builder', path: '/pc-builder' },
  { name: 'About', path: '/about' },
];
</script>

<template>
  <nav class="sticky top-0 z-50 backdrop-blur-lg bg-white/80 border-b border-gray-200/50 shadow-lg">
    <div class="container mx-auto px-4 max-w-screen-2xl">
      <div class="flex justify-between items-center h-20">
        <!-- Logo -->
        <router-link to="/" class="flex items-center space-x-3 group">
          <div class="relative">
            <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-lg blur opacity-75 group-hover:opacity-100 transition"></div>
            <div class="relative bg-gradient-to-r from-indigo-600 to-purple-600 p-2 rounded-lg">
              <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
              </svg>
            </div>
          </div>
          <div>
            <h1 class="text-2xl font-black bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
              TechShop BD
            </h1>
            <p class="text-xs text-gray-500 font-medium">Build Your Dream PC</p>
          </div>
        </router-link>

        <!-- Desktop Navigation -->
        <div class="hidden md:flex items-center space-x-1">
          <router-link 
            v-for="link in navLinks" 
            :key="link.path" 
            :to="link.path"
            class="px-4 py-2 rounded-lg font-semibold text-gray-700 hover:bg-gradient-to-r hover:from-indigo-50 hover:to-purple-50 hover:text-indigo-700 transition-all duration-200 relative group"
          >
            {{ link.name }}
            <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-gradient-to-r from-indigo-600 to-purple-600 group-hover:w-full transition-all duration-300"></span>
          </router-link>
        </div>

        <!-- Right Side Actions -->
        <div class="flex items-center space-x-3">
          <!-- Cart Icon -->
          <button @click="cartStore.setDrawerOpen(true)" class="relative group p-2">
            <svg class="w-6 h-6 text-gray-700 group-hover:text-indigo-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <span 
              v-if="cartStore.itemCount > 0" 
              class="absolute top-0 right-0 bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-[10px] font-bold rounded-full w-5 h-5 flex items-center justify-center border-2 border-white"
            >
              {{ cartStore.itemCount }}
            </span>
          </button>

          <!-- User Menu -->
          <div class="relative">
            <button 
              @click="userMenuOpen = !userMenuOpen"
              class="flex items-center space-x-2 text-gray-700 hover:text-indigo-600 transition p-2"
            >
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
              </svg>
            </button>
            
            <!-- Dropdown Menu -->
            <div v-if="userMenuOpen" class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-2xl border border-gray-100 py-2 z-50">
               <template v-if="isAuthenticated">
                  <div class="px-4 py-2 border-b border-gray-50 mb-1">
                     <p class="text-xs font-bold text-gray-400 uppercase">Signed in as</p>
                     <p class="text-sm font-black text-indigo-700 truncate">{{ user.name }}</p>
                  </div>
                  <router-link v-if="isAdmin" to="/admin/dashboard" class="block px-4 py-2 text-sm font-bold text-gray-700 hover:bg-indigo-50 hover:text-indigo-700">Admin Panel</router-link>
                  <router-link to="/dashboard" class="block px-4 py-2 text-sm font-bold text-gray-700 hover:bg-indigo-50 hover:text-indigo-700">My Dashboard</router-link>
                  <button @click="handleLogout" class="w-full text-left px-4 py-2 text-sm font-bold text-red-600 hover:bg-red-50">Logout</button>
               </template>
               <template v-else>
                  <router-link to="/login" class="block px-4 py-2 text-sm font-bold text-gray-700 hover:bg-indigo-50 hover:text-indigo-700">Login</router-link>
                  <router-link to="/register" class="block px-4 py-2 text-sm font-bold text-gray-700 hover:bg-indigo-50 hover:text-indigo-700">Register</router-link>
               </template>
            </div>
          </div>

          <!-- Mobile Menu Toggle -->
          <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 rounded-lg hover:bg-gray-100">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>
        </div>
      </div>
    </div>
  </nav>
</template>
