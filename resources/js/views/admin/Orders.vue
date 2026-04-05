<template>
  <div class="space-y-8">
    <div class="flex justify-between items-center">
      <h1 class="text-3xl font-black text-gray-900">Order Management</h1>
      <div class="flex space-x-2">
         <button class="bg-white border border-gray-200 text-gray-700 px-4 py-2 rounded-xl text-sm font-bold shadow-sm hover:bg-gray-50 flex items-center">
            <i class="bi bi-file-earmark-spreadsheet-fill mr-2 text-green-600"></i>
            Export CSV
         </button>
      </div>
    </div>

    <!-- Stats Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div v-for="stat in orderStats" :key="stat.label" class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm flex items-center space-x-4">
            <div :class="[`w-10 h-10 rounded-xl flex items-center justify-center`, stat.bg]">
                <i :class="[stat.icon, 'text-lg']"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">{{ stat.label }}</p>
                <p class="text-lg font-black text-gray-900">{{ stat.count }}</p>
            </div>
        </div>
    </div>

    <!-- Orders Content -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
       <div class="overflow-x-auto" v-if="!loading && orders.length > 0">
          <table class="w-full text-left">
             <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                   <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest">Order ID</th>
                   <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest">Customer</th>
                   <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest">Date</th>
                   <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest">Total</th>
                   <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest">Status</th>
                   <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest text-right">Actions</th>
                </tr>
             </thead>
             <tbody class="divide-y divide-gray-50">
                <tr v-for="order in orders" :key="order.id" class="hover:bg-indigo-50/30 transition group">
                   <td class="px-6 py-4">
                      <span class="text-sm font-black text-indigo-600">#{{ order.id }}</span>
                   </td>
                   <td class="px-6 py-4">
                      <div class="flex items-center space-x-3">
                         <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center font-bold text-indigo-700 text-xs uppercase">
                            {{ (order.customer || 'G').substring(0, 2) }}
                         </div>
                         <span class="text-sm font-bold text-gray-800">{{ order.customer }}</span>
                      </div>
                   </td>
                   <td class="px-6 py-4 text-sm text-gray-500 font-medium">{{ order.date }}</td>
                   <td class="px-6 py-4 font-black text-gray-900 text-sm">${{ order.total }}</td>
                   <td class="px-6 py-4">
                      <select 
                        v-model="order.status" 
                        @change="updateStatus(order)"
                        :class="[`text-[10px] font-black uppercase tracking-widest px-3 py-1.5 rounded-lg border-2 appearance-none focus:outline-none cursor-pointer`, statusClass(order.status)]"
                      >
                         <option value="Pending">Pending</option>
                         <option value="Processing">Processing</option>
                         <option value="Shipped">Shipped</option>
                         <option value="Completed">Completed</option>
                         <option value="Cancelled">Cancelled</option>
                      </select>
                   </td>
                   <td class="px-6 py-4 text-right">
                      <button @click="viewDetails(order.id)" class="text-indigo-600 font-black text-xs hover:underline uppercase p-2">Details</button>
                   </td>
                </tr>
             </tbody>
          </table>
       </div>
       
       <div v-if="loading" class="py-20 text-center">
          <div class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-indigo-600 border-t-transparent"></div>
          <p class="mt-4 text-gray-500 font-bold">Loading orders...</p>
       </div>
       
       <div v-else-if="orders.length === 0" class="py-20 text-center text-gray-400 font-bold">
          No orders found.
       </div>
    </div>

    <!-- Order Details Modal -->
    <div v-if="detailsModalOpen" class="fixed inset-0 z-50 overflow-y-auto bg-gray-900/50 backdrop-blur-sm flex items-center justify-center p-4">
       <div class="bg-white rounded-3xl shadow-2xl w-full max-w-3xl overflow-hidden transform transition-all">
          <div class="px-8 py-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
             <div class="flex items-center space-x-3">
                <h3 class="text-xl font-black text-gray-900">Order Details</h3>
                <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-xs font-black">#{{ selectedOrder.order_number }}</span>
             </div>
             <button @click="detailsModalOpen = false" class="text-gray-400 hover:text-gray-600 transition">
                <i class="bi bi-x-lg text-xl font-bold"></i>
             </button>
          </div>
          
          <div v-if="selectedOrder" class="p-8 space-y-8 max-h-[70vh] overflow-y-auto">
             <!-- Customer & Status Info -->
             <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-4">
                   <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest">Customer Information</h4>
                   <div class="bg-gray-50 p-4 rounded-2xl space-y-2">
                      <p class="text-sm font-bold text-gray-800">{{ selectedOrder.user?.name || 'Guest Customer' }}</p>
                      <p class="text-xs text-gray-500">{{ selectedOrder.user?.email || 'N/A' }}</p>
                      <div class="pt-2 border-t border-gray-200 mt-2">
                         <p class="text-[10px] font-black text-gray-400 uppercase">Shipping Address</p>
                         <p class="text-xs text-gray-600 leading-relaxed mt-1" v-if="parsedAddress">
                            {{ parsedAddress.name }}<br>
                            {{ parsedAddress.address }}, {{ parsedAddress.city }}<br>
                            Phone: {{ parsedAddress.phone }}
                         </p>
                      </div>
                   </div>
                </div>
                <div class="space-y-4">
                   <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest">Order Summary</h4>
                   <div class="bg-gray-50 p-4 rounded-2xl space-y-3">
                      <div class="flex justify-between text-xs">
                         <span class="text-gray-400 font-bold uppercase">Date</span>
                         <span class="text-gray-900 font-black">{{ new Date(selectedOrder.created_at).toLocaleString() }}</span>
                      </div>
                      <div class="flex justify-between text-xs">
                         <span class="text-gray-400 font-bold uppercase">Payment</span>
                         <span class="px-2 py-0.5 bg-green-100 text-green-700 rounded-md font-black uppercase text-[9px]">{{ selectedOrder.payment_status }}</span>
                      </div>
                      <div class="flex justify-between text-xs">
                         <span class="text-gray-400 font-bold uppercase">Method</span>
                         <span class="text-gray-900 font-black uppercase">{{ selectedOrder.payment_method }}</span>
                      </div>
                   </div>
                </div>
             </div>

             <!-- Items Table -->
             <div class="space-y-4">
                <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest">Order Items</h4>
                <div class="border border-gray-100 rounded-2xl overflow-hidden shadow-sm">
                   <table class="w-full text-left">
                      <thead class="bg-gray-50">
                         <tr>
                            <th class="px-4 py-3 text-[10px] font-black text-gray-400 uppercase">Item</th>
                            <th class="px-4 py-3 text-[10px] font-black text-gray-400 uppercase text-center">Qty</th>
                            <th class="px-4 py-3 text-[10px] font-black text-gray-400 uppercase text-right">Price</th>
                            <th class="px-4 py-3 text-[10px] font-black text-gray-400 uppercase text-right">Subtotal</th>
                         </tr>
                      </thead>
                      <tbody class="divide-y divide-gray-50">
                         <tr v-for="item in selectedOrder.items" :key="item.id">
                            <td class="px-4 py-3">
                               <div class="flex items-center space-x-3">
                                  <div class="w-8 h-8 rounded-lg bg-gray-100 shrink-0 border border-gray-200" v-if="item.product?.images?.[0]">
                                     <img :src="itemProductImage(item.product)" class="w-full h-full object-cover">
                                  </div>
                                  <span class="text-xs font-bold text-gray-800">{{ item.product_name }}</span>
                               </div>
                            </td>
                            <td class="px-4 py-3 text-xs font-bold text-center text-gray-600">x{{ item.quantity }}</td>
                            <td class="px-4 py-3 text-xs font-black text-right text-gray-900">${{ item.unit_price }}</td>
                            <td class="px-4 py-3 text-xs font-black text-right text-indigo-600">${{ item.subtotal }}</td>
                         </tr>
                      </tbody>
                      <tfoot class="bg-indigo-50/30">
                         <tr>
                            <td colspan="3" class="px-4 py-3 text-xs font-black text-gray-400 uppercase text-right">Grand Total</td>
                            <td class="px-4 py-3 text-sm font-black text-right text-indigo-700">${{ selectedOrder.total_amount }}</td>
                         </tr>
                      </tfoot>
                   </table>
                </div>
             </div>

             <!-- Management Section -->
             <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-4 border-t border-gray-100">
                <div class="space-y-4">
                   <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest">Shipping & Tracking</h4>
                   <div class="space-y-3">
                      <div>
                         <label class="text-[10px] font-black text-gray-400 uppercase block mb-1">Tracking Number</label>
                         <div class="flex space-x-2">
                           <input v-model="selectedOrder.tracking_number" type="text" placeholder="Enter tracking #" class="flex-1 px-4 py-2 bg-gray-50 border border-gray-100 rounded-xl text-xs font-bold focus:ring-2 focus:ring-indigo-100 outline-none">
                           <button @click="updateOrderInfo" class="px-4 py-2 bg-indigo-600 text-white rounded-xl text-xs font-bold shadow-md hover:bg-indigo-700">Save</button>
                         </div>
                      </div>
                      <div v-if="selectedOrder.tracking_number" class="flex items-center space-x-2 text-indigo-600 text-xs font-bold">
                         <i class="bi bi-truck"></i>
                         <a :href="`https://www.google.com/search?q=track+order+${selectedOrder.tracking_number}`" target="_blank" class="hover:underline">Track Shipment</a>
                      </div>
                   </div>
                </div>
                <div class="space-y-4">
                   <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest">Admin Notes</h4>
                   <textarea v-model="selectedOrder.order_notes" placeholder="Internal notes..." class="w-full h-24 px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl text-xs font-medium focus:ring-2 focus:ring-indigo-100 outline-none resize-none"></textarea>
                   <button @click="updateOrderInfo" class="w-full py-2 bg-gray-100 text-gray-700 rounded-xl text-xs font-bold hover:bg-gray-200 transition">Update Notes</button>
                </div>
             </div>
          </div>
          
          <div class="p-8 bg-gray-50/50 border-t border-gray-100 flex justify-between items-center">
             <div class="flex space-x-2">
                <button @click="openPrintModal('invoice')" class="px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-xl font-bold shadow-sm hover:bg-gray-50 flex items-center space-x-2 text-xs">
                   <i class="bi bi-receipt text-indigo-600"></i>
                   <span>Invoice</span>
                </button>
                <button @click="openPrintModal('slip')" class="px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-xl font-bold shadow-sm hover:bg-gray-50 flex items-center space-x-2 text-xs">
                   <i class="bi bi-box-seam text-indigo-600"></i>
                   <span>Delivery Slip</span>
                </button>
             </div>
             <button @click="detailsModalOpen = false" class="px-8 py-3 bg-indigo-600 text-white rounded-xl font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition">
                Close Details
             </button>
          </div>
       </div>
    </div>
    <!-- Invoice / Delivery Slip Modal -->
    <div v-if="invoiceModalOpen" class="fixed inset-0 z-[60] overflow-y-auto bg-white sm:bg-gray-900/50 sm:backdrop-blur-sm flex items-center justify-center p-0 sm:p-4">
       <div class="bg-white rounded-none sm:rounded-3xl shadow-none sm:shadow-2xl w-full max-w-4xl overflow-hidden transform transition-all flex flex-col h-full sm:h-auto max-h-screen">
          <div class="px-8 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50 no-print">
             <h3 class="text-lg font-black text-gray-900">{{ activePrintType === 'invoice' ? 'Invoice Preview' : 'Delivery Slip Preview' }}</h3>
             <div class="flex items-center space-x-2">
                <button @click="printDocument" class="px-4 py-2 bg-indigo-600 text-white rounded-xl text-sm font-bold shadow-md hover:bg-indigo-700 flex items-center space-x-2">
                   <i class="bi bi-printer"></i>
                   <span>Print / Download</span>
                </button>
                <button @click="invoiceModalOpen = false" class="text-gray-400 hover:text-gray-600 p-2">
                   <i class="bi bi-x-lg text-lg"></i>
                </button>
             </div>
          </div>
          
          <div id="printable-invoice" class="p-10 bg-white flex-1 overflow-y-auto print:p-0">
             <!-- Document Header -->
             <div class="flex justify-between items-start mb-10">
                <div>
                   <h1 class="text-3xl font-black text-indigo-600 italic tracking-tighter mb-1">TECHSHOP<span class="text-gray-900 font-light">BD</span></h1>
                   <p class="text-xs text-gray-400 font-bold uppercase tracking-widest">{{ activePrintType === 'invoice' ? 'Official Commercial Invoice' : 'Shipping & Delivery Slip' }}</p>
                </div>
                <div class="text-right">
                   <canvas :ref="activePrintType === 'invoice' ? 'barcodeCanvas' : 'barcodeSlipCanvas'" class="max-w-[180px] h-auto"></canvas>
                   <p class="text-[10px] font-black text-gray-400 mt-1 uppercase">{{ selectedOrder.order_number }}</p>
                </div>
             </div>

             <div class="grid grid-cols-2 gap-12 mb-10">
                <div>
                   <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">{{ activePrintType === 'invoice' ? 'Bill To:' : 'Recipient:' }}</h4>
                   <p class="text-sm font-black text-gray-900">{{ selectedOrder.user?.name || (parsedAddress?.name || 'Guest Customer') }}</p>
                   <p class="text-xs text-gray-500 font-medium" v-if="activePrintType === 'invoice'">{{ selectedOrder.user?.email || 'N/A' }}</p>
                   
                   <div class="mt-4 pt-4 border-t border-gray-50">
                      <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Delivery Address:</h4>
                      <p class="text-xs font-bold text-gray-700 leading-relaxed" v-if="parsedAddress">
                        {{ parsedAddress.address }}<br>
                        {{ parsedAddress.city }}<br>
                        <span class="text-indigo-600">Phone: {{ parsedAddress.phone }}</span>
                      </p>
                   </div>
                </div>
                <div class="text-right space-y-4">
                   <div>
                      <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Order Reference:</h4>
                      <p class="text-sm font-black text-gray-900">#{{ selectedOrder.order_number }}</p>
                      <p class="text-xs text-gray-500">{{ new Date(selectedOrder.created_at).toLocaleDateString() }}</p>
                   </div>
                   <div v-if="activePrintType === 'invoice'">
                      <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Payment Details:</h4>
                      <p class="text-xs font-black text-indigo-600 uppercase">{{ selectedOrder.payment_method }}</p>
                      <p class="text-[10px] font-bold text-green-600 uppercase">{{ selectedOrder.payment_status }}</p>
                   </div>
                   <div v-if="selectedOrder.tracking_number">
                      <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Carrier Tracking:</h4>
                      <p class="text-xs font-black text-gray-900">{{ selectedOrder.tracking_number }}</p>
                   </div>
                </div>
             </div>

             <!-- Document Table -->
             <div class="border border-gray-100 rounded-2xl overflow-hidden mb-8">
                <table class="w-full text-left">
                   <thead class="bg-gray-50">
                      <tr>
                         <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase">Product Description</th>
                         <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase text-center">Qty</th>
                         <th v-if="activePrintType === 'invoice'" class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase text-right">Unit Price</th>
                         <th v-if="activePrintType === 'invoice'" class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase text-right">Amount</th>
                      </tr>
                   </thead>
                   <tbody class="divide-y divide-gray-50">
                      <tr v-for="item in selectedOrder.items" :key="item.id">
                         <td class="px-6 py-4">
                            <p class="text-xs font-black text-gray-900">{{ item.product_name }}</p>
                            <p class="text-[10px] text-gray-400 font-bold uppercase" v-if="item.product?.sku">SKU: {{ item.product.sku }}</p>
                         </td>
                         <td class="px-6 py-4 text-xs font-bold text-center text-gray-600">x{{ item.quantity }}</td>
                         <td v-if="activePrintType === 'invoice'" class="px-6 py-4 text-xs font-black text-right text-gray-900">${{ item.unit_price }}</td>
                         <td v-if="activePrintType === 'invoice'" class="px-6 py-4 text-xs font-black text-right text-gray-900">${{ item.subtotal }}</td>
                      </tr>
                   </tbody>
                </table>
             </div>

             <!-- Summary Section (Only for Invoice) -->
             <div class="flex justify-end" v-if="activePrintType === 'invoice'">
                <div class="w-64 space-y-3 bg-gray-50 p-6 rounded-2xl">
                   <div class="flex justify-between text-xs font-bold">
                      <span class="text-gray-400 uppercase">Cart Subtotal</span>
                      <span class="text-gray-900">${{ selectedOrder.subtotal }}</span>
                   </div>
                   <div class="flex justify-between text-xs font-bold" v-if="selectedOrder.discount_amount > 0">
                      <span class="text-red-400 uppercase">Applied Discount</span>
                      <span class="text-red-600">-${{ selectedOrder.discount_amount }}</span>
                   </div>
                   <div class="flex justify-between text-xs font-bold">
                      <span class="text-gray-400 uppercase">Shipping Fee</span>
                      <span class="text-gray-900">${{ selectedOrder.shipping_cost }}</span>
                   </div>
                   <div class="pt-3 border-t border-gray-200 flex justify-between">
                      <span class="text-[10px] font-black text-gray-400 uppercase">Total Payable</span>
                      <span class="text-xl font-black text-indigo-600">${{ selectedOrder.total_amount }}</span>
                   </div>
                </div>
             </div>

             <!-- Note for Delivery Slip -->
             <div v-if="activePrintType === 'slip' && selectedOrder.order_notes" class="mt-8 p-6 bg-gray-50 rounded-2xl">
                <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Delivery Notes:</h4>
                <p class="text-xs text-gray-600 font-medium">{{ selectedOrder.order_notes }}</p>
             </div>

             <div class="mt-12 text-center border-t border-dashed border-gray-200 pt-8 no-print">
                <p class="text-[10px] font-black text-gray-300 uppercase underline decoration-indigo-200 underline-offset-4">Generation powered by TechShop BD Admin</p>
             </div>
          </div>
       </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed, nextTick } from 'vue';
import axios from 'axios';
import JsBarcode from 'jsbarcode';

const orders = ref([]);
const loading = ref(false);
const detailsModalOpen = ref(false);
const invoiceModalOpen = ref(false);
const activePrintType = ref('invoice'); // 'invoice' or 'slip'
const selectedOrder = ref(null);
const barcodeCanvas = ref(null);
const barcodeSlipCanvas = ref(null);

const orderStats = computed(() => {
    const stats = [
        { label: 'Pending', count: 0, icon: 'bi-clock-history', bg: 'bg-yellow-50 text-yellow-600' },
        { label: 'Processing', count: 0, icon: 'bi-gear-fill', bg: 'bg-blue-50 text-blue-600' },
        { label: 'Shipped', count: 0, icon: 'bi-truck', bg: 'bg-purple-50 text-purple-600' },
        { label: 'Completed', count: 0, icon: 'bi-check-circle-fill', bg: 'bg-green-50 text-green-600' }
    ];
    
    orders.value.forEach(order => {
        const s = stats.find(stat => stat.label.toLowerCase() === (order.status || '').toLowerCase());
        if (s) s.count++;
    });
    
    return stats;
});

const parsedAddress = computed(() => {
   const addr = selectedOrder.value?.shipping_address;
   if (!addr) return null;
   if (typeof addr === 'string') {
      try {
         return JSON.parse(addr);
      } catch (e) {
         return { address: addr };
      }
   }
   return addr;
});

const fetchOrders = async () => {
    loading.value = true;
    try {
        const response = await axios.get('/api/admin/orders');
        orders.value = response.data;
    } catch (err) {
        console.error('Error fetching orders:', err);
    } finally {
        loading.value = false;
    }
};

const viewDetails = async (id) => {
   loading.value = true;
   try {
      console.log('Fetching order details for ID:', id);
      const res = await axios.get(`/api/admin/orders/${id}`);
      console.log('Order Data Received:', res.data);
      selectedOrder.value = res.data;
      detailsModalOpen.value = true;
   } catch (err) {
      console.error('Error fetching details:', err);
      alert('Error fetching order details: ' + (err.response?.data?.message || err.message));
   } finally {
      loading.value = false;
   }
};

const updateOrderInfo = async () => {
    try {
        console.log('Updating order info:', selectedOrder.value.id);
        await axios.put(`/api/admin/orders/${selectedOrder.value.id}/status`, {
            tracking_number: selectedOrder.value.tracking_number,
            order_notes: selectedOrder.value.order_notes
        });
        alert('Order information updated successfully');
    } catch (err) {
        console.error('Error updating order info:', err);
        alert('Failed to update order info');
    }
};

const openPrintModal = async (type) => {
   activePrintType.value = type;
   console.log('Opening print modal for:', type, selectedOrder.value?.order_number);
   
   if (!selectedOrder.value) {
      alert('No order selected');
      return;
   }
   
   invoiceModalOpen.value = true;
   
   // Wait for DOM to render the canvas
   await nextTick();
   
   // Sometimes nextTick isn't enough for the ref to be available if there's an animation
   setTimeout(() => {
      const targetCanvas = type === 'invoice' ? barcodeCanvas.value : barcodeSlipCanvas.value;
      if (targetCanvas) {
         try {
            console.log('Generating barcode for:', selectedOrder.value.order_number);
            const barcodeFn = typeof JsBarcode === 'function' ? JsBarcode : JsBarcode.default;
            if (typeof barcodeFn === 'function') {
               barcodeFn(targetCanvas, selectedOrder.value.order_number, {
                  format: "CODE128",
                  width: 2,
                  height: 40,
                  displayValue: false,
                  margin: 0
               });
            } else {
               console.error('JsBarcode is not a function');
            }
         } catch (err) {
            console.error('JsBarcode Error:', err);
         }
      } else {
         console.warn('barcodeCanvas ref not found even after timeout');
      }
   }, 200);
};

const printDocument = () => {
   console.log('Printing document type:', activePrintType.value);
   const originalTitle = document.title;
   const orderNum = selectedOrder.value?.order_number || 'Order';
   const label = activePrintType.value === 'invoice' ? 'Invoice' : 'DeliverySlip';
   document.title = `${label}_${orderNum}`;
   
   // Small delay to ensure title is set before print dialog
   setTimeout(() => {
      window.print();
      // Restore title after a longer delay so it doesn't affect the PDF generation
      setTimeout(() => { document.title = originalTitle; }, 1000);
   }, 200);
};

const updateStatus = async (order) => {
    try {
        console.log('Updating status for order:', order.id, 'to:', order.status);
        await axios.put(`/api/admin/orders/${order.id}/status`, {
            status: order.status
        });
        alert(`Order #${order.id} status updated to ${order.status}`);
        fetchOrders(); // Refresh to ensure sync
    } catch (err) {
        console.error('Error updating status:', err);
        alert('Failed to update order status');
        fetchOrders(); // Revert to server state
    }
};

const statusClass = (status) => {
    if (!status) return 'bg-gray-50 text-gray-600 border-gray-100';
    switch (status.toLowerCase()) {
        case 'pending': return 'bg-yellow-50 text-yellow-600 border-yellow-100';
        case 'processing': return 'bg-blue-50 text-blue-600 border-blue-100';
        case 'shipped': return 'bg-purple-50 text-purple-600 border-purple-100';
        case 'completed': return 'bg-green-50 text-green-600 border-green-100';
        case 'cancelled': return 'bg-red-50 text-red-600 border-red-100';
        default: return 'bg-gray-50 text-gray-600 border-gray-100';
    }
};

const itemProductImage = (product) => {
  if (product.images && product.images.length > 0) {
    const img = product.images[0];
    if (img.image_url) return img.image_url;
    if (img.image_path) return `/storage/${img.image_path}`;
  }
  return 'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" width="400" height="400"%3E%3Crect fill="%23f0f0f0" width="400" height="400"/%3E%3Ctext fill="%23999" font-family="sans-serif" font-size="24" dy="10.5" font-weight="bold" x="50%25" y="50%25" text-anchor="middle"%3ENo Image%3C/text%3E%3C/svg%3E';
};

onMounted(fetchOrders);
</script>

<style scoped>
@media print {
  .no-print {
    display: none !important;
  }
  
  body * {
    visibility: hidden;
  }
  
  #printable-invoice, #printable-invoice * {
    visibility: visible;
  }
  
  #printable-invoice {
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
    margin: 0;
    padding: 0;
    border: none;
    background: white;
  }

  .rounded-2xl, .rounded-3xl {
    border-radius: 0 !important;
  }
  
  .shadow-2xl, .shadow-sm {
    box-shadow: none !important;
  }
}
</style>
