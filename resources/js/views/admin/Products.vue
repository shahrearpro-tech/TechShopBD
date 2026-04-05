<template>
  <div class="space-y-8">
    <div class="flex justify-between items-center">
      <h1 class="text-3xl font-black text-gray-900">Product Management</h1>
      <button 
        @click="openModal()" 
        class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold hover:shadow-lg hover:shadow-indigo-500/30 transition flex items-center space-x-2"
      >
        <i class="bi bi-plus-lg"></i>
        <span>Add New Product</span>
      </button>
    </div>

    <!-- Filters & Search -->
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex flex-wrap gap-4 items-center">
       <div class="flex-1 min-w-[300px] relative">
          <i class="bi bi-search text-gray-400 absolute left-4 top-3.5"></i>
          <input 
            type="text" 
            v-model="search"
            placeholder="Search by product name, SKU..." 
            class="w-full pl-12 pr-4 py-3 bg-gray-50 border-gray-100 rounded-xl focus:ring-2 focus:ring-indigo-100 transition text-sm"
          >
       </div>
       <select v-model="categoryFilter" class="bg-gray-50 border-gray-100 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-100">
          <option value="">All Categories</option>
          <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
       </select>
       <select v-model="statusFilter" class="bg-gray-50 border-gray-100 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-100">
          <option value="">All Status</option>
          <option value="published">Published</option>
          <option value="draft">Draft</option>
          <option value="out_of_stock">Out of Stock</option>
       </select>
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
       <table class="w-full text-left">
          <thead>
             <tr class="bg-gray-50 border-b border-gray-100">
                <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest">Product</th>
                <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest">Category</th>
                <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest">Price</th>
                <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest">Stock</th>
                <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest">Status</th>
                <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest text-right">Actions</th>
             </tr>
          </thead>
          <tbody class="divide-y divide-gray-50">
             <tr v-for="product in filteredProducts" :key="product.id" class="hover:bg-indigo-50/30 transition group">
                <td class="px-6 py-4">
                   <div class="flex items-center space-x-4">
                      <div class="w-12 h-12 rounded-lg border border-gray-200 overflow-hidden shrink-0">
                         <img :src="productImage(product)" class="w-full h-full object-cover">
                      </div>
                      <div>
                         <h4 class="text-sm font-bold text-gray-900 leading-tight">{{ product.name }}</h4>
                         <p class="text-[10px] font-bold text-gray-400 mt-1 uppercase tracking-tighter">SKU: {{ product.sku || 'N/A' }}</p>
                      </div>
                   </div>
                </td>
                <td class="px-6 py-4 text-sm text-gray-600 font-medium">{{ product.category?.name || 'Uncategorized' }}</td>
                <td class="px-6 py-4">
                   <p class="text-sm font-black text-gray-900">${{ product.regular_price }}</p>
                   <p v-if="product.sale_price" class="text-[10px] font-bold text-green-600">Sale applied</p>
                </td>
                <td class="px-6 py-4">
                   <span :class="`text-xs font-bold ${product.stock_quantity < 10 ? 'text-red-600' : 'text-gray-700'}`">
                      {{ product.stock_quantity }} in stock
                   </span>
                </td>
                <td class="px-6 py-4">
                   <span :class="`px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest ${statusBadge(product.status)}`">
                      {{ product.status }}
                   </span>
                </td>
                <td class="px-6 py-4 text-right">
                   <div class="flex items-center justify-end space-x-2">
                      <button @click="openModal(product)" class="p-2 text-gray-400 hover:text-indigo-600 hover:bg-white rounded-lg transition shadow-sm border border-transparent hover:border-indigo-100">
                         <i class="bi bi-pencil-square"></i>
                      </button>
                      <button @click="deleteProduct(product.id)" class="p-2 text-gray-400 hover:text-red-600 hover:bg-white rounded-lg transition shadow-sm border border-transparent hover:border-red-100">
                         <i class="bi bi-trash-fill"></i>
                      </button>
                   </div>
                </td>
             </tr>
          </tbody>
       </table>
       
       <div v-if="loading" class="py-20 text-center">
          <div class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-indigo-600 border-t-transparent"></div>
          <p class="mt-4 text-gray-500 font-bold">Fetching products...</p>
       </div>
    </div>

    <!-- Product Modal -->
    <div v-if="isModalOpen" class="fixed inset-0 z-50 overflow-y-auto bg-gray-900/50 backdrop-blur-sm flex items-center justify-center p-4">
       <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl overflow-hidden transform transition-all">
          <div class="px-8 py-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
             <h3 class="text-xl font-black text-gray-900">{{ editingId ? 'Edit Product' : 'Add New Product' }}</h3>
             <button @click="closeModal" class="text-gray-400 hover:text-gray-600 transition">
                <i class="bi bi-x-lg text-xl font-bold"></i>
             </button>
          </div>
          
          <form @submit.prevent="saveProduct" class="p-8 space-y-6">
             <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                   <label class="text-xs font-black text-gray-400 uppercase tracking-widest">Product Name</label>
                   <input v-model="form.name" type="text" required class="w-full px-4 py-3 bg-gray-50 border-gray-100 rounded-xl focus:ring-2 focus:ring-indigo-100 transition text-sm">
                </div>
                <div class="space-y-2">
                   <label class="text-xs font-black text-gray-400 uppercase tracking-widest">Slug (URL)</label>
                   <input v-model="form.slug" type="text" required class="w-full px-4 py-3 bg-gray-50 border-gray-100 rounded-xl focus:ring-2 focus:ring-indigo-100 transition text-sm">
                </div>
                <div class="space-y-2">
                   <label class="text-xs font-black text-gray-400 uppercase tracking-widest">SKU (Stock Keeping Unit)</label>
                   <input v-model="form.sku" type="text" placeholder="e.g. MON-001" class="w-full px-4 py-3 bg-gray-50 border-gray-100 rounded-xl focus:ring-2 focus:ring-indigo-100 transition text-sm">
                </div>
                <div class="space-y-2">
                   <label class="text-xs font-black text-gray-400 uppercase tracking-widest">Category</label>
                   <select v-model="form.category_id" required class="w-full px-4 py-3 bg-gray-50 border-gray-100 rounded-xl focus:ring-2 focus:ring-indigo-100 transition text-sm">
                      <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                   </select>
                </div>
                <div class="space-y-2">
                   <label class="text-xs font-black text-gray-400 uppercase tracking-widest">Price</label>
                   <input v-model="form.regular_price" type="number" step="0.01" required class="w-full px-4 py-3 bg-gray-50 border-gray-100 rounded-xl focus:ring-2 focus:ring-indigo-100 transition text-sm">
                </div>
                <div class="space-y-2">
                   <label class="text-xs font-black text-gray-400 uppercase tracking-widest">Stock Quantity</label>
                   <input v-model="form.stock_quantity" type="number" required class="w-full px-4 py-3 bg-gray-50 border-gray-100 rounded-xl focus:ring-2 focus:ring-indigo-100 transition text-sm">
                </div>
                <div class="space-y-2">
                   <label class="text-xs font-black text-gray-400 uppercase tracking-widest">Status</label>
                   <select v-model="form.status" required class="w-full px-4 py-3 bg-gray-50 border-gray-100 rounded-xl focus:ring-2 focus:ring-indigo-100 transition text-sm">
                      <option value="published">Published</option>
                      <option value="draft">Draft</option>
                      <option value="out_of_stock">Out of Stock</option>
                   </select>
                </div>
             </div>

              <!-- Product Images Gallery -->
              <div class="space-y-4">
                <label class="text-xs font-black text-gray-400 uppercase tracking-widest">Product Images Gallery</label>
                
                <!-- Existing Images (for editing) -->
                <div v-if="editingId && form.existing_images && form.existing_images.length > 0" class="space-y-2">
                  <p class="text-xs font-bold text-gray-600">Current Images</p>
                  <div class="grid grid-cols-4 gap-3">
                    <div 
                      v-for="(img, index) in form.existing_images" 
                      :key="img.id"
                      class="relative group aspect-square rounded-xl border-2 overflow-hidden"
                      :class="img.is_primary ? 'border-indigo-600 ring-2 ring-indigo-200' : 'border-gray-200'"
                    >
                      <img :src="getImagePreview(img)" class="w-full h-full object-cover">
                      <div v-if="img.is_primary" class="absolute top-2 left-2 bg-indigo-600 text-white text-[10px] font-black px-2 py-1 rounded-lg">PRIMARY</div>
                      <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                        <button 
                          v-if="!img.is_primary"
                          @click="setExistingImagePrimary(img.id)"
                          type="button"
                          class="p-2 bg-white rounded-lg text-indigo-600 hover:bg-indigo-50 transition text-xs font-bold"
                        >
                          <i class="bi bi-star-fill"></i>
                        </button>
                        <button 
                          @click="removeExistingImage(img.id)"
                          type="button"
                          class="p-2 bg-white rounded-lg text-red-600 hover:bg-red-50 transition text-xs font-bold"
                        >
                          <i class="bi bi-trash3"></i>
                        </button>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Upload Mode Selector -->
                <div class="flex items-center space-x-4">
                  <button 
                    type="button" 
                    @click="imageMode = 'link'"
                    :class="`flex-1 py-3 px-4 rounded-xl text-xs font-bold transition ${imageMode === 'link' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200' : 'bg-gray-100 text-gray-500 hover:bg-gray-200'}`"
                  >
                    <i class="bi bi-link-45deg mr-2"></i> Image URLs
                  </button>
                  <button 
                    type="button" 
                    @click="imageMode = 'upload'"
                    :class="`flex-1 py-3 px-4 rounded-xl text-xs font-bold transition ${imageMode === 'upload' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200' : 'bg-gray-100 text-gray-500 hover:bg-gray-200'}`"
                  >
                    <i class="bi bi-cloud-upload mr-2"></i> Upload Files
                  </button>
                </div>
                
                <!-- URL Input Mode -->
                <div v-if="imageMode === 'link'" class="space-y-3">
                  <div v-for="(url, index) in form.image_urls" :key="`url-${index}`" class="flex items-center space-x-2">
                    <input 
                      v-model="form.image_urls[index]" 
                      type="url" 
                      placeholder="https://example.com/image.jpg" 
                      class="flex-1 px-4 py-3 bg-gray-50 border-gray-100 rounded-xl focus:ring-2 focus:ring-indigo-100 transition text-sm"
                    >
                    <button 
                      v-if="form.image_urls.length > 1"
                      @click="removeImageUrl(index)"
                      type="button"
                      class="p-3 text-red-600 hover:bg-red-50 rounded-xl transition"
                    >
                      <i class="bi bi-trash3"></i>
                    </button>
                  </div>
                  <button 
                    @click="addImageUrl"
                    type="button"
                    class="w-full py-3 border-2 border-dashed border-gray-300 rounded-xl text-gray-500 hover:border-indigo-600 hover:text-indigo-600 transition font-bold text-sm"
                  >
                    <i class="bi bi-plus-lg mr-2"></i> Add Another URL
                  </button>
                </div>
                
                <!-- File Upload Mode -->
                <div v-else>
                  <div 
                    @dragover.prevent="isDragging = true"
                    @dragleave="isDragging = false"
                    @drop.prevent="handleFileDrop"
                    :class="`border-2 border-dashed rounded-2xl py-8 px-6 text-center transition ${isDragging ? 'border-indigo-600 bg-indigo-50' : 'border-gray-300 hover:border-indigo-400'}`"
                  >
                    <i class="bi bi-cloud-arrow-up text-4xl text-gray-400 mb-4 block"></i>
                    <p class="text-sm font-bold text-gray-600 mb-2">Drag & drop images here</p>
                    <p class="text-xs text-gray-400 mb-4">or</p>
                    <label class="inline-block px-6 py-3 bg-indigo-600 text-white rounded-xl font-bold text-sm cursor-pointer hover:bg-indigo-700 transition">
                      <i class="bi bi-folder2-open mr-2"></i> Browse Files
                      <input type="file" @change="handleMultipleFileUpload" accept="image/*" multiple class="hidden">
                    </label>
                    <p class="text-xs text-gray-400 mt-4">Supports: JPG, PNG, GIF, WebP</p>
                  </div>

                  <div v-if="form.image_files && form.image_files.length > 0" class="grid grid-cols-4 gap-3 mt-4">
                    <div 
                      v-for="(file, index) in form.image_files" 
                      :key="`file-${index}`"
                      class="relative group aspect-square rounded-xl border-2 overflow-hidden"
                      :class="index === 0 ? 'border-indigo-600 ring-2 ring-indigo-200' : 'border-gray-200'"
                    >
                      <img :src="getFilePreview(file)" class="w-full h-full object-cover">
                      <div v-if="index === 0" class="absolute top-2 left-2 bg-indigo-600 text-white text-[10px] font-black px-2 py-1 rounded-lg">PRIMARY</div>
                      <button 
                        @click="removeImageFile(index)"
                        type="button"
                        class="absolute top-2 right-2 p-2 bg-red-600 text-white rounded-lg opacity-0 group-hover:opacity-100 transition text-xs"
                      >
                        <i class="bi bi-x-lg"></i>
                      </button>
                      <button 
                        v-if="index !== 0"
                        @click="setImageFilePrimary(index)"
                        type="button"
                        class="absolute bottom-2 right-2 p-2 bg-white rounded-lg text-indigo-600 opacity-0 group-hover:opacity-100 transition text-xs font-bold"
                      >
                        <i class="bi bi-star"></i>
                      </button>
                    </div>
                  </div>
                </div>
              </div>

             <div class="pt-6 flex space-x-4">
                <button 
                  type="button" 
                  @click="closeModal" 
                  class="flex-1 px-6 py-4 rounded-2xl font-bold text-gray-500 hover:bg-gray-50 transition border border-gray-200"
                >
                   Cancel
                </button>
                <button 
                   type="submit" 
                   :disabled="saving"
                   class="flex-1 px-6 py-4 rounded-2xl font-bold text-white bg-indigo-600 hover:bg-indigo-700 transition shadow-xl shadow-indigo-100 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                   <span v-if="saving">Saving...</span>
                   <span v-else>{{ editingId ? 'Update Product' : 'Create Product' }}</span>
                </button>
             </div>
          </form>
       </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import axios from 'axios';

const products = ref([]);
const categories = ref([]);
const loading = ref(true);
const saving = ref(false);
const search = ref('');
const categoryFilter = ref('');
const statusFilter = ref('');

// Modal State
const isModalOpen = ref(false);
const editingId = ref(null);
const imageMode = ref('link');
const isDragging = ref(false);
const form = ref({
   name: '',
   slug: '',
   sku: '',
   category_id: '',
   brand_id: null,
   regular_price: 0,
   sale_price: null,
   description: '',
   stock_quantity: 0,
   status: 'published',
   // Multi-image support
   existing_images: [],
   image_urls: [''],
   image_files: []
});

const fetchProducts = async () => {
    loading.value = true;
    try {
        const [pRes, cRes] = await Promise.all([
            axios.get('/api/products'),
            axios.get('/api/categories')
        ]);
        products.value = pRes.data.data;
        categories.value = cRes.data;
    } catch (err) {
        console.error(err);
    } finally {
        loading.value = false;
    }
};

const openModal = (product = null) => {
   if (product) {
      editingId.value = product.id;
      form.value = { 
         ...product,
         existing_images: product.images || [],
         image_urls: [''],
         image_files: []
      };
      imageMode.value = 'link';
   } else {
      editingId.value = null;
      form.value = {
         name: '',
         slug: '',
         category_id: categories.value[0]?.id || '',
         brand_id: null,
         regular_price: 0.00,
         sale_price: null,
         description: '',
         stock_quantity: 0,
         status: 'published',
         existing_images: [],
         image_urls: [''],
         image_files: []
      };
      imageMode.value = 'link';
   }
   isModalOpen.value = true;
};

const closeModal = () => {
   isModalOpen.value = false;
};

// Multi-Image URL Management
const addImageUrl = () => {
  form.value.image_urls.push('');
};

const removeImageUrl = (index) => {
  form.value.image_urls.splice(index, 1);
  if (form.value.image_urls.length === 0) {
    form.value.image_urls.push('');
  }
};

// Multi-File Upload Management
const handleMultipleFileUpload = (event) => {
  const files = Array.from(event.target.files);
  form.value.image_files.push(...files);
};

const handleFileDrop = (event) => {
  isDragging.value = false;
  const files = Array.from(event.dataTransfer.files);
  const imageFiles = files.filter(file => file.type.startsWith('image/'));
  form.value.image_files.push(...imageFiles);
};

const removeImageFile = (index) => {
  form.value.image_files.splice(index, 1);
};

const setImageFilePrimary = (index) => {
  const [selectedFile] = form.value.image_files.splice(index, 1);
  form.value.image_files.unshift(selectedFile);
};

const getFilePreview = (file) => {
  return URL.createObjectURL(file);
};

// Existing Images Management
const getImagePreview = (img) => {
  if (img.image_url) return img.image_url;
  if (img.image_path) {
    if (img.image_path.startsWith('http')) return img.image_path;
    return `/storage/${img.image_path}`;
  }
  return 'https://via.placeholder.com/200';
};

const setExistingImagePrimary = async (imageId) => {
  try {
    await axios.put(`/api/products/${editingId.value}/images/${imageId}/primary`);
    const response = await axios.get(`/api/products/${editingId.value}`);
    form.value.existing_images = response.data.images || [];
  } catch (error) {
    console.error('Error setting primary image:', error);
    alert('Failed to set primary image');
  }
};

const removeExistingImage = async (imageId) => {
  if (!confirm('Are you sure you want to delete this image?')) return;
  try {
    await axios.delete(`/api/products/${editingId.value}/images/${imageId}`);
    form.value.existing_images = form.value.existing_images.filter(img => img.id !== imageId);
  } catch (error) {
    console.error('Error deleting image:', error);
    alert('Failed to delete image');
  }
};

const saveProduct = async () => {
   saving.value = true;
   try {
      const formData = new FormData();
      
      // Basic fields
      formData.append('name', form.value.name);
      formData.append('slug', form.value.slug || form.value.name.toLowerCase().replace(/[^a-z0-9]+/g, '-'));
      formData.append('sku', form.value.sku || '');
      formData.append('category_id', form.value.category_id);
      if (form.value.brand_id) formData.append('brand_id', form.value.brand_id);
      formData.append('regular_price', form.value.regular_price);
      if (form.value.sale_price) formData.append('sale_price', form.value.sale_price);
      formData.append('description', form.value.description || '');
      formData.append('stock_quantity', form.value.stock_quantity);
      formData.append('status', form.value.status);

      // Handle multiple images
      if (imageMode.value === 'upload' && form.value.image_files.length > 0) {
         form.value.image_files.forEach((file) => {
            formData.append('images[]', file);
         });
      } else if (imageMode.value === 'link') {
         const validUrls = form.value.image_urls.filter(url => url.trim() !== '');
         validUrls.forEach((url) => {
            formData.append('image_urls[]', url);
         });
      }

      if (editingId.value) {
         formData.append('_method', 'PUT');
         await axios.post(`/api/products/${editingId.value}`, formData, {
            headers: { 'Content-Type': 'multipart/form-data' }
         });
      } else {
         await axios.post('/api/products', formData, {
            headers: { 'Content-Type': 'multipart/form-data' }
         });
      }

      await fetchProducts();
      closeModal();
      alert(`Product ${editingId.value ? 'updated' : 'created'} successfully!`);
   } catch (error) {
      console.error('Save error:', error);
      alert('Failed to save product. Check console for details.');
   } finally {
      saving.value = false;
   }
};

const deleteProduct = async (id) => {
   if (!confirm('Are you sure you want to delete this product?')) return;
   
   try {
      console.log('Deleting product ID:', id);
      await axios.delete(`/api/products/${id}`);
      await fetchProducts();
      alert('Product deleted successfully');
   } catch (err) {
      console.error('Delete Product Error:', err);
      alert('Error deleting product: ' + (err.response?.data?.message || err.message));
   }
};

const filteredProducts = computed(() => {
    return products.value.filter(p => {
        const matchesSearch = p.name.toLowerCase().includes(search.value.toLowerCase()) || 
                             (p.sku && p.sku.toLowerCase().includes(search.value.toLowerCase()));
        const matchesCategory = !categoryFilter.value || p.category_id == categoryFilter.value;
        const matchesStatus = !statusFilter.value || p.status === statusFilter.value;
        return matchesSearch && matchesCategory && matchesStatus;
    });
});

const statusBadge = (status) => {
    switch (status) {
        case 'published': return 'bg-green-100 text-green-700';
        case 'draft': return 'bg-gray-100 text-gray-700';
        case 'out_of_stock': return 'bg-red-100 text-red-700';
        default: return 'bg-indigo-100 text-indigo-700';
    }
};

const productImage = (product) =>{
  // Check if product has images array
  if (product.images && product.images.length > 0) {
    const img = product.images[0];
    // Prioritize external URL
    if (img.image_url) {
      return img.image_url;
    }
    // Then check for uploaded file path
    if (img.image_path) {
      return `/storage/${img.image_path}`;
    }
  }
  
  // Check if product has a direct image_url property (for single image products)
  if (product.image_url) {
    return product.image_url;
  }
  
  // Fallback to placeholder SVG
  return 'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" width="400" height="400"%3E%3Crect fill="%23f0f0f0" width="400" height="400"/%3E%3Ctext fill="%23999" font-family="sans-serif" font-size="24" dy="10.5" font-weight="bold" x="50%25" y="50%25" text-anchor="middle"%3ENo Image%3C/text%3E%3C/svg%3E';
};

onMounted(fetchProducts);
</script>
