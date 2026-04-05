<template>
  <div class="flex h-screen bg-gray-50 font-sans text-gray-900 overflow-hidden">
    <!-- Sidebar -->
    <aside 
      class="fixed inset-y-0 left-0 bg-white border-r border-gray-200 w-64 transform transition-transform duration-300 lg:relative lg:translate-x-0 z-40"
      :class="{ '-translate-x-full': !sidebarOpen }"
    >
      <div class="flex flex-col h-full">
        <!-- Sidebar Header -->
        <div class="h-20 flex items-center px-6 border-b border-gray-100">
           <router-link to="/" class="flex items-center space-x-3 group">
              <div class="bg-gradient-to-br from-indigo-600 to-purple-600 p-2 rounded-xl shadow-lg shadow-indigo-200">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
              </div>
              <h1 class="text-xl font-black bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">TechShop</h1>
           </router-link>
        </div>

        <!-- Sidebar Links -->
        <nav class="flex-1 overflow-y-auto pt-6 px-4 space-y-1">
          <router-link 
            v-for="link in navigation" 
            :key="link.name" 
            :to="link.path"
            class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-200 font-bold text-sm group"
            :class="[
                $route.path === link.path 
                ? 'bg-indigo-50 text-indigo-700 shadow-sm' 
                : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium'
            ]"
          >
            <i 
              :class="[link.icon, $route.path === link.path ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600']" 
              class="text-lg transition-colors"
            ></i>
            <span>{{ link.name }}</span>
          </router-link>
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-gray-100">
           <button 
             @click="handleLogout"
             class="flex items-center space-x-3 w-full px-4 py-3 text-sm font-bold text-red-600 hover:bg-red-50 rounded-xl transition"
           >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
              </svg>
              <span>Logout</span>
           </button>
        </div>
      </div>
    </aside>

    <!-- Content Wrapper -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
      <!-- Header -->
      <header class="h-20 bg-white/80 backdrop-blur-md border-b border-gray-100 flex items-center justify-between px-8 sticky top-0 z-30">
        <div class="flex items-center space-x-4 lg:hidden">
           <button @click="sidebarOpen = !sidebarOpen" class="p-2 bg-gray-50 rounded-lg hover:bg-gray-100">
              <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
              </svg>
           </button>
        </div>

        <div class="hidden md:flex items-center bg-gray-50 border border-gray-200 rounded-xl px-4 py-2 w-96 transform transition focus-within:scale-105 focus-within:bg-white focus-within:ring-2 focus-within:ring-indigo-100">
           <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
           </svg>
           <input type="text" placeholder="Search anything..." class="bg-transparent border-none focus:ring-0 text-sm w-full">
        </div>

        <div class="flex items-center space-x-6">
           <!-- Notifications -->
           <button class="p-2.5 text-gray-400 hover:bg-gray-50 hover:text-indigo-600 rounded-xl transition relative">
              <span class="absolute top-2 right-2 w-2.5 h-2.5 bg-red-500 border-2 border-white rounded-full"></span>
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
              </svg>
           </button>

           <div class="flex items-center space-x-4 pl-6 border-l border-gray-100">
               <div class="text-right hidden sm:block">
                  <p class="text-sm font-black text-gray-900">{{ user?.name || 'Admin User' }}</p>
                  <p class="text-[10px] font-bold text-indigo-500 uppercase tracking-wider">Super Admin</p>
               </div>
               <img 
                 :src="`https://ui-avatars.com/api/?name=${user?.name || 'Admin'}&background=4f46e5&color=fff&bold=true`" 
                 class="w-11 h-11 rounded-2xl border-2 border-white shadow-xl shadow-indigo-100" 
                 alt="Admin Avatar"
               >
           </div>
        </div>
      </header>

      <!-- Main Content Area -->
      <main class="flex-1 overflow-y-auto p-8 bg-gray-50/50 relative">
        <router-view v-slot="{ Component }">
          <transition 
            name="fade" 
            mode="out-in"
          >
            <component :is="Component" />
          </transition>
        </router-view>
      </main>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useAuthStore } from '../stores/auth';
import { useRouter } from 'vue-router';

const authStore = useAuthStore();
const router = useRouter();
const sidebarOpen = ref(true);

const user = computed(() => authStore.user);

const navigation = [
    { name: 'Dashboard', path: '/admin/dashboard', icon: 'bi-grid-fill' },
    { name: 'Products', path: '/admin/products', icon: 'bi-box-seam-fill' },
    { name: 'Categories', path: '/admin/categories', icon: 'bi-tags-fill' },
    { name: 'Sliders', path: '/admin/sliders', icon: 'bi-images' },
    { name: 'Orders', path: '/admin/orders', icon: 'bi-cart-check-fill' },
    { name: 'Users', path: '/admin/users', icon: 'bi-people-fill' },
    { name: 'Settings', path: '/admin/settings', icon: 'bi-gear-fill' }
];

const handleLogout = async () => {
    await authStore.logout();
    router.push('/login');
};
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.25s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
