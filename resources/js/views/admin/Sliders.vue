<template>
  <div class="space-y-8">
    <div class="flex justify-between items-center">
      <div>
        <h1 class="text-3xl font-black text-gray-900">Hero Sliders</h1>
        <p class="text-gray-500 font-medium">Manage the premium slider on your homepage</p>
      </div>
      <button 
        @click="openAddModal"
        class="bg-indigo-600 text-white px-6 py-3 rounded-2xl font-black shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition flex items-center space-x-2"
      >
        <i class="bi bi-plus-lg"></i>
        <span>Add New Slider</span>
      </button>
    </div>

    <!-- Global Slider Settings -->
    <div class="bg-white p-8 rounded-[40px] border border-gray-100 shadow-sm space-y-6">
       <div class="flex items-center space-x-3 mb-2">
          <div class="w-10 h-10 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-600">
             <i class="bi bi-sliders2-vertical text-lg"></i>
          </div>
          <h2 class="text-xl font-black text-gray-900">Slider Configuration</h2>
       </div>

       <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
          <div class="space-y-2">
             <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Transition Effect</label>
             <select v-model="settings.effect" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl text-sm font-bold focus:ring-2 focus:ring-indigo-100 outline-none cursor-pointer">
                <option value="fade">Fade (Smooth)</option>
                <option value="slide">Slide (Classic)</option>
                <option value="cube">Cube (3D)</option>
                <option value="flip">Flip (Card)</option>
                <option value="creative">Creative (Modern)</option>
             </select>
          </div>

          <div class="space-y-2">
             <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Autoplay Delay (ms)</label>
             <input v-model="settings.autoplay_speed" type="number" step="500" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl text-sm font-bold focus:ring-2 focus:ring-indigo-100 outline-none">
          </div>

          <div class="flex items-center space-x-8 pt-4">
             <div class="flex flex-col space-y-2">
                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Arrows</label>
                <button 
                  @click="settings.show_navigation = !settings.show_navigation"
                  :class="['w-12 h-6 rounded-full transition-all relative', settings.show_navigation ? 'bg-indigo-600' : 'bg-gray-200']"
                >
                  <div :class="['absolute top-1 w-4 h-4 bg-white rounded-full transition-all', settings.show_navigation ? 'left-7' : 'left-1']"></div>
                </button>
             </div>
             
             <div class="flex flex-col space-y-2">
                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Pagination</label>
                <button 
                  @click="settings.show_pagination = !settings.show_pagination"
                  :class="['w-12 h-6 rounded-full transition-all relative', settings.show_pagination ? 'bg-indigo-600' : 'bg-gray-200']"
                >
                  <div :class="['absolute top-1 w-4 h-4 bg-white rounded-full transition-all', settings.show_pagination ? 'left-7' : 'left-1']"></div>
                </button>
             </div>
          </div>

          <div class="flex items-end justify-end">
             <button 
               @click="saveSettings"
               :disabled="settingsLoading"
               class="bg-gray-900 text-white px-8 py-3 rounded-2xl font-black shadow-lg hover:bg-black transition flex items-center space-x-2"
             >
                <span v-if="settingsLoading" class="animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent mr-2"></span>
                <span>Update Settings</span>
             </button>
          </div>
       </div>
    </div>

    <!-- Sliders Grid -->
    <div v-if="loading" class="py-20 text-center">
      <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-indigo-600 border-t-transparent"></div>
    </div>
    <div v-else-if="sliders.length === 0" class="bg-white p-20 rounded-[32px] border-2 border-dashed border-gray-100 text-center">
      <div class="w-16 h-16 bg-gray-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
        <i class="bi bi-image text-gray-400 text-2xl"></i>
      </div>
      <p class="text-gray-400 font-bold">No sliders yet. Start by adding one!</p>
    </div>
    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div v-for="slider in sliders" :key="slider.id" class="bg-white border border-gray-100 rounded-[32px] overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group">
        <div class="relative aspect-[16/9] overflow-hidden bg-gray-100">
          <img :src="getSliderImage(slider)" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
          <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-6 flex items-end">
            <div class="flex space-x-2 w-full">
              <button @click="editSlider(slider)" class="flex-1 py-2 bg-white/20 backdrop-blur-md border border-white/30 text-white rounded-xl font-bold hover:bg-white/40 transition">Edit</button>
              <button @click="deleteSlider(slider.id)" class="px-3 py-2 bg-red-500/80 backdrop-blur-md text-white rounded-xl hover:bg-red-600 transition">
                <i class="bi bi-trash3"></i>
              </button>
            </div>
          </div>
          <div class="absolute top-4 right-4">
            <button 
              @click="toggleActive(slider)"
              :class="['px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border-2 transition', 
                slider.is_active ? 'bg-green-50 text-green-600 border-green-100' : 'bg-gray-50 text-gray-400 border-gray-100']"
            >
              {{ slider.is_active ? 'Active' : 'Draft' }}
            </button>
          </div>
        </div>
        <div class="p-6">
          <h3 class="text-lg font-black text-gray-900 mb-1 truncate">{{ slider.title || 'Untitled Slider' }}</h3>
          <p class="text-sm text-gray-500 font-medium truncate mb-4">{{ slider.subtitle || 'No subtitle' }}</p>
          <div class="flex items-center justify-between text-[11px] font-black text-gray-400 uppercase tracking-widest">
            <span>Order: {{ slider.display_order }}</span>
            <span v-if="slider.link" class="text-indigo-600">Has Link <i class="bi bi-link-45deg"></i></span>
          </div>
        </div>
      </div>
    </div>

    <!-- Add/Edit Modal -->
    <div v-if="modalOpen" class="fixed inset-0 z-50 overflow-y-auto bg-gray-900/50 backdrop-blur-sm flex items-center justify-center p-4">
       <div class="bg-white rounded-[40px] shadow-2xl w-full max-w-xl overflow-hidden transform transition-all">
          <div class="px-8 py-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
             <h3 class="text-xl font-black text-gray-900">{{ isEditing ? 'Edit Slider' : 'New Hero Slider' }}</h3>
             <button @click="modalOpen = false" class="text-gray-400 hover:text-gray-600 transition">
                <i class="bi bi-x-lg text-xl font-bold"></i>
             </button>
          </div>
          
          <form @submit.prevent="saveSlider" class="p-8 space-y-6">
             <div class="grid grid-cols-1 gap-6">
                <!-- Image Upload -->
                <div class="space-y-2">
                   <label class="text-xs font-black text-gray-400 uppercase tracking-widest">Slider Image</label>
                   <div 
                     @click="$refs.fileInput.click()"
                     class="relative aspect-[16/7] rounded-3xl border-2 border-dashed border-gray-200 bg-gray-50 flex flex-col items-center justify-center cursor-pointer hover:border-indigo-400 transition-all overflow-hidden"
                   >
                      <img v-if="imagePreview" :src="imagePreview" class="absolute inset-0 w-full h-full object-cover">
                      <div v-else class="text-center p-6">
                         <i class="bi bi-cloud-arrow-up text-3xl text-indigo-500 mb-2"></i>
                         <p class="text-sm font-bold text-gray-500">Click to upload image</p>
                         <p class="text-[10px] text-gray-400 uppercase font-black">1920x800 Recommended</p>
                      </div>
                      <input type="file" ref="fileInput" class="hidden" @change="handleImageChange" accept="image/*">
                   </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                  <div class="space-y-2">
                     <label class="text-xs font-black text-gray-400 uppercase tracking-widest">Main Title</label>
                     <input v-model="form.title" type="text" placeholder="Build Your Dream PC" class="w-full px-5 py-3 bg-gray-50 border border-gray-100 rounded-2xl text-sm font-bold focus:ring-2 focus:ring-indigo-100 outline-none">
                  </div>
                  <div class="space-y-2">
                     <label class="text-xs font-black text-gray-400 uppercase tracking-widest">Display Order</label>
                     <input v-model="form.display_order" type="number" class="w-full px-5 py-3 bg-gray-50 border border-gray-100 rounded-2xl text-sm font-bold focus:ring-2 focus:ring-indigo-100 outline-none">
                  </div>
                </div>

                <div class="space-y-2">
                   <label class="text-xs font-black text-gray-400 uppercase tracking-widest">Subtitle / Description</label>
                   <input v-model="form.subtitle" type="text" placeholder="Intelligent recommendations for enthusiasts" class="w-full px-5 py-3 bg-gray-50 border border-gray-100 rounded-2xl text-sm font-bold focus:ring-2 focus:ring-indigo-100 outline-none">
                </div>

                <div class="space-y-2">
                   <label class="text-xs font-black text-gray-400 uppercase tracking-widest">Button Link (URL)</label>
                   <input v-model="form.link" type="text" placeholder="/pc-builder" class="w-full px-5 py-3 bg-gray-50 border border-gray-100 rounded-2xl text-sm font-bold focus:ring-2 focus:ring-indigo-100 outline-none">
                </div>

                <div class="space-y-2">
                   <label class="text-xs font-black text-gray-400 uppercase tracking-widest">Image URL (Optional)</label>
                   <input v-model="form.image_path" type="text" placeholder="https://example.com/image.jpg" class="w-full px-5 py-3 bg-gray-50 border border-gray-100 rounded-2xl text-sm font-bold focus:ring-2 focus:ring-indigo-100 outline-none">
                   <p class="text-[10px] text-gray-400 font-bold uppercase">Use this if you don't want to upload a file</p>
                </div>
             </div>

             <div class="pt-4 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                   <button 
                     type="button"
                     @click="form.is_active = !form.is_active"
                     :class="['w-12 h-6 rounded-full transition-all relative', form.is_active ? 'bg-indigo-600' : 'bg-gray-200']"
                   >
                     <div :class="['absolute top-1 w-4 h-4 bg-white rounded-full transition-all', form.is_active ? 'left-7' : 'left-1']"></div>
                   </button>
                   <span class="text-xs font-black text-gray-500 uppercase">Visible on Site</span>
                </div>
                
                <div class="flex space-x-3">
                   <button 
                     type="button"
                     @click="modalOpen = false" 
                     class="px-8 py-3 bg-gray-100 text-gray-600 rounded-2xl font-bold hover:bg-gray-200 transition"
                   >
                      Cancel
                   </button>
                   <button 
                     type="submit" 
                     :disabled="saving"
                     class="px-10 py-3 bg-indigo-600 text-white rounded-2xl font-black shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition flex items-center space-x-2"
                   >
                      <span v-if="saving" class="animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent mr-2"></span>
                      <span>{{ isEditing ? 'Update Slider' : 'Publish Slider' }}</span>
                   </button>
                </div>
             </div>
          </form>
       </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const sliders = ref([]);
const loading = ref(true);
const modalOpen = ref(false);
const isEditing = ref(false);
const saving = ref(false);
const imagePreview = ref(null);
const selectedFile = ref(null);

const form = ref({
  id: null,
  title: '',
  subtitle: '',
  link: '',
  display_order: 0,
  is_active: true
});

const settingsLoading = ref(false);
const settings = ref({
  autoplay: true,
  autoplay_speed: 5000,
  effect: 'fade',
  show_navigation: true,
  show_pagination: true
});

const fetchSliders = async () => {
    loading.value = true;
    try {
        const [slidersRes, settingsRes] = await Promise.all([
            axios.get('/api/admin/sliders'),
            axios.get('/api/admin/slider-settings')
        ]);
        sliders.value = slidersRes.data;
        if (settingsRes.data) {
            settings.value = settingsRes.data;
        }
    } catch (err) {
        console.error('Error:', err);
    } finally {
        loading.value = false;
    }
};

const saveSettings = async () => {
    settingsLoading.value = true;
    try {
        await axios.post('/api/admin/settings', {
            hero_slider_settings: settings.value
        });
        alert('Settings updated successfully');
    } catch (err) {
        console.error(err);
        alert('Error saving settings');
    } finally {
        settingsLoading.value = false;
    }
};

const getSliderImage = (slider) => {
  if (slider.image_path && slider.image_path.startsWith('http')) {
    return slider.image_path;
  }
  return `/storage/${slider.image_path}`;
};

const openAddModal = () => {
  isEditing.value = false;
  imagePreview.value = null;
  selectedFile.value = null;
  form.value = {
    title: '',
    subtitle: '',
    link: '',
    display_order: sliders.value.length,
    is_active: true
  };
  modalOpen.value = true;
};

const editSlider = (slider) => {
  isEditing.value = true;
  form.value = { ...slider };
  imagePreview.value = getSliderImage(slider);
  selectedFile.value = null;
  modalOpen.value = true;
};

const handleImageChange = (e) => {
  const file = e.target.files[0];
  if (file) {
    selectedFile.value = file;
    imagePreview.value = URL.createObjectURL(file);
  }
};

const saveSlider = async () => {
  saving.value = true;
  const formData = new FormData();
  formData.append('title', form.value.title || '');
  formData.append('subtitle', form.value.subtitle || '');
  formData.append('link', form.value.link || '');
  formData.append('display_order', form.value.display_order);
  formData.append('is_active', form.value.is_active ? 1 : 0);
  
  if (selectedFile.value) {
    formData.append('image_file', selectedFile.value);
  } else if (form.value.image_path) {
    formData.append('image_path', form.value.image_path);
  }

  try {
    if (isEditing.value) {
      await axios.post(`/api/admin/sliders/${form.value.id}`, formData);
    } else {
      await axios.post('/api/admin/sliders', formData);
    }
    modalOpen.value = false;
    fetchSliders();
    alert('Slider saved successfully');
  } catch (err) {
    console.error('Error saving slider:', err);
    alert('Error saving slider: ' + (err.response?.data?.message || err.message));
  } finally {
    saving.value = false;
  }
};

const toggleActive = async (slider) => {
  try {
    await axios.post(`/api/admin/sliders/${slider.id}/toggle`);
    slider.is_active = !slider.is_active;
  } catch (err) {
    console.error(err);
  }
};

const deleteSlider = async (id) => {
  if (!confirm('Are you sure you want to delete this slider?')) return;
  try {
    await axios.delete(`/api/admin/sliders/${id}`);
    fetchSliders();
  } catch (err) {
    console.error(err);
  }
};

onMounted(fetchSliders);
</script>
