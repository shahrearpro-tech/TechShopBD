<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Admin Header -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-8">
      <div class="container mx-auto px-4">
        <h1 class="text-4xl font-black mb-2">Admin Dashboard</h1>
        <p class="text-indigo-100">Manage your e-commerce platform</p>
      </div>
    </div>

    <div class="container mx-auto px-4 py-8">
      <!-- Stats Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Sales -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
          <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-xl flex items-center justify-center">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <span class="text-green-600 text-sm font-bold">+12.5%</span>
          </div>
          <h3 class="text-gray-600 text-sm font-medium mb-1">Total Sales</h3>
          <p class="text-3xl font-black text-gray-900">${{ stats.totalSales.toLocaleString() }}</p>
        </div>

        <!-- Total Orders -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
          <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
              </svg>
            </div>
            <span class="text-blue-600 text-sm font-bold">+8.3%</span>
          </div>
          <h3 class="text-gray-600 text-sm font-medium mb-1">Total Orders</h3>
          <p class="text-3xl font-black text-gray-900">{{ stats.totalOrders }}</p>
        </div>

        <!-- Total Products -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
          <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-xl flex items-center justify-center">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
              </svg>
            </div>
            <span class="text-purple-600 text-sm font-bold">{{ stats.activeProducts }} Active</span>
          </div>
          <h3 class="text-gray-600 text-sm font-medium mb-1">Total Products</h3>
          <p class="text-3xl font-black text-gray-900">{{ stats.totalProducts }}</p>
        </div>

        <!-- Total Users -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
          <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-xl flex items-center justify-center">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
              </svg>
            </div>
            <span class="text-orange-600 text-sm font-bold">+5.2%</span>
          </div>
          <h3 class="text-gray-600 text-sm font-medium mb-1">Total Users</h3>
          <p class="text-3xl font-black text-gray-900">{{ stats.totalUsers }}</p>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Recent Orders -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
          <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Recent Orders</h2>
            <button class="text-indigo-600 font-bold hover:text-indigo-700">View All →</button>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full">
              <thead>
                <tr class="border-b-2 border-gray-200">
                  <th class="text-left py-3 px-4 text-sm font-bold text-gray-700">Order ID</th>
                  <th class="text-left py-3 px-4 text-sm font-bold text-gray-700">Customer</th>
                  <th class="text-left py-3 px-4 text-sm font-bold text-gray-700">Total</th>
                  <th class="text-left py-3 px-4 text-sm font-bold text-gray-700">Status</th>
                  <th class="text-left py-3 px-4 text-sm font-bold text-gray-700">Date</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="order in recentOrders" :key="order.id" class="border-b border-gray-100 hover:bg-gray-50">
                  <td class="py-4 px-4 font-bold text-gray-900">#{{ order.id }}</td>
                  <td class="py-4 px-4 text-gray-700">{{ order.customer }}</td>
                  <td class="py-4 px-4 font-bold text-gray-900">${{ order.total }}</td>
                  <td class="py-4 px-4">
                    <span 
                      class="px-3 py-1 rounded-full text-xs font-bold"
                      :class="{
                        'bg-green-100 text-green-700': order.status === 'Completed',
                        'bg-yellow-100 text-yellow-700': order.status === 'Pending',
                        'bg-blue-100 text-blue-700': order.status === 'Processing'
                      }"
                    >
                      {{ order.status }}
                    </span>
                  </td>
                  <td class="py-4 px-4 text-gray-600 text-sm">{{ order.date }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
          <h2 class="text-2xl font-bold text-gray-900 mb-6">Quick Actions</h2>
          <div class="space-y-3">
            <button class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold py-3 rounded-lg hover:shadow-xl transition">
              + Add Product
            </button>
            <button class="w-full bg-gray-100 text-gray-700 font-bold py-3 rounded-lg hover:bg-gray-200 transition">
              Manage Orders
            </button>
            <button class="w-full bg-gray-100 text-gray-700 font-bold py-3 rounded-lg hover:bg-gray-200 transition">
              View Customers
            </button>
            <button class="w-full bg-gray-100 text-gray-700 font-bold py-3 rounded-lg hover:bg-gray-200 transition">
              Settings
            </button>
          </div>

          <!-- Low Stock Alert -->
          <div class="mt-8 bg-red-50 border-2 border-red-200 rounded-xl p-4">
            <div class="flex items-center mb-2">
              <svg class="w-5 h-5 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
              </svg>
              <h3 class="font-bold text-red-900">Low Stock Alert</h3>
            </div>
            <p class="text-sm text-red-700">5 products are running low on stock</p>
            <button class="mt-3 text-sm text-red-600 font-bold hover:text-red-700">View Products →</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const stats = ref({
  totalSales: 0,
  totalOrders: 0,
  totalProducts: 0,
  activeProducts: 0,
  totalUsers: 0
});

const recentOrders = ref([]);
const loading = ref(true);

const fetchStats = async () => {
  try {
    const response = await axios.get('/api/admin/stats');
    stats.value = response.data.stats;
    recentOrders.value = response.data.recentOrders;
  } catch (error) {
    console.error('Error fetching admin stats:', error);
  } finally {
    loading.value = false;
  }
};

onMounted(() => {
  fetchStats();
});
</script>
