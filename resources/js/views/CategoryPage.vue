<template>
  <div class="min-h-screen bg-gray-50 py-12">
    <div class="container mx-auto px-4">
      <!-- Category Header -->
      <div class="mb-8">
        <div class="flex items-center space-x-3 mb-4">
          <router-link to="/products" class="text-gray-500 hover:text-gray-700">Products</router-link>
          <span class="text-gray-400">/</span>
          <span class="text-gray-900 font-bold">{{ categoryName }}</span>
        </div>
        <h1 class="text-5xl font-black text-gray-900 mb-4">{{ categoryName }}</h1>
        <p class="text-xl text-gray-600">Explore our collection of {{ categoryName.toLowerCase() }}</p>
      </div>

      <!-- Filters & Sort -->
      <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
          <!-- Search -->
          <div class="md:col-span-2">
            <input 
              type="text" 
              v-model="searchQuery"
              @input="filterProducts"
              placeholder="Search products..."
              class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
            >
          </div>

          <!-- Sort -->
          <div>
            <select 
              v-model="sortBy"
              @change="sortProducts"
              class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
            >
              <option value="latest">Latest</option>
              <option value="price-low">Price: Low to High</option>
              <option value="price-high">Price: High to Low</option>
              <option value="name">Name: A to Z</option>
            </select>
          </div>

          <!-- Brand Filter -->
          <div>
            <select 
              v-model="selectedBrand"
              @change="filterProducts"
              class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
            >
              <option value="">All Brands</option>
              <option v-for="brand in brands" :key="brand" :value="brand">{{ brand }}</option>
            </select>
          </div>
        </div>
      </div>

      <!-- Products Grid -->
      <div v-if="loading" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <div v-for="n in 8" :key="n" class="bg-gray-100 rounded-2xl h-96 animate-pulse"></div>
      </div>

      <div v-else-if="filteredProducts.length === 0" class="text-center py-20">
        <svg class="w-24 h-24 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
        </svg>
        <h3 class="text-2xl font-bold text-gray-900 mb-2">No products found</h3>
        <p class="text-gray-600">Try adjusting your filters or search query</p>
      </div>

      <div v-else>
        <div class="flex justify-between items-center mb-6">
          <p class="text-gray-600">Showing <span class="font-bold">{{ filteredProducts.length }}</span> products</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
          <ProductCard 
            v-for="product in filteredProducts" 
            :key="product.id" 
            :product="product"
            @quick-view="openQuickView"
          />
        </div>
      </div>
    </div>

    <!-- Quick View Modal -->
    <QuickView 
      :is-open="quickViewOpen" 
      :product-id="selectedProductId"
      @close="closeQuickView"
    />
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRoute } from 'vue-router';
import axios from 'axios';
import ProductCard from '../components/ProductCard.vue';
import QuickView from '../components/QuickView.vue';

const route = useRoute();
const products = ref([]);
const loading = ref(true);
const searchQuery = ref('');
const sortBy = ref('latest');
const selectedBrand = ref('');
const quickViewOpen = ref(false);
const selectedProductId = ref(null);

const categoryName = computed(() => {
  const slug = route.params.category;
  return slug.split('-').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ');
});

const brands = computed(() => {
  const brandSet = new Set();
  products.value.forEach(product => {
    if (product.brand && product.brand.name) {
      brandSet.add(product.brand.name);
    }
  });
  return Array.from(brandSet).sort();
});

const filteredProducts = computed(() => {
  let result = [...products.value];

  // Search filter
  if (searchQuery.value) {
    result = result.filter(product => 
      product.name.toLowerCase().includes(searchQuery.value.toLowerCase())
    );
  }

  // Brand filter
  if (selectedBrand.value) {
    result = result.filter(product => 
      product.brand && product.brand.name === selectedBrand.value
    );
  }

  // Sort
  switch (sortBy.value) {
    case 'price-low':
      result.sort((a, b) => parseFloat(a.regular_price) - parseFloat(b.regular_price));
      break;
    case 'price-high':
      result.sort((a, b) => parseFloat(b.regular_price) - parseFloat(a.regular_price));
      break;
    case 'name':
      result.sort((a, b) => a.name.localeCompare(b.name));
      break;
  }

  return result;
});

onMounted(async () => {
  await fetchProducts();
});

const fetchProducts = async () => {
  loading.value = true;
  try {
    const categorySlug = route.params.category;
    const response = await axios.get(`/api/products?category=${categorySlug}`);
    products.value = response.data.data || response.data;
  } catch (error) {
    console.error('Error fetching products:', error);
  } finally {
    loading.value = false;
  }
};

const filterProducts = () => {
  // Trigger reactivity
};

const sortProducts = () => {
  // Trigger reactivity
};

const openQuickView = (productId) => {
  selectedProductId.value = productId;
  quickViewOpen.value = true;
};

const closeQuickView = () => {
  quickViewOpen.value = false;
  selectedProductId.value = null;
};
</script>
