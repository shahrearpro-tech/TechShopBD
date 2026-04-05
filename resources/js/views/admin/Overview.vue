<template>
  <div>
    <h1 class="text-3xl font-black text-gray-900 mb-8">Dashboard Overview</h1>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
      <div v-for="stat in statsCards" :key="stat.title" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">
        <div class="flex items-center justify-between mb-4">
          <div :class="['w-12 h-12 rounded-xl flex items-center justify-center text-white', stat.color]">
            <i :class="[stat.icon, 'text-xl']"></i>
          </div>
          <span :class="`text-sm font-bold ${stat.trendColor}`">{{ stat.trend }}</span>
        </div>
        <h3 class="text-gray-500 text-sm font-medium mb-1">{{ stat.title }}</h3>
        <p class="text-3xl font-black text-gray-900">{{ stat.value }}</p>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
      <!-- Sales Chart Placeholder -->
      <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-8">
          <h2 class="text-xl font-bold text-gray-900">Revenue Overview</h2>
          <select class="bg-gray-50 border border-gray-200 text-sm rounded-lg px-3 py-1 text-gray-600 focus:outline-none">
            <option>Last 7 Days</option>
            <option>Last 30 Days</option>
            <option>Last Year</option>
          </select>
        </div>
        <!-- Mock Chart with CSS -->
        <div class="flex items-end justify-between h-64 px-4">
          <div v-for="bar in chartBars" :key="bar.day" class="flex flex-col items-center w-full group">
            <div 
              :style="{ height: bar.height + '%' }" 
              class="w-10 bg-indigo-100 group-hover:bg-indigo-600 rounded-t-lg transition-all duration-300 relative"
            >
              <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition">
                ${{ bar.value }}
              </div>
            </div>
            <span class="mt-4 text-xs font-bold text-gray-400">{{ bar.day }}</span>
          </div>
        </div>
      </div>

      <!-- Top Categories -->
      <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Top Categories</h2>
        <div class="space-y-6">
          <div v-for="cat in topCategories" :key="cat.name">
            <div class="flex justify-between items-center mb-2">
              <span class="text-sm font-bold text-gray-700">{{ cat.name }}</span>
              <span class="text-xs font-bold text-gray-500">{{ cat.percentage }}%</span>
            </div>
            <div class="w-full bg-gray-100 rounded-full h-2">
              <div 
                :class="`h-2 rounded-full ${cat.color}`" 
                :style="{ width: cat.percentage + '%' }"
              ></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Recent Orders & Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
       <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
          <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-900">Latest Orders</h2>
            <router-link to="/admin/orders" class="text-sm font-bold text-indigo-600 hover:text-indigo-700">View All</router-link>
          </div>
          <div class="space-y-4">
             <div v-for="order in recentOrders" :key="order.id" class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition">
                <div class="flex items-center space-x-4">
                   <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center border border-gray-200 font-bold text-gray-400 text-xs">
                      #{{ order.id }}
                   </div>
                   <div>
                      <h4 class="text-sm font-bold text-gray-900">{{ order.customer }}</h4>
                      <p class="text-xs text-gray-500">{{ order.date }}</p>
                   </div>
                </div>
                <div class="text-right">
                   <p class="text-sm font-black text-gray-900">${{ order.total }}</p>
                   <span :class="`text-[10px] font-bold px-2 py-0.5 rounded-full ${statusClass(order.status)}`">{{ order.status }}</span>
                </div>
             </div>
          </div>
       </div>

       <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 h-fit">
          <h2 class="text-xl font-bold text-gray-900 mb-6">Recent Activity</h2>
          <div class="space-y-6">
             <div v-for="(activity, index) in activities" :key="index" class="flex items-start space-x-4 relative">
                <div v-if="index !== activities.length - 1" class="absolute left-5 top-10 w-0.5 h-full bg-gray-100 -ml-px"></div>
                <div :class="`w-10 h-10 rounded-full flex items-center justify-center shrink-0 border-2 border-white shadow-sm font-bold text-white text-xs ${activity.bg}`">
                    <i :class="activity.icon"></i>
                </div>
                <div class="pt-1">
                   <p class="text-sm font-bold text-gray-800">{{ activity.text }}</p>
                   <p class="text-xs text-gray-500 mt-0.5">{{ activity.time }}</p>
                </div>
             </div>
          </div>
          
          <div class="mt-12 pt-8 border-t border-gray-100">
             <h2 class="text-xl font-bold text-gray-900 mb-6">Best Selling</h2>
             <div class="space-y-4">
                <div v-for="product in bestSellingProducts" :key="product.name" class="flex items-center justify-between group cursor-pointer hover:bg-gray-50 p-2 rounded-xl transition">
                   <div class="flex items-center space-x-3">
                      <img :src="product.image" class="w-12 h-12 rounded-xl object-cover shadow-sm">
                      <div>
                         <p class="text-sm font-bold text-gray-900 leading-none">{{ product.name }}</p>
                         <p class="text-[10px] font-bold text-gray-400 mt-1">{{ product.sales }} Sales</p>
                      </div>
                   </div>
                   <div class="text-right">
                      <p class="text-sm font-black text-indigo-600">${{ product.price }}</p>
                      <i class="bi bi-chevron-right text-gray-300 text-xs"></i>
                   </div>
                </div>
             </div>
          </div>
       </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const statsCards = ref([
    { title: 'Total Revenue', value: '$0', icon: 'bi-currency-dollar', color: 'bg-green-600', trend: '+12%', trendColor: 'text-green-600' },
    { title: 'New Orders', value: '0', icon: 'bi-cart-fill', color: 'bg-blue-600', trend: '+5%', trendColor: 'text-blue-600' },
    { title: 'Active Users', value: '0', icon: 'bi-people-fill', color: 'bg-indigo-600', trend: '+8%', trendColor: 'text-indigo-600' },
    { title: 'Product Stock', value: '0', icon: 'bi-box-seam-fill', color: 'bg-purple-600', trend: 'Healthy', trendColor: 'text-indigo-600' }
]);

const chartBars = ref([
    { day: 'Mon', value: 2400, height: 40 },
    { day: 'Tue', value: 3800, height: 65 },
    { day: 'Wed', value: 3200, height: 55 },
    { day: 'Thu', value: 4900, height: 85 },
    { day: 'Fri', value: 4100, height: 75 },
    { day: 'Sat', value: 5500, height: 95 },
    { day: 'Sun', value: 2800, height: 45 },
]);

const topCategories = ref([
    { name: 'Processors', percentage: 45, color: 'bg-indigo-600' },
    { name: 'Graphics Cards', percentage: 35, color: 'bg-purple-600' },
    { name: 'Gaming Monitors', percentage: 15, color: 'bg-blue-600' },
    { name: 'Others', percentage: 5, color: 'bg-gray-400' }
]);

const recentOrders = ref([]);
const bestSellingProducts = ref([
    { name: 'AMD Ryzen 9 7950X', sales: 145, price: 549, image: 'https://images.unsplash.com/photo-1591799264318-7e6ef8ddb7ea?w=100&h=100&fit=crop' },
    { name: 'NVIDIA RTX 4090', sales: 89, price: 1599, image: 'https://images.unsplash.com/photo-1587202372775-e229f172b9d7?w=100&h=100&fit=crop' },
    { name: 'ROG Strix X670E-E', sales: 64, price: 499, image: 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=100&h=100&fit=crop' }
]);
const activities = ref([
    { text: 'New order placed by Emon', time: '5 mins ago', icon: 'bi bi-cart-fill', bg: 'bg-blue-500' },
    { text: 'Product "RTX 4090" stock updated', time: '12 mins ago', icon: 'bi bi-box-fill', bg: 'bg-orange-500' },
    { text: 'New user registered', time: '45 mins ago', icon: 'bi bi-person-fill', bg: 'bg-indigo-500' },
    { text: 'Server cache cleared', time: '1 hour ago', icon: 'bi bi-lightning-charge-fill', bg: 'bg-purple-500' }
]);

const statusClass = (status) => {
    switch (status.toLowerCase()) {
        case 'completed': return 'bg-green-100 text-green-700';
        case 'processing': return 'bg-blue-100 text-blue-700';
        case 'pending': return 'bg-yellow-100 text-yellow-700';
        default: return 'bg-gray-100 text-gray-700';
    }
};

const fetchStats = async () => {
  try {
    const response = await axios.get('/api/admin/stats');
    const s = response.data.stats;
    statsCards.value[0].value = `$${s.totalSales.toLocaleString()}`;
    statsCards.value[1].value = s.totalOrders.toString();
    statsCards.value[2].value = s.totalUsers.toString();
    statsCards.value[3].value = s.activeProducts.toString();
    recentOrders.value = response.data.recentOrders;
  } catch (error) {
    console.error('Error fetching stats:', error);
  }
};

onMounted(() => {
    fetchStats();
});
</script>
