<template>
  <div class="group relative bg-white rounded-3xl shadow-sm hover:shadow-2xl transition-all duration-500 overflow-hidden border border-gray-100 flex flex-col h-full">
    <!-- Image Section -->
    <div class="relative overflow-hidden aspect-[4/5] bg-gray-50 flex items-center justify-center p-4">
      <img 
        :src="productImage" 
        :alt="product.name"
        class="w-full h-full object-contain transform group-hover:scale-110 transition-transform duration-700 ease-out"
      >
      
      <!-- Badges Overlay -->
      <div class="absolute top-4 left-4 flex flex-col gap-2">
        <div v-if="product.is_featured" class="bg-gradient-to-r from-amber-400 to-orange-500 text-white px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider shadow-lg">
          Featured
        </div>
        <div v-if="product.stock_status === 'instock'" class="bg-emerald-500/90 backdrop-blur-md text-white px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider shadow-lg">
          In Stock
        </div>
      </div>

      <!-- Action Overlay (Quick View) -->
      <div class="absolute inset-x-0 bottom-0 p-6 bg-gradient-to-t from-black/60 via-black/20 to-transparent opacity-0 translate-y-4 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-500 flex justify-center">
        <button 
          @click.prevent="$emit('quickView', product.id)"
          class="bg-white/90 backdrop-blur-md text-gray-900 w-full py-3 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-indigo-600 hover:text-white transition-all duration-300 shadow-xl active:scale-95"
        >
          Quick View
        </button>
      </div>
    </div>

    <!-- Product Info -->
    <div class="p-6 flex flex-col flex-1">
      <div class="mb-3">
        <span class="text-[10px] font-black text-indigo-500 uppercase tracking-[0.2em]">
          {{ product.category?.name || 'Uncategorized' }}
        </span>
      </div>
      
      <h3 class="text-base font-bold text-gray-900 mb-4 line-clamp-2 leading-tight group-hover:text-indigo-600 transition-colors duration-300">
        <router-link :to="`/products/${product.id}`">
          {{ product.name }}
        </router-link>
      </h3>

      <div class="mt-auto">
        <div class="flex items-center justify-between mb-6">
          <div class="flex flex-col">
            <span class="text-2xl font-black text-gray-900 tracking-tight">
              ${{ product.regular_price }}
            </span>
            <span v-if="product.sale_price" class="text-xs text-gray-400 line-through">
              ${{ product.sale_price }}
            </span>
          </div>
          <div class="flex items-center bg-gray-50 px-3 py-1.5 rounded-full border border-gray-100">
            <svg class="w-3.5 h-3.5 text-amber-400 fill-current" viewBox="0 0 20 20">
              <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
            </svg>
            <span class="ml-1.5 text-xs font-black text-gray-600">4.5</span>
          </div>
        </div>

        <!-- Add to Cart Button -->
        <button 
          @click="handleAddToCart"
          :disabled="adding"
          class="w-full relative overflow-hidden group/btn bg-gray-900 text-white font-black text-[11px] uppercase tracking-[0.2em] py-4 rounded-2xl hover:bg-indigo-600 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed shadow-lg hover:shadow-indigo-500/40"
        >
          <span v-if="adding" class="inline-block animate-pulse">Processing...</span>
          <span v-else class="relative z-10 flex items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
            </svg>
            Add to Bag
          </span>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useCartStore } from '../stores/cart';

const props = defineProps({
  product: {
    type: Object,
    required: true
  }
});

const emit = defineEmits(['quickView']);
const cartStore = useCartStore();
const adding = ref(false);

// Fallback placeholder
const PLACEHOLDER = `data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='400'%3E%3Crect fill='%23f3f4f6' width='400' height='400'/%3E%3Cpath fill='%23d1d5db' d='M160 130h80v120H160z'/%3E%3Ccircle cx='200' cy='110' r='25' fill='%23d1d5db'/%3E%3Cpath fill='%23d1d5db' d='M130 250h140l-25-50H155z'/%3E%3Ctext x='200' y='310' font-family='sans-serif' font-size='16' text-anchor='middle' fill='%239ca3af'%3ENo Image%3C/text%3E%3C/svg%3E`;

// Get product image with fallback
const productImage = computed(() => {
  if (props.product.images && props.product.images.length > 0) {
    const img = props.product.images[0];
    const path = img.image_url || img.image_path;
    if (!path) return PLACEHOLDER;
    if (path.startsWith('http') || path.startsWith('data:')) return path;
    return `/storage/${path}`;
  }
  return PLACEHOLDER;
});

const handleAddToCart = async () => {
  adding.value = true;
  try {
    await cartStore.addItem(props.product.id, 1);
    // Show success feedback
    alert('✅ Added to cart successfully!');
  } catch (error) {
    console.error('Add to cart error:', error);
    alert('❌ Failed to add to cart. Please try again.');
  } finally {
    adding.value = false;
  }
};
</script>
