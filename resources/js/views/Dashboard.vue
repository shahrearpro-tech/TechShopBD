<template>
  <div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row gap-8">
       <!-- Sidebar -->
       <div class="w-full md:w-1/4">
          <div class="bg-white rounded-lg shadow-md p-6">
             <div class="flex items-center mb-6">
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold text-xl mr-4">
                   {{ user.name ? user.name.charAt(0).toUpperCase() : 'U' }}
                </div>
                <div>
                   <h3 class="font-bold text-gray-800">{{ user.name }}</h3>
                   <p class="text-sm text-gray-500">{{ user.email }}</p>
                </div>
             </div>
             
             <nav class="space-y-2">
                <button 
                   @click="activeTab = 'dashboard'" 
                   class="w-full text-left px-4 py-2 rounded transition"
                   :class="activeTab === 'dashboard' ? 'bg-blue-50 text-blue-600 font-medium' : 'text-gray-600 hover:bg-gray-50'"
                >
                   Dashboard
                </button>
                <button 
                   @click="activeTab = 'orders'" 
                   class="w-full text-left px-4 py-2 rounded transition"
                   :class="activeTab === 'orders' ? 'bg-blue-50 text-blue-600 font-medium' : 'text-gray-600 hover:bg-gray-50'"
                >
                   My Orders
                </button>
                <button 
                   @click="activeTab = 'profile'" 
                   class="w-full text-left px-4 py-2 rounded transition"
                   :class="activeTab === 'profile' ? 'bg-blue-50 text-blue-600 font-medium' : 'text-gray-600 hover:bg-gray-50'"
                >
                   Profile
                </button>
             </nav>
          </div>
       </div>
       
       <!-- Content -->
       <div class="flex-1">
          <!-- Dashboard Tab -->
          <div v-if="activeTab === 'dashboard'" class="bg-white rounded-lg shadow-md p-6">
             <h2 class="text-2xl font-bold mb-6">Dashboard</h2>
             <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-blue-50 p-6 rounded-lg text-center">
                   <h3 class="text-3xl font-bold text-blue-600 mb-2">{{ orderCount }}</h3>
                   <p class="text-gray-600">Total Orders</p>
                </div>
                <!-- Add more stats -->
             </div>
          </div>
          
          <!-- Orders Tab -->
          <div v-if="activeTab === 'orders'" class="bg-white rounded-lg shadow-md p-6">
             <h2 class="text-2xl font-bold mb-6">My Orders</h2>
             <div v-if="orders.length === 0" class="text-center py-8 text-gray-500">
                You haven't placed any orders yet.
             </div>
             <div v-else class="space-y-4">
                <div v-for="order in orders" :key="order.id" class="border rounded-lg p-4">
                   <div class="flex flex-col md:flex-row justify-between mb-4 border-b pb-2">
                      <div>
                         <span class="font-bold text-gray-800">{{ order.order_number }}</span>
                         <span class="block text-sm text-gray-500">{{ formatDate(order.created_at) }}</span>
                      </div>
                      <div class="mt-2 md:mt-0 text-right">
                         <span class="block font-bold text-blue-600">${{ order.total_amount }}</span>
                         <span class="inline-block px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800 capitalize">{{ order.payment_status }}</span>
                      </div>
                   </div>
                   <!-- Order Items Preview -->
                   <div class="space-y-2">
                      <div v-for="item in order.items" :key="item.id" class="flex justify-between text-sm">
                         <span>{{ item.product_name }} x {{ item.quantity }}</span>
                         <span>${{ item.total }}</span>
                      </div>
                   </div>
                </div>
             </div>
          </div>
          
          <!-- Profile Tab -->
          <div v-if="activeTab === 'profile'" class="bg-white rounded-lg shadow-md p-6">
             <h2 class="text-2xl font-bold mb-6">Profile Settings</h2>
             <!-- Profile Form Placeholder -->
             <p class="text-gray-500">Profile update form coming soon...</p>
          </div>
       </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const activeTab = ref('dashboard');
const user = ref({});
const orders = ref([]);
const orderCount = ref(0);

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString();
};

onMounted(async () => {
  try {
     const userResponse = await axios.get('/api/user');
     user.value = userResponse.data;
     
     const ordersResponse = await axios.get('/api/orders');
     orders.value = ordersResponse.data;
     orderCount.value = orders.length;
  } catch (error) {
     console.error('Error fetching dashboard data:', error);
  }
});
</script>
