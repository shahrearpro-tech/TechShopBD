<template>
  <div v-if="isOpen" class="quick-view-modal" @click="closeModal">
    <div class="modal-content" @click.stop>
      <button @click="closeModal" class="close-button">
        <i class="bi bi-x-lg"></i>
      </button>

      <div class="modal-body">
        <!-- Left: Product Gallery -->
        <div class="gallery-section">
          <ProductGallery 
            :images="product.images || []" 
            :product-name="product.name"
          />
        </div>

        <!-- Right: Product Info -->
        <div class="info-section">
          <!-- Category & Brand -->
          <div class="meta-tags">
            <span v-if="product.category" class="tag category">
              {{ product.category.name }}
            </span>
            <span v-if="product.brand" class="tag brand">
              {{ product.brand.name }}
            </span>
          </div>

          <!-- Product Name -->
          <h2 class="product-name">{{ product.name }}</h2>

          <!-- Rating -->
          <div class="rating">
            <span class="stars">★★★★☆</span>
            <span class="reviews">(4.5 - 24 reviews)</span>
          </div>

          <!-- Price -->
          <div class="price-container">
            <span class="price">${{ parseFloat(product.regular_price).toFixed(2) }}</span>
            <span v-if="product.sale_price" class="sale-price">
              ${{ parseFloat(product.sale_price).toFixed(2) }}
            </span>
          </div>

          <!-- Short Description -->
          <p class="description">
            {{ product.short_description || 'No description available.' }}
          </p>

          <!-- Quantity Selector -->
          <div class="quantity-selector">
            <label>Quantity:</label>
            <div class="quantity-controls">
              <button @click="decrementQuantity" class="qty-btn">-</button>
              <input type="number" v-model.number="quantity" min="1" class="qty-input">
              <button @click="incrementQuantity" class="qty-btn">+</button>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="action-buttons">
            <button @click="addToCart" :disabled="adding" class="btn-add-cart">
              <i class="bi bi-cart-plus"></i>
              {{ adding ? 'Adding...' : 'Add to Cart' }}
            </button>
            <router-link :to="`/products/${product.id}`" class="btn-view-details">
              View Full Details
            </router-link>
          </div>

          <!-- Features -->
          <div class="features">
            <div class="feature">
              <i class="bi bi-shield-check"></i>
              <span>Warranty</span>
            </div>
            <div class="feature">
              <i class="bi bi-truck"></i>
              <span>Fast Shipping</span>
            </div>
            <div class="feature">
              <i class="bi bi-credit-card"></i>
              <span>Secure Payment</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue';
import ProductGallery from './ProductGallery.vue';
import { useCartStore } from '../stores/cart';

const props = defineProps({
  isOpen: {
    type: Boolean,
    default: false
  },
  product: {
    type: Object,
    required: true
  }
});

const emit = defineEmits(['close']);

const cartStore = useCartStore();
const quantity = ref(1);
const adding = ref(false);

const closeModal = () => {
  emit('close');
  quantity.value = 1; // Reset quantity on close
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
    await cartStore.addItem(props.product.id, quantity.value);
    alert('Product added to cart!');
    closeModal();
  } catch (error) {
    console.error('Add to cart error:', error);
    alert('Failed to add to cart. Please try again.');
  } finally {
    adding.value = false;
  }
};

// Close on Escape key
const handleEscape = (e) => {
  if (e.key === 'Escape' && props.isOpen) {
    closeModal();
  }
};

// Lock body scroll when modal is open
watch(() => props.isOpen, (newVal) => {
  if (newVal) {
    document.body.style.overflow = 'hidden';
    window.addEventListener('keydown', handleEscape);
  } else {
    document.body.style.overflow = '';
    window.removeEventListener('keydown', handleEscape);
  }
});
</script>

<style scoped>
.quick-view-modal {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.8);
  backdrop-filter: blur(8px);
  z-index: 9998;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 2rem;
  animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

.modal-content {
  position: relative;
  background: white;
  border-radius: 2rem;
  max-width: 1200px;
  width: 100%;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
  animation: slideUp 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

@keyframes slideUp {
  from {
    opacity: 0;
    transform: translateY(2rem) scale(0.95);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

.close-button {
  position: absolute;
  top: 1.5rem;
  right: 1.5rem;
  background: rgba(0, 0, 0, 0.1);
  backdrop-filter: blur(8px);
  border: none;
  width: 3rem;
  height: 3rem;
  border-radius: 50%;
  cursor: pointer;
  font-size: 1.25rem;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
  z-index: 10;
}

.close-button:hover {
  background: rgba(0, 0, 0, 0.2);
  transform: rotate(90deg);
}

.modal-body {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 3rem;
  padding: 3rem;
}

@media (max-width: 768px) {
  .modal-body {
    grid-template-columns: 1fr;
    padding: 2rem;
    gap: 2rem;
  }
}

.gallery-section {
  position: relative;
}

.info-section {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

.meta-tags {
  display: flex;
  gap: 0.75rem;
  flex-wrap: wrap;
}

.tag {
  padding: 0.5rem 1rem;
  border-radius: 9999px;
  font-size: 0.875rem;
  font-weight: 700;
}

.tag.category {
  background: #eef2ff;
  color: #4f46e5;
}

.tag.brand {
  background: #f3f4f6;
  color: #374151;
}

.product-name {
  font-size: 2rem;
  font-weight: 900;
  color: #111827;
  line-height: 1.2;
}

.rating {
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

.stars {
  color: #fbbf24;
  font-size: 1.5rem;
}

.reviews {
  color: #6b7280;
  font-weight: 600;
}

.price-container {
  background: linear-gradient(135deg, #eef2ff 0%, #faf5ff 100%);
  padding: 1.5rem;
  border-radius: 1rem;
  display: flex;
  align-items: baseline;
  gap: 1rem;
  border: 1px solid #e0e7ff;
}

.price {
  font-size: 2.5rem;
  font-weight: 900;
  background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.sale-price {
  font-size: 1.5rem;
  color: #9ca3af;
  text-decoration: line-through;
}

.description {
  color: #4b5563;
  line-height: 1.7;
  font-size: 1rem;
}

.quantity-selector {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.quantity-selector label {
  font-weight: 700;
  color: #374151;
}

.quantity-controls {
  display: flex;
  align-items: center;
  border: 2px solid #d1d5db;
  border-radius: 0.5rem;
  overflow: hidden;
}

.qty-btn {
  padding: 0.75rem 1.25rem;
  background: #f3f4f6;
  border: none;
  cursor: pointer;
  font-weight: 700;
  font-size: 1.125rem;
  transition: background 0.2s ease;
}

.qty-btn:hover {
  background: #e5e7eb;
}

.qty-input {
  width: 4rem;
  text-align: center;
  border: none;
  border-left: 2px solid #d1d5db;
  border-right: 2px solid #d1d5db;
  padding: 0.75rem;
  font-weight: 700;
  font-size: 1.125rem;
}

.qty-input:focus {
  outline: none;
}

.action-buttons {
  display: flex;
  gap: 1rem;
}

.btn-add-cart,
.btn-view-details {
  flex: 1;
  padding: 1rem;
  border-radius: 0.75rem;
  font-weight: 700;
  font-size: 1rem;
  cursor: pointer;
  transition: all 0.2s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  border: none;
  text-decoration: none;
}

.btn-add-cart {
  background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
  color: white;
  box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
}

.btn-add-cart:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(99, 102, 241, 0.5);
}

.btn-add-cart:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.btn-view-details {
  background: white;
  color: #374151;
  border: 2px solid #e5e7eb;
}

.btn-view-details:hover {
  background: #f9fafb;
  border-color: #6366f1;
  color: #6366f1;
}

.features {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 1rem;
  margin-top: 1rem;
}

.feature {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0.5rem;
  padding: 1rem;
  background: #f9fafb;
  border-radius: 0.75rem;
  text-align: center;
}

.feature i {
  font-size: 1.5rem;
  color: #6366f1;
}

.feature span {
  font-size: 0.75rem;
  font-weight: 700;
  color: #374151;
}

@media (max-width: 640px) {
  .action-buttons {
    flex-direction: column;
  }
  
  .features {
    grid-template-columns: 1fr;
  }
}
</style>
