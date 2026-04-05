<template>
  <div class="bg-gray-900 rounded-[2.5rem] shadow-2xl p-8 sticky top-12 border border-gray-800 flex flex-col min-h-[500px]">
    <div class="mb-8">
      <h3 class="text-3xl font-black text-white tracking-tighter mb-2">Build Stats</h3>
      <p class="text-gray-400 text-sm font-medium">Real-time performance metrics.</p>
    </div>

    <!-- Selected Components List -->
    <div class="space-y-4 mb-10 flex-1">
      <div v-for="(component, type) in selectedComponents" :key="type" class="flex justify-between items-center group/stat">
        <span class="text-[10px] font-black text-gray-500 uppercase tracking-widest group-hover/stat:text-indigo-400 transition-colors">{{ type }}</span>
        <div class="flex items-center gap-3">
          <span class="w-1.5 h-1.5 rounded-full bg-indigo-600 shadow-[0_0_8px_rgba(79,70,229,0.8)]"></span>
          <span class="font-bold text-white text-sm">${{ component.product?.regular_price || 0 }}</span>
        </div>
      </div>

      <div v-if="Object.keys(selectedComponents).length === 0" class="text-center py-12 border-2 border-dashed border-gray-800 rounded-3xl">
        <p class="text-gray-600 font-bold text-xs uppercase tracking-[0.2em]">Hardware Pending</p>
      </div>
    </div>

    <!-- Total Price & Wattage -->
    <div class="bg-white/5 backdrop-blur-md rounded-3xl p-6 mb-8 border border-white/5 shadow-inner">
      <div class="flex justify-between items-end mb-4">
        <div>
          <p class="text-[10px] font-black text-indigo-400 uppercase tracking-widest mb-1">Estimated Total</p>
          <span class="text-4xl font-black text-white tracking-tighter">
            ${{ totalPrice }}
          </span>
        </div>
        <div class="text-right">
          <p class="text-[10px] font-black text-gray-500 uppercase tracking-widest mb-1">Power Draw</p>
          <span class="font-black text-white text-lg">{{ totalWattage }}W</span>
        </div>
      </div>
      
      <!-- Progress bar for wattage if possible? or just simple indicator -->
      <div class="w-full bg-gray-800 h-1 rounded-full overflow-hidden">
        <div class="bg-indigo-600 h-full shadow-[0_0_10px_rgba(79,70,229,1)] transition-all duration-1000" :style="{ width: Math.min((totalWattage/850)*100, 100) + '%' }"></div>
      </div>
    </div>

    <!-- Compatibility Status -->
    <div v-if="Object.keys(selectedComponents).length >= 2" class="mb-8">
      <button 
        @click="checkCompatibility"
        :disabled="checking"
        class="w-full bg-white/10 hover:bg-white/20 text-white font-black text-[10px] uppercase tracking-widest py-3 rounded-2xl transition-all duration-300 border border-white/5 active:scale-95 flex items-center justify-center gap-2 mb-4"
      >
        <svg v-if="checking" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
        {{ checking ? 'Analyzing...' : 'Validate Architecture' }}
      </button>

      <div v-if="compatibilityResult" class="p-5 rounded-2xl backdrop-blur-lg flex flex-col gap-3 transition-all duration-500" :class="compatibilityResult.compatible ? 'bg-emerald-500/10 border border-emerald-500/20' : 'bg-rose-500/10 border border-rose-500/20'">
        <div class="flex items-center gap-3">
          <div class="w-2 h-2 rounded-full" :class="compatibilityResult.compatible ? 'bg-emerald-500 animate-pulse shadow-[0_0_8px_rgba(16,185,129,0.8)]' : 'bg-rose-500 animate-pulse shadow-[0_0_8px_rgba(244,63,94,0.8)]'"></div>
          <span class="font-black text-[11px] uppercase tracking-widest" :class="compatibilityResult.compatible ? 'text-emerald-400' : 'text-rose-400'">
            {{ compatibilityResult.compatible ? 'Systems Nominal' : 'Stability Risks Detected' }}
          </span>
        </div>
        <ul v-if="compatibilityResult.messages && compatibilityResult.messages.length > 0" class="text-[10px] space-y-2 text-gray-400 border-t border-white/5 pt-3">
          <li v-for="(msg, i) in compatibilityResult.messages" :key="i" class="flex gap-2 leading-relaxed">
            <span class="text-indigo-400">#</span>
            {{ msg }}
          </li>
        </ul>
      </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex flex-col gap-3">
      <button 
        @click="$emit('save')"
        :disabled="Object.keys(selectedComponents).length === 0"
        class="w-full bg-indigo-600 text-white font-black text-[11px] uppercase tracking-[0.2em] py-4 rounded-2xl hover:bg-indigo-500 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed shadow-[0_10px_20px_-5px_rgba(79,70,229,0.5)] active:scale-95"
      >
        Backup Build
      </button>
      <button 
        @click="addToCart"
        :disabled="Object.keys(selectedComponents).length === 0"
        class="w-full bg-white text-gray-900 font-black text-[11px] uppercase tracking-[0.2em] py-4 rounded-2xl hover:bg-gray-100 transition-all duration-300 disabled:opacity-40 disabled:cursor-not-allowed active:scale-95 flex items-center justify-center gap-2"
      >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
        </svg>
        Deploy to Bag
      </button>
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue';
import { usePCBuilderStore } from '../../stores/pcBuilder';
import { useCartStore } from '../../stores/cart';
import axios from 'axios';

const store = usePCBuilderStore();
const cartStore = useCartStore();

const emit = defineEmits(['save']);

const selectedComponents = computed(() => store.selectedComponents);
const checking = ref(false);
const compatibilityResult = ref(null);

const totalPrice = computed(() => {
  return Object.values(selectedComponents.value).reduce((sum, comp) => {
    return sum + (parseFloat(comp.product?.regular_price) || 0);
  }, 0).toFixed(2);
});

const totalWattage = computed(() => {
  return Object.values(selectedComponents.value).reduce((sum, comp) => {
    return sum + (parseInt(comp.wattage) || parseInt(comp.power_consumption_watts) || 0);
  }, 0);
});

const checkCompatibility = async () => {
  checking.value = true;
  compatibilityResult.value = null;
  
  try {
    const componentIds = Object.values(selectedComponents.value).map(c => c.id);
    const response = await axios.post('/api/pc-builder/check-compatibility', {
      components: componentIds
    });
    compatibilityResult.value = response.data;
  } catch (error) {
    console.error('Compatibility check error:', error);
  } finally {
    checking.value = false;
  }
};

const addToCart = async () => {
  try {
    for (const component of Object.values(selectedComponents.value)) {
      await cartStore.addItem(component.product_id, 1);
    }
    alert('All components added to cart!');
  } catch (error) {
    console.error('Add to cart error:', error);
    alert('Failed to add components to cart.');
  }
};
</script>
