<template>
  <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50 flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full">
      <div class="text-center mb-8">
        <h1 class="text-4xl font-black bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent mb-2">
          Create Account
        </h1>
        <p class="text-gray-600">Join TechShop BD today</p>
      </div>

      <div class="bg-white rounded-2xl shadow-2xl border border-gray-100 p-8">
        <div v-if="error" class="mb-4 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 text-sm font-bold flex items-center rounded">
          <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
          </svg>
          {{ error }}
        </div>
        <form @submit.prevent="handleRegister" class="space-y-6">
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Full Name</label>
            <input 
              type="text" 
              v-model="form.name"
              required
              class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
              placeholder="John Doe"
            >
          </div>

          <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Email Address</label>
            <input 
              type="email" 
              v-model="form.email"
              required
              class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
              placeholder="you@example.com"
            >
          </div>

          <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Password</label>
            <input 
              type="password" 
              v-model="form.password"
              required
              class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
              placeholder="••••••••"
            >
          </div>

          <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Confirm Password</label>
            <input 
              type="password" 
              v-model="form.password_confirmation"
              required
              class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
              placeholder="••••••••"
            >
          </div>

          <button 
            type="submit"
            :disabled="loading"
            class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold py-3 rounded-lg hover:shadow-2xl hover:shadow-indigo-500/50 transition disabled:opacity-50"
          >
            {{ loading ? 'Creating account...' : 'Create Account' }}
          </button>
        </form>

        <div class="mt-6 text-center">
          <p class="text-gray-600">
            Already have an account?
            <router-link to="/login" class="font-bold text-indigo-600 hover:text-indigo-700">Sign in</router-link>
          </p>
        </div>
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
  name: '',
  email: '',
  password: '',
  password_confirmation: ''
});
const loading = ref(false);
const error = ref(null);

const handleRegister = async () => {
  if (form.value.password !== form.value.password_confirmation) {
    error.value = 'Passwords do not match';
    return;
  }

  loading.value = true;
  error.value = null;
  try {
    await authStore.register(form.value);
    alert('Account created successfully!');
    router.push('/dashboard');
  } catch (err) {
    console.error('Registration error:', err);
    error.value = err.response?.data?.message || 'Registration failed. Please check your details.';
  } finally {
    loading.value = false;
  }
};
</script>
