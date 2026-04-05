<template>
  <div class="space-y-8">
    <h1 class="text-3xl font-black text-gray-900">System Settings</h1>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
       <div class="md:col-span-1">
          <nav class="space-y-1">
             <button 
               v-for="item in menu" 
               :key="item" 
               @click="activeSection = item"
               :class="`w-full text-left px-4 py-3 rounded-xl font-bold text-sm transition ${activeSection === item ? 'bg-indigo-600 text-white shadow-lg' : 'text-gray-500 hover:bg-gray-100'}`"
             >
                {{ item }}
             </button>
          </nav>
       </div>

       <div class="md:col-span-3 bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
          <div v-if="activeSection === 'General'">
             <h2 class="text-xl font-black text-gray-900 mb-8">General Information</h2>
             <div class="space-y-6">
                <div class="grid grid-cols-2 gap-8">
                   <div class="space-y-2">
                      <label class="block text-sm font-bold text-gray-700">Site Title</label>
                      <input type="text" value="TechShop BD" class="w-full px-4 py-3 bg-gray-50 border-gray-100 rounded-xl focus:ring-2 focus:ring-indigo-100 transition">
                   </div>
                   <div class="space-y-2">
                      <label class="block text-sm font-bold text-gray-700">Tagline</label>
                      <input type="text" value="Premium PC Builder in Bangladesh" class="w-full px-4 py-3 bg-gray-50 border-gray-100 rounded-xl focus:ring-2 focus:ring-indigo-100 transition">
                   </div>
                </div>
                <div class="space-y-2">
                   <label class="block text-sm font-bold text-gray-700">Logo</label>
                   <div class="flex items-center space-x-6">
                      <div class="w-20 h-20 bg-gray-100 rounded-2xl flex items-center justify-center text-gray-400">
                         <i class="bi bi-image text-3xl"></i>
                      </div>
                      <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-bold">Replace Avatar</button>
                      <button class="text-gray-500 font-bold text-sm">Remove</button>
                   </div>
                </div>
             </div>
          </div>

          <div v-if="activeSection === 'Contact'">
             <h2 class="text-xl font-black text-gray-900 mb-8">Contact Details</h2>
             <div class="space-y-6">
                <div class="grid grid-cols-2 gap-8">
                   <div class="space-y-2">
                      <label class="block text-sm font-bold text-gray-700">Email Address</label>
                      <input type="email" value="support@techshopbd.com" class="w-full px-4 py-3 bg-gray-50 border-gray-100 rounded-xl focus:ring-2 focus:ring-indigo-100 transition">
                   </div>
                   <div class="space-y-2">
                      <label class="block text-sm font-bold text-gray-700">Phone Number</label>
                      <input type="text" value="+880 1700 000000" class="w-full px-4 py-3 bg-gray-50 border-gray-100 rounded-xl focus:ring-2 focus:ring-indigo-100 transition">
                   </div>
                </div>
                <div class="space-y-2">
                   <label class="block text-sm font-bold text-gray-700">Address</label>
                   <textarea rows="3" class="w-full px-4 py-3 bg-gray-50 border-gray-100 rounded-xl focus:ring-2 focus:ring-indigo-100 transition">Dhaka, Bangladesh</textarea>
                </div>
             </div>
          </div>

          <div v-if="activeSection === 'Payments'" class="py-12 text-center">
             <i class="bi bi-credit-card-2-back text-5xl text-gray-300"></i>
             <p class="mt-4 text-gray-500 font-bold">Payment Gateway Integration Coming Soon.</p>
          </div>

          <div class="mt-12 pt-8 border-t border-gray-100 flex justify-end">
             <button class="bg-gray-900 text-white px-10 py-3 rounded-xl font-black hover:shadow-xl transition">Save settings</button>
          </div>
       </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';

const menu = ['General', 'Contact', 'Security', 'Payments', 'E-mail'];
const activeSection = ref('General');
</script>
