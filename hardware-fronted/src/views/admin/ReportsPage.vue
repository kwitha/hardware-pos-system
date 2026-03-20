<template>
  <div class="min-h-screen bg-gray-50">

    <!-- Page Header -->
    <div class="bg-white border-b border-gray-200 px-6 py-5">
      <div class="flex items-center justify-between flex-wrap gap-4">
        <div>
          <h1 class="text-xl font-bold text-gray-900 tracking-tight">Reports</h1>
          <p class="text-sm text-gray-500 mt-0.5">Sales analytics and business insights</p>
        </div>

        <!-- Date Range Filters -->
        <div class="flex items-center gap-2 flex-wrap">
          <div class="flex bg-gray-100 rounded-xl p-1 gap-1">
            <button v-for="r in ranges" :key="r.value" @click="setRange(r.value)"
              :class="['px-3 py-1.5 text-xs font-semibold rounded-lg transition-colors',
                range === r.value
                  ? 'bg-white text-indigo-600 shadow-sm'
                  : 'text-gray-500 hover:text-gray-700']">
              {{ r.label }}
            </button>
          </div>

          <!-- Custom date range -->
          <template v-if="range === 'custom'">
            <input v-model="dateFrom" type="date"
              class="text-sm border border-gray-200 rounded-lg px-3 py-1.5 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 text-gray-700"/>
            <span class="text-gray-400 text-sm">to</span>
            <input v-model="dateTo" type="date"
              class="text-sm border border-gray-200 rounded-lg px-3 py-1.5 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 text-gray-700"/>
            <button @click="fetchAll"
              class="px-3 py-1.5 text-xs font-semibold bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors">
              Apply
            </button>
          </template>
        </div>
      </div>
    </div>

    <div class="px-6 py-6 space-y-6">

      <!-- ── SUMMARY CARDS ── -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div v-for="card in summaryCards" :key="card.label"
          class="bg-white rounded-2xl border border-gray-200 shadow-sm px-5 py-4">
          <div class="flex items-center justify-between mb-3">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ card.label }}</p>
            <div :class="['w-8 h-8 rounded-lg flex items-center justify-center', card.bg]">
              <svg class="w-4 h-4" :class="card.iconColor" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="card.icon"/>
              </svg>
            </div>
          </div>
          <div v-if="loadingSummary" class="h-7 bg-gray-100 rounded animate-pulse w-3/4"></div>
          <p v-else class="text-2xl font-bold text-gray-900">{{ card.value }}</p>
        </div>
      </div>

      <!-- ── SALES CHART + BY CASHIER ── -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Daily Sales Chart -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
          <div class="flex items-center justify-between mb-5">
            <h3 class="text-sm font-bold text-gray-800">Sales Over Time</h3>
            <span class="text-xs text-gray-400">{{ rangeLabel }}</span>
          </div>
          <div v-if="loadingSummary" class="h-48 bg-gray-50 rounded-xl animate-pulse"></div>
          <div v-else-if="summary.daily_sales?.length === 0" class="h-48 flex items-center justify-center text-sm text-gray-400">
            No sales data for this period
          </div>
          <canvas v-else ref="salesChartRef" class="w-full" style="max-height:220px"></canvas>
        </div>

        <!-- Sales by Cashier -->
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
          <h3 class="text-sm font-bold text-gray-800 mb-5">Sales by Cashier</h3>
          <div v-if="loadingCashier" class="space-y-3">
            <div v-for="i in 3" :key="i" class="h-10 bg-gray-50 rounded-xl animate-pulse"></div>
          </div>
          <div v-else-if="cashierData.length === 0" class="h-32 flex items-center justify-center text-sm text-gray-400">
            No data for this period
          </div>
          <div v-else class="space-y-3">
            <div v-for="(c, i) in cashierData" :key="i">
              <div class="flex items-center justify-between mb-1">
                <div class="flex items-center gap-2">
                  <div class="w-6 h-6 rounded-full bg-indigo-100 flex items-center justify-center">
                    <span class="text-xs font-bold text-indigo-600">{{ initials(c.cashier_name) }}</span>
                  </div>
                  <span class="text-xs font-semibold text-gray-700">{{ c.cashier_name }}</span>
                </div>
                <span class="text-xs font-bold text-gray-900">
                  KSh {{ Number(c.total_revenue).toLocaleString('en-KE', { minimumFractionDigits: 0 }) }}
                </span>
              </div>
              <div class="w-full bg-gray-100 rounded-full h-1.5">
                <div class="bg-indigo-500 h-1.5 rounded-full transition-all duration-500"
                  :style="{ width: cashierBarWidth(c.total_revenue) }"></div>
              </div>
              <p class="text-xs text-gray-400 mt-0.5">{{ c.transaction_count }} transactions</p>
            </div>
          </div>
        </div>
      </div>

      <!-- ── TOP PRODUCTS + CATEGORY PIE ── -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Top Products -->
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
          <h3 class="text-sm font-bold text-gray-800 mb-5">Top Selling Products</h3>
          <div v-if="loadingProducts" class="space-y-3">
            <div v-for="i in 5" :key="i" class="h-10 bg-gray-50 rounded-xl animate-pulse"></div>
          </div>
          <div v-else-if="topProducts.length === 0" class="h-32 flex items-center justify-center text-sm text-gray-400">
            No sales data for this period
          </div>
          <div v-else class="space-y-2">
            <div v-for="(p, i) in topProducts" :key="i"
              class="flex items-center gap-3 py-2.5 px-3 rounded-xl hover:bg-gray-50 transition-colors">
              <span :class="['w-6 h-6 rounded-lg flex items-center justify-center text-xs font-bold flex-shrink-0',
                i === 0 ? 'bg-yellow-100 text-yellow-700' :
                i === 1 ? 'bg-gray-100 text-gray-600' :
                i === 2 ? 'bg-orange-100 text-orange-600' :
                'bg-gray-50 text-gray-400']">
                {{ i + 1 }}
              </span>
              <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-gray-800 truncate">{{ p.product_name }}</p>
                <p class="text-xs text-gray-400">{{ p.total_quantity }} units sold</p>
              </div>
              <p class="text-sm font-bold text-gray-900 flex-shrink-0">
                KSh {{ Number(p.total_revenue).toLocaleString('en-KE', { minimumFractionDigits: 0 }) }}
              </p>
            </div>
          </div>
        </div>

        <!-- Sales by Category -->
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
          <h3 class="text-sm font-bold text-gray-800 mb-5">Sales by Category</h3>
          <div v-if="loadingCategory" class="h-48 bg-gray-50 rounded-xl animate-pulse"></div>
          <div v-else-if="categoryData.length === 0" class="h-48 flex items-center justify-center text-sm text-gray-400">
            No data for this period
          </div>
          <div v-else class="flex items-center gap-6">
            <canvas ref="categoryChartRef" style="max-width:160px; max-height:160px"></canvas>
            <div class="flex-1 space-y-2">
              <div v-for="(c, i) in categoryData" :key="i" class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full flex-shrink-0"
                  :style="{ backgroundColor: categoryColors[i % categoryColors.length] }"></span>
                <span class="text-xs text-gray-600 flex-1 truncate">{{ c.category_name }}</span>
                <span class="text-xs font-bold text-gray-800">
                  KSh {{ Number(c.total_revenue).toLocaleString('en-KE', { minimumFractionDigits: 0 }) }}
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ── LOW STOCK ALERTS ── -->
      <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
          <div class="flex items-center gap-2">
            <div class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></div>
            <h3 class="text-sm font-bold text-gray-800">Low Stock Alerts</h3>
          </div>
          <span v-if="lowStockItems.length > 0"
            class="text-xs font-semibold bg-red-50 text-red-600 border border-red-200 px-2 py-0.5 rounded-full">
            {{ lowStockItems.length }} items
          </span>
        </div>

        <div v-if="loadingLowStock" class="p-6 space-y-3">
          <div v-for="i in 3" :key="i" class="h-10 bg-gray-50 rounded-xl animate-pulse"></div>
        </div>

        <div v-else-if="lowStockItems.length === 0" class="flex flex-col items-center justify-center py-12 text-center">
          <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center mb-3">
            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
          </div>
          <p class="text-sm font-semibold text-gray-700">All products well stocked</p>
          <p class="text-xs text-gray-400 mt-1">No items are below their threshold.</p>
        </div>

        <table v-else class="w-full text-sm">
          <thead>
            <tr class="border-b border-gray-50 bg-gray-50">
              <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Product</th>
              <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Category</th>
              <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">SKU</th>
              <th class="text-center px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Stock</th>
              <th class="text-center px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Threshold</th>
              <th class="text-center px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Urgency</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-50">
            <tr v-for="item in lowStockItems" :key="item.id" class="hover:bg-gray-50 transition-colors">
              <td class="px-6 py-3 font-semibold text-gray-900">{{ item.name }}</td>
              <td class="px-6 py-3 text-gray-500 text-xs">{{ item.category ?? '—' }}</td>
              <td class="px-6 py-3 font-mono text-xs text-gray-400">{{ item.sku ?? '—' }}</td>
              <td class="px-6 py-3 text-center">
                <span class="font-bold text-red-500">{{ item.stock }}</span>
              </td>
              <td class="px-6 py-3 text-center text-gray-500">{{ item.low_stock_threshold }}</td>
              <td class="px-6 py-3 text-center">
                <span :class="['inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold',
                  item.stock === 0
                    ? 'bg-red-100 text-red-700 border border-red-200'
                    : item.stock <= item.low_stock_threshold / 2
                    ? 'bg-orange-50 text-orange-700 border border-orange-200'
                    : 'bg-yellow-50 text-yellow-700 border border-yellow-200']">
                  {{ item.stock === 0 ? 'Out of stock' : item.stock <= item.low_stock_threshold / 2 ? 'Critical' : 'Low' }}
                </span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, watch, nextTick } from 'vue'
import axios from 'axios'
import Chart from 'chart.js/auto'

// ── API ───────────────────────────────────────────────────────
const api = axios.create({
  baseURL: 'http://127.0.0.1:8000',
  headers: { Accept: 'application/json' },
})
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('auth_token')
  if (token) config.headers.Authorization = `Bearer ${token}`
  return config
})

// ── Types ─────────────────────────────────────────────────────
interface Summary {
  total_revenue: number; total_tax: number
  transaction_count: number; average_order: number
  daily_sales: { date: string; total: number; count: number }[]
}

// ── State ─────────────────────────────────────────────────────
const range    = ref('today')
const dateFrom = ref('')
const dateTo   = ref('')

const summary      = ref<Summary>({ total_revenue: 0, total_tax: 0, transaction_count: 0, average_order: 0, daily_sales: [] })
const topProducts  = ref<any[]>([])
const cashierData  = ref<any[]>([])
const categoryData = ref<any[]>([])
const lowStockItems = ref<any[]>([])

const loadingSummary  = ref(false)
const loadingProducts = ref(false)
const loadingCashier  = ref(false)
const loadingCategory = ref(false)
const loadingLowStock = ref(false)

const salesChartRef    = ref<HTMLCanvasElement | null>(null)
const categoryChartRef = ref<HTMLCanvasElement | null>(null)
let salesChart: Chart | null    = null
let categoryChart: Chart | null = null

const categoryColors = ['#6366f1','#10b981','#f59e0b','#3b82f6','#ec4899','#8b5cf6','#14b8a6','#f97316']

// ── Ranges ────────────────────────────────────────────────────
const ranges = [
  { value: 'today', label: 'Today' },
  { value: 'week',  label: 'This Week' },
  { value: 'month', label: 'This Month' },
  { value: 'custom', label: 'Custom' },
]
const rangeLabel = computed(() => ranges.find(r => r.value === range.value)?.label ?? '')

function setRange(val: string) {
  range.value = val
  if (val !== 'custom') fetchAll()
}

// ── Summary Cards ─────────────────────────────────────────────
const summaryCards = computed(() => [
  {
    label: 'Total Revenue', bg: 'bg-indigo-50', iconColor: 'text-indigo-500',
    icon: 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
    value: `KSh ${Number(summary.value.total_revenue).toLocaleString('en-KE', { minimumFractionDigits: 2 })}`,
  },
  {
    label: 'Transactions', bg: 'bg-emerald-50', iconColor: 'text-emerald-500',
    icon: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
    value: summary.value.transaction_count.toLocaleString(),
  },
  {
    label: 'Average Order', bg: 'bg-blue-50', iconColor: 'text-blue-500',
    icon: 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
    value: `KSh ${Number(summary.value.average_order).toLocaleString('en-KE', { minimumFractionDigits: 2 })}`,
  },
  {
    label: 'Total Tax (VAT)', bg: 'bg-violet-50', iconColor: 'text-violet-500',
    icon: 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z',
    value: `KSh ${Number(summary.value.total_tax).toLocaleString('en-KE', { minimumFractionDigits: 2 })}`,
  },
])

// ── Helpers ───────────────────────────────────────────────────
function initials(name: string) {
  return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2)
}
function cashierBarWidth(revenue: number) {
  const max = Math.max(...cashierData.value.map(c => Number(c.total_revenue)))
  return max > 0 ? `${(Number(revenue) / max) * 100}%` : '0%'
}
function params() {
  const p: Record<string, string> = { range: range.value }
  if (range.value === 'custom') {
    if (dateFrom.value) p.date_from = dateFrom.value
    if (dateTo.value)   p.date_to   = dateTo.value
  }
  return p
}

// ── Charts ────────────────────────────────────────────────────
function renderSalesChart() {
  nextTick(() => {
    if (!salesChartRef.value || !summary.value.daily_sales?.length) return
    salesChart?.destroy()
    salesChart = new Chart(salesChartRef.value, {
      type: 'bar',
      data: {
        labels: summary.value.daily_sales.map(d => d.date),
        datasets: [{
          label: 'Revenue (KSh)',
          data: summary.value.daily_sales.map(d => d.total),
          backgroundColor: 'rgba(99,102,241,0.15)',
          borderColor: '#6366f1',
          borderWidth: 2,
          borderRadius: 6,
        }],
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
          x: { grid: { display: false }, ticks: { font: { size: 11 } } },
          y: { grid: { color: '#f3f4f6' }, ticks: { font: { size: 11 } } },
        },
      },
    })
  })
}

function renderCategoryChart() {
  nextTick(() => {
    if (!categoryChartRef.value || !categoryData.value.length) return
    categoryChart?.destroy()
    categoryChart = new Chart(categoryChartRef.value, {
      type: 'doughnut',
      data: {
        labels: categoryData.value.map(c => c.category_name),
        datasets: [{
          data: categoryData.value.map(c => c.total_revenue),
          backgroundColor: categoryColors,
          borderWidth: 2,
          borderColor: '#fff',
        }],
      },
      options: {
        responsive: true,
        cutout: '65%',
        plugins: { legend: { display: false } },
      },
    })
  })
}

// ── Fetch ─────────────────────────────────────────────────────
async function fetchSummary() {
  loadingSummary.value = true
  try {
    const { data } = await api.get('/api/reports/summary', { params: params() })
    summary.value = data
    renderSalesChart()
  } finally { loadingSummary.value = false }
}

async function fetchTopProducts() {
  loadingProducts.value = true
  try {
    const { data } = await api.get('/api/reports/top-products', { params: params() })
    topProducts.value = data
  } finally { loadingProducts.value = false }
}

async function fetchCashier() {
  loadingCashier.value = true
  try {
    const { data } = await api.get('/api/reports/by-cashier', { params: params() })
    cashierData.value = data
  } finally { loadingCashier.value = false }
}

async function fetchCategory() {
  loadingCategory.value = true
  try {
    const { data } = await api.get('/api/reports/by-category', { params: params() })
    categoryData.value = data
    renderCategoryChart()
  } finally { loadingCategory.value = false }
}

async function fetchLowStock() {
  loadingLowStock.value = true
  try {
    const { data } = await api.get('/api/reports/low-stock')
    lowStockItems.value = data
  } finally { loadingLowStock.value = false }
}

async function fetchAll() {
  await Promise.all([
    fetchSummary(),
    fetchTopProducts(),
    fetchCashier(),
    fetchCategory(),
    fetchLowStock(),
  ])
}

onMounted(fetchAll)
</script>