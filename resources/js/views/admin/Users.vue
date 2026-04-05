<template>
  <div class="space-y-8">
    <div class="flex justify-between items-center">
      <h1 class="text-3xl font-black text-gray-900">User Management</h1>
      <button class="bg-gray-900 text-white px-6 py-3 rounded-xl font-bold hover:shadow-lg transition flex items-center space-x-2">
        <i class="bi bi-person-plus-fill"></i>
        <span>Add New User</span>
      </button>
    </div>

    <!-- User Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
       <div v-for="user in users" :key="user.id" class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition">
          <div class="flex items-center space-x-4 mb-6">
             <img :src="`https://ui-avatars.com/api/?name=${user.name}&background=random`" class="w-16 h-16 rounded-2xl">
             <div>
                <h3 class="font-black text-gray-900">{{ user.name }}</h3>
                <p class="text-xs font-bold text-gray-500">{{ user.email }}</p>
                <div class="mt-2">
                   <span :class="`px-2 py-0.5 rounded-full text-[10px] font-black uppercase tracking-widest ${user.role === 'admin' ? 'bg-indigo-100 text-indigo-700' : 'bg-green-100 text-green-700'}`">
                      {{ user.role }}
                   </span>
                </div>
             </div>
          </div>
          <div class="flex grid grid-cols-2 gap-2">
             <button class="bg-gray-50 text-gray-700 font-bold py-2 rounded-lg text-sm hover:bg-gray-100 transition">Manage Permissions</button>
             <button class="bg-red-50 text-red-600 font-bold py-2 rounded-lg text-sm hover:bg-red-100 transition">Ban User</button>
          </div>
       </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const users = ref([
    { id: 1, name: 'Shahrear Emon', email: 'emon@example.com', role: 'admin' },
    { id: 2, name: 'John Doe', email: 'john@example.com', role: 'customer' },
    { id: 3, name: 'Jane Smith', email: 'jane@example.com', role: 'customer' },
    { id: 4, name: 'Robert Fox', email: 'fox@example.com', role: 'moderator' }
]);

const fetchUsers = async () => {
    // In a real app, we'd fetch from an API
    // const res = await axios.get('/api/admin/users');
    // users.value = res.data;
};

onMounted(fetchUsers);
</script>
