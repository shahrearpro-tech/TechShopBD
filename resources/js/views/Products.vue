<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-gray-100 py-8 md:py-12">
    <div class="container mx-auto px-4 max-w-screen-2xl">
      
      <!-- Top Header & Search -->
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-12">
        <div class="space-y-2">
            <h1 class="text-4xl md:text-5xl font-black text-gray-900 tracking-tight">Explore Products</h1>
            <p class="text-gray-500 font-medium text-lg">Powerful components for your next-gen setup.</p>
        </div>
        
        <div class="flex items-center space-x-3">
          <div class="relative flex-1 md:w-80 group">
            <i class="bi bi-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-indigo-600 transition-colors"></i>
            <input 
              v-model="filters.search"
              @input="applyFilters"
              type="text" 
              placeholder="Search products..." 
              class="w-full pl-11 pr-5 py-3.5 bg-white border border-gray-100 rounded-2xl shadow-sm focus:ring-4 focus:ring-indigo-100 outline-none font-bold text-sm transition-all"
            >
          </div>
          <!-- Mobile Filter Toggle -->
          <button 
            @click="sidebarOpen = !sidebarOpen"
            class="md:hidden p-3.5 bg-indigo-600 text-white rounded-2xl shadow-lg shadow-indigo-200"
          >
            <i :class="['bi', sidebarOpen ? 'bi-x-lg' : 'bi-filter-right', 'text-xl']"></i>
          </button>
        </div>
      </div>

      <div class="flex flex-col md:flex-row gap-8">
        
        <!-- Sidebar Filter Overlay (Mobile) -->
        <div 
          v-if="sidebarOpen" 
          @click="sidebarOpen = false"
          class="fixed inset-0 bg-black/50 backdrop-blur-sm z-40 md:hidden transition-all"
        ></div>

        <!-- Sidebar -->
        <aside 
          :class="[
            'fixed md:relative inset-y-0 left-0 w-80 md:w-72 bg-white md:bg-transparent z-50 md:z-0 transform transition-transform duration-300 ease-in-out px-6 md:px-0 py-8 md:py-0 overflow-y-auto shadow-2xl md:shadow-none',
            sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'
          ]"
        >
          <div class="space-y-8">
            <!-- Price Range -->
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm space-y-4">
              <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest flex items-center">
                <i class="bi bi-currency-dollar mr-2 text-indigo-600"></i>
                Price Range
              </h3>
              <div class="grid grid-cols-2 gap-3">
                <input v-model="filters.min_price" type="number" placeholder="Min" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl text-xs font-bold focus:ring-2 focus:ring-indigo-100 outline-none">
                <input v-model="filters.max_price" type="number" placeholder="Max" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl text-xs font-bold focus:ring-2 focus:ring-indigo-100 outline-none">
              </div>
              <button @click="applyFilters" class="w-full py-3 bg-gray-900 text-white text-xs font-black rounded-xl hover:bg-black transition-all">Apply Price</button>
            </div>

            <!-- Categories -->
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm space-y-4">
              <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest flex items-center">
                <i class="bi bi-grid mr-2 text-indigo-600"></i>
                Categories
              </h3>
              <div class="space-y-1">
                <button 
                  @click="filters.category = ''; applyFilters()"
                  :class="['w-full text-left px-4 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center justify-between group', !filters.category ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50']"
                >
                  <span>All Categories</span>
                  <i class="bi bi-chevron-right text-[10px]" v-if="!filters.category"></i>
                </button>
                <button 
                  v-for="cat in categories" 
                  :key="cat.id"
                  @click="filters.category = cat.slug; applyFilters()"
                  :class="['w-full text-left px-4 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center justify-between group', filters.category === cat.slug ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50']"
                >
                  <span>{{ cat.name }}</span>
                  <i class="bi bi-chevron-right text-[10px]" v-if="filters.category === cat.slug"></i>
                </button>
              </div>
            </div>

            <!-- Brands -->
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm space-y-4">
              <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest flex items-center">
                <i class="bi bi-patch-check mr-2 text-indigo-600"></i>
                Popular Brands
              </h3>
              <div class="grid grid-cols-2 gap-2">
                <button 
                  v-for="brand in brands" 
                  :key="brand.id"
                  @click="filters.brand = filters.brand === brand.name ? '' : brand.name; applyFilters()"
                  :class="['px-3 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-wider border transition-all', filters.brand === brand.name ? 'bg-indigo-600 border-indigo-600 text-white shadow-lg shadow-indigo-100' : 'bg-white border-gray-100 text-gray-500 hover:border-indigo-100 hover:text-indigo-600']"
                >
                  {{ brand.name }}
                </button>
              </div>
            </div>

            <!-- Clear All -->
            <button 
              @click="clearFilters"
              class="w-full flex items-center justify-center space-x-2 px-6 py-4 bg-white border border-red-50 text-red-500 rounded-3xl text-xs font-black hover:bg-red-50 transition-all uppercase tracking-widest"
            >
              <i class="bi bi-trash3"></i>
              <span>Reset All Filters</span>
            </button>
          </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1">
          
          <!-- Sort & Stats -->
          <div class="flex items-center justify-between mb-8 px-2">
            <span class="text-gray-400 font-bold text-sm">Showing <span class="text-gray-900">{{ products.length }}</span> items</span>
            
            <div class="flex items-center space-x-2">
              <span class="text-xs font-black text-gray-400 uppercase tracking-widest hidden sm:inline">Sort By:</span>
              <select v-model="filters.sort" @change="applyFilters" class="bg-transparent border-none focus:ring-0 text-sm font-black text-gray-900 cursor-pointer">
                <option value="newest">Latest Arrivals</option>
                <option value="price_asc">Price: Low to High</option>
                <option value="price_desc">Price: High to Low</option>
                <option value="popular">Most Popular</option>
              </select>
            </div>
          </div>

          <!-- Loading State -->
          <div v-if="loading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <div v-for="n in 6" :key="n" class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 space-y-4">
              <div class="aspect-square bg-gray-50 rounded-2xl animate-pulse"></div>
              <div class="h-6 w-3/4 bg-gray-50 rounded-lg animate-pulse"></div>
              <div class="h-10 w-full bg-gray-50 rounded-xl animate-pulse"></div>
            </div>
          </div>

          <!-- Empty State -->
          <div v-else-if="products.length === 0" class="text-center py-32 bg-white rounded-[40px] border border-gray-100">
            <div class="w-24 h-24 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="bi bi-search text-3xl text-red-400"></i>
            </div>
            <h2 class="text-2xl font-black text-gray-900 mb-2">No items found</h2>
            <p class="text-gray-500 font-medium mb-8">Try adjusting your filters or searching for something else.</p>
            <button @click="clearFilters" class="px-8 py-3 bg-gray-900 text-white font-black rounded-2xl hover:bg-indigo-600 transition-all shadow-xl">Reset Filters</button>
          </div>

          <!-- Products Grid -->
          <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
            <ProductCard 
                v-for="product in products" 
                :key="product.id" 
                :product="product"
                @quick-view="openQuickView"
              />
          </div>

          <!-- Pagination -->
          <div v-if="pagination.last_page > 1" class="flex justify-center items-center space-x-3">
            <button 
              @click="fetchProducts(pagination.current_page - 1)"
              :disabled="pagination.current_page === 1"
              class="w-12 h-12 flex items-center justify-center bg-white border border-gray-100 rounded-2xl text-gray-900 hover:bg-indigo-600 hover:text-white disabled:opacity-30 disabled:hover:bg-white disabled:hover:text-gray-900 transition-all font-black shadow-sm"
            >
              <i class="bi bi-chevron-left"></i>
            </button>
            
            <div class="flex items-center space-x-2">
              <button 
                v-for="page in displayedPages" 
                :key="page"
                @click="fetchProducts(page)"
                :class="['w-12 h-12 rounded-2xl font-black transition-all shadow-sm flex items-center justify-center text-sm', page === pagination.current_page 
                  ? 'bg-indigo-600 text-white shadow-indigo-100' 
                  : 'bg-white border border-gray-100 text-gray-600 hover:border-indigo-600 hover:text-indigo-600']"
              >
                {{ page }}
              </button>
            </div>

            <button 
              @click="fetchProducts(pagination.current_page + 1)"
              :disabled="pagination.current_page === pagination.last_page"
              class="w-12 h-12 flex items-center justify-center bg-white border border-gray-100 rounded-2xl text-gray-900 hover:bg-indigo-600 hover:text-white disabled:opacity-30 disabled:hover:bg-white disabled:hover:text-gray-900 transition-all font-black shadow-sm"
            >
              <i class="bi bi-chevron-right"></i>
            </button>
          </div>
        </main>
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
import ProductCard from '../components/ProductCard.vue';
import QuickView from '../components/QuickView.vue';
import axios from 'axios';

const products = ref([]);
const categories = ref([]);
const brands = ref([]);
const loading = ref(true);
const pagination = ref({
  current_page: 1,
  last_page: 1,
  total: 0,
  per_page: 12
});

const filters = ref({
  search: '',
  category: '',
  brand: '',
  min_price: '',
  max_price: '',
  sort: 'newest'
});

const sidebarOpen = ref(false);
const quickViewOpen = ref(false);
const selectedProductId = ref(null);

onMounted(async () => {
    await Promise.all([
        fetchProducts(),
        fetchCategories(),
        fetchBrands()
    ]);
});

const fetchCategories = async () => {
    try {
        const res = await axios.get('/api/categories');
        categories.value = res.data;
    } catch (err) {
        console.error(err);
    }
};

const fetchBrands = async () => {
    try {
        const res = await axios.get('/api/brands');
        brands.value = res.data;
    } catch (err) {
        console.error(err);
    }
};

const openQuickView = (productId) => {
  selectedProductId.value = productId;
  quickViewOpen.value = true;
};

const closeQuickView = () => {
  quickViewOpen.value = false;
  selectedProductId.value = null;
};

const applyFilters = () => {
    fetchProducts(1);
};

const clearFilters = () => {
    filters.value = {
        search: '',
        category: '',
        brand: '',
        min_price: '',
        max_price: '',
        sort: 'newest'
    };
    fetchProducts(1);
};

const displayedPages = computed(() => {
  const current = pagination.value.current_page;
  const last = pagination.value.last_page;
  const pages = [];
  
  // Show up to 5 pages
  let start = Math.max(1, current - 2);
  let end = Math.min(last, current + 2);
  
  // Adjust start/end to always show 5 pages if possible
  if (end - start + 1 < 5) {
    if (current <= 3) { // Near the beginning
      end = Math.min(last, 5);
      start = 1;
    } else if (current >= last - 2) { // Near the end
      start = Math.max(1, last - 4);
      end = last;
    }
  }

  for (let i = start; i <= end; i++) {
    pages.push(i);
  }
  
  return pages;
});

const fetchProducts = async (page = 1) => {
  loading.value = true;
  try {
    const params = {
        page,
        ...filters.value
    };
    
    // Remove empty filters
    Object.keys(params).forEach(key => {
        if (params[key] === '') delete params[key];
    });

    const response = await axios.get('/api/products', { params });
    
    if (response.data.data) {
      products.value = response.data.data;
      pagination.value = {
        current_page: response.data.current_page || 1,
        last_page: response.data.last_page || 1,
        total: response.data.total || response.data.data.length,
        per_page: response.data.per_page || 12
      };
    } else {
      products.value = response.data;
      pagination.value = {
        current_page: 1,
        last_page: 1,
        total: response.data.length,
        per_page: response.data.length
      };
    }
    
    window.scrollTo({ top: 0, behavior: 'smooth' });
  } catch (error) {
    console.error('Error fetching products:', error);
    products.value = [];
  } finally {
    loading.value = false;
  }
};

const changePage = (page) => {
  currentPage.value = page;
  fetchProducts();
};
</script>
