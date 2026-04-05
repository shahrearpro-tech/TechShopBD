# Admin Products.vue - Multi-Image Upload Integration Guide

## Step 1: Update Form Ref (Replace line 224-237)

```javascript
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
   existing_images: [],  // For edit mode
   image_urls: [''],     // Array of URL inputs
   image_files: [],      // Array of File objects
});
```

## Step 2: Update openModal Function (Replace lines 255-283)

```javascript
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
```

## Step 3: Add Multi-Image Upload Methods (Add after fetchProducts function)

```javascript
// Image URL Management
const addImageUrl = () => {
  form.value.image_urls.push('');
};

const removeImageUrl = (index) => {
  form.value.image_urls.splice(index, 1);
  if (form.value.image_urls.length === 0) {
    form.value.image_urls.push('');
  }
};

// File Upload Management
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
  // Move selected image to first position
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
    // Refresh existing images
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
    // Remove from local array
    form.value.existing_images = form.value.existing_images.filter(img => img.id !== imageId);
  } catch (error) {
    console.error('Error deleting image:', error);
    alert('Failed to delete image');
  }
};
```

## Step 4: Update saveProduct Function

Find the `saveProduct` function and replace it with:

```javascript
const saveProduct = async () => {
   saving.value = true;
   try {
      const formData = new FormData();
      
      // Basic fields
      formData.append('name', form.value.name);
      formData.append('slug', form.value.slug || generateSlug(form.value.name));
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
   } catch (error) {
      console.error('Save error:', error);
      alert('Failed to save product. Check console for details.');
   } finally {
      saving.value = false;
   }
};

const generateSlug = (name) => {
  return name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
};
```

## Step 5: Update productImage Function

Find the `productImage` function (usually near the bottom) and update it:

```javascript
const productImage = (product) => {
  if (product.images && product.images.length > 0) {
    const primaryImage = product.images.find(img => img.is_primary) || product.images[0];
    if (primaryImage.image_url) return primaryImage.image_url;
    if (primaryImage.image_path) {
      if (primaryImage.image_path.startsWith('http')) {
        return primaryImage.image_path;
      }
      return `/storage/${primaryImage.image_path}`;
    }
  }
  return 'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" width="400" height="400"%3E%3Crect fill="%23f0f0f0" width="400" height="400"/%3E%3Ctext fill="%23999" font-family="sans-serif" font-size="24" dy="10.5" font-weight="bold" x="50%25" y="50%25" text-anchor="middle"%3ENo Image%3C/text%3E%3C/svg%3E';
};
```

## Step 6: Copy the HTML Template

Replace the Product Image section (lines 146-183) in the template with the content from:
`MultiImageUpload.vue` file that was created

That's it! The admin panel will now support:
- ✅ Multiple image uploads (files or URLs)
- ✅ Drag and drop file upload
- ✅ Image preview with thumbnails
- ✅ Set primary image
- ✅ Delete individual images
- ✅ Manage existing images when editing
