<template>
  <div class="min-h-screen bg-gray-50 py-12">
    <div class="container mx-auto px-4 max-w-screen-2xl">
      <div class="flex flex-col lg:flex-row justify-between items-end mb-12 gap-6">
        <div>
          <h1 class="text-6xl font-black text-gray-900 tracking-tighter mb-2">PC Builder</h1>
          <p class="text-gray-500 font-medium text-lg">Assemble your dream machine with precision.</p>
        </div>
        
        <!-- AI Assistant Banner - Compact Premium version -->
        <div class="bg-gray-900 text-white rounded-3xl p-6 shadow-2xl flex items-center gap-6 border border-gray-800">
          <div class="bg-indigo-600 p-4 rounded-2xl shadow-inner">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
          </div>
          <div>
            <h2 class="text-xl font-black mb-1">AI Assistant</h2>
            <p class="text-gray-400 text-sm">Get expert recommendations instantly.</p>
          </div>
          <button 
            @click="showAiModal = true"
            class="bg-white text-gray-900 font-black py-3 px-8 rounded-2xl hover:bg-indigo-600 hover:text-white transition-all duration-300 shadow-lg active:scale-95 text-xs uppercase tracking-widest"
          >
            Ask AI
          </button>
        </div>
      </div>
      
      <div class="flex flex-col lg:flex-row gap-12">
        <!-- Component Selection Area -->
        <div class="flex-1 space-y-6">
          <ComponentSelector 
            type="processor" 
            label="Processor (CPU)" 
            :selectedComponent="selectedComponents.processor"
            @select="(c) => selectComponent('processor', c)"
            @remove="removeComponent('processor')"
          />
          
          <ComponentSelector 
            type="motherboard" 
            label="Motherboard" 
            :selectedComponent="selectedComponents.motherboard"
            @select="(c) => selectComponent('motherboard', c)"
            @remove="removeComponent('motherboard')"
          />
          
          <ComponentSelector 
            type="memory" 
            label="Memory (RAM)" 
            :selectedComponent="selectedComponents.memory"
            @select="(c) => selectComponent('memory', c)"
            @remove="removeComponent('memory')"
          />
          
          <ComponentSelector 
            type="storage" 
            label="Storage" 
            :selectedComponent="selectedComponents.storage"
            @select="(c) => selectComponent('storage', c)"
            @remove="removeComponent('storage')"
          />
          
          <ComponentSelector 
            type="gpu" 
            label="Graphics Card" 
            :selectedComponent="selectedComponents.gpu"
            @select="(c) => selectComponent('gpu', c)"
            @remove="removeComponent('gpu')"
          />
          
          <ComponentSelector 
            type="powersupply" 
            label="Power Supply" 
            :selectedComponent="selectedComponents.powersupply"
            @select="(c) => selectComponent('powersupply', c)"
            @remove="removeComponent('powersupply')"
          />
          
          <ComponentSelector 
            type="casing" 
            label="Casing" 
            :selectedComponent="selectedComponents.casing"
            @select="(c) => selectComponent('casing', c)"
            @remove="removeComponent('casing')"
          />
        </div>
        
        <!-- Sidebar Summary -->
        <div class="w-full lg:w-96">
          <BuildSummary @save="saveBuild" />
        </div>
      </div>

      <!-- AI Modal -->
      <div v-if="showAiModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
         <div class="bg-white w-full max-w-2xl rounded-lg max-h-[90vh] flex flex-col shadow-2xl overflow-hidden">
            <div class="p-4 border-b flex justify-between items-center bg-gray-50 rounded-t-lg">
               <h3 class="text-xl font-bold text-gray-800">AI PC Builder Assistant</h3>
               <button @click="showAiModal = false" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
            </div>
            <div class="p-6 overflow-y-auto">
               <div v-if="!aiResponse">
                  <div class="mb-4">
                     <label class="block text-gray-700 font-bold mb-2">Your Budget ($)</label>
                     <input type="number" v-model="aiForm.budget" class="w-full border rounded px-3 py-2">
                  </div>
                  <div class="mb-4">
                     <label class="block text-gray-700 font-bold mb-2">Primary Usage</label>
                     <select v-model="aiForm.usage" class="w-full border rounded px-3 py-2">
                        <option>Gaming</option>
                        <option>Workstation (Video Editing, 3D)</option>
                        <option>Office / Browsing</option>
                        <option>Programming</option>
                     </select>
                  </div>
                  <div class="mb-6">
                     <label class="block text-gray-700 font-bold mb-2">Any Specific Preferences?</label>
                     <textarea v-model="aiForm.preferences" class="w-full border rounded px-3 py-2" placeholder="e.g., White theme, RGB, Quiet operation..."></textarea>
                  </div>
                  <button 
                     @click="getAiRecommendation" 
                     class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 text-white font-bold py-3 rounded-lg hover:opacity-90 transition disabled:opacity-50 flex justify-center items-center"
                     :disabled="aiLoading"
                  >
                     <span v-if="aiLoading" class="mr-2">Thinking...</span>
                     {{ aiLoading ? 'Generating...' : 'Generate Recommendation' }}
                  </button>
               </div>
               
               <div v-else>
                  <div class="bg-gray-50 p-4 rounded-lg mb-6 border">
                     <h4 class="font-bold text-lg mb-2 text-indigo-700">AI Recommendation:</h4>
                     <div class="prose max-w-none whitespace-pre-wrap text-sm">{{ aiResponse }}</div>
                  </div>
                  <div class="flex space-x-4">
                     <button @click="aiResponse = null" class="flex-1 border border-gray-300 py-2 rounded hover:bg-gray-50">Try Again</button>
                     <button @click="showAiModal = false" class="flex-1 bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700">Close</button>
                  </div>
               </div>
            </div>
         </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue';
import { usePCBuilderStore } from '../stores/pcBuilder';
import ComponentSelector from '../components/PCBuilder/ComponentSelector.vue';
import BuildSummary from '../components/PCBuilder/BuildSummary.vue';
import axios from 'axios';
import { useRouter } from 'vue-router';

const store = usePCBuilderStore();
const router = useRouter();

const selectedComponents = computed(() => store.selectedComponents);
const showAiModal = ref(false);
const aiForm = ref({ budget: 1000, usage: 'Gaming', preferences: '' });
const aiLoading = ref(false);
const aiResponse = ref(null);

const getAiRecommendation = async () => {
   aiLoading.value = true;
   aiResponse.value = null;
   try {
      const response = await axios.post('/api/pc-builder/ai-recommendation', aiForm.value);
      aiResponse.value = response.data.recommendation;
   } catch (error) {
      console.error('AI Error:', error);
      alert('Failed to get AI recommendation.');
   } finally {
      aiLoading.value = false;
   }
};

const selectComponent = (type, component) => {
  store.addComponent(type, component);
};

const removeComponent = (type) => {
  store.removeComponent(type);
};

const saveBuild = async () => {
  try {
     const response = await axios.post('/api/pc-builder/save', {
        build_name: 'My Custom Build', // Could add a prompt for name
        components: Object.values(selectedComponents.value).map(c => c.id)
     });
     alert('Build saved successfully!');
     router.push('/dashboard'); // Redirect to user dashboard
  } catch (error) {
     console.error('Error saving build:', error);
     alert('Failed to save build. Please try again.');
  }
};
</script>
