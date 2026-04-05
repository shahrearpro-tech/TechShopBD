<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-50 to-white py-12">
    <div class="container mx-auto px-4">
      <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-12">
          <h1 class="text-5xl font-black text-gray-900 mb-4">Get in Touch</h1>
          <p class="text-xl text-gray-600">We're here to help with any questions</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
          <!-- Contact Form -->
          <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Send us a Message</h2>
            <form @submit.prevent="handleSubmit" class="space-y-6">
              <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Name</label>
                <input 
                  type="text" 
                  v-model="form.name"
                  required
                  class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                  placeholder="Your Name"
                >
              </div>

              <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                <input 
                  type="email" 
                  v-model="form.email"
                  required
                  class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                  placeholder="your@email.com"
                >
              </div>

              <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Subject</label>
                <input 
                  type="text" 
                  v-model="form.subject"
                  required
                  class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                  placeholder="Order inquiry, Support, etc."
                >
              </div>

              <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Message</label>
                <textarea 
                  v-model="form.message"
                  required
                  rows="5"
                  class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                  placeholder="Tell us how we can help..."
                ></textarea>
              </div>

              <button 
                type="submit"
                :disabled="loading"
                class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold py-3 rounded-lg hover:shadow-2xl transition disabled:opacity-50"
              >
                {{ loading ? 'Sending...' : 'Send Message' }}
              </button>
            </form>
          </div>

          <!-- Contact Info -->
          <div class="space-y-6">
            <!-- Info Card -->
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl shadow-lg p-8 text-white">
              <h3 class="text-2xl font-bold mb-6">Contact Information</h3>
              
              <div class="space-y-6">
                <div class="flex items-start space-x-4">
                  <div class="bg-white/20 p-3 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                  </div>
                  <div>
                    <h4 class="font-bold mb-1">Address</h4>
                    <p class="text-indigo-100">123 Tech Street<br>Dhaka 1000, Bangladesh</p>
                  </div>
                </div>

                <div class="flex items-start space-x-4">
                  <div class="bg-white/20 p-3 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                  </div>
                  <div>
                    <h4 class="font-bold mb-1">Phone</h4>
                    <p class="text-indigo-100">+880 1234-567890<br>+880 9876-543210</p>
                  </div>
                </div>

                <div class="flex items-start space-x-4">
                  <div class="bg-white/20 p-3 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                  </div>
                  <div>
                    <h4 class="font-bold mb-1">Email</h4>
                    <p class="text-indigo-100">support@techshopbd.com<br>sales@techshopbd.com</p>
                  </div>
                </div>
              </div>
            </div>

            <!-- Hours Card -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
              <h3 class="text-2xl font-bold text-gray-900 mb-6">Business Hours</h3>
              <div class="space-y-3">
                <div class="flex justify-between">
                  <span class="font-bold text-gray-700">Monday - Friday</span>
                  <span class="text-gray-600">9:00 AM - 8:00 PM</span>
                </div>
                <div class="flex justify-between">
                  <span class="font-bold text-gray-700">Saturday</span>
                  <span class="text-gray-600">10:00 AM - 6:00 PM</span>
                </div>
                <div class="flex justify-between">
                  <span class="font-bold text-gray-700">Sunday</span>
                  <span class="text-gray-600">Closed</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';

const form = ref({
  name: '',
  email: '',
  subject: '',
  message: ''
});

const loading = ref(false);

const handleSubmit = async () => {
  loading.value = true;
  try {
    // TODO: Implement contact form submission
    alert('Thank you for your message! We will get back to you soon.');
    form.value = { name: '', email: '', subject: '', message: '' };
  } catch (error) {
    console.error('Contact form error:', error);
    alert('Failed to send message. Please try again.');
  } finally {
    loading.value = false;
  }
};
</script>
