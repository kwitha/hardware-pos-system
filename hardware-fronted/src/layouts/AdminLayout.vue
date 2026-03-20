<template>
  <div class="min-h-screen bg-gray-950 flex">

    <!-- Sidebar -->
    <aside :class="['fixed inset-y-0 left-0 z-50 flex flex-col bg-gray-900 border-r border-gray-800 transition-all duration-300',
      sidebarOpen ? 'w-64' : 'w-16']">

      <!-- Logo -->
      <div class="flex items-center gap-3 px-4 py-5 border-b border-gray-800">
        <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center flex-shrink-0">
          <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M9 7H6a2 2 0 00-2 2v9a2 2 0 002 2h12a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1-4H9m4 0a1 1 0 11-2 0 1 1 0 012 0zm-4 4h6"/>
          </svg>
        </div>
        <span v-if="sidebarOpen" class="text-white font-bold text-lg tracking-tight">SwiftPOS</span>
      </div>

      <!-- Nav Links -->
      <nav class="flex-1 py-4 space-y-1 px-2 overflow-y-auto">
        <router-link v-for="item in navItems" :key="item.name"
          :to="item.to"
          :class="['flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 group',
            $route.name === item.routeName
              ? 'bg-indigo-600 text-white'
              : 'text-gray-400 hover:text-white hover:bg-gray-800']">
          <component :is="item.icon" class="w-5 h-5 flex-shrink-0" />
          <span v-if="sidebarOpen">{{ item.name }}</span>
        </router-link>
      </nav>

      <!-- User + Logout -->
      <div class="border-t border-gray-800 p-3">
        <div v-if="sidebarOpen" class="flex items-center gap-3 px-2 py-2 mb-2">
          <div class="w-8 h-8 rounded-full bg-violet-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
            {{ auth.user?.name?.charAt(0).toUpperCase() }}
          </div>
          <div class="overflow-hidden">
            <p class="text-white text-sm font-medium truncate">{{ auth.user?.name }}</p>
            <p class="text-gray-500 text-xs truncate">Administrator</p>
          </div>
        </div>
        <button @click="handleLogout"
          :class="['w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-red-400 hover:text-red-300 hover:bg-red-950 transition-all duration-200',
            !sidebarOpen && 'justify-center']">
          <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
          </svg>
          <span v-if="sidebarOpen">Logout</span>
        </button>
      </div>
    </aside>

    <!-- Main Content -->
    <div :class="['flex-1 flex flex-col transition-all duration-300', sidebarOpen ? 'ml-64' : 'ml-16']">

      <!-- Top Bar -->
      <header class="sticky top-0 z-40 bg-gray-950 border-b border-gray-800 px-6 py-4 flex items-center gap-4">
        <button @click="sidebarOpen = !sidebarOpen"
          class="text-gray-400 hover:text-white transition-colors">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>
        <h2 class="text-white font-semibold text-lg">{{ pageTitle }}</h2>
        <div class="ml-auto flex items-center gap-3">
          <span class="text-gray-500 text-sm">{{ currentDate }}</span>
        </div>
      </header>

      <!-- Page Content -->
      <main class="flex-1 p-6 overflow-y-auto">
        <router-view />
      </main>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/auth.store'

// Icon components inline
import {
  HomeIcon,
  CubeIcon,
  UsersIcon,
  ClipboardDocumentListIcon,
  ChartBarIcon,
} from '@heroicons/vue/24/outline'

const auth   = useAuthStore()
const router = useRouter()
const route  = useRoute()

const sidebarOpen = ref(true)

const navItems = [
  { name: 'Dashboard',    to: { name: 'admin.dashboard' },    routeName: 'admin.dashboard',    icon: HomeIcon },
  { name: 'Products',     to: { name: 'admin.products' },     routeName: 'admin.products',     icon: CubeIcon },
  { name: 'Cashiers',     to: { name: 'admin.cashiers' },     routeName: 'admin.cashiers',     icon: UsersIcon },
  { name: 'Transactions', to: { name: 'admin.transactions' }, routeName: 'admin.transactions', icon: ClipboardDocumentListIcon },
  { name: 'Reports',      to: { name: 'admin.reports' },      routeName: 'admin.reports',      icon: ChartBarIcon },
]

const pageTitle = computed(() => {
  const item = navItems.find(i => i.routeName === route.name)
  return item?.name ?? 'Dashboard'
})

const currentDate = computed(() =>
  new Date().toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })
)

async function handleLogout() {
  await auth.logout()
  router.push({ name: 'login' })
}
</script>