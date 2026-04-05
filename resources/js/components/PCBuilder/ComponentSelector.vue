<template>
  <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 mb-6 hover:shadow-xl transition-all duration-500 group">
    <div class="flex items-center justify-between mb-6">
      <div class="flex items-center gap-4">
        <div class="w-1.5 h-8 bg-indigo-600 rounded-full group-hover:h-10 transition-all duration-300"></div>
        <h3 class="text-2xl font-black text-gray-900 tracking-tight">{{ label }}</h3>

      </div>
      <div v-if="selectedComponent" class="flex items-center gap-2 bg-emerald-50 px-4 py-2 rounded-full border border-emerald-100">
        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
        </svg>
        <span class="text-emerald-700 font-black text-[10px] uppercase tracking-widest">Selected</span>
      </div>
    </div>

    <!-- Selected Component Display -->
    <div v-if="selectedComponent" class="bg-gray-50 rounded-2xl p-6 border border-gray-200 group/selected transition-all duration-300">
      <div class="flex items-center justify-between gap-6">
        <div class="flex items-center gap-6 flex-1 min-w-0">
          <div class="w-20 h-20 bg-white rounded-2xl border border-gray-100 flex items-center justify-center p-3 shadow-sm group-hover/selected:shadow-md transition-all duration-300 overflow-hidden">
            <img 
              :src="getImageUrl(selectedComponent.product)" 
              @error="handleImageError"
              class="w-full h-full object-contain"
              :alt="selectedComponent.product?.name"
            >
          </div>
          <div class="flex-1 min-w-0">
            <h4 class="font-bold text-gray-900 mb-1 truncate text-lg">{{ selectedComponent.product?.name || 'Unknown' }}</h4>
            <div class="flex items-center gap-3">
              <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">{{ selectedComponent.product?.brand?.name || 'GENERIC' }}</span>
              <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
              <p class="font-black text-indigo-600">${{ selectedComponent.product?.regular_price || 0 }}</p>
            </div>
          </div>
        </div>
        <button 
          @click="$emit('remove')" 
          class="flex-shrink-0 text-gray-400 hover:text-red-500 transition-colors p-2"
          title="Remove component"
        >
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
    </div>

    <!-- Select Component Button -->
    <div v-else>
      <button 
        @click="toggleSelection" 
        class="w-full relative overflow-hidden group/btn bg-gray-900 text-white font-black text-[11px] uppercase tracking-[0.2em] py-4 rounded-2xl hover:bg-indigo-600 transition-all duration-300 shadow-lg hover:shadow-indigo-500/40"
      >
        <span class="relative z-10 flex items-center justify-center gap-2">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
          </svg>
          Choose {{ label }}
        </span>
      </button>
    </div>


    <!-- Component Selection Modal -->
    <div v-if="showModal" class="fixed inset-0 bg-gray-900/40 backdrop-blur-md flex items-center justify-center z-50 p-4">
      <div class="bg-white w-full max-w-5xl rounded-[2.5rem] max-h-[90vh] flex flex-col shadow-2xl overflow-hidden border border-white/20">
        <div class="px-10 py-8 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
          <div>
            <h3 class="text-3xl font-black text-gray-900 tracking-tighter">Select {{ label }}</h3>
            <p class="text-sm text-gray-500 font-medium">Choose the perfect component for your build.</p>
          </div>
          <button @click="closeModal" class="text-gray-400 hover:text-gray-900 transition-colors bg-white p-3 rounded-2xl shadow-sm border border-gray-100">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <div class="p-10 overflow-y-auto flex-1 bg-white">
          <div v-if="loading" class="text-center py-20">
            <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-gray-100 border-t-indigo-600"></div>
            <p class="mt-6 text-gray-500 font-bold uppercase tracking-widest text-[10px]">Filtering Components...</p>
          </div>

          <div v-else-if="components.length === 0" class="text-center py-20 bg-gray-50 rounded-3xl border-2 border-dashed border-gray-200">
            <p class="text-gray-400 text-lg font-bold">No components found in this category.</p>
          </div>

          <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div 
              v-for="component in components" 
              :key="component.id"
              @click="selectComponent(component)"
              class="group/item relative bg-white border border-gray-100 rounded-[2rem] p-6 hover:border-indigo-500 cursor-pointer transition-all duration-500 hover:shadow-2xl hover:shadow-indigo-500/10 flex flex-col h-full"
            >
              <div class="aspect-square bg-gray-50 rounded-2xl mb-6 flex items-center justify-center p-6 group-hover/item:bg-white transition-colors duration-500 overflow-hidden">
                <img 
                  :src="getImageUrl(component.product)" 
                  @error="handleImageError"
                  class="w-full h-full object-contain transform group-hover/item:scale-110 transition-transform duration-700 ease-out"
                  :alt="component.product?.name"
                >
              </div>

              <div class="flex-1 flex flex-col">
                <div class="mb-2 flex items-center justify-between">
                  <span class="text-[9px] font-black text-indigo-500 uppercase tracking-widest">{{ component.product?.brand?.name || 'GENERIC' }}</span>
                  <span v-if="component.product?.stock_status === 'instock'" class="bg-emerald-100 text-emerald-600 px-2 py-0.5 rounded text-[8px] font-black uppercase tracking-widest">Available</span>
                </div>
                <h4 class="font-bold text-gray-900 mb-4 group-hover/item:text-indigo-600 transition-colors duration-300 line-clamp-2 leading-tight">
                  {{ component.product?.name || 'Unknown' }}
                </h4>
                
                <div class="mt-auto pt-4 border-t border-gray-50 flex items-center justify-between">
                  <span class="font-black text-xl text-gray-900 tracking-tight">${{ component.product?.regular_price || 0 }}</span>
                  <div class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center group-hover/item:bg-indigo-600 group-hover/item:text-white transition-all duration-300">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" />
                    </svg>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, watch } from 'vue';
import axios from 'axios';

const props = defineProps({
  type: String,
  label: String,
  selectedComponent: Object
});

const emit = defineEmits(['select', 'remove']);

const showModal = ref(false);
const components = ref([]);
const loading = ref(false);

const toggleSelection = () => {
  showModal.value = true;
  fetchComponents();
};

const closeModal = () => {
  showModal.value = false;
};

const fetchComponents = async () => {
  loading.value = true;
  try {
    const response = await axios.get(`/api/pc-builder/components/${props.type}`);
    components.value = response.data;
  } catch (error) {
    console.error('Error fetching components:', error);
  } finally {
    loading.value = false;
  }
};

const selectComponent = (component) => {
  emit('select', component);
  closeModal();
};
const PLACEHOLDER = `data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect width="100" height="100" fill="%23f3f4f6"/><path d="M30 40 L70 40 L50 70 Z" fill="%23cbd5e1"/><text x="50" y="85" font-family="sans-serif" font-size="8" font-weight="bold" text-anchor="middle" fill="%2394a3b8">TECHSHOP</text></svg>`;

const getImageUrl = (product) => {
  if (product && product.images && product.images.length > 0) {
    const img = product.images[0];
    const path = img.image_url || img.image_path;
    if (!path) return PLACEHOLDER;
    if (path.startsWith('http') || path.startsWith('data:')) return path;
    return `/storage/${path}`;
  }
  return PLACEHOLDER;
};

const handleImageError = (e) => {
  e.target.src = PLACEHOLDER;
};
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  line-clamp: 2;
  overflow: hidden;
}
</style>
