<template>
  <!-- Modal Overlay -->
  <div v-if="isOpen" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" @click.self="close">
    <div class="bg-white rounded-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
      <!-- Header -->
      <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 flex justify-between items-center rounded-t-2xl z-10">
        <h2 class="text-2xl font-bold text-gray-900">Quick View</h2>
        <button @click="close" class="text-gray-500 hover:text-gray-700 text-2xl font-bold w-8 h-8 flex items-center justify-center">
          ×
        </button>
      </div>

      <!-- Content -->
      <div v-if="product" class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
          <!-- Image Gallery -->
          <div>
            <ProductGallery 
              v-if="product"
              :images="product.images || []" 
              :product-name="product.name"
            />
          </div>

          <!-- Product Info -->
          <div class="space-y-6">
            <div>
              <h3 class="text-3xl font-black text-gray-900 mb-3">{{ product.name }}</h3>
              
              <div class="flex items-center space-x-3 mb-4">
                <span v-if="product.category" class="px-3 py-1 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-bold">
                  {{ product.category.name }}
                </span>
                <span v-if="product.brand" class="px-3 py-1 bg-gray-100 text-gray-700 rounded-lg text-sm font-bold">
                  {{ product.brand.name }}
                </span>
              </div>

              <div class="flex items-baseline space-x-3 mb-4">
                <span class="text-4xl font-black bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                  ${{ product.regular_price }}
                </span>
                <span v-if="product.sale_price" class="text-xl text-gray-500 line-through">
                  ${{ product.sale_price }}
                </span>
              </div>

              <div class="flex items-center space-x-2 mb-6">
                <div class="flex text-yellow-400">
                  <svg v-for="i in 5" :key="i" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                  </svg>
                </div>
                <span class="text-gray-600 font-medium">({{ product.reviews_count || 0 }} reviews)</span>
              </div>

              <p v-if="product.short_description" class="text-gray-700 leading-relaxed mb-6">
                {{ product.short_description }}
              </p>

              <!-- Stock Status -->
              <div class="mb-6">
                <span 
                  v-if="product.stock_status === 'instock'" 
                  class="inline-flex items-center px-3 py-1 bg-green-100 text-green-700 rounded-lg font-bold text-sm"
                >
                  <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                  </svg>
                  In Stock
                </span>
                <span v-else class="inline-flex items-center px-3 py-1 bg-red-100 text-red-700 rounded-lg font-bold text-sm">
                  Out of Stock
                </span>
              </div>
            </div>

            <!-- Quantity & Add to Cart -->
            <div class="space-y-4">
              <div class="flex items-center space-x-4">
                <label class="font-bold text-gray-700">Quantity:</label>
                <div class="flex items-center border-2 border-gray-300 rounded-lg">
                  <button @click="quantity > 1 && quantity--" class="px-4 py-2 hover:bg-gray-100 font-bold">-</button>
                  <span class="px-6 py-2 font-bold">{{ quantity }}</span>
                  <button @click="quantity++" class="px-4 py-2 hover:bg-gray-100 font-bold">+</button>
                </div>
              </div>

              <button 
                @click="addToCart"
                :disabled="addingToCart || product.stock_status !== 'instock'"
                class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold py-4 rounded-lg hover:shadow-2xl transition disabled:opacity-50 disabled:cursor-not-allowed"
              >
                {{ addingToCart ? 'Adding...' : 'Add to Cart' }}
              </button>

              <router-link 
                :to="'/products/' + product.id" 
                class="block w-full text-center border-2 border-gray-300 text-gray-700 font-bold py-4 rounded-lg hover:border-indigo-600 transition"
                @click="close"
              >
                View Full Details
              </router-link>
            </div>
          </div>
        </div>
      </div>

      <!-- Loading State -->
      <div v-else class="p-12 text-center">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-gray-200 border-t-indigo-600"></div>
        <p class="mt-4 text-gray-600">Loading product...</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue';
import { useCartStore } from '../stores/cart';
import ProductGallery from './ProductGallery.vue';
import axios from 'axios';

const props = defineProps({
  isOpen: Boolean,
  productId: [Number, String]
});

const emit = defineEmits(['close']);

const cartStore = useCartStore();
const product = ref(null);
const quantity = ref(1);
const addingToCart = ref(false);

watch(() => props.productId, async (newId) => {
  if (newId && props.isOpen) {
    await fetchProduct(newId);
  }
}, { immediate: true });

watch(() => props.isOpen, (isOpen) => {
  if (isOpen && props.productId) {
    fetchProduct(props.productId);
  } else {
    // Reset when closing
    product.value = null;
    quantity.value = 1;
  }
});

const fetchProduct = async (id) => {
  try {
    const response = await axios.get(`/api/products/${id}`);
    product.value = response.data;
  } catch (error) {
    console.error('Error fetching product:', error);
  }
};

const addToCart = async () => {
  addingToCart.value = true;
  try {
    await cartStore.addItem(product.value.id, quantity.value);
    alert('Added to cart successfully!');
    close();
  } catch (error) {
    console.error('Error adding to cart:', error);
    alert('Failed to add to cart. Please try again.');
  } finally {
    addingToCart.value = false;
  }
};

const close = () => {
  emit('close');
};
</script>

<style scoped>
/* Prevent body scroll when modal is open */
</style>
