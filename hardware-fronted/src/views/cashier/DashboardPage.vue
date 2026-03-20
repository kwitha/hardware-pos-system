<template>
  <div class="min-h-screen bg-gray-50">

    <!-- Header -->
    <div class="bg-white border-b border-gray-200 px-6 py-5">
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-xl font-bold text-gray-900">My Dashboard</h1>
          <p class="text-sm text-gray-500 mt-0.5">Welcome back, {{ auth.user?.name }} 👋</p>
        </div>
        <div class="flex gap-2">
          <button v-for="r in ranges" :key="r.value" @click="setRange(r.value)"
            :class="['px-3 py-1.5 text-xs font-semibold rounded-lg transition-colors',
              range === r.value ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-500 hover:bg-gray-200']">
            {{ r.label }}
          </button>
        </div>
      </div>
    </div>

    <div class="px-6 py-6 space-y-6">

      <!-- Summary Cards -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div v-for="card in summaryCards" :key="card.label"
          class="bg-white rounded-2xl border border-gray-200 shadow-sm px-5 py-4">
          <div class="flex items-center justify-between mb-3">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ card.label }}</p>
            <div :class="['w-8 h-8 rounded-lg flex items-center justify-center', card.bg]">
              <svg class="w-4 h-4" :class="card.color" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="card.icon"/>
              </svg>
            </div>
          </div>
          <div v-if="loading" class="h-7 bg-gray-100 rounded animate-pulse w-3/4"></div>
          <p v-else class="text-2xl font-bold text-gray-900">{{ card.value }}</p>
        </div>
      </div>

      <!-- Recent Transactions -->
      <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
          <h3 class="text-sm font-bold text-gray-800">Recent Transactions</h3>
          <router-link to="/cashier/transactions"
            class="text-xs text-indigo-500 hover:text-indigo-700 font-medium transition-colors">
            View all →
          </router-link>
        </div>

        <div v-if="loading" class="p-6 space-y-3">
          <div v-for="i in 4" :key="i" class="h-12 bg-gray-50 rounded-xl animate-pulse"></div>
        </div>

        <div v-else-if="recentTransactions.length === 0" class="flex flex-col items-center justify-center py-12 text-center">
          <p class="text-gray-500 text-sm">No transactions yet.</p>
          <router-link to="/cashier/pos"
            class="mt-3 text-sm text-indigo-600 font-semibold hover:text-indigo-700">
            Start a sale →
          </router-link>
        </div>

        <table v-else class="w-full text-sm">
          <thead>
            <tr class="bg-gray-50 border-b border-gray-100">
              <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Receipt</th>
              <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Date</th>
              <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Items</th>
              <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Payment</th>
              <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Total</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-50">
            <tr v-for="tx in recentTransactions" :key="tx.id" class="hover:bg-gray-50 transition-colors">
              <td class="px-6 py-3">
                <span class="font-mono text-xs font-semibold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-md">
                  {{ tx.receipt_number }}
                </span>
              </td>
              <td class="px-6 py-3 text-gray-500 text-xs">{{ formatDate(tx.created_at) }}</td>
              <td class="px-6 py-3 text-gray-700">{{ tx.items?.length ?? 0 }} items</td>
              <td class="px-6 py-3">
                <span :class="['inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium border',
                  tx.payment_method === 'cash'  ? 'bg-emerald-50 text-emerald-700 border-emerald-200' :
                  tx.payment_method === 'mpesa' ? 'bg-green-50 text-green-700 border-green-200' :
                  'bg-blue-50 text-blue-700 border-blue-200']">
                  {{ tx.payment_method === 'mpesa' ? 'M-Pesa' : tx.payment_method.charAt(0).toUpperCase() + tx.payment_method.slice(1) }}
                </span>
              </td>
              <td class="px-6 py-3 text-right font-bold text-gray-900">
                KSh {{ Number(tx.total).toLocaleString('en-KE', { minimumFractionDigits: 2 }) }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import axios from 'axios'
import { useAuthStore } from '@/stores/auth.store'

const api = axios.create({
  baseURL: 'http://127.0.0.1:8000',
  headers: { Accept: 'application/json' },
})
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('auth_token')
  if (token) config.headers.Authorization = `Bearer ${token}`
  return config
})

const auth = useAuthStore()

const transactions = ref<any[]>([])
const loading      = ref(false)
const range        = ref('today')

const ranges = [
  { value: 'today', label: 'Today' },
  { value: 'week',  label: 'Week'  },
  { value: 'month', label: 'Month' },
]

const recentTransactions = computed(() => transactions.value.slice(0, 8))

const totalRevenue = computed(() =>
  transactions.value.filter(t => t.status === 'completed').reduce((s, t) => s + Number(t.total), 0)
)
const txCount = computed(() => transactions.value.filter(t => t.status === 'completed').length)
const avgOrder = computed(() => txCount.value > 0 ? totalRevenue.value / txCount.value : 0)
const totalItems = computed(() =>
  transactions.value.reduce((s, t) => s + (t.items?.length ?? 0), 0)
)

const summaryCards = computed(() => [
  {
    label: 'My Revenue', bg: 'bg-indigo-50', color: 'text-indigo-500',
    icon: 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
    value: `KSh ${totalRevenue.value.toLocaleString('en-KE', { minimumFractionDigits: 2 })}`,
  },
  {
    label: 'Transactions', bg: 'bg-emerald-50', color: 'text-emerald-500',
    icon: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
    value: txCount.value.toString(),
  },
  {
    label: 'Avg. Order', bg: 'bg-blue-50', color: 'text-blue-500',
    icon: 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
    value: `KSh ${avgOrder.value.toLocaleString('en-KE', { minimumFractionDigits: 2 })}`,
  },
  {
    label: 'Items Sold', bg: 'bg-violet-50', color: 'text-violet-500',
    icon: 'M20 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2zM16 3H8l-2 4h12l-2-4z',
    value: totalItems.value.toString(),
  },
])

function formatDate(dt: string) {
  return new Date(dt).toLocaleDateString('en-KE', { day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit' })
}

function dateParams() {
  const now = new Date()
  if (range.value === 'today') {
    return { date_from: now.toISOString().slice(0, 10), date_to: now.toISOString().slice(0, 10) }
  }
  if (range.value === 'week') {
    const start = new Date(now); start.setDate(now.getDate() - now.getDay())
    return { date_from: start.toISOString().slice(0, 10), date_to: now.toISOString().slice(0, 10) }
  }
  const start = new Date(now.getFullYear(), now.getMonth(), 1)
  return { date_from: start.toISOString().slice(0, 10), date_to: now.toISOString().slice(0, 10) }
}

async function fetchTransactions() {
  loading.value = true
  try {
    const { data } = await api.get('/api/transactions', { params: dateParams() })
    transactions.value = data
  } finally { loading.value = false }
}

function setRange(val: string) { range.value = val; fetchTransactions() }

onMounted(fetchTransactions)
</script>