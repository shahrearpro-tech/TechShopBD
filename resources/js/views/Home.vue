<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-indigo-50/30">
  <!-- Hero Slider Section -->
  <section class="relative group min-h-[400px] md:min-h-[600px] lg:min-h-[700px] bg-gray-100/50">
    <!-- Loading State -->
    <div v-if="loading" class="absolute inset-0 flex items-center justify-center">
      <div class="flex flex-col items-center space-y-4">
        <div class="w-12 h-12 border-4 border-indigo-600 border-t-transparent rounded-full animate-spin"></div>
        <p class="text-xs font-black text-indigo-600 uppercase tracking-widest animate-pulse">Loading Premium Experience...</p>
      </div>
    </div>

    <!-- Slider (when sliders exist) -->
    <div v-else-if="sliders.length > 0">
      <swiper
        :modules="[SwiperAutoplay, SwiperNavigation, SwiperPagination, SwiperEffectFade]"
        :slides-per-view="1"
        :loop="true"
        :effect="sliderSettings.effect || 'fade'"
        :autoplay="{ delay: sliderSettings.autoplay_speed || 5000, disableOnInteraction: false }"
        :pagination="sliderSettings.show_pagination ? { clickable: true } : false"
        :navigation="{
          nextEl: '.swiper-button-next-custom',
          prevEl: '.swiper-button-prev-custom',
        }"
        class="hero-swiper h-[400px] md:h-[600px] lg:h-[700px]"
      >
        <swiper-slide v-for="slider in sliders" :key="slider.id">
          <div class="relative w-full h-full overflow-hidden">
            <img :src="getSliderImage(slider)" :alt="slider.title || 'Hero'" class="absolute inset-0 w-full h-full object-cover" @error="onSliderImgError">
            <div class="absolute inset-0 bg-gradient-to-r from-black/60 via-black/20 to-transparent"></div>
            
            <div class="relative container mx-auto px-4 max-w-screen-2xl h-full flex items-center">
              <div class="max-w-2xl text-white">
                <h1 v-if="slider.title" class="text-4xl md:text-6xl lg:text-7xl font-black mb-4 leading-tight animate-fade-up">
                  {{ slider.title }}
                </h1>
                <p v-if="slider.subtitle" class="text-lg md:text-xl text-gray-200 mb-8 font-medium animate-fade-up animation-delay-200">
                  {{ slider.subtitle }}
                </p>
                <router-link 
                  v-if="slider.link" 
                  :to="slider.link" 
                  class="inline-flex items-center space-x-3 px-8 py-4 bg-indigo-600 text-white rounded-2xl font-black hover:bg-white hover:text-indigo-600 transition-all duration-300 animate-fade-up animation-delay-400 group"
                >
                  <span>Shop Now</span>
                  <i class="bi bi-arrow-right transition group-hover:translate-x-1"></i>
                </router-link>
              </div>
            </div>
          </div>
        </swiper-slide>
      </swiper>

      <!-- Custom Navigation Arrows -->
      <template v-if="sliderSettings.show_navigation">
        <button class="swiper-button-prev-custom absolute left-6 top-1/2 -translate-y-1/2 z-20 w-14 h-14 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 text-white flex items-center justify-center transition-all duration-500 hover:bg-indigo-600 hover:scale-110 hover:shadow-2xl hover:shadow-indigo-500/50 group">
          <i class="bi bi-chevron-left text-2xl transition-transform group-hover:-translate-x-1"></i>
        </button>
        <button class="swiper-button-next-custom absolute right-6 top-1/2 -translate-y-1/2 z-20 w-14 h-14 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 text-white flex items-center justify-center transition-all duration-500 hover:bg-indigo-600 hover:scale-110 hover:shadow-2xl hover:shadow-indigo-500/50 group">
          <i class="bi bi-chevron-right text-2xl transition-transform group-hover:translate-x-1"></i>
        </button>
      </template>
    </div>

    <!-- Static Fallback Hero (when no sliders in DB) -->
    <div v-else class="relative w-full h-[400px] md:h-[600px] lg:h-[700px] overflow-hidden bg-gradient-to-br from-gray-900 via-indigo-950 to-purple-950">
      <!-- Animated Background Blobs -->
      <div class="absolute top-0 -left-4 w-96 h-96 bg-purple-600/30 rounded-full mix-blend-screen filter blur-3xl animate-blob"></div>
      <div class="absolute top-0 -right-4 w-96 h-96 bg-indigo-600/30 rounded-full mix-blend-screen filter blur-3xl animate-blob animation-delay-2000"></div>
      <div class="absolute -bottom-8 left-20 w-96 h-96 bg-blue-600/20 rounded-full mix-blend-screen filter blur-3xl animate-blob animation-delay-4000"></div>

      <!-- Grid Pattern -->
      <div class="absolute inset-0 opacity-10" style="background-image: linear-gradient(rgba(255,255,255,0.1) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.1) 1px, transparent 1px); background-size: 60px 60px;"></div>

      <div class="relative container mx-auto px-4 max-w-screen-2xl h-full flex items-center">
        <div class="max-w-3xl text-white">
          <div class="inline-flex items-center space-x-2 px-4 py-2 bg-white/10 backdrop-blur-md rounded-full border border-white/20 mb-6">
            <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
            <span class="text-xs font-black text-white/80 uppercase tracking-widest">Bangladesh's #1 PC Parts Store</span>
          </div>
          <h1 class="text-5xl md:text-7xl font-black mb-6 leading-tight animate-fade-up">
            Build Your<br>
            <span class="bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400 bg-clip-text text-transparent">Dream PC</span>
          </h1>
          <p class="text-xl text-gray-300 mb-10 font-medium animate-fade-up animation-delay-200 max-w-xl">
            Premium components. AI-powered builds. Fast delivery across Bangladesh.
          </p>
          <div class="flex flex-wrap items-center gap-4 animate-fade-up animation-delay-400">
            <router-link to="/products" class="inline-flex items-center space-x-3 px-8 py-4 bg-indigo-600 text-white rounded-2xl font-black hover:bg-indigo-500 transition-all duration-300 shadow-2xl shadow-indigo-500/30 hover:scale-105 group">
              <span>Explore Products</span>
              <i class="bi bi-arrow-right transition-transform group-hover:translate-x-1"></i>
            </router-link>
            <router-link to="/pc-builder" class="inline-flex items-center space-x-3 px-8 py-4 bg-white/10 backdrop-blur-md border border-white/20 text-white rounded-2xl font-black hover:bg-white/20 transition-all duration-300 group">
              <i class="bi bi-cpu"></i>
              <span>PC Builder</span>
            </router-link>
          </div>
          <!-- Stats Row -->
          <div class="flex flex-wrap items-center gap-8 mt-12 animate-fade-up animation-delay-400">
            <div class="flex flex-col">
              <span class="text-3xl font-black text-white">500+</span>
              <span class="text-xs text-gray-400 font-bold uppercase tracking-widest">Products</span>
            </div>
            <div class="w-px h-10 bg-white/20"></div>
            <div class="flex flex-col">
              <span class="text-3xl font-black text-white">5K+</span>
              <span class="text-xs text-gray-400 font-bold uppercase tracking-widest">Happy Customers</span>
            </div>
            <div class="w-px h-10 bg-white/20"></div>
            <div class="flex flex-col">
              <span class="text-3xl font-black text-white">24/7</span>
              <span class="text-xs text-gray-400 font-bold uppercase tracking-widest">Support</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


    <!-- Featured Products Section -->
    <section class="relative py-20 bg-white">
      <div class="container mx-auto px-4 max-w-screen-2xl">
        <!-- Section Header -->
        <div class="flex items-center justify-between mb-12">
          <div>
            <h2 class="text-4xl font-black text-gray-900 mb-2">Featured Products</h2>
            <p class="text-gray-600 font-medium">Hand-picked high-performance components</p>
          </div>
          <router-link to="/products" class="hidden md:flex items-center space-x-2 text-indigo-600 font-bold hover:text-indigo-700 group">
            <span>View All</span>
            <svg class="w-5 h-5 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
            </svg>
          </router-link>
        </div>

        <!-- Products Grid -->
        <div v-if="loading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
          <div v-for="n in 4" :key="n" class="bg-gray-100 rounded-2xl h-96 animate-pulse"></div>
        </div>
        <div v-else class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-8">
          <ProductCard 
            v-for="product in products" 
            :key="product.id" 
            :product="product"
            @quick-view="openQuickView"
          />
        </div>
      </div>
    </section>

    <!-- Categories Section -->
    <section class="py-20 bg-gray-50">
      <div class="container mx-auto px-4 max-w-screen-2xl">
        <div class="max-w-3xl mx-auto text-center mb-16">
          <h2 class="text-4xl font-black text-gray-900 mb-4">Browse by Category</h2>
          <p class="text-xl text-gray-600">Find the perfect components for your build</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
          <router-link 
            v-for="category in categories" 
            :key="category.name"
            :to="`/category/${category.slug}`"
            class="group"
          >
            <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border border-gray-100 text-center cursor-pointer">
              <div :class="['w-16 h-16 mx-auto mb-4 rounded-xl flex items-center justify-center text-white text-2xl group-hover:scale-110 transition shadow-lg', category.color]">
                <i :class="['bi', category.icon]"></i>
              </div>
              <h3 class="font-bold text-gray-900 group-hover:text-indigo-600 transition">{{ category.name }}</h3>
              <p class="text-[10px] text-gray-400 font-bold uppercase mt-1 tracking-widest">Explore All</p>
            </div>
          </router-link>
        </div>
      </div>
    </section>

    <!-- Brands Section -->
    <section class="py-16 bg-white border-y border-gray-100">
      <div class="container mx-auto px-4 max-w-screen-2xl text-center">
        <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-10">Trusted Component Partners</h3>
        <div class="flex flex-wrap justify-center items-center gap-12 grayscale opacity-40 hover:grayscale-0 transition-all duration-500">
          <img v-for="brand in brands" :key="brand.name" :src="brand.logo" :alt="brand.name" class="h-8 md:h-12 w-auto object-contain hover:opacity-100 hover:scale-110 transition cursor-pointer">
        </div>
      </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-20 bg-white">
      <div class="container mx-auto px-4 max-w-screen-2xl">
        <div class="max-w-3xl mx-auto text-center mb-16">
          <h2 class="text-4xl font-black text-gray-900 mb-4">What Our Customers Say</h2>
          <p class="text-xl text-gray-600">Trusted by PC enthusiasts across Bangladesh</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
          <div class="bg-gray-50 rounded-2xl p-8 border border-gray-200 hover:shadow-xl transition">
            <div class="flex items-center mb-4">
              <div class="flex text-yellow-400">
                <svg v-for="i in 5" :key="i" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
              </div>
            </div>
            <p class="text-gray-700 mb-6 leading-relaxed">"Perfect service! The PC Builder helped me create my dream gaming setup within my budget. Highly recommended!"</p>
            <div class="flex items-center">
              <div class="w-12 h-12 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full flex items-center justify-center text-white font-bold text-lg">
                AH
              </div>
              <div class="ml-4">
                <p class="font-bold text-gray-900">Ahmed Hassan</p>
                <p class="text-sm text-gray-600">Dhaka, Bangladesh</p>
              </div>
            </div>
          </div>

          <div class="bg-gray-50 rounded-2xl p-8 border border-gray-200 hover:shadow-xl transition">
            <div class="flex items-center mb-4">
              <div class="flex text-yellow-400">
                <svg v-for="i in 5" :key="i" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
              </div>
            </div>
            <p class="text-gray-700 mb-6 leading-relaxed">"Fast delivery and genuine products. The AI recommendations feature is amazing and saved me hours of research!"</p>
            <div class="flex items-center">
              <div class="w-12 h-12 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full flex items-center justify-center text-white font-bold text-lg">
                SR
              </div>
              <div class="ml-4">
                <p class="font-bold text-gray-900">Sadia Rahman</p>
                <p class="text-sm text-gray-600">Chittagong, Bangladesh</p>
              </div>
            </div>
          </div>

          <div class="bg-gray-50 rounded-2xl p-8 border border-gray-200 hover:shadow-xl transition">
            <div class="flex items-center mb-4">
              <div class="flex text-yellow-400">
                <svg v-for="i in 5" :key="i" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
              </div>
            </div>
            <p class="text-gray-700 mb-6 leading-relaxed">"Best tech shop in Bangladesh! Great customer service and the compatibility checker ensured everything worked perfectly."</p>
            <div class="flex items-center">
              <div class="w-12 h-12 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full flex items-center justify-center text-white font-bold text-lg">
                RK
              </div>
              <div class="ml-4">
                <p class="font-bold text-gray-900">Rafiq Khan</p>
                <p class="text-sm text-gray-600">Sylhet, Bangladesh</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 bg-gradient-to-br from-indigo-50 to-purple-50">
      <div class="container mx-auto px-4 max-w-screen-2xl">
        <div class="max-w-3xl mx-auto text-center mb-16">
          <h2 class="text-4xl font-black text-gray-900 mb-4">Why Choose TechShop BD?</h2>
          <p class="text-xl text-gray-600">Built for enthusiasts, powered by innovation</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
          <!-- Feature 1 -->
          <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 group border border-gray-100">
            <div class="w-14 h-14 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition">
              <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
              </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-3">AI Recommendations</h3>
            <p class="text-gray-600 leading-relaxed">Get personalized build suggestions based on your budget and use case, powered by Google Gemini AI.</p>
          </div>

          <!-- Feature 2 -->
          <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 group border border-gray-100">
            <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-emerald-500 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition">
              <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-3">Compatibility Check</h3>
            <p class="text-gray-600 leading-relaxed">Automatic compatibility validation ensures all your components work together perfectly.</p>
          </div>

          <!-- Feature 3 -->
          <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 group border border-gray-100">
            <div class="w-14 h-14 bg-gradient-to-br from-orange-500 to-red-500 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition">
              <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
              </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-3">Fast Delivery</h3>
            <p class="text-gray-600 leading-relaxed">Quick and secure delivery across Bangladesh with real-time order tracking.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Newsletter Section -->
    <section class="py-24 bg-gray-900 relative overflow-hidden">
      <div class="absolute top-0 right-0 w-96 h-96 bg-indigo-600/20 rounded-full blur-[100px] -mr-20 -mt-20"></div>
      <div class="absolute bottom-0 left-0 w-96 h-96 bg-purple-600/20 rounded-full blur-[100px] -ml-20 -mb-20"></div>
      
      <div class="container mx-auto px-4 max-w-screen-2xl relative z-10">
        <div class="max-w-4xl mx-auto bg-white/5 backdrop-blur-2xl border border-white/10 rounded-[40px] p-8 md:p-16 text-center">
          <h2 class="text-3xl md:text-5xl font-black text-white mb-6">Stay Ahead of the Curve</h2>
          <p class="text-gray-400 text-lg mb-10 max-w-2xl mx-auto font-medium">Subscribe to our newsletter and be the first to know about new arrivals, price drops, and exclusive tech deals.</p>
          
          <form class="flex flex-col sm:flex-row gap-4 max-w-lg mx-auto" @submit.prevent>
            <input type="email" placeholder="Enter your email address" class="flex-1 px-8 py-4 bg-white/10 border border-white/20 rounded-2xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all font-medium">
            <button class="px-10 py-4 bg-indigo-600 text-white rounded-2xl font-black hover:bg-indigo-700 hover:shadow-2xl hover:shadow-indigo-500/40 transition-all duration-300">
              Join Now
            </button>
          </form>
          <p class="mt-6 text-xs text-gray-500 font-medium">Join 5,000+ tech enthusiasts. No spam, just pure tech.</p>
        </div>
      </div>
    </section>

    <!-- Quick View Modal -->
    <QuickView 
      :is-open="quickViewOpen" 
      :product-id="selectedProductId"
      @close="closeQuickView"
    />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import ProductCard from '../components/ProductCard.vue';
import QuickView from '../components/QuickView.vue';
import { Swiper, SwiperSlide } from 'swiper/vue';
import { Autoplay, Navigation, Pagination, EffectFade } from 'swiper/modules';

// Import Swiper styles
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import 'swiper/css/effect-fade';

const SwiperAutoplay = Autoplay;
const SwiperNavigation = Navigation;
const SwiperPagination = Pagination;
const SwiperEffectFade = EffectFade;

const products = ref([]);
const sliders = ref([]);
const sliderSettings = ref({
  autoplay_speed: 5000,
  effect: 'fade',
  show_navigation: true,
  show_pagination: true
});
const loading = ref(true);
const quickViewOpen = ref(false);
const selectedProductId = ref(null);

const categories = ref([
  { name: 'Processors', icon: 'bi-cpu', slug: 'processors', color: 'bg-blue-500' },
  { name: 'Graphics Cards', icon: 'bi-gpu-card', slug: 'graphics-cards', color: 'bg-purple-500' },
  { name: 'Motherboards', icon: 'bi-motherboard', slug: 'motherboards', color: 'bg-green-500' },
  { name: 'RAM', icon: 'bi-memory', slug: 'ram', color: 'bg-yellow-500' },
  { name: 'Storage', icon: 'bi-hdd-network', slug: 'storage', color: 'bg-pink-500' },
  { name: 'Monitors', icon: 'bi-display', slug: 'monitors', color: 'bg-orange-500' }
]);

const brands = ref([
  { name: 'Intel', logo: 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/c9/Intel-logo.svg/200px-Intel-logo.svg.png' },
  { name: 'AMD', logo: 'https://upload.wikimedia.org/wikipedia/commons/thumb/7/7c/AMD_Logo.svg/1000px-AMD_Logo.svg.png' },
  { name: 'NVIDIA', logo: 'https://upload.wikimedia.org/wikipedia/commons/thumb/2/21/Nvidia_logo.svg/1280px-Nvidia_logo.svg.png' },
  { name: 'ASUS', logo: 'https://upload.wikimedia.org/wikipedia/commons/thumb/2/2e/ASUS_Logo.svg/1280px-ASUS_Logo.svg.png' },
  { name: 'MSI', logo: 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/a6/MSI_Logo.svg/1280px-MSI_Logo.svg.png' },
  { name: 'Gigabyte', logo: 'https://upload.wikimedia.org/wikipedia/commons/thumb/3/36/Gigabyte_Technology_logo.svg/1280px-Gigabyte_Technology_logo.svg.png' }
]);

const getSliderImage = (slider) => {
  if (slider.image_path && slider.image_path.startsWith('http')) {
    return slider.image_path;
  }
  return `/storage/${slider.image_path}`;
};

const onSliderImgError = (event) => {
  // Fallback to a dark gradient background when slider image fails
  event.target.style.display = 'none';
};

onMounted(async () => {
   try {
      const [productsRes, slidersRes, settingsRes] = await Promise.all([
        axios.get('/api/products?limit=8'),
        axios.get('/api/sliders'),
        axios.get('/api/slider-settings')
      ]);
      products.value = productsRes.data.data.slice(0, 8);
      sliders.value = slidersRes.data.filter(s => s.is_active);
      if (settingsRes.data) {
        sliderSettings.value = settingsRes.data;
      }
   } catch (error) {
      console.error('Error fetching data:', error);
   } finally {
      loading.value = false;
   }
});

const openQuickView = (productId) => {
  selectedProductId.value = productId;
  quickViewOpen.value = true;
};

const closeQuickView = () => {
  quickViewOpen.value = false;
  selectedProductId.value = null;
};
</script>

<style scoped>
@keyframes blob {
  0% { transform: translate(0px, 0px) scale(1); }
  33% { transform: translate(30px, -50px) scale(1.1); }
  66% { transform: translate(-20px, 20px) scale(0.9); }
  100% { transform: translate(0px, 0px) scale(1); }
}

.animate-blob {
  animation: blob 7s infinite;
}

.animation-delay-2000 {
  animation-delay: 2s;
}

.animation-delay-4000 {
  animation-delay: 4s;
}

@keyframes gradient {
  0%, 100% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
}

.animate-gradient {
  background-size: 200% auto;
  animation: gradient 3s ease infinite;
}

@keyframes fade-up {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: translateY(0); }
}

.animate-fade-up {
  animation: fade-up 1s ease-out forwards;
}

.animation-delay-200 { animation-delay: 0.2s; }
.animation-delay-400 { animation-delay: 0.4s; }

/* Swiper Customization */
:deep(.hero-swiper .swiper-pagination-bullet) {
  width: 10px;
  height: 10px;
  background: white;
  opacity: 0.3;
  transition: all 0.3s;
}
:deep(.hero-swiper .swiper-pagination-bullet-active) {
  width: 35px;
  border-radius: 5px;
  opacity: 1;
  background: #6366f1;
}

.swiper-button-prev-custom,
.swiper-button-next-custom {
  opacity: 0;
  transform: translateY(-50%) scale(0.8);
}

.group:hover .swiper-button-prev-custom,
.group:hover .swiper-button-next-custom {
  opacity: 1;
  transform: translateY(-50%) scale(1);
}

.swiper-button-disabled {
  opacity: 0 !important;
  cursor: auto;
}

@keyframes bounce-slow {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-15px); }
}

.animate-bounce-slow {
  animation: bounce-slow 4s ease-in-out infinite;
}

.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
