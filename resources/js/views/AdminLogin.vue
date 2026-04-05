<template>
  <div class="min-h-screen bg-gray-900 flex items-center justify-center py-12 px-4 shadow-inner">
    <div class="max-w-md w-full">
      <div class="text-center mb-10">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-indigo-600 rounded-2xl shadow-2xl mb-4 transform -rotate-6 transition hover:rotate-0">
           <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
           </svg>
        </div>
        <h1 class="text-3xl font-black text-white mb-2">Admin Portal</h1>
        <p class="text-indigo-300">Authorized personnel only</p>
      </div>

      <div class="bg-gray-800 rounded-3xl shadow-2xl border border-gray-700 p-10">
        <div v-if="error" class="mb-6 p-4 bg-red-900/50 border-l-4 border-red-500 text-red-200 text-sm font-bold rounded flex items-center">
            <svg class="w-5 h-5 mr-3 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
            </svg>
            {{ error }}
        </div>

        <form @submit.prevent="handleLogin" class="space-y-6">
          <div>
            <label class="block text-xs font-black text-indigo-400 uppercase tracking-widest mb-2">Admin Email</label>
            <input 
              type="email" 
              v-model="form.email"
              required
              class="w-full px-4 py-4 bg-gray-900 border-2 border-gray-700 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition placeholder-gray-600"
              placeholder="admin@techshop.com"
            >
          </div>

          <div>
            <label class="block text-xs font-black text-indigo-400 uppercase tracking-widest mb-2">Access Key</label>
            <input 
              type="password" 
              v-model="form.password"
              required
              class="w-full px-4 py-4 bg-gray-900 border-2 border-gray-700 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition placeholder-gray-600"
              placeholder="••••••••"
            >
          </div>

          <button 
            type="submit"
            :disabled="loading"
            class="w-full bg-indigo-600 text-white font-black py-4 rounded-xl shadow-xl shadow-indigo-600/30 hover:bg-indigo-500 transition disabled:opacity-50 flex items-center justify-center transform hover:-translate-y-1 active:scale-95"
          >
            <span v-if="loading">Processing...</span>
            <span v-else>Access Dashboard</span>
          </button>
        </form>
      </div>

      <div class="mt-8 text-center">
         <router-link to="/" class="text-sm font-bold text-gray-500 hover:text-indigo-400 transition">
            &larr; Back to TechShop BD
         </router-link>
      </div>

      <!-- Credential Hint Box -->
      <div class="mt-6 bg-gray-800/50 border border-gray-700 rounded-2xl p-5 text-left">
        <p class="text-xs font-black text-indigo-400 uppercase tracking-widest mb-3 flex items-center gap-2">
          <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
          Demo Credentials
        </p>
        <div class="space-y-2">
          <div class="flex items-center justify-between">
            <span class="text-xs text-gray-400">Email:</span>
            <button @click="fillCredentials" class="text-xs font-mono text-indigo-300 hover:text-indigo-200 transition">admin@techshopbd.com</button>
          </div>
          <div class="flex items-center justify-between">
            <span class="text-xs text-gray-400">Password:</span>
            <span class="text-xs font-mono text-indigo-300">admin123</span>
          </div>
        </div>
        <button @click="fillCredentials" class="mt-3 w-full text-xs font-black text-indigo-400 hover:text-indigo-300 border border-indigo-800 rounded-lg py-2 hover:bg-indigo-900/30 transition">
          Click to Auto-fill →
        </button>
      </div>
    </div>
  </div>

</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth';

const router = useRouter();
const authStore = useAuthStore();

const form = ref({
  email: '',
  password: ''
});
const loading = ref(false);
const error = ref(null);

const handleLogin = async () => {
  loading.value = true;
  error.value = null;
  try {
    await authStore.login(form.value);
    
    if (authStore.isAdmin) {
      router.push('/admin/dashboard');
    } else {
      error.value = 'Access denied. You do not have administrator privileges.';
      authStore.logout();
    }
  } catch (err) {
    console.error('Admin login error:', err);
    error.value = err.response?.data?.message || 'Authentication failed. Please check credentials.';
  } finally {
    loading.value = false;
  }
};

const fillCredentials = () => {
  form.value.email = 'admin@techshopbd.com';
  form.value.password = 'admin123';
};
</script>
