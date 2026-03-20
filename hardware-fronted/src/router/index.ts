import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth.store'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      redirect: '/login',
    },
    {
      path: '/login',
      name: 'login',
      component: () => import('@/views/LoginPage.vue'),
      meta: { guestOnly: true },
    },
    {
      path: '/admin',
      component: () => import('@/layouts/AdminLayout.vue'),
      meta: { requiresAuth: true, role: 'admin' },
      children: [
        {
          path: 'dashboard',
          name: 'admin.dashboard',
          component: () => import('@/views/admin/DashboardPage.vue'),
        },
        {
          path: 'products',
          name: 'admin.products',
          component: () => import('@/views/admin/ProductsPage.vue'),
        },
        {
          path: 'cashiers',
          name: 'admin.cashiers',
          component: () => import('@/views/admin/CashiersPage.vue'),
        },
        {
          path: 'transactions',
          name: 'admin.transactions',
          component: () => import('@/views/admin/TransactionsPage.vue'),
        },
        {
          path: 'reports',
          name: 'admin.reports',
          component: () => import('@/views/admin/ReportsPage.vue'),
        },
      ],
    },
    {
      path: '/cashier',
      component: () => import('@/layouts/CashierLayout.vue'),
      meta: { requiresAuth: true, role: 'cashier' },
      children: [
        {
          path: 'dashboard',
          name: 'cashier.dashboard',
          component: () => import('@/views/cashier/DashboardPage.vue'),
        },
        {
          path: 'pos',
          name: 'cashier.pos',
          component: () => import('@/views/cashier/POSPage.vue'),
        },
        {
          path: 'transactions',
          name: 'cashier.transactions',
          component: () => import('@/views/cashier/TransactionsPage.vue'),
        },
        {
          path: 'products',
          name: 'cashier.products',
          component: () => import('@/views/cashier/ProductsPage.vue'),
        },
      ],
    },

    {
      path: '/:pathMatch(.*)*',
      redirect: '/login',
    },
  ],
})

router.beforeEach(async (to) => {
  const auth = useAuthStore()
  if (!auth.user) await auth.fetchUser()

  if (to.meta.guestOnly && auth.isLoggedIn) {
    return auth.isAdmin ? { name: 'admin.dashboard' } : { name: 'cashier.dashboard' }
  }

  if (to.meta.requiresAuth) {
    if (!auth.isLoggedIn) return { name: 'login', query: { redirect: to.fullPath } }
    if (to.meta.role && auth.user?.role !== to.meta.role) {
      return auth.isAdmin ? { name: 'admin.dashboard' } : { name: 'cashier.dashboard' }
    }
  }
})

export default router
