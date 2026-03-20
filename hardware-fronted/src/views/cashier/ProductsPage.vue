<template>
  <div class="min-h-screen bg-gray-50">

    <!-- Page Header -->
    <div class="bg-white border-b border-gray-200 px-6 py-5">
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-xl font-bold text-gray-900 tracking-tight">Products</h1>
          <p class="text-sm text-gray-500 mt-0.5">Browse available products</p>
        </div>
        <router-link :to="{ name: 'cashier.pos' }"
          class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition-colors shadow-sm">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
          </svg>
          Go to POS
        </router-link>
      </div>
    </div>

    <!-- Filters -->
    <div class="px-6 py-4 flex flex-wrap gap-3 items-center bg-white border-b border-gray-100">
      <div class="relative flex-1 min-w-[220px] max-w-sm">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
        </svg>
        <input v-model="search" type="text" placeholder="Search products…"
          class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-gray-50"/>
      </div>
      <select v-model="filterCategory"
        class="text-sm border border-gray-200 rounded-lg px-3 py-2 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-gray-700">
        <option value="">All Categories</option>
        <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
      </select>
      <select v-model="filterStock"
        class="text-sm border border-gray-200 rounded-lg px-3 py-2 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-gray-700">
        <option value="">All Stock</option>
        <option value="in_stock">In Stock</option>
        <option value="low_stock">Low Stock</option>
        <option value="out_of_stock">Out of Stock</option>
      </select>
      <span class="ml-auto text-xs text-gray-400">{{ filteredProducts.length }} products</span>
    </div>

    <!-- Table -->
    <div class="px-6 py-6">
      <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        <div v-if="loading" class="flex items-center justify-center py-20">
          <svg class="w-6 h-6 animate-spin text-emerald-500" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
          </svg>
          <span class="ml-3 text-sm text-gray-500">Loading products…</span>
        </div>

        <div v-else-if="filteredProducts.length === 0" class="flex flex-col items-center justify-center py-20 text-center">
          <div class="w-14 h-14 rounded-2xl bg-gray-100 flex items-center justify-center mb-4">
            <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2zM16 3H8l-2 4h12l-2-4z"/>
            </svg>
          </div>
          <p class="text-gray-700 font-semibold">No products found</p>
          <p class="text-sm text-gray-400 mt-1">Try adjusting your filters.</p>
        </div>

        <table v-else class="w-full text-sm">
          <thead>
            <tr class="border-b border-gray-100 bg-gray-50">
              <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Product</th>
              <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Category</th>
              <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">SKU</th>
              <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Price</th>
              <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Stock</th>
              <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-50">
            <tr v-for="product in filteredProducts" :key="product.id"
              class="hover:bg-gray-50 transition-colors">

              <!-- Product -->
              <td class="px-4 py-3">
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-lg overflow-hidden bg-gray-100 flex-shrink-0 border border-gray-200">
                    <img v-if="product.image_url" :src="product.image_url" :alt="product.name" class="w-full h-full object-cover"/>
                    <div v-else class="w-full h-full flex items-center justify-center">
                      <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M14 8h.01"/>
                      </svg>
                    </div>
                  </div>
                  <div>
                    <p class="font-semibold text-gray-900">{{ product.name }}</p>
                    <p v-if="product.description" class="text-xs text-gray-400 truncate max-w-[180px]">{{ product.description }}</p>
                  </div>
                </div>
              </td>

              <!-- Category -->
              <td class="px-4 py-3">
                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">
                  {{ product.category?.name ?? '—' }}
                </span>
              </td>

              <!-- SKU -->
              <td class="px-4 py-3 text-gray-500 font-mono text-xs">{{ product.sku ?? '—' }}</td>

              <!-- Price -->
              <td class="px-4 py-3 text-right font-bold text-gray-900">
                KSh {{ Number(product.price).toLocaleString('en-KE', { minimumFractionDigits: 2 }) }}
              </td>

              <!-- Stock -->
              <td class="px-4 py-3 text-center">
                <span :class="['font-bold', product.stock === 0 ? 'text-red-500' : product.is_low_stock ? 'text-orange-500' : 'text-gray-900']">
                  {{ product.stock }}
                </span>
                <span v-if="product.is_low_stock && product.stock > 0" class="ml-1 text-xs text-orange-400">⚠ low</span>
                <span v-if="product.stock === 0" class="ml-1 text-xs text-red-400">out</span>
              </td>

              <!-- Status -->
              <td class="px-4 py-3 text-center">
                <span :class="['inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold',
                  product.stock === 0
                    ? 'bg-red-50 text-red-600 border border-red-200'
                    : product.is_low_stock
                    ? 'bg-orange-50 text-orange-600 border border-orange-200'
                    : 'bg-emerald-50 text-emerald-700 border border-emerald-200']">
                  <span class="w-1.5 h-1.5 rounded-full mr-1.5"
                    :class="product.stock === 0 ? 'bg-red-500' : product.is_low_stock ? 'bg-orange-500' : 'bg-emerald-500'"></span>
                  {{ product.stock === 0 ? 'Out of Stock' : product.is_low_stock ? 'Low Stock' : 'Available' }}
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
import { ref, computed, onMounted } from 'vue'
import axios from 'axios'

const api = axios.create({
  baseURL: 'http://127.0.0.1:8000',
  headers: { Accept: 'application/json' },
})
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('auth_token')
  if (token) config.headers.Authorization = `Bearer ${token}`
  return config
})

interface Product {
  id: number; name: string; sku: string | null; description: string | null
  price: string; stock: number; image_url: string | null
  is_low_stock: boolean; is_active: boolean; category_id: number
  category: { id: number; name: string } | null
}

const products       = ref<Product[]>([])
const categories     = ref<any[]>([])
const loading        = ref(false)
const search         = ref('')
const filterCategory = ref<number | ''>('')
const filterStock    = ref('')

const filteredProducts = computed(() => {
  let list = products.value.filter(p => p.is_active)
  if (search.value.trim()) {
    const q = search.value.toLowerCase()
    list = list.filter(p =>
      p.name.toLowerCase().includes(q) ||
      p.sku?.toLowerCase().includes(q)
    )
  }
  if (filterCategory.value !== '') list = list.filter(p => p.category_id === filterCategory.value)
  if (filterStock.value === 'in_stock')    list = list.filter(p => p.stock > 0 && !p.is_low_stock)
  if (filterStock.value === 'low_stock')   list = list.filter(p => p.is_low_stock && p.stock > 0)
  if (filterStock.value === 'out_of_stock') list = list.filter(p => p.stock === 0)
  return list
})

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