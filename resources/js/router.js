import { createRouter, createWebHistory } from 'vue-router';
import Home from './views/Home.vue';
import AdminLayout from './layouts/AdminLayout.vue';

const routes = [
    {
        path: '/',
        name: 'Home',
        component: Home
    },
    {
        path: '/pc-builder',
        name: 'PCBuilder',
        component: () => import('./views/PCBuilder.vue')
    },
    {
        path: '/products',
        name: 'Products',
        component: () => import('./views/Products.vue')
    },
    {
        path: '/category/:category',
        name: 'Category',
        component: () => import('./views/CategoryPage.vue')
    },
    {
        path: '/products/:id',
        name: 'ProductDetail',
        component: () => import('./views/ProductDetail.vue')
    },
    {
        path: '/cart',
        name: 'Cart',
        component: () => import('./views/Cart.vue')
    },
    {
        path: '/checkout',
        name: 'Checkout',
        component: () => import('./views/Checkout.vue')
    },
    {
        path: '/thank-you',
        name: 'ThankYou',
        component: () => import('./views/ThankYou.vue')
    },
    {
        path: '/about',
        name: 'About',
        component: () => import('./views/About.vue')
    },
    {
        path: '/contact',
        name: 'Contact',
        component: () => import('./views/Contact.vue')
    },
    {
        path: '/login',
        name: 'Login',
        component: () => import('./views/Login.vue')
    },
    {
        path: '/register',
        name: 'Register',
        component: () => import('./views/Register.vue')
    },
    {
        path: '/dashboard',
        name: 'Dashboard',
        component: () => import('./views/Dashboard.vue'),
        meta: { requiresAuth: true }
    },
    {
        path: '/my-account',
        name: 'MyAccount',
        component: () => import('./views/MyAccount.vue')
    },
    {
        path: '/admin/login',
        name: 'AdminLogin',
        component: () => import('./views/AdminLogin.vue')
    },
    {
        path: '/admin',
        component: AdminLayout,
        meta: { requiresAuth: true, admin: true },
        children: [
            {
                path: 'dashboard',
                name: 'AdminDashboard',
                component: () => import('./views/admin/Overview.vue')
            },
            {
                path: 'products',
                name: 'AdminProducts',
                component: () => import('./views/admin/Products.vue')
            },
            {
                path: 'categories',
                name: 'AdminCategories',
                component: () => import('./views/admin/Categories.vue')
            },
            {
                path: 'orders',
                name: 'AdminOrders',
                component: () => import('./views/admin/Orders.vue')
            },
            {
                path: 'users',
                name: 'AdminUsers',
                component: () => import('./views/admin/Users.vue')
            },
            {
                path: 'settings',
                name: 'AdminSettings',
                component: () => import('./views/admin/Settings.vue')
            },
            {
                path: 'sliders',
                name: 'AdminSliders',
                component: () => import('./views/admin/Sliders.vue')
            }
        ]
    }
];

import { useAuthStore } from './stores/auth';

const router = createRouter({
    history: createWebHistory(),
    routes
});

router.beforeEach(async (to, from, next) => {
    const authStore = useAuthStore();

    // Admin routes: must be authenticated AND have admin role
    if (to.path.startsWith('/admin') && to.path !== '/admin/login') {
        if (!authStore.isAuthenticated) {
            return next('/admin/login');
        }
        if (!authStore.isAdmin) {
            return next('/admin/login');
        }
    }
    // Regular protected routes: must be authenticated
    else if (to.meta.requiresAuth && !authStore.isAuthenticated) {
        return next('/login');
    }

    next();
});

export default router;
