import { defineStore } from 'pinia';
import axios from 'axios';

export const usePCBuilderStore = defineStore('pcBuilder', {
    state: () => ({
        selectedComponents: {}, // e.g., { processor: { id: 1, ... }, motherboard: { ... } }
        compatibility: {
            compatible: true,
            issues: [],
            messages: []
        },
        loading: false
    }),
    getters: {
        totalPrice: (state) => {
            return Object.values(state.selectedComponents).reduce((total, component) => total + parseFloat(component.regular_price || 0), 0);
        },
        componentCount: (state) => Object.keys(state.selectedComponents).length
    },
    actions: {
        addComponent(type, component) {
            this.selectedComponents[type] = component;
            this.checkCompatibility();
        },
        removeComponent(type) {
            delete this.selectedComponents[type];
            this.checkCompatibility();
        },
        async checkCompatibility() {
            if (Object.keys(this.selectedComponents).length === 0) {
                this.compatibility = { compatible: true, issues: [], messages: [] };
                return;
            }

            const componentIds = Object.values(this.selectedComponents).map(c => c.id);
            try {
                const response = await axios.post('/api/pc-builder/check-compatibility', { components: componentIds });
                this.compatibility = response.data;
            } catch (error) {
                console.error('Error checking compatibility:', error);
            }
        },
        resetBuild() {
            this.selectedComponents = {};
            this.compatibility = { compatible: true, issues: [], messages: [] };
        }
    }
});
