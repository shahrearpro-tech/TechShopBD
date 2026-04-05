<!-- Product Images Gallery Section for Admin Products.vue -->
<!-- Replace lines 146-183 with this code -->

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
        <img 
          :src="getImagePreview(img)" 
          class="w-full h-full object-cover"
        >
        <!-- Primary Badge -->
        <div v-if="img.is_primary" class="absolute top-2 left-2 bg-indigo-600 text-white text-[10px] font-black px-2 py-1 rounded-lg">
          PRIMARY
        </div>
        <!-- Overlay Actions -->
        <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
          <button 
            v-if="!img.is_primary"
            @click="setExistingImagePrimary(img.id)"
            type="button"
            class="p-2 bg-white rounded-lg text-indigo-600 hover:bg-indigo-50 transition text-xs font-bold"
            title="Set as primary"
          >
            <i class="bi bi-star-fill"></i>
          </button>
          <button 
            @click="removeExistingImage(img.id)"
            type="button"
            class="p-2 bg-white rounded-lg text-red-600 hover:bg-red-50 transition text-xs font-bold"
            title="Delete"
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
      <i class="bi bi-link-45deg mr-2"></i>
      Image URLs
    </button>
    <button 
      type="button" 
      @click="imageMode = 'upload'"
      :class="`flex-1 py-3 px-4 rounded-xl text-xs font-bold transition ${imageMode === 'upload' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200' : 'bg-gray-100 text-gray-500 hover:bg-gray-200'}`"
    >
      <i class="bi bi-cloud-upload mr-2"></i>
      Upload Files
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
      <i class="bi bi-plus-lg mr-2"></i>
      Add Another URL
    </button>
  </div>
  
  <!-- File Upload Mode -->
  <div v-else>
    <!-- Drag and Drop Zone -->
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
        <i class="bi bi-folder2-open mr-2"></i>
        Browse Files
        <input 
          type="file" 
          @change="handleMultipleFileUpload"
          accept="image/*"
          multiple
          class="hidden"
        >
      </label>
      <p class="text-xs text-gray-400 mt-4">Supports: JPG, PNG, GIF, WebP</p>
    </div>

    <!-- Image Previews -->
    <div v-if="form.image_files && form.image_files.length > 0" class="grid grid-cols-4 gap-3 mt-4">
      <div 
        v-for="(file, index) in form.image_files" 
        :key="`file-${index}`"
        class="relative group aspect-square rounded-xl border-2 overflow-hidden"
        :class="index === 0 ? 'border-indigo-600 ring-2 ring-indigo-200' : 'border-gray-200'"
      >
        <img 
          :src="getFilePreview(file)" 
          class="w-full h-full object-cover"
        >
        <!-- Primary Badge for first image -->
        <div v-if="index === 0" class="absolute top-2 left-2 bg-indigo-600 text-white text-[10px] font-black px-2 py-1 rounded-lg">
          PRIMARY
        </div>
        <!-- Remove Button -->
        <button 
          @click="removeImageFile(index)"
          type="button"
          class="absolute top-2 right-2 p-2 bg-red-600 text-white rounded-lg opacity-0 group-hover:opacity-100 transition text-xs"
        >
          <i class="bi bi-x-lg"></i>
        </button>
        <!-- Set as Primary -->
        <button 
          v-if="index !== 0"
          @click="setImageFilePrimary(index)"
          type="button"
          class="absolute bottom-2 right-2 p-2 bg-white rounded-lg text-indigo-600 opacity-0 group-hover:opacity-100 transition text-xs font-bold"
          title="Set as primary"
        >
          <i class="bi bi-star"></i>
        </button>
      </div>
    </div>
  </div>
</div>
