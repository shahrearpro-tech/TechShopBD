import { defineStore } from 'pinia';
import axios from 'axios';

export const useCartStore = defineStore('cart', {
    state: () => ({
        items: [],
        loading: false,
        isGuest: true,
        isDrawerOpen: false
    }),
    getters: {
        itemCount: (state) => state.items.reduce((total, item) => total + item.quantity, 0),
        subtotal: (state) => state.items.reduce((total, item) => total + (item.price * item.quantity), 0)
    },
    actions: {
        setDrawerOpen(status) {
            this.isDrawerOpen = status;
        },
        async fetchCart() {
            this.loading = true;
            try {
                // Try to fetch from API first (for authenticated users)
                const response = await axios.get('/api/cart');
                this.items = response.data.items || [];
                this.isGuest = false;
            } catch (error) {
                // If error (likely 401 Unauthorized), use localStorage for guest
                console.log('Using guest cart from localStorage');
                this.loadGuestCart();
                this.isGuest = true;
            } finally {
                this.loading = false;
            }
        },

        loadGuestCart() {
            const guestCart = localStorage.getItem('guestCart');
            if (guestCart) {
                this.items = JSON.parse(guestCart);
            } else {
                this.items = [];
            }
        },

        saveGuestCart() {
            localStorage.setItem('guestCart', JSON.stringify(this.items));
        },

        async addItem(productId, quantity = 1) {
            if (this.isGuest) {
                // Guest cart - use localStorage
                return this.addGuestItem(productId, quantity);
            }

            // Authenticated user - use API
            try {
                const response = await axios.post('/api/cart/add', {
                    product_id: productId,
                    quantity: quantity
                });
                await this.fetchCart();
                this.setDrawerOpen(true); // Open drawer on add
                return response.data;
            } catch (error) {
                console.error('Error adding to cart:', error);
                // Fallback to guest cart if API fails
                const result = await this.addGuestItem(productId, quantity);
                this.setDrawerOpen(true); // Open drawer on add
                return result;
            }
        },

        async addGuestItem(productId, quantity = 1) {
            try {
                // Fetch product details
                const response = await axios.get(`/api/products/${productId}`);
                const product = response.data;

                // Check if item already exists
                const existingItem = this.items.find(item => item.product_id === productId);

                if (existingItem) {
                    existingItem.quantity += quantity;
                } else {
                    this.items.push({
                        id: Date.now(), // Temporary ID for guest cart
                        product_id: productId,
                        quantity: quantity,
                        price: product.regular_price,
                        product: product
                    });
                }

                this.saveGuestCart();
                return { success: true };
            } catch (error) {
                console.error('Error adding guest item:', error);
                throw error;
            }
        },

        async updateQuantity(itemId, quantity) {
            if (this.isGuest) {
                const item = this.items.find(i => i.id === itemId);
                if (item) {
                    item.quantity = quantity;
                    this.saveGuestCart();
                }
                return;
            }

            try {
                await axios.put(`/api/cart/items/${itemId}`, { quantity });
                await this.fetchCart();
            } catch (error) {
                console.error('Error updating quantity:', error);
                throw error;
            }
        },

        async removeFromCart(itemId) {
            if (this.isGuest) {
                this.items = this.items.filter(item => item.id !== itemId);
                this.saveGuestCart();
                return;
            }

            try {
                await axios.delete(`/api/cart/items/${itemId}`);
                await this.fetchCart();
            } catch (error) {
                console.error('Error removing item:', error);
                throw error;
            }
        },

        clearCart() {
            this.items = [];
            if (this.isGuest) {
                localStorage.removeItem('guestCart');
            }
        }
    }
});
