<template>
  <div class="space-y-6">

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">
      <div v-for="stat in stats" :key="stat.label"
        class="bg-gray-900 border border-gray-800 rounded-2xl p-5">
        <div class="flex items-center justify-between mb-3">
          <span class="text-gray-400 text-sm font-medium">{{ stat.label }}</span>
          <div :class="['w-9 h-9 rounded-xl flex items-center justify-center', stat.iconBg]">
            <component :is="stat.icon" class="w-5 h-5 text-white" />
          </div>
        </div>
        <p class="text-2xl font-bold text-white">{{ stat.value }}</p>
        <p class="text-xs mt-1" :class="stat.changePositive ? 'text-emerald-400' : 'text-red-400'">
          {{ stat.change }} vs last month
        </p>
      </div>
    </div>

    <!-- Recent Transactions -->
    <div class="bg-gray-900 border border-gray-800 rounded-2xl p-6">
      <h3 class="text-white font-semibold mb-4">Recent Transactions</h3>
      <div class="text-center py-12 text-gray-600">
        <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
        <p class="text-sm">No transactions yet</p>
      </div>
    </div>

  </div>
</template>

<script setup lang="ts">
import {
  CurrencyDollarIcon,
  ShoppingCartIcon,
  CubeIcon,
  UsersIcon,
} from '@heroicons/vue/24/outline'

const stats = [
  {
    label: "Today's Sales",
    value: 'KSh 0',
    change: '+0%',
    changePositive: true,
    icon: CurrencyDollarIcon,
    iconBg: 'bg-indigo-600',
  },
  {
    label: 'Transactions',
    value: '0',
    change: '+0%',
    changePositive: true,
    icon: ShoppingCartIcon,
    iconBg: 'bg-emerald-600',
  },
  {
    label: 'Products',
    value: '0',
    change: '+0%',
    changePositive: true,
    icon: CubeIcon,
    iconBg: 'bg-violet-600',
  },
  {
    label: 'Cashiers',
    value: '0',
    change: '+0%',
    changePositive: true,
    icon: UsersIcon,
    iconBg: 'bg-amber-600',
  },
]
</script>