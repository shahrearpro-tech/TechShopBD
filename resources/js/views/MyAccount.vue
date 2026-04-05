<template>
  <div class="min-h-screen bg-gray-50 py-12">
    <div class="container mx-auto px-4">
      <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
          <h1 class="text-4xl font-black text-gray-900 mb-2">My Account</h1>
          <p class="text-gray-600">Manage your profile, orders, and preferences</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
          <!-- Sidebar Navigation -->
          <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-24">
              <nav class="space-y-2">
                <button 
                  v-for="tab in tabs" 
                  :key="tab.id"
                  @click="activeTab = tab.id"
                  class="w-full text-left px-4 py-3 rounded-lg font-bold transition"
                  :class="activeTab === tab.id ? 'bg-gradient-to-r from-indigo-600 to-purple-600 text-white' : 'text-gray-700 hover:bg-gray-100'"
                >
                  {{ tab.name }}
                </button>
              </nav>
            </div>
          </div>

          <!-- Main Content -->
          <div class="lg:col-span-3">
            <!-- Profile Tab -->
            <div v-if="activeTab === 'profile'" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
              <h2 class="text-2xl font-bold text-gray-900 mb-6">Profile Information</h2>
              <form @submit.prevent="updateProfile" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                  <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">First Name</label>
                    <input 
                      type="text" 
                      v-model="profile.firstName"
                      class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    >
                  </div>
                  <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Last Name</label>
                    <input 
                      type="text" 
                      v-model="profile.lastName"
                      class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    >
                  </div>
                </div>
                <div>
                  <label class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                  <input 
                    type="email" 
                    v-model="profile.email"
                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                  >
                </div>
                <div>
                  <label class="block text-sm font-bold text-gray-700 mb-2">Phone</label>
                  <input 
                    type="tel" 
                    v-model="profile.phone"
                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                  >
                </div>
                <button 
                  type="submit"
                  class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold py-3 px-8 rounded-lg hover:shadow-2xl transition"
                >
                  Save Changes
                </button>
              </form>
            </div>

            <!-- Orders Tab -->
            <div v-if="activeTab === 'orders'" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
              <h2 class="text-2xl font-bold text-gray-900 mb-6">Order History</h2>
              <div v-if="orders.length === 0" class="text-center py-12">
                <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                <p class="text-gray-600 text-lg">No orders yet</p>
                <router-link to="/products" class="inline-block mt-4 text-indigo-600 font-bold hover:text-indigo-700">
                  Start Shopping →
                </router-link>
              </div>
              <div v-else class="space-y-4">
                <div 
                  v-for="order in orders" 
                  :key="order.id"
                  class="border-2 border-gray-200 rounded-xl p-6 hover:border-indigo-600 transition"
                >
                  <div class="flex justify-between items-start mb-4">
                    <div>
                      <p class="font-bold text-gray-900">Order #{{ order.id }}</p>
                      <p class="text-sm text-gray-600">{{ order.date }}</p>
                    </div>
                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-bold">
                      {{ order.status }}
                    </span>
                  </div>
                  <div class="flex justify-between items-center">
                    <p class="text-lg font-bold text-gray-900">${{ order.total }}</p>
                    <button class="text-indigo-600 font-bold hover:text-indigo-700">View Details →</button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Addresses Tab -->
            <div v-if="activeTab === 'addresses'" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
              <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-900">Saved Addresses</h2>
                <button class="bg-indigo-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-indigo-700">
                  + Add New
                </button>
              </div>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="border-2 border-gray-200 rounded-xl p-6">
                  <div class="flex justify-between items-start mb-4">
                    <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-xs font-bold">Default</span>
                    <button class="text-gray-500 hover:text-gray-700">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                      </svg>
                    </button>
                  </div>
                  <p class="font-bold text-gray-900">Home</p>
                  <p class="text-gray-600 text-sm mt-2">
                    123 Main Street<br>
                    Dhaka 1000<br>
                    Bangladesh
                  </p>
                </div>
              </div>
            </div>

            <!-- Security Tab -->
            <div v-if="activeTab === 'security'" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
              <h2 class="text-2xl font-bold text-gray-900 mb-6">Security Settings</h2>
              <form @submit.prevent="changePassword" class="space-y-6">
                <div>
                  <label class="block text-sm font-bold text-gray-700 mb-2">Current Password</label>
                  <input 
                    type="password" 
                    v-model="security.currentPassword"
                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                  >
                </div>
                <div>
                  <label class="block text-sm font-bold text-gray-700 mb-2">New Password</label>
                  <input 
                    type="password" 
                    v-model="security.newPassword"
                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                  >
                </div>
                <div>
                  <label class="block text-sm font-bold text-gray-700 mb-2">Confirm New Password</label>
                  <input 
                    type="password" 
                    v-model="security.confirmPassword"
                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                  >
                </div>
                <button 
                  type="submit"
                  class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold py-3 px-8 rounded-lg hover:shadow-2xl transition"
                >
                  Change Password
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';

const activeTab = ref('profile');

const tabs = [
  { id: 'profile', name: 'Profile' },
  { id: 'orders', name: 'Orders' },
  { id: 'addresses', name: 'Addresses' },
  { id: 'security', name: 'Security' }
];

const profile = ref({
  firstName: 'John',
  lastName: 'Doe',
  email: 'john@example.com',
  phone: '+880 1234-567890'
});

const orders = ref([]);

const security = ref({
  currentPassword: '',
  newPassword: '',
  confirmPassword: ''
});

const updateProfile = () => {
  alert('Profile updated successfully!');
};

const changePassword = () => {
  if (security.value.newPassword !== security.value.confirmPassword) {
    alert('Passwords do not match!');
    return;
  }
  alert('Password changed successfully!');
  security.value = { currentPassword: '', newPassword: '', confirmPassword: '' };
};
</script>
