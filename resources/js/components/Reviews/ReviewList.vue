<template>
  <div class="mt-8">
    <h3 class="text-xl font-bold mb-4">Customer Reviews</h3>
    
    <div v-if="loading" class="text-gray-500">Loading reviews...</div>
    <div v-else-if="reviews.length === 0" class="text-gray-500">No reviews yet. Be the first to review!</div>
    
    <div v-else class="space-y-6">
       <div v-for="review in reviews" :key="review.id" class="border-b pb-4">
          <div class="flex items-center justify-between mb-2">
             <div class="flex items-center">
                <div class="font-bold mr-2">{{ review.user ? review.user.name : 'Anonymous' }}</div>
                <div class="text-yellow-500 text-sm">
                   <span v-for="i in 5" :key="i">
                      {{ i <= review.rating ? '★' : '☆' }}
                   </span>
                </div>
             </div>
             <div class="text-sm text-gray-500">{{ formatDate(review.created_at) }}</div>
          </div>
          <p class="text-gray-700">{{ review.review }}</p>
       </div>
    </div>
    
    <!-- Add Review Form (Only if logged in - simplistic check) -->
    <div class="mt-8 pt-6 border-t" v-if="canReview">
       <h4 class="font-bold mb-4">Write a Review</h4>
       <form @submit.prevent="submitReview">
          <div class="mb-4">
             <label class="block text-gray-700 mb-2">Rating</label>
             <select v-model="newReview.rating" class="border rounded px-3 py-2 w-full max-w-xs">
                <option value="5">5 - Excellent</option>
                <option value="4">4 - Very Good</option>
                <option value="3">3 - Good</option>
                <option value="2">2 - Fair</option>
                <option value="1">1 - Poor</option>
             </select>
          </div>
          <div class="mb-4">
             <label class="block text-gray-700 mb-2">Your Review</label>
             <textarea 
                v-model="newReview.review" 
                class="w-full border rounded px-3 py-2 h-24" 
                placeholder="What did you like or dislike?"
                required
             ></textarea>
          </div>
          <button 
             type="submit" 
             class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 disabled:opacity-50"
             :disabled="submitting"
          >
             {{ submitting ? 'Submitting...' : 'Submit Review' }}
          </button>
       </form>
    </div>
    <div v-else class="mt-8 text-gray-600">
       <router-link to="/login" class="text-blue-600 hover:underline">Log in</router-link> to write a review.
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import axios from 'axios';

const props = defineProps({
  productId: {
    type: [Number, String],
    required: true
  }
});

const reviews = ref([]);
const loading = ref(true);
const submitting = ref(false);
const newReview = ref({ rating: 5, review: '' });

// Basic auth check placeholder - ideally use auth store
const canReview = ref(true); // Default true for demo, should check auth

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString();
};

const fetchReviews = async () => {
  loading.value = true;
  try {
     const response = await axios.get(`/api/products/${props.productId}/reviews`);
     reviews.value = response.data;
  } catch (error) {
     console.error('Error fetching reviews:', error);
  } finally {
     loading.value = false;
  }
};

const submitReview = async () => {
  submitting.value = true;
  try {
     const response = await axios.post(`/api/products/${props.productId}/reviews`, newReview.value);
     reviews.value.unshift(response.data); // Add new review to top
     newReview.value = { rating: 5, review: '' };
     alert('Review submitted!');
  } catch (error) {
     console.error('Error submitting review:', error);
     alert('Failed to submit review. You might need to login.');
  } finally {
     submitting.value = false;
  }
};

onMounted(fetchReviews);
</script>
