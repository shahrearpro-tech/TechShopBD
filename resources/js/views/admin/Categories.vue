<template>
  <div class="space-y-8">
    <div class="flex justify-between items-center">
      <h1 class="text-3xl font-black text-gray-900">Category Management</h1>
      <button class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold hover:shadow-lg transition flex items-center space-x-2">
        <i class="bi bi-plus-lg"></i>
        <span>Create Category</span>
      </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
       <!-- Add/Edit Column -->
       <div class="lg:col-span-1 bg-white p-6 rounded-2xl border border-gray-100 shadow-sm h-fit">
          <h2 class="text-xl font-bold text-gray-900 mb-6">Add New Category</h2>
          <form @submit.prevent="saveCategory" class="space-y-4">
             <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Name</label>
                <input type="text" v-model="form.name" class="w-full px-4 py-2 bg-gray-50 border-gray-100 rounded-xl focus:ring-2 focus:ring-indigo-100 transition" placeholder="e.g. Processors">
             </div>
             <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Slug</label>
                <input type="text" v-model="form.slug" class="w-full px-4 py-2 bg-gray-50 border-gray-100 rounded-xl focus:ring-2 focus:ring-indigo-100 transition" placeholder="e.g. processors">
             </div>
             <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Description</label>
                <textarea v-model="form.description" rows="3" class="w-full px-4 py-2 bg-gray-50 border-gray-100 rounded-xl focus:ring-2 focus:ring-indigo-100 transition" placeholder="Optional..."></textarea>
             </div>
             <button class="w-full bg-indigo-600 text-white font-bold py-3 rounded-xl shadow-lg shadow-indigo-100 hover:shadow-indigo-200 transition">Save Category</button>
          </form>
       </div>

       <!-- List Column -->
       <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden h-fit">
          <table class="w-full text-left">
             <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                   <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest">Name</th>
                   <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest">Slug</th>
                   <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest">Products</th>
                   <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest text-right">Actions</th>
                </tr>
             </thead>
             <tbody class="divide-y divide-gray-50">
                <tr v-for="cat in categories" :key="cat.id" class="hover:bg-indigo-50/30 transition">
                   <td class="px-6 py-4 font-bold text-gray-900">{{ cat.name }}</td>
                   <td class="px-6 py-4 text-sm text-gray-500 font-mono">{{ cat.slug || cat.name.toLowerCase().replace(' ', '-') }}</td>
                   <td class="px-6 py-4 text-sm font-bold text-indigo-600">24 Items</td>
                   <td class="px-6 py-4 text-right">
                      <div class="flex items-center justify-end space-x-2">
                         <button class="p-2 text-gray-400 hover:text-indigo-600 transition"><i class="bi bi-pencil-square"></i></button>
                         <button class="p-2 text-gray-400 hover:text-red-600 transition"><i class="bi bi-trash-fill"></i></button>
                      </div>
                   </td>
                </tr>
             </tbody>
          </table>
       </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const categories = ref([]);
const form = ref({ name: '', slug: '', description: '' });

const fetchCategories = async () => {
    try {
        const res = await axios.get('/api/categories');
        categories.value = res.data;
    } catch (err) {
        console.error(err);
    }
};

const saveCategory = () => {
    // Placeholder for actual save logic
    if (!form.value.name) return;
    categories.value.push({
        id: Date.now(),
        name: form.value.name,
        slug: form.value.slug || form.value.name.toLowerCase().replace(' ', '-')
    });
    form.value = { name: '', slug: '', description: '' };
};

onMounted(fetchCategories);
</script>
