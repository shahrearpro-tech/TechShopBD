<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-50 to-white py-12">
    <div class="container mx-auto px-4 max-w-screen-2xl">
      <!-- Breadcrumb -->
      <nav class="mb-8">
        <ol class="flex items-center space-x-2 text-sm">
          <li><router-link to="/" class="text-indigo-600 hover:text-indigo-700">Home</router-link></li>
          <li class="text-gray-400">/</li>
          <li><router-link to="/products" class="text-indigo-600 hover:text-indigo-700">Products</router-link></li>
          <li class="text-gray-400">/</li>
          <li class="text-gray-600">{{ product?.name || 'Loading...' }}</li>
        </ol>
      </nav>

      <div v-if="loading" class="text-center py-20">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-gray-200 border-t-indigo-600"></div>
        <p class="mt-4 text-gray-600">Loading product...</p>
      </div>

      <div v-else-if="!product" class="text-center py-20">
        <svg class="mx-auto h-24 w-24 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Product Not Found</h2>
        <p class="text-gray-600 mb-6">The product you're looking for doesn't exist or has been removed.</p>
        <router-link to="/products" class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white font-bold rounded-lg hover:bg-indigo-700 transition">
          Browse Products
        </router-link>
      </div>

      <div v-else>
        <!-- Product Main Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">
          <!-- Image Gallery -->
          <ProductGallery 
            :images="product.images || []" 
            :product-name="product.name"
          />

          <!-- Product Info -->
          <div class="space-y-6">
            <!-- Category & Brand -->
            <div class="flex items-center space-x-3">
              <span v-if="product.category" class="px-3 py-1 bg-indigo-50 text-indigo-700 rounded-full text-sm font-bold">
                {{ product.category.name }}
              </span>
              <span v-if="product.brand" class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm font-bold">
                {{ product.brand.name }}
              </span>
            </div>

            <!-- Product Name -->
            <h1 class="text-4xl md:text-5xl font-black text-gray-900 leading-tight">
              {{ product.name }}
            </h1>

            <!-- Rating -->
            <div class="flex items-center space-x-4">
              <div class="flex items-center">
                <span class="text-yellow-400 text-2xl">★★★★☆</span>
              </div>
              <span class="text-gray-600 font-medium">(4.5 out of 5 - 24 reviews)</span>
            </div>

            <!-- Price -->
            <div class="bg-gradient-to-r from-indigo-50 to-purple-50 rounded-2xl p-6 border border-indigo-100">
              <div class="flex items-baseline space-x-3">
                <span class="text-5xl font-black bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                  ${{ parseFloat(product.regular_price).toFixed(2) }}
                </span>
                <span v-if="product.sale_price" class="text-2xl text-gray-400 line-through">
                  ${{ parseFloat(product.sale_price).toFixed(2) }}
                </span>
              </div>
            </div>

            <!-- Short Description -->
            <p class="text-lg text-gray-700 leading-relaxed">
              {{ product.short_description || 'No description available.' }}
            </p>

            <!-- Quantity & Add to Cart -->
            <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
              <div class="flex items-center space-x-4">
                <div class="flex items-center border-2 border-gray-300 rounded-lg overflow-hidden">
                  <button @click="decrementQuantity" class="px-4 py-3 bg-gray-100 hover:bg-gray-200 font-bold text-lg">-</button>
                  <input 
                    type="number" 
                    min="1" 
                    v-model.number="quantity" 
                    class="w-20 text-center py-3 font-bold text-lg border-x-2 border-gray-300 focus:outline-none"
                  >
                  <button @click="incrementQuantity" class="px-4 py-3 bg-gray-100 hover:bg-gray-200 font-bold text-lg">+</button>
                </div>
                
                <button 
                  @click="addToCart"
                  :disabled="adding"
                  class="flex-1 bg-white border-2 border-gray-900 text-gray-900 px-8 py-4 rounded-lg hover:bg-gray-50 font-bold text-lg transition-all duration-200 hover:-translate-y-1 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center space-x-2 shadow-sm"
                >
                  <svg v-if="!adding" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                  </svg>
                  <span v-if="adding" class="inline-block animate-spin rounded-full h-5 w-5 border-2 border-gray-900 border-t-transparent"></span>
                  <span>{{ adding ? 'Adding...' : 'Add to Cart' }}</span>
                </button>

                <!-- Buy Now Button -->
                <button 
                  @click="buyNow"
                  :disabled="adding"
                  class="flex-1 bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-8 py-4 rounded-lg hover:shadow-2xl hover:shadow-indigo-500/50 font-bold text-lg transition-all duration-200 hover:-translate-y-1 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  Buy Now
                </button>

                <button class="p-4 border-2 border-gray-300 rounded-lg hover:border-red-500 hover:bg-red-50 transition group">

                  <svg class="w-6 h-6 text-gray-600 group-hover:text-red-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                  </svg>
                </button>
              </div>
            </div>

            <!-- Features -->
            <div class="grid grid-cols-3 gap-4">
              <div class="text-center p-4 bg-gray-50 rounded-lg">
                <svg class="w-8 h-8 mx-auto mb-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <p class="text-sm font-bold text-gray-700">Warranty</p>
              </div>
              <div class="text-center p-4 bg-gray-50 rounded-lg">
                <svg class="w-8 h-8 mx-auto mb-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                </svg>
                <p class="text-sm font-bold text-gray-700">Secure Pay</p>
              </div>
              <div class="text-center p-4 bg-gray-50 rounded-lg">
                <svg class="w-8 h-8 mx-auto mb-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <p class="text-sm font-bold text-gray-700">Fast Ship</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Tabs Section -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
          <div class="border-b border-gray-200">
            <div class="flex space-x-8 px-8">
              <button 
                @click="activeTab = 'description'"
                class="py-4 font-bold border-b-2 transition"
                :class="activeTab === 'description' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-600 hover:text-gray-900'"
              >
                Description
              </button>
              <button 
                @click="activeTab = 'specifications'"
                class="py-4 font-bold border-b-2 transition"
                :class="activeTab === 'specifications' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-600 hover:text-gray-900'"
              >
                Specifications
              </button>
              <button 
                @click="activeTab = 'reviews'"
                class="py-4 font-bold border-b-2 transition"
                :class="activeTab === 'reviews' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-600 hover:text-gray-900'"
              >
                Reviews (24)
              </button>
            </div>
          </div>

          <div class="p-8">
            <!-- Description Tab -->
            <div v-if="activeTab === 'description'" class="prose max-w-none">
              <p class="text-gray-700 leading-relaxed text-lg">
                {{ product.long_description || product.short_description || 'No detailed description available for this product.' }}
              </p>
            </div>

            <!-- Specifications Tab -->
            <div v-if="activeTab === 'specifications'">
              <dl v-if="product.specifications && Object.keys(product.specifications).length > 0" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div v-for="(value, key) in product.specifications" :key="key" class="border-b border-gray-200 pb-3">
                  <dt class="text-sm font-bold text-gray-500 uppercase mb-1">{{ key }}</dt>
                  <dd class="text-lg text-gray-900">{{ value }}</dd>
                </div>
              </dl>
              <p v-else class="text-gray-600">No specifications available for this product.</p>
            </div>

            <!-- Reviews Tab -->
            <div v-if="activeTab === 'reviews'">
              <ReviewList :productId="route.params.id" v-if="product" />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import axios from 'axios';
import { useCartStore } from '../stores/cart';
import ReviewList from '../components/Reviews/ReviewList.vue';
import ProductGallery from '../components/ProductGallery.vue';

const route = useRoute();
const router = useRouter();
const cartStore = useCartStore();

const product = ref(null);
const loading = ref(true);
const adding = ref(false);
const quantity = ref(1);
const activeTab = ref('description');

const fetchProduct = async () => {
  loading.value = true;
  try {
    const response = await axios.get(`/api/products/${route.params.id}`);
    product.value = response.data;
  } catch (error) {
    console.error('Error fetching product:', error);
  } finally {
    loading.value = false;
  }
};

const incrementQuantity = () => {
  quantity.value++;
};

const decrementQuantity = () => {
  if (quantity.value > 1) {
    quantity.value--;
  }
};

const addToCart = async () => {
  adding.value = true;
  try {
    await cartStore.addItem(product.value.id, quantity.value);
    alert('Product added to cart!');
  } catch (error) {
    console.error('Add to cart error:', error);
    alert('Failed to add to cart. Please try again.');
  } finally {
    adding.value = false;
  }
};

const buyNow = async () => {
  adding.value = true;
  try {
    await cartStore.addItem(product.value.id, quantity.value);
    router.push('/checkout');
  } catch (error) {
    console.error('Buy Now error:', error);
    alert('Failed to process Buy Now. Please try again.');
  } finally {
    adding.value = false;
  }
};


onMounted(fetchProduct);
watch(() => route.params.id, fetchProduct);
</script>
