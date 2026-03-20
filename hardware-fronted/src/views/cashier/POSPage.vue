<template>
  <div class="min-h-screen bg-gray-50">

    <!-- Header -->
    <div class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
      <div>
        <h1 class="text-xl font-bold text-gray-900">Point of Sale</h1>
        <p class="text-xs text-gray-400 mt-0.5">{{ new Date().toLocaleDateString('en-KE', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) }}</p>
      </div>
      <div class="flex items-center gap-3">
        <!-- Cart button -->
        <button @click="cartOpen = true"
          class="relative inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition-colors shadow-sm">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
          </svg>
          Cart
          <span v-if="cartCount > 0"
            class="absolute -top-1.5 -right-1.5 w-5 h-5 bg-red-500 text-white text-xs font-bold rounded-full flex items-center justify-center">
            {{ cartCount }}
          </span>
        </button>
      </div>
    </div>

    <!-- Search + Category Filter -->
    <div class="px-6 py-4 bg-white border-b border-gray-100 flex flex-wrap gap-3 items-center">
      <div class="relative flex-1 min-w-[200px] max-w-sm">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
        </svg>
        <input v-model="search" type="text" placeholder="Search products…"
          class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-gray-50"/>
      </div>
      <!-- Category tabs -->
      <div class="flex gap-1 flex-wrap">
        <button @click="filterCat = ''"
          :class="['px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors',
            filterCat === '' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200']">
          All
        </button>
        <button v-for="cat in categories" :key="cat.id" @click="filterCat = cat.id"
          :class="['px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors',
            filterCat === cat.id ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200']">
          {{ cat.name }}
        </button>
      </div>
    </div>

    <!-- Products Grid -->
    <div class="px-6 py-6">
      <div v-if="loading" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
        <div v-for="i in 10" :key="i" class="bg-white rounded-2xl border border-gray-200 h-48 animate-pulse"></div>
      </div>

      <div v-else-if="filteredProducts.length === 0" class="flex flex-col items-center justify-center py-20 text-center">
        <div class="w-14 h-14 rounded-2xl bg-gray-100 flex items-center justify-center mb-4">
          <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2z"/>
          </svg>
        </div>
        <p class="text-gray-700 font-semibold">No products found</p>
      </div>

      <div v-else class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
        <div v-for="product in filteredProducts" :key="product.id"
          class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden flex flex-col hover:shadow-md hover:border-indigo-200 transition-all group">

          <!-- Product Image -->
          <div class="aspect-square bg-gray-50 overflow-hidden relative">
            <img v-if="product.image_url" :src="product.image_url" :alt="product.name"
              class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"/>
            <div v-else class="w-full h-full flex items-center justify-center">
              <svg class="w-10 h-10 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M14 8h.01"/>
              </svg>
            </div>
            <!-- Low stock badge -->
            <span v-if="product.is_low_stock"
              class="absolute top-2 left-2 text-xs font-semibold bg-red-500 text-white px-1.5 py-0.5 rounded-md">
              Low
            </span>
            <!-- Out of stock overlay -->
            <div v-if="product.stock === 0"
              class="absolute inset-0 bg-white/80 flex items-center justify-center">
              <span class="text-xs font-bold text-red-500 bg-red-50 border border-red-200 px-2 py-1 rounded-lg">Out of Stock</span>
            </div>
          </div>

          <!-- Product Info -->
          <div class="p-3 flex flex-col flex-1">
            <p class="text-xs font-bold text-gray-900 leading-tight line-clamp-2 flex-1">{{ product.name }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ product.category?.name }}</p>
            <div class="flex items-center justify-between mt-2">
              <p class="text-sm font-bold text-indigo-600">
                KSh {{ Number(product.price).toLocaleString('en-KE', { minimumFractionDigits: 0 }) }}
              </p>
              <p class="text-xs text-gray-400">{{ product.stock }} left</p>
            </div>
            <button @click="addToCart(product)" :disabled="product.stock === 0"
              :class="['mt-2 w-full py-1.5 rounded-lg text-xs font-semibold transition-colors',
                product.stock === 0
                  ? 'bg-gray-100 text-gray-400 cursor-not-allowed'
                  : cartHasProduct(product.id)
                  ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100'
                  : 'bg-indigo-600 text-white hover:bg-indigo-700']">
              {{ product.stock === 0 ? 'Out of Stock' : cartHasProduct(product.id) ? '✓ In Cart' : '+ Add to Cart' }}
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- ─── CART SLIDE-OVER ─── -->
    <Teleport to="body">
      <Transition name="overlay">
        <div v-if="cartOpen" class="fixed inset-0 bg-black/40 z-40 backdrop-blur-sm" @click="cartOpen = false"/>
      </Transition>
      <Transition name="slideover">
        <div v-if="cartOpen" class="fixed top-0 right-0 h-full w-full max-w-md bg-white z-50 shadow-2xl flex flex-col">

          <!-- Cart Header -->
          <div class="flex items-center justify-between px-6 py-5 bg-gray-950 border-b border-gray-800">
            <div>
              <h2 class="text-lg font-bold text-white">Cart</h2>
              <p class="text-xs text-gray-400 mt-0.5">{{ cartCount }} {{ cartCount === 1 ? 'item' : 'items' }}</p>
            </div>
            <div class="flex items-center gap-2">
              <button v-if="cart.length > 0" @click="clearCart"
                class="text-xs text-red-400 hover:text-red-300 transition-colors font-medium">
                Clear all
              </button>
              <button @click="cartOpen = false" class="p-2 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
              </button>
            </div>
          </div>

          <!-- Empty cart -->
          <div v-if="cart.length === 0" class="flex-1 flex flex-col items-center justify-center text-center px-6">
            <div class="w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center mb-4">
              <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
              </svg>
            </div>
            <p class="text-gray-600 font-semibold">Cart is empty</p>
            <p class="text-sm text-gray-400 mt-1">Add products to start a sale.</p>
          </div>

          <!-- Cart Items -->
          <div v-else class="flex-1 overflow-y-auto px-4 py-4 space-y-3">
            <div v-for="item in cart" :key="item.product.id"
              class="flex items-center gap-3 bg-gray-50 rounded-xl p-3 border border-gray-100">
              <!-- Image -->
              <div class="w-12 h-12 rounded-lg bg-gray-200 overflow-hidden flex-shrink-0">
                <img v-if="item.product.image_url" :src="item.product.image_url" class="w-full h-full object-cover"/>
                <div v-else class="w-full h-full flex items-center justify-center">
                  <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16"/>
                  </svg>
                </div>
              </div>
              <!-- Info -->
              <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-gray-900 truncate">{{ item.product.name }}</p>
                <p class="text-xs text-gray-400">KSh {{ Number(item.product.price).toLocaleString('en-KE', { minimumFractionDigits: 2 }) }} each</p>
              </div>
              <!-- Qty controls -->
              <div class="flex items-center gap-1 flex-shrink-0">
                <button @click="decrementCart(item.product.id)"
                  class="w-7 h-7 rounded-lg bg-white border border-gray-200 flex items-center justify-center text-gray-600 hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition-colors text-sm font-bold">
                  −
                </button>
                <span class="w-8 text-center text-sm font-bold text-gray-900">{{ item.quantity }}</span>
                <button @click="incrementCart(item.product.id)"
                  :disabled="item.quantity >= item.product.stock"
                  class="w-7 h-7 rounded-lg bg-white border border-gray-200 flex items-center justify-center text-gray-600 hover:bg-indigo-50 hover:text-indigo-600 hover:border-indigo-200 transition-colors text-sm font-bold disabled:opacity-40 disabled:cursor-not-allowed">
                  +
                </button>
              </div>
              <!-- Subtotal -->
              <p class="text-sm font-bold text-gray-900 w-20 text-right flex-shrink-0">
                KSh {{ (Number(item.product.price) * item.quantity).toLocaleString('en-KE', { minimumFractionDigits: 0 }) }}
              </p>
            </div>
          </div>

          <!-- Cart Footer / Checkout -->
          <div v-if="cart.length > 0" class="border-t border-gray-100 px-6 py-5 bg-gray-50 space-y-4">
            <!-- Totals -->
            <div class="space-y-2">
              <div class="flex justify-between text-sm text-gray-600">
                <span>Subtotal</span>
                <span>KSh {{ cartSubtotal.toLocaleString('en-KE', { minimumFractionDigits: 2 }) }}</span>
              </div>
              <div class="flex justify-between text-sm text-gray-600">
                <span>VAT (16%)</span>
                <span>KSh {{ cartTax.toLocaleString('en-KE', { minimumFractionDigits: 2 }) }}</span>
              </div>
              <div class="flex justify-between text-base font-bold text-gray-900 pt-2 border-t border-gray-200">
                <span>Total</span>
                <span>KSh {{ cartTotal.toLocaleString('en-KE', { minimumFractionDigits: 2 }) }}</span>
              </div>
            </div>

            <!-- Payment method -->
            <div>
              <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Payment Method</p>
              <div class="grid grid-cols-3 gap-2">
                <button v-for="pm in paymentMethods" :key="pm.value" @click="paymentMethod = pm.value"
                  :class="['py-2 rounded-xl text-xs font-semibold border transition-colors',
                    paymentMethod === pm.value
                      ? 'bg-indigo-600 text-white border-indigo-600'
                      : 'bg-white text-gray-600 border-gray-200 hover:border-indigo-300']">
                  {{ pm.label }}
                </button>
              </div>
            </div>

            <!-- Amount paid (cash only) -->
            <div v-if="paymentMethod === 'cash'">
              <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Amount Paid</p>
              <input v-model="amountPaid" type="number" :min="cartTotal" step="0.01"
                :placeholder="`Min. KSh ${cartTotal.toLocaleString('en-KE', { minimumFractionDigits: 2 })}`"
                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 text-gray-900"/>
              <p v-if="changeGiven > 0" class="text-xs text-emerald-600 font-semibold mt-1">
                Change: KSh {{ changeGiven.toLocaleString('en-KE', { minimumFractionDigits: 2 }) }}
              </p>
            </div>

            <!-- Notes -->
            <div>
              <input v-model="notes" type="text" placeholder="Notes (optional)"
                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 text-gray-900"/>
            </div>

            <!-- Error -->
            <div v-if="checkoutError"
              class="flex items-center gap-2 bg-red-50 border border-red-200 text-red-600 text-sm rounded-xl px-3 py-2">
              <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
              </svg>
              {{ checkoutError }}
            </div>

            <!-- Checkout button -->
            <button @click="checkout" :disabled="checkingOut || !paymentMethod || (paymentMethod === 'cash' && amountPaid < cartTotal)"
              class="w-full py-3 bg-gray-950 hover:bg-gray-800 text-white text-sm font-bold rounded-xl transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
              <svg v-if="checkingOut" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
              </svg>
              {{ checkingOut ? 'Processing…' : `Complete Sale · KSh ${cartTotal.toLocaleString('en-KE', { minimumFractionDigits: 2 })}` }}
            </button>
          </div>
        </div>
      </Transition>
    </Teleport>

    <!-- ─── RECEIPT MODAL ─── -->
    <Teleport to="body">
      <Transition name="overlay">
        <div v-if="receiptOpen" class="fixed inset-0 bg-black/60 z-50 flex items-center justify-center px-4 backdrop-blur-sm">
          <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm overflow-hidden">

            <!-- Receipt Header -->
            <div class="bg-gray-950 px-6 py-5 text-center">
              <div class="w-12 h-12 bg-emerald-500 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
              </div>
              <h3 class="text-lg font-bold text-white">Sale Complete!</h3>
              <p class="text-xs text-gray-400 mt-1 font-mono">{{ receipt?.receipt_number }}</p>
            </div>

            <!-- Receipt Body -->
            <div id="printable-receipt" class="px-6 py-5">
              <div class="text-center mb-4">
                <p class="font-bold text-gray-900 text-lg">SwiftPOS</p>
                <p class="text-xs text-gray-400">{{ formatDateTime(receipt?.created_at) }}</p>
                <p class="text-xs text-gray-400">Cashier: {{ receipt?.cashier?.name }}</p>
              </div>

              <div class="border-t border-dashed border-gray-200 pt-3 space-y-1.5 mb-3">
                <div v-for="item in receipt?.items" :key="item.id"
                  class="flex justify-between text-sm">
                  <div>
                    <p class="font-medium text-gray-800">{{ item.product_name }}</p>
                    <p class="text-xs text-gray-400">{{ item.quantity }} × KSh {{ Number(item.unit_price).toLocaleString('en-KE', { minimumFractionDigits: 2 }) }}</p>
                  </div>
                  <p class="font-semibold text-gray-900">KSh {{ Number(item.subtotal).toLocaleString('en-KE', { minimumFractionDigits: 2 }) }}</p>
                </div>
              </div>

              <div class="border-t border-dashed border-gray-200 pt-3 space-y-1.5">
                <div class="flex justify-between text-sm text-gray-500">
                  <span>Subtotal</span>
                  <span>KSh {{ Number(receipt?.subtotal).toLocaleString('en-KE', { minimumFractionDigits: 2 }) }}</span>
                </div>
                <div class="flex justify-between text-sm text-gray-500">
                  <span>VAT ({{ receipt?.tax_rate }}%)</span>
                  <span>KSh {{ Number(receipt?.tax_amount).toLocaleString('en-KE', { minimumFractionDigits: 2 }) }}</span>
                </div>
                <div class="flex justify-between text-base font-bold text-gray-900 pt-1 border-t border-gray-100">
                  <span>Total</span>
                  <span>KSh {{ Number(receipt?.total).toLocaleString('en-KE', { minimumFractionDigits: 2 }) }}</span>
                </div>
                <div class="flex justify-between text-sm text-gray-500">
                  <span>Amount Paid</span>
                  <span>KSh {{ Number(receipt?.amount_paid).toLocaleString('en-KE', { minimumFractionDigits: 2 }) }}</span>
                </div>
                <div class="flex justify-between text-sm font-semibold text-emerald-600">
                  <span>Change</span>
                  <span>KSh {{ Number(receipt?.change_given).toLocaleString('en-KE', { minimumFractionDigits: 2 }) }}</span>
                </div>
                <div class="flex justify-between text-sm text-gray-500">
                  <span>Payment</span>
                  <span class="capitalize">{{ receipt?.payment_method === 'mpesa' ? 'M-Pesa' : receipt?.payment_method }}</span>
                </div>
              </div>

              <p class="text-center text-xs text-gray-400 mt-4">Thank you for your purchase!</p>
            </div>

            <!-- Receipt Actions -->
            <div class="px-6 pb-6 flex gap-3">
              <button @click="printReceipt"
                class="flex-1 flex items-center justify-center gap-2 py-2.5 border border-gray-200 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Print
              </button>
              <button @click="closeReceipt"
                class="flex-1 py-2.5 bg-indigo-600 hover:bg-indigo-700 rounded-xl text-sm font-semibold text-white transition-colors">
                New Sale
              </button>
            </div>
          </div>
        </div>
      </Transition>
    </Teleport>

  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, reactive } from 'vue'
import axios from 'axios'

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
interface Product {
  id: number; name: string; price: string; stock: number
  image_url: string | null; category: { id: number; name: string } | null
  is_low_stock: boolean; category_id: number; is_active: boolean
}
interface CartItem { product: Product; quantity: number }

// ── State ─────────────────────────────────────────────────────
const products      = ref<Product[]>([])
const categories    = ref<any[]>([])
const loading       = ref(false)
const search        = ref('')
const filterCat     = ref<number | ''>('')
const cartOpen      = ref(false)
const cart          = ref<CartItem[]>([])
const paymentMethod = ref('cash')
const amountPaid    = ref<number>(0)
const notes         = ref('')
const checkingOut   = ref(false)
const checkoutError = ref('')
const receiptOpen   = ref(false)
const receipt       = ref<any>(null)

const paymentMethods = [
  { value: 'cash',  label: 'Cash'   },
  { value: 'mpesa', label: 'M-Pesa' },
  { value: 'card',  label: 'Card'   },
]

// ── Computed ──────────────────────────────────────────────────
const filteredProducts = computed(() => {
  let list = products.value.filter(p => p.is_active)
  if (search.value.trim()) {
    const q = search.value.toLowerCase()
    list = list.filter(p => p.name.toLowerCase().includes(q))
  }
  if (filterCat.value !== '') list = list.filter(p => p.category_id === filterCat.value)
  return list
})

const cartCount    = computed(() => cart.value.reduce((s, i) => s + i.quantity, 0))
const cartSubtotal = computed(() => cart.value.reduce((s, i) => s + Number(i.product.price) * i.quantity, 0))
const cartTax      = computed(() => Math.round(cartSubtotal.value * 0.16 * 100) / 100)
const cartTotal    = computed(() => Math.round((cartSubtotal.value + cartTax.value) * 100) / 100)
const changeGiven  = computed(() => Math.max(0, Number(amountPaid.value) - cartTotal.value))

// ── Helpers ───────────────────────────────────────────────────
function cartHasProduct(id: number) {
  return cart.value.some(i => i.product.id === id)
}
function formatDateTime(dt?: string) {
  if (!dt) return ''
  return new Date(dt).toLocaleString('en-KE', { dateStyle: 'medium', timeStyle: 'short' })
}

// ── Cart actions ──────────────────────────────────────────────
function addToCart(product: Product) {
  const existing = cart.value.find(i => i.product.id === product.id)
  if (existing) {
    if (existing.quantity < product.stock) existing.quantity++
  } else {
    cart.value.push({ product, quantity: 1 })
  }
}
function incrementCart(id: number) {
  const item = cart.value.find(i => i.product.id === id)
  if (item && item.quantity < item.product.stock) item.quantity++
}
function decrementCart(id: number) {
  const idx = cart.value.findIndex(i => i.product.id === id)
  if (idx === -1) return
  if (cart.value[idx].quantity <= 1) cart.value.splice(idx, 1)
  else cart.value[idx].quantity--
}
function clearCart() {
  cart.value = []
  amountPaid.value = 0
  notes.value = ''
  checkoutError.value = ''
}

// ── Checkout ──────────────────────────────────────────────────
async function checkout() {
  checkoutError.value = ''
  if (!paymentMethod.value) { checkoutError.value = 'Please select a payment method.'; return }
  if (paymentMethod.value === 'cash' && Number(amountPaid.value) < cartTotal.value) {
    checkoutError.value = 'Amount paid is less than the total.'; return
  }

  checkingOut.value = true
  try {
    const paid = paymentMethod.value === 'cash' ? Number(amountPaid.value) : cartTotal.value
    const { data } = await api.post('/api/transactions', {
      items: cart.value.map(i => ({ product_id: i.product.id, quantity: i.quantity })),
      payment_method: paymentMethod.value,
      amount_paid: paid,
      notes: notes.value || null,
    })
    receipt.value = data
    cartOpen.value = false
    receiptOpen.value = true
    // Refresh product stock
    await fetchProducts()
    clearCart()
  } catch (err: any) {
    checkoutError.value = err.response?.data?.message ?? 'Something went wrong.'
  } finally {
    checkingOut.value = false
  }
}

// ── Print ─────────────────────────────────────────────────────
function printReceipt() {
  const content = document.getElementById('printable-receipt')?.innerHTML
  if (!content) return
  const win = window.open('', '_blank', 'width=400,height=600')
  win?.document.write(`
    <html><head><title>Receipt</title>
    <style>
      body { font-family: monospace; padding: 20px; font-size: 13px; }
      * { margin: 0; padding: 0; box-sizing: border-box; }
    </style>
    </head><body>${content}</body></html>
  `)
  win?.document.close()
  win?.print()
}

function closeReceipt() {
  receiptOpen.value = false
  receipt.value = null
  paymentMethod.value = 'cash'
}

// ── Fetch ─────────────────────────────────────────────────────
async function fetchProducts() {
  loading.value = true
  try {
    const { data } = await api.get('/api/products')
    products.value = data
  } finally { loading.value = false }
}

async function fetchCategories() {
  try {
    const { data } = await api.get('/api/categories')
    categories.value = data
  } catch {}
}

onMounted(() => { fetchProducts(); fetchCategories() })
</script>

<style scoped>
.slideover-enter-active, .slideover-leave-active { transition: transform 0.3s cubic-bezier(0.4,0,0.2,1); }
.slideover-enter-from, .slideover-leave-to { transform: translateX(100%); }
.overlay-enter-active, .overlay-leave-active { transition: opacity 0.25s ease; }
.overlay-enter-from, .overlay-leave-to { opacity: 0; }
</style>