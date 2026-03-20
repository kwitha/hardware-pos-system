<template>
  <div class="min-h-screen bg-gray-50">

    <!-- Page Header -->
    <div class="bg-white border-b border-gray-200 px-6 py-5">
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-xl font-bold text-gray-900 tracking-tight">Transactions</h1>
          <p class="text-sm text-gray-500 mt-0.5">View and track all sales transactions</p>
        </div>
        <!-- Summary badges -->
        <div class="flex items-center gap-3">
          <div class="text-right">
            <p class="text-xs text-gray-400">Total Sales</p>
            <p class="text-lg font-bold text-gray-900">
              KSh {{ totalSales.toLocaleString('en-KE', { minimumFractionDigits: 2 }) }}
            </p>
          </div>
          <div class="w-px h-10 bg-gray-200"></div>
          <div class="text-right">
            <p class="text-xs text-gray-400">Transactions</p>
            <p class="text-lg font-bold text-indigo-600">{{ filteredTransactions.length }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Filters -->
    <div class="px-6 py-4 flex flex-wrap gap-3 items-center bg-white border-b border-gray-100">
      <!-- Search -->
      <div class="relative flex-1 min-w-[200px] max-w-xs">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
        </svg>
        <input v-model="search" type="text" placeholder="Search receipt #…"
          class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-gray-50"/>
      </div>

      <!-- Date From -->
      <input v-model="dateFrom" type="date"
        class="text-sm border border-gray-200 rounded-lg px-3 py-2 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-gray-700"/>

      <!-- Date To -->
      <input v-model="dateTo" type="date"
        class="text-sm border border-gray-200 rounded-lg px-3 py-2 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-gray-700"/>

      <!-- Cashier filter (admin only) -->
      <select v-if="isAdmin" v-model="filterCashier"
        class="text-sm border border-gray-200 rounded-lg px-3 py-2 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-gray-700">
        <option value="">All Cashiers</option>
        <option v-for="c in cashiers" :key="c.id" :value="c.id">{{ c.name }}</option>
      </select>

      <!-- Payment method -->
      <select v-model="filterPayment"
        class="text-sm border border-gray-200 rounded-lg px-3 py-2 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-gray-700">
        <option value="">All Payments</option>
        <option value="cash">Cash</option>
        <option value="card">Card</option>
        <option value="mpesa">M-Pesa</option>
      </select>

      <!-- Clear filters -->
      <button v-if="hasFilters" @click="clearFilters"
        class="text-xs text-indigo-500 hover:text-indigo-700 font-medium transition-colors">
        Clear filters
      </button>

      <span class="ml-auto text-xs text-gray-400">{{ filteredTransactions.length }} results</span>
    </div>

    <!-- Table -->
    <div class="px-6 py-6">
      <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        <!-- Loading -->
        <div v-if="loading" class="flex items-center justify-center py-20">
          <svg class="w-6 h-6 animate-spin text-indigo-500" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
          </svg>
          <span class="ml-3 text-sm text-gray-500">Loading transactions…</span>
        </div>

        <!-- Empty -->
        <div v-else-if="filteredTransactions.length === 0" class="flex flex-col items-center justify-center py-20 text-center">
          <div class="w-14 h-14 rounded-2xl bg-gray-100 flex items-center justify-center mb-4">
            <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
          </div>
          <p class="text-gray-700 font-semibold">No transactions found</p>
          <p class="text-sm text-gray-400 mt-1">Try adjusting your filters.</p>
        </div>

        <!-- Table -->
        <table v-else class="w-full text-sm">
          <thead>
            <tr class="border-b border-gray-100 bg-gray-50">
              <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Receipt #</th>
              <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Date & Time</th>
              <th v-if="isAdmin" class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Cashier</th>
              <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Items</th>
              <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Payment</th>
              <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Total</th>
              <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
              <th class="px-4 py-3"></th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-50">
            <tr v-for="tx in filteredTransactions" :key="tx.id"
              class="hover:bg-gray-50 transition-colors cursor-pointer group"
              @click="viewTransaction(tx)">

              <!-- Receipt # -->
              <td class="px-4 py-3">
                <span class="font-mono text-xs font-semibold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-md">
                  {{ tx.receipt_number }}
                </span>
              </td>

              <!-- Date -->
              <td class="px-4 py-3 text-gray-500 text-xs">
                <p>{{ formatDate(tx.created_at) }}</p>
                <p class="text-gray-400">{{ formatTime(tx.created_at) }}</p>
              </td>

              <!-- Cashier (admin only) -->
              <td v-if="isAdmin" class="px-4 py-3">
                <div class="flex items-center gap-2">
                  <div class="w-6 h-6 rounded-full bg-indigo-100 flex items-center justify-center flex-shrink-0">
                    <span class="text-xs font-bold text-indigo-600">{{ initials(tx.cashier?.name ?? '?') }}</span>
                  </div>
                  <span class="text-gray-700 text-xs">{{ tx.cashier?.name ?? '—' }}</span>
                </div>
              </td>

              <!-- Items count -->
              <td class="px-4 py-3">
                <span class="text-gray-700 font-medium">{{ tx.items?.length ?? 0 }}</span>
                <span class="text-gray-400 text-xs ml-1">{{ (tx.items?.length ?? 0) === 1 ? 'item' : 'items' }}</span>
              </td>

              <!-- Payment method -->
              <td class="px-4 py-3">
                <span :class="['inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-xs font-medium border',
                  tx.payment_method === 'cash'  ? 'bg-emerald-50 text-emerald-700 border-emerald-200' :
                  tx.payment_method === 'mpesa' ? 'bg-green-50 text-green-700 border-green-200' :
                  'bg-blue-50 text-blue-700 border-blue-200']">
                  {{ paymentLabel(tx.payment_method) }}
                </span>
              </td>

              <!-- Total -->
              <td class="px-4 py-3 text-right font-bold text-gray-900">
                KSh {{ Number(tx.total).toLocaleString('en-KE', { minimumFractionDigits: 2 }) }}
              </td>

              <!-- Status -->
              <td class="px-4 py-3 text-center">
                <span :class="['inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold',
                  tx.status === 'completed'
                    ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                    : 'bg-red-50 text-red-600 border border-red-200']">
                  <span class="w-1.5 h-1.5 rounded-full mr-1.5"
                    :class="tx.status === 'completed' ? 'bg-emerald-500' : 'bg-red-400'"></span>
                  {{ tx.status.charAt(0).toUpperCase() + tx.status.slice(1) }}
                </span>
              </td>

              <!-- View -->
              <td class="px-4 py-3">
                <div class="flex justify-end opacity-0 group-hover:opacity-100 transition-opacity">
                  <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                  </svg>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- ─── TRANSACTION DETAIL SLIDE-OVER ─── -->
    <Teleport to="body">
      <Transition name="overlay">
        <div v-if="detailOpen" class="fixed inset-0 bg-black/40 z-40 backdrop-blur-sm" @click="detailOpen = false"/>
      </Transition>
      <Transition name="slideover">
        <div v-if="detailOpen" class="fixed top-0 right-0 h-full w-full max-w-lg bg-white z-50 shadow-2xl flex flex-col">

          <!-- Header -->
          <div class="flex items-center justify-between px-6 py-5 bg-gray-950 border-b border-gray-800">
            <div>
              <p class="text-xs text-gray-400 uppercase tracking-widest font-semibold">Receipt</p>
              <h2 class="text-lg font-bold text-white font-mono">{{ selectedTx?.receipt_number }}</h2>
            </div>
            <button @click="detailOpen = false" class="p-2 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800 transition-colors">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>

          <!-- Loading detail -->
          <div v-if="loadingDetail" class="flex-1 flex items-center justify-center">
            <svg class="w-6 h-6 animate-spin text-indigo-500" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
            </svg>
          </div>

          <div v-else-if="selectedTx" class="flex-1 overflow-y-auto">

            <!-- Meta info -->
            <div class="px-6 py-5 grid grid-cols-2 gap-4 border-b border-gray-100">
              <div>
                <p class="text-xs text-gray-400 mb-1">Date & Time</p>
                <p class="text-sm font-semibold text-gray-800">{{ formatDate(selectedTx.created_at) }}</p>
                <p class="text-xs text-gray-500">{{ formatTime(selectedTx.created_at) }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-400 mb-1">Cashier</p>
                <p class="text-sm font-semibold text-gray-800">{{ selectedTx.cashier?.name ?? '—' }}</p>
                <p class="text-xs text-gray-500">{{ selectedTx.cashier?.email ?? '' }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-400 mb-1">Payment Method</p>
                <span :class="['inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium border',
                  selectedTx.payment_method === 'cash'  ? 'bg-emerald-50 text-emerald-700 border-emerald-200' :
                  selectedTx.payment_method === 'mpesa' ? 'bg-green-50 text-green-700 border-green-200' :
                  'bg-blue-50 text-blue-700 border-blue-200']">
                  {{ paymentLabel(selectedTx.payment_method) }}
                </span>
              </div>
              <div>
                <p class="text-xs text-gray-400 mb-1">Status</p>
                <span :class="['inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold',
                  selectedTx.status === 'completed'
                    ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                    : 'bg-red-50 text-red-600 border border-red-200']">
                  <span class="w-1.5 h-1.5 rounded-full mr-1.5"
                    :class="selectedTx.status === 'completed' ? 'bg-emerald-500' : 'bg-red-400'"></span>
                  {{ selectedTx.status.charAt(0).toUpperCase() + selectedTx.status.slice(1) }}
                </span>
              </div>
            </div>

            <!-- Items -->
            <div class="px-6 py-5">
              <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Items Sold</p>
              <div class="space-y-2">
                <div v-for="item in selectedTx.items" :key="item.id"
                  class="flex items-center justify-between py-2.5 px-3 bg-gray-50 rounded-xl border border-gray-100">
                  <div class="flex-1">
                    <p class="text-sm font-semibold text-gray-800">{{ item.product_name }}</p>
                    <p class="text-xs text-gray-400">
                      KSh {{ Number(item.unit_price).toLocaleString('en-KE', { minimumFractionDigits: 2 }) }} × {{ item.quantity }}
                    </p>
                  </div>
                  <p class="text-sm font-bold text-gray-900">
                    KSh {{ Number(item.subtotal).toLocaleString('en-KE', { minimumFractionDigits: 2 }) }}
                  </p>
                </div>
              </div>
            </div>

            <!-- Totals -->
            <div class="mx-6 mb-6 rounded-2xl border border-gray-200 overflow-hidden">
              <div class="divide-y divide-gray-100">
                <div class="flex justify-between px-4 py-3 text-sm">
                  <span class="text-gray-500">Subtotal</span>
                  <span class="font-medium text-gray-800">KSh {{ Number(selectedTx.subtotal).toLocaleString('en-KE', { minimumFractionDigits: 2 }) }}</span>
                </div>
                <div class="flex justify-between px-4 py-3 text-sm">
                  <span class="text-gray-500">Tax ({{ selectedTx.tax_rate }}% VAT)</span>
                  <span class="font-medium text-gray-800">KSh {{ Number(selectedTx.tax_amount).toLocaleString('en-KE', { minimumFractionDigits: 2 }) }}</span>
                </div>
                <div class="flex justify-between px-4 py-3 bg-gray-950">
                  <span class="text-sm font-bold text-white">Total</span>
                  <span class="text-sm font-bold text-white">KSh {{ Number(selectedTx.total).toLocaleString('en-KE', { minimumFractionDigits: 2 }) }}</span>
                </div>
                <div class="flex justify-between px-4 py-3 text-sm">
                  <span class="text-gray-500">Amount Paid</span>
                  <span class="font-medium text-gray-800">KSh {{ Number(selectedTx.amount_paid).toLocaleString('en-KE', { minimumFractionDigits: 2 }) }}</span>
                </div>
                <div class="flex justify-between px-4 py-3 text-sm">
                  <span class="text-gray-500">Change Given</span>
                  <span class="font-medium text-emerald-600">KSh {{ Number(selectedTx.change_given).toLocaleString('en-KE', { minimumFractionDigits: 2 }) }}</span>
                </div>
              </div>
            </div>

            <!-- Notes -->
            <div v-if="selectedTx.notes" class="px-6 pb-6">
              <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Notes</p>
              <p class="text-sm text-gray-600 bg-gray-50 rounded-xl px-4 py-3 border border-gray-100">{{ selectedTx.notes }}</p>
            </div>
          </div>
        </div>
      </Transition>
    </Teleport>

  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import axios from 'axios'
import { useAuthStore } from '@/stores/auth.store'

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

// ── Auth ──────────────────────────────────────────────────────
const auth    = useAuthStore()
const isAdmin = computed(() => auth.isAdmin)

// ── Types ─────────────────────────────────────────────────────
interface TransactionItem {
  id: number; product_name: string
  unit_price: string; quantity: number; subtotal: string
}
interface Transaction {
  id: number; receipt_number: string
  cashier: { id: number; name: string; email: string } | null
  items: TransactionItem[]
  subtotal: string; tax_rate: string; tax_amount: string
  total: string; amount_paid: string; change_given: string
  payment_method: string; status: string
  notes: string | null; created_at: string
}
interface Cashier { id: number; name: string }

// ── State ─────────────────────────────────────────────────────
const transactions  = ref<Transaction[]>([])
const cashiers      = ref<Cashier[]>([])
const loading       = ref(false)
const detailOpen    = ref(false)
const loadingDetail = ref(false)
const selectedTx    = ref<Transaction | null>(null)

// Filters
const search        = ref('')
const dateFrom      = ref('')
const dateTo        = ref('')
const filterCashier = ref<number | ''>('')
const filterPayment = ref('')

// ── Computed ──────────────────────────────────────────────────
const hasFilters = computed(() =>
  search.value || dateFrom.value || dateTo.value ||
  filterCashier.value !== '' || filterPayment.value
)

const totalSales = computed(() =>
  filteredTransactions.value
    .filter(t => t.status === 'completed')
    .reduce((sum, t) => sum + Number(t.total), 0)
)

const filteredTransactions = computed(() => {
  let list = transactions.value
  if (search.value.trim()) {
    const q = search.value.toLowerCase()
    list = list.filter(t => t.receipt_number.toLowerCase().includes(q))
  }
  if (filterCashier.value !== '') list = list.filter(t => t.cashier?.id === filterCashier.value)
  if (filterPayment.value) list = list.filter(t => t.payment_method === filterPayment.value)
  if (dateFrom.value) list = list.filter(t => t.created_at.slice(0, 10) >= dateFrom.value)
  if (dateTo.value)   list = list.filter(t => t.created_at.slice(0, 10) <= dateTo.value)
  return list
})

// ── Helpers ───────────────────────────────────────────────────
function initials(name: string) {
  return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2)
}
function formatDate(dt: string) {
  return new Date(dt).toLocaleDateString('en-KE', { day: 'numeric', month: 'short', year: 'numeric' })
}
function formatTime(dt: string) {
  return new Date(dt).toLocaleTimeString('en-KE', { hour: '2-digit', minute: '2-digit' })
}
function paymentLabel(method: string) {
  return method === 'mpesa' ? 'M-Pesa' : method.charAt(0).toUpperCase() + method.slice(1)
}
function clearFilters() {
  search.value = ''; dateFrom.value = ''; dateTo.value = ''
  filterCashier.value = ''; filterPayment.value = ''
}

// ── Fetch ─────────────────────────────────────────────────────
async function fetchTransactions() {
  loading.value = true
  try {
    const { data } = await api.get('/api/transactions')
    transactions.value = data
  } finally {
    loading.value = false
  }
}

async function fetchCashiers() {
  if (!isAdmin.value) return
  try {
    const { data } = await api.get('/api/cashiers')
    cashiers.value = data
  } catch {}
}

// ── View Detail ───────────────────────────────────────────────
async function viewTransaction(tx: Transaction) {
  detailOpen.value = true
  loadingDetail.value = true
  selectedTx.value = tx
  try {
    const { data } = await api.get(`/api/transactions/${tx.id}`)
    selectedTx.value = data
  } finally {
    loadingDetail.value = false
  }
}

// ── Init ──────────────────────────────────────────────────────
onMounted(() => {
  fetchTransactions()
  fetchCashiers()
})
</script>

<style scoped>
.slideover-enter-active, .slideover-leave-active { transition: transform 0.3s cubic-bezier(0.4,0,0.2,1); }
.slideover-enter-from, .slideover-leave-to { transform: translateX(100%); }
.overlay-enter-active, .overlay-leave-active { transition: opacity 0.25s ease; }
.overlay-enter-from, .overlay-leave-to { opacity: 0; }
</style>