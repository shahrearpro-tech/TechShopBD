<template>
  <div class="product-gallery">
    <!-- Main Image Display -->
    <div class="main-image-container">
      <div 
        class="main-image-wrapper"
        @mouseenter="handleMouseEnter"
        @mouseleave="handleMouseLeave"
        @mousemove="handleMouseMove"
        @click="openLightbox"
      >
        <img 
          :src="currentImage" 
          :alt="productName"
          class="main-image"
          :class="{ 'zoomed': isHovering, 'rotating': isHovering }"
          :style="imageStyle"
        >
        <div v-if="isHovering" class="zoom-hint">
          <i class="bi bi-zoom-in"></i> Click to view full screen
        </div>
      </div>
    </div>

    <!-- Thumbnail Slider -->
    <div class="thumbnails-container" v-if="displayImages.length > 1">
      <swiper
        :modules="modules"
        :slides-per-view="4"
        :space-between="12"
        :direction="swiperDirection"
        :navigation="displayImages.length > 4"
        :breakpoints="breakpoints"
        class="thumbnail-swiper"
      >
        <swiper-slide 
          v-for="(image, index) in displayImages" 
          :key="index"
          @click="setCurrentImage(index)"
        >
          <div 
            class="thumbnail"
            :class="{ 'active': currentIndex === index }"
          >
            <img 
              :src="image" 
              :alt="`${productName} thumbnail ${index + 1}`"
              class="thumbnail-image"
            >
          </div>
        </swiper-slide>
      </swiper>
    </div>

    <!-- Lightbox Modal -->
    <div v-if="showLightbox" class="lightbox-overlay" @click="closeLightbox">
      <div class="lightbox-content" @click.stop>
        <button @click="closeLightbox" class="lightbox-close">
          <i class="bi bi-x-lg"></i>
        </button>
        <img :src="currentImage" :alt="productName" class="lightbox-image">
        <div class="lightbox-controls" v-if="displayImages.length > 1">
          <button @click.stop="previousImage" class="lightbox-nav prev">
            <i class="bi bi-chevron-left"></i>
          </button>
          <button @click.stop="nextImage" class="lightbox-nav next">
            <i class="bi bi-chevron-right"></i>
          </button>
        </div>
        <div class="lightbox-counter" v-if="displayImages.length > 1">
          {{ currentIndex + 1 }} / {{ displayImages.length }}
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Swiper, SwiperSlide } from 'swiper/vue';
import { Navigation } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';

const props = defineProps({
  images: {
    type: Array,
    required: true,
    default: () => []
  },
  productName: {
    type: String,
    default: 'Product'
  }
});

const modules = [Navigation];
const currentIndex = ref(0);
const isHovering = ref(false);
const rotateX = ref(0);
const rotateY = ref(0);
const showLightbox = ref(false);

// Responsive configuration
const isMobile = ref(false);
const swiperDirection = computed(() => isMobile.value ? 'horizontal' : 'vertical');

const breakpoints = {
  0: {
    slidesPerView: 4,
    direction: 'horizontal'
  },
  768: {
    slidesPerView: 4,
    direction: 'horizontal'
  },
  1024: {
    slidesPerView: 4,
    direction: 'vertical'
  }
};

// Fallback placeholder SVG
const PLACEHOLDER = `data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='800' height='800' viewBox='0 0 800 800'%3E%3Crect fill='%23f3f4f6' width='800' height='800'/%3E%3Cpath fill='%23d1d5db' d='M340 260h120v180H340z'/%3E%3Ccircle cx='400' cy='220' r='40' fill='%23d1d5db'/%3E%3Cpath fill='%23d1d5db' d='M280 440h240l-40-80H320z'/%3E%3Ctext x='400' y='520' font-family='sans-serif' font-size='28' text-anchor='middle' fill='%239ca3af'%3ENo Image%3C/text%3E%3C/svg%3E`;

// Convert images to array of URLs
const displayImages = computed(() => {
  if (!Array.isArray(props.images) || props.images.length === 0) {
    return [PLACEHOLDER];
  }
  return props.images.map(img => {
    if (typeof img === 'string') {
      if (img.startsWith('http') || img.startsWith('data:')) return img;
      return `/storage/${img}`;
    }
    // If it's an object, check image_url first, then image_path
    if (img.image_url) {
      return img.image_url;
    }
    if (img.image_path) {
      if (img.image_path.startsWith('http') || img.image_path.startsWith('data:')) {
        return img.image_path;
      }
      return `/storage/${img.image_path}`;
    }
    return PLACEHOLDER;
  });
});

const currentImage = computed(() => {
  return displayImages.value[currentIndex.value] || PLACEHOLDER;
});

const imageStyle = computed(() => ({
  transform: `perspective(1000px) rotateX(${rotateX.value}deg) rotateY(${rotateY.value}deg) ${isHovering.value ? 'scale(1.1)' : 'scale(1)'}`,
  boxShadow: `${rotateY.value * 2}px ${rotateX.value * 2}px 40px rgba(0, 0, 0, ${isHovering.value ? 0.3 : 0.1})`
}));

const setCurrentImage = (index) => {
  currentIndex.value = index;
  resetRotation();
};

const handleMouseEnter = () => {
  isHovering.value = true;
};

const handleMouseLeave = () => {
  isHovering.value = false;
  resetRotation();
};

const handleMouseMove = (event) => {
  if (!isHovering.value) return;
  
  const rect = event.currentTarget.getBoundingClientRect();
  const x = event.clientX - rect.left;
  const y = event.clientY - rect.top;
  
  const centerX = rect.width / 2;
  const centerY = rect.height / 2;
  
  const percentX = (x - centerX) / centerX;
  const percentY = (y - centerY) / centerY;
  
  // Limit rotation to ±15 degrees for smooth effect
  rotateY.value = percentX * 15;
  rotateX.value = -percentY * 15;
};

const resetRotation = () => {
  rotateX.value = 0;
  rotateY.value = 0;
};

const openLightbox = () => {
  showLightbox.value = true;
};

const closeLightbox = () => {
  showLightbox.value = false;
};

const previousImage = () => {
  currentIndex.value = currentIndex.value > 0 ? currentIndex.value - 1 : displayImages.value.length - 1;
};

const nextImage = () => {
  currentIndex.value = currentIndex.value < displayImages.value.length - 1 ? currentIndex.value + 1 : 0;
};

const handleResize = () => {
  isMobile.value = window.innerWidth < 1024;
};

const handleEscape = (e) => {
  if (e.key === 'Escape' && showLightbox.value) {
    closeLightbox();
  }
};

onMounted(() => {
  handleResize();
  window.addEventListener('resize', handleResize);
  window.addEventListener('keydown', handleEscape);
});

onUnmounted(() => {
  window.removeEventListener('resize', handleResize);
  window.removeEventListener('keydown', handleEscape);
});
</script>

<style scoped>
.product-gallery {
  display: grid;
  gap: 1.5rem;
}

/* Desktop: Thumbnails on left, main image on right */
@media (min-width: 1024px) {
  .product-gallery {
    grid-template-columns: 100px 1fr;
  }
  
  .thumbnails-container {
    order: -1;
  }
}

/* Mobile: Main image on top, thumbnails below */
@media (max-width: 1023px) {
  .product-gallery {
    grid-template-columns: 1fr;
  }
}

.main-image-container {
  position: relative;
  width: 100%;
}

.main-image-wrapper {
  position: relative;
  background: white;
  border-radius: 1.5rem;
  overflow: hidden;
  aspect-ratio: 1 / 1;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 1px solid #e5e7eb;
  box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
  cursor: zoom-in;
}

.main-image {
  width: 100%;
  height: 100%;
  object-fit: contain;
  padding: 2rem;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.main-image.rotating {
  transition: transform 0.1s ease-out, box-shadow 0.1s ease-out;
}

.zoom-hint {
  position: absolute;
  bottom: 1rem;
  left: 50%;
  transform: translateX(-50%);
  background: rgba(0, 0, 0, 0.7);
  backdrop-filter: blur(8px);
  color: white;
  padding: 0.5rem 1rem;
  border-radius: 0.5rem;
  font-size: 0.875rem;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  animation: fadeIn 0.3s ease-in-out;
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateX(-50%) translateY(10px);
  }
  to {
    opacity: 1;
    transform: translateX(-50%) translateY(0);
  }
}

.thumbnails-container {
  width: 100%;
  height: 100%;
}

.thumbnail-swiper {
  height: 100%;
}

@media (min-width: 1024px) {
  .thumbnail-swiper {
    height: 500px;
  }
}

@media (max-width: 1023px) {
  .thumbnail-swiper {
    height: auto;
  }
}

.thumbnail {
  aspect-ratio: 1 / 1;
  border-radius: 0.75rem;
  overflow: hidden;
  border: 2px solid #e5e7eb;
  cursor: pointer;
  transition: all 0.2s ease;
  background: white;
}

.thumbnail:hover {
  border-color: #6366f1;
  transform: scale(1.05);
}

.thumbnail.active {
  border-color: #6366f1;
  box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.2);
}

.thumbnail-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

/* Lightbox Styles */
.lightbox-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.95);
  backdrop-filter: blur(10px);
  z-index: 9999;
  display: flex;
  align-items: center;
  justify-content: center;
  animation: fadeInOverlay 0.3s ease;
  padding: 2rem;
}

@keyframes fadeInOverlay {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

.lightbox-content {
  position: relative;
  max-width: 90vw;
  max-height: 90vh;
  animation: scaleIn 0.3s ease;
}

@keyframes scaleIn {
  from {
    opacity: 0;
    transform: scale(0.9);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}

.lightbox-image {
  max-width: 100%;
  max-height: 90vh;
  object-fit: contain;
  border-radius: 1rem;
}

.lightbox-close {
  position: absolute;
  top: -3rem;
  right: 0;
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(8px);
  border: none;
  color: white;
  width: 3rem;
  height: 3rem;
  border-radius: 50%;
  cursor: pointer;
  font-size: 1.5rem;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
}

.lightbox-close:hover {
  background: rgba(255, 255, 255, 0.2);
  transform: rotate(90deg);
}

.lightbox-controls {
  position: absolute;
  top: 50%;
  left: 0;
  right: 0;
  transform: translateY(-50%);
  display: flex;
  justify-content: space-between;
  pointer-events: none;
  padding: 0 1rem;
}

.lightbox-nav {
  pointer-events: all;
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(8px);
  border: none;
  color: white;
  width: 3rem;
  height: 3rem;
  border-radius: 50%;
  cursor: pointer;
  font-size: 1.5rem;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
}

.lightbox-nav:hover {
  background: rgba(255, 255, 255, 0.2);
  transform: scale(1.1);
}

.lightbox-counter {
  position: absolute;
  bottom: -3rem;
  left: 50%;
  transform: translateX(-50%);
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(8px);
  color: white;
  padding: 0.5rem 1rem;
  border-radius: 0.5rem;
  font-weight: 600;
}

/* Swiper Navigation Buttons */
:deep(.swiper-button-next),
:deep(.swiper-button-prev) {
  color: #6366f1;
  background: white;
  width: 2rem;
  height: 2rem;
  border-radius: 50%;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

:deep(.swiper-button-next):after,
:deep(.swiper-button-prev):after {
  font-size: 0.75rem;
  font-weight: bold;
}

@media (min-width: 1024px) {
  :deep(.swiper-button-next) {
    bottom: 0;
    top: auto;
  }
  
  :deep(.swiper-button-prev) {
    top: 0;
    bottom: auto;
  }
}
</style>
