<template>
  <div class="min-h-screen bg-gray-50">

    <!-- Page Header -->
    <div class="bg-white border-b border-gray-200 px-6 py-5">
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-xl font-bold text-gray-900 tracking-tight">
            {{ activeTab === 'products' ? 'Products' : 'Categories' }}
          </h1>
          <p class="text-sm text-gray-500 mt-0.5">
            {{ activeTab === 'products' ? 'Manage your inventory and product catalog' : 'Manage product categories' }}
          </p>
        </div>
        <button @click="activeTab === 'products' ? openCreateProduct() : openCreateCategory()"
          class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition-colors shadow-sm">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
          {{ activeTab === 'products' ? 'Add Product' : 'Add Category' }}
        </button>
      </div>

      <!-- Tabs -->
      <div class="flex gap-1 mt-4">
        <button v-for="tab in tabs" :key="tab.value" @click="activeTab = tab.value"
          :class="['flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg transition-colors',
            activeTab === tab.value
              ? 'bg-indigo-50 text-indigo-700'
              : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100']">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="tab.icon"/>
          </svg>
          {{ tab.label }}
          <span :class="['text-xs px-1.5 py-0.5 rounded-full font-semibold',
            activeTab === tab.value ? 'bg-indigo-100 text-indigo-600' : 'bg-gray-100 text-gray-500']">
            {{ tab.value === 'products' ? products.length : categories.length }}
          </span>
        </button>
      </div>
    </div>

    <!-- ═══════════════ PRODUCTS TAB ═══════════════ -->
    <div v-if="activeTab === 'products'">
      <div class="px-6 py-4 flex flex-wrap gap-3 items-center bg-white border-b border-gray-100">
        <div class="relative flex-1 min-w-[220px] max-w-sm">
          <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
          </svg>
          <input v-model="search" type="text" placeholder="Search by name, SKU, barcode…"
            class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-gray-50"/>
        </div>
        <select v-model="filterCategory"
          class="text-sm border border-gray-200 rounded-lg px-3 py-2 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-gray-700">
          <option value="">All Categories</option>
          <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
        </select>
        <select v-model="filterStatus"
          class="text-sm border border-gray-200 rounded-lg px-3 py-2 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-gray-700">
          <option value="">All Status</option>
          <option value="active">Active</option>
          <option value="inactive">Inactive</option>
          <option value="low_stock">Low Stock</option>
        </select>
        <span class="ml-auto text-xs text-gray-400">{{ filteredProducts.length }} products</span>
      </div>

      <div class="px-6 py-6">
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
          <div v-if="loadingProducts" class="flex items-center justify-center py-20">
            <svg class="w-6 h-6 animate-spin text-indigo-500" fill="none" viewBox="0 0 24 24">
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
            <p class="text-sm text-gray-400 mt-1">Try adjusting your filters or add a new product.</p>
          </div>

          <table v-else class="w-full text-sm">
            <thead>
              <tr class="border-b border-gray-100 bg-gray-50">
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Product</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">SKU</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Barcode</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Category</th>
                <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Price</th>
                <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Stock</th>
                <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-4 py-3"></th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
              <tr v-for="product in filteredProducts" :key="product.id" class="hover:bg-gray-50 transition-colors group">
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
                <td class="px-4 py-3 text-gray-500 font-mono text-xs">{{ product.sku ?? '—' }}</td>
                <td class="px-4 py-3 text-gray-500 font-mono text-xs">{{ product.barcode ?? '—' }}</td>
                <td class="px-4 py-3">
                  <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-indigo-50 text-indigo-700 border border-indigo-100">
                    {{ product.category?.name ?? '—' }}
                  </span>
                </td>
                <td class="px-4 py-3 text-right font-semibold text-gray-900">
                  KSh {{ Number(product.price).toLocaleString('en-KE', { minimumFractionDigits: 2 }) }}
                </td>
                <td class="px-4 py-3 text-right">
                  <span :class="['font-semibold', product.is_low_stock ? 'text-red-500' : 'text-gray-900']">{{ product.stock }}</span>
                  <span v-if="product.is_low_stock" class="ml-1 text-xs text-red-400">⚠ low</span>
                </td>
                <td class="px-4 py-3 text-center">
                  <span :class="['inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold',
                    product.is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-500 border border-gray-200']">
                    <span class="w-1.5 h-1.5 rounded-full mr-1.5" :class="product.is_active ? 'bg-emerald-500' : 'bg-gray-400'"></span>
                    {{ product.is_active ? 'Active' : 'Inactive' }}
                  </span>
                </td>
                <td class="px-4 py-3">
                  <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                    <button @click="openEditProduct(product)" class="p-1.5 rounded-lg hover:bg-indigo-50 text-gray-400 hover:text-indigo-600 transition-colors">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                      </svg>
                    </button>
                    <button @click="confirmDeleteProduct(product)" class="p-1.5 rounded-lg hover:bg-red-50 text-gray-400 hover:text-red-600 transition-colors">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- ═══════════════ CATEGORIES TAB ═══════════════ -->
    <div v-if="activeTab === 'categories'">
      <div class="px-6 py-4 flex flex-wrap gap-3 items-center bg-white border-b border-gray-100">
        <div class="relative flex-1 min-w-[220px] max-w-sm">
          <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
          </svg>
          <input v-model="categorySearch" type="text" placeholder="Search categories…"
            class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-gray-50"/>
        </div>
        <span class="ml-auto text-xs text-gray-400">{{ filteredCategories.length }} categories</span>
      </div>

      <div class="px-6 py-6">
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
          <div v-if="loadingCategories" class="flex items-center justify-center py-20">
            <svg class="w-6 h-6 animate-spin text-indigo-500" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
            </svg>
            <span class="ml-3 text-sm text-gray-500">Loading categories…</span>
          </div>

          <div v-else-if="filteredCategories.length === 0" class="flex flex-col items-center justify-center py-20 text-center">
            <div class="w-14 h-14 rounded-2xl bg-gray-100 flex items-center justify-center mb-4">
              <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>
              </svg>
            </div>
            <p class="text-gray-700 font-semibold">No categories yet</p>
            <p class="text-sm text-gray-400 mt-1">Add your first category to get started.</p>
            <button @click="openCreateCategory"
              class="mt-4 inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2 rounded-xl transition-colors">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
              </svg>
              Add Category
            </button>
          </div>

          <table v-else class="w-full text-sm">
            <thead>
              <tr class="border-b border-gray-100 bg-gray-50">
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Name</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Slug</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Description</th>
                <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Products</th>
                <th class="px-4 py-3"></th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
              <tr v-for="cat in filteredCategories" :key="cat.id" class="hover:bg-gray-50 transition-colors group">
                <td class="px-4 py-3">
                  <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 border border-indigo-100 flex items-center justify-center flex-shrink-0">
                      <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>
                      </svg>
                    </div>
                    <span class="font-semibold text-gray-900">{{ cat.name }}</span>
                  </div>
                </td>
                <td class="px-4 py-3 text-gray-400 font-mono text-xs">{{ cat.slug }}</td>
                <td class="px-4 py-3 text-gray-500 text-xs max-w-[240px] truncate">{{ cat.description ?? '—' }}</td>
                <td class="px-4 py-3 text-center">
                  <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-gray-100 text-gray-700 text-xs font-bold">
                    {{ cat.products_count ?? 0 }}
                  </span>
                </td>
                <td class="px-4 py-3">
                  <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                    <button @click="openEditCategory(cat)" class="p-1.5 rounded-lg hover:bg-indigo-50 text-gray-400 hover:text-indigo-600 transition-colors">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                      </svg>
                    </button>
                    <button @click="confirmDeleteCategory(cat)" class="p-1.5 rounded-lg hover:bg-red-50 text-gray-400 hover:text-red-600 transition-colors">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- ─── PRODUCT SLIDE-OVER ─── -->
    <Teleport to="body">
      <Transition name="overlay">
        <div v-if="productPanelOpen" class="fixed inset-0 bg-black/40 z-40 backdrop-blur-sm" @click="productPanelOpen = false"/>
      </Transition>
      <Transition name="slideover">
        <div v-if="productPanelOpen" class="fixed top-0 right-0 h-full w-full max-w-lg bg-white z-50 shadow-2xl flex flex-col">
          <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100 bg-gray-950">
            <div>
              <h2 class="text-lg font-bold text-white">{{ isEditingProduct ? 'Edit Product' : 'Add Product' }}</h2>
              <p class="text-xs text-gray-400 mt-0.5">{{ isEditingProduct ? 'Update product details' : 'Fill in the product details below' }}</p>
            </div>
            <button @click="productPanelOpen = false" class="p-2 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800 transition-colors">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>
          <div class="flex-1 overflow-y-auto px-6 py-6 space-y-5">
            <!-- Image -->
            <div>
              <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Product Image</label>
              <div class="flex items-start gap-4">
                <div class="w-20 h-20 rounded-xl border-2 border-dashed border-gray-200 bg-gray-50 flex items-center justify-center overflow-hidden flex-shrink-0">
                  <img v-if="imagePreview" :src="imagePreview" class="w-full h-full object-cover rounded-xl"/>
                  <svg v-else class="w-7 h-7 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M14 8h.01"/>
                  </svg>
                </div>
                <div class="flex-1">
                  <label class="cursor-pointer inline-flex items-center gap-2 px-3 py-2 text-sm border border-gray-200 rounded-lg text-gray-600 hover:bg-gray-50 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                    </svg>
                    Upload Image
                    <input type="file" accept="image/*" class="hidden" @change="handleImageUpload"/>
                  </label>
                  <p class="text-xs text-gray-400 mt-1.5">PNG, JPG up to 2MB</p>
                  <input v-model="productForm.image_url" type="url" placeholder="Or paste image URL"
                    class="mt-2 w-full text-xs border border-gray-200 rounded-lg px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-gray-700"/>
                </div>
              </div>
            </div>
            <!-- Name -->
            <div>
              <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Product Name <span class="text-red-400">*</span></label>
              <input v-model="productForm.name" type="text" placeholder="e.g. Hammer 16oz"
                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 text-gray-900"/>
            </div>
            <!-- Category with quick-add -->
            <div>
              <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Category <span class="text-red-400">*</span></label>
              <div class="flex gap-2">
                <select v-model="productForm.category_id"
                  class="flex-1 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 text-gray-900 bg-white">
                  <option value="" disabled>Select a category</option>
                  <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                </select>
                <button type="button" @click="quickAddCategory"
                  class="px-3 py-2.5 border border-dashed border-indigo-300 rounded-xl text-indigo-500 hover:bg-indigo-50 transition-colors text-xs font-semibold whitespace-nowrap">
                  + New
                </button>
              </div>
            </div>
            <!-- Price & Stock -->
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Price (KSh) <span class="text-red-400">*</span></label>
                <input v-model="productForm.price" type="number" min="0" step="0.01" placeholder="0.00"
                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 text-gray-900"/>
              </div>
              <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Stock <span class="text-red-400">*</span></label>
                <input v-model="productForm.stock" type="number" min="0" placeholder="0"
                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 text-gray-900"/>
              </div>
            </div>
            <!-- SKU & Barcode -->
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">SKU</label>
                <input v-model="productForm.sku" type="text" placeholder="Auto-generated"
                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 text-gray-900 font-mono"/>
              </div>
              <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Barcode</label>
                <input v-model="productForm.barcode" type="text" placeholder="Optional"
                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 text-gray-900 font-mono"/>
              </div>
            </div>
            <!-- Low Stock -->
            <div>
              <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Low Stock Threshold</label>
              <input v-model="productForm.low_stock_threshold" type="number" min="0" placeholder="10"
                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 text-gray-900"/>
              <p class="text-xs text-gray-400 mt-1">Alert when stock falls at or below this number</p>
            </div>
            <!-- Description -->
            <div>
              <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Description</label>
              <textarea v-model="productForm.description" rows="3" placeholder="Optional product description…"
                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 text-gray-900 resize-none"/>
            </div>
            <!-- Active toggle -->
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-gray-100">
              <div>
                <p class="text-sm font-semibold text-gray-700">Active</p>
                <p class="text-xs text-gray-400">Inactive products won't appear at checkout</p>
              </div>
              <button type="button" @click="productForm.is_active = !productForm.is_active"
                :class="['relative inline-flex h-6 w-11 items-center rounded-full transition-colors',
                  productForm.is_active ? 'bg-indigo-600' : 'bg-gray-200']">
                <span :class="['inline-block h-4 w-4 transform rounded-full bg-white shadow transition-transform',
                  productForm.is_active ? 'translate-x-6' : 'translate-x-1']"/>
              </button>
            </div>
            <div v-if="productFormError"
              class="flex items-center gap-2 bg-red-50 border border-red-200 text-red-600 text-sm rounded-xl px-4 py-3">
              <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
              </svg>
              {{ productFormError }}
            </div>
          </div>
          <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex items-center justify-end gap-3">
            <button @click="productPanelOpen = false"
              class="px-4 py-2.5 text-sm font-medium text-gray-600 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">Cancel</button>
            <button @click="saveProduct" :disabled="savingProduct"
              class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl transition-colors disabled:opacity-60 shadow-sm">
              <svg v-if="savingProduct" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
              </svg>
              {{ savingProduct ? 'Saving…' : isEditingProduct ? 'Update Product' : 'Add Product' }}
            </button>
          </div>
        </div>
      </Transition>
    </Teleport>

    <!-- ─── CATEGORY SLIDE-OVER ─── -->
    <Teleport to="body">
      <Transition name="overlay">
        <div v-if="categoryPanelOpen" class="fixed inset-0 bg-black/40 z-40 backdrop-blur-sm" @click="categoryPanelOpen = false"/>
      </Transition>
      <Transition name="slideover">
        <div v-if="categoryPanelOpen" class="fixed top-0 right-0 h-full w-full max-w-md bg-white z-50 shadow-2xl flex flex-col">
          <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100 bg-gray-950">
            <div>
              <h2 class="text-lg font-bold text-white">{{ isEditingCategory ? 'Edit Category' : 'Add Category' }}</h2>
              <p class="text-xs text-gray-400 mt-0.5">{{ isEditingCategory ? 'Update category details' : 'Create a new product category' }}</p>
            </div>
            <button @click="categoryPanelOpen = false" class="p-2 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800 transition-colors">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>
          <div class="flex-1 overflow-y-auto px-6 py-6 space-y-5">
            <div>
              <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Category Name <span class="text-red-400">*</span></label>
              <input v-model="categoryForm.name" type="text" placeholder="e.g. Hand Tools"
                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 text-gray-900"/>
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Description</label>
              <textarea v-model="categoryForm.description" rows="3" placeholder="Optional description…"
                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 text-gray-900 resize-none"/>
            </div>
            <div v-if="categoryFormError"
              class="flex items-center gap-2 bg-red-50 border border-red-200 text-red-600 text-sm rounded-xl px-4 py-3">
              <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
              </svg>
              {{ categoryFormError }}
            </div>
          </div>
          <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex items-center justify-end gap-3">
            <button @click="categoryPanelOpen = false"
              class="px-4 py-2.5 text-sm font-medium text-gray-600 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">Cancel</button>
            <button @click="saveCategory" :disabled="savingCategory"
              class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl transition-colors disabled:opacity-60 shadow-sm">
              <svg v-if="savingCategory" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
              </svg>
              {{ savingCategory ? 'Saving…' : isEditingCategory ? 'Update Category' : 'Add Category' }}
            </button>
          </div>
        </div>
      </Transition>
    </Teleport>

    <!-- ─── DELETE PRODUCT MODAL ─── -->
    <Teleport to="body">
      <Transition name="overlay">
        <div v-if="deleteProductModal" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center px-4 backdrop-blur-sm">
          <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6">
            <div class="flex items-center justify-center w-12 h-12 rounded-2xl bg-red-50 mx-auto mb-4">
              <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
              </svg>
            </div>
            <h3 class="text-center text-lg font-bold text-gray-900">Delete Product</h3>
            <p class="text-center text-sm text-gray-500 mt-2">
              Are you sure you want to delete <span class="font-semibold text-gray-700">{{ productToDelete?.name }}</span>? This cannot be undone.
            </p>
            <div class="flex gap-3 mt-6">
              <button @click="deleteProductModal = false" class="flex-1 px-4 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">Cancel</button>
              <button @click="deleteProduct" :disabled="savingProduct" class="flex-1 px-4 py-2.5 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-xl transition-colors disabled:opacity-60">
                {{ savingProduct ? 'Deleting…' : 'Delete' }}
              </button>
            </div>
          </div>
        </div>
      </Transition>
    </Teleport>

    <!-- ─── DELETE CATEGORY MODAL ─── -->
    <Teleport to="body">
      <Transition name="overlay">
        <div v-if="deleteCategoryModal" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center px-4 backdrop-blur-sm">
          <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6">
            <div class="flex items-center justify-center w-12 h-12 rounded-2xl bg-red-50 mx-auto mb-4">
              <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
              </svg>
            </div>
            <h3 class="text-center text-lg font-bold text-gray-900">Delete Category</h3>
            <p class="text-center text-sm text-gray-500 mt-2">
              Are you sure you want to delete <span class="font-semibold text-gray-700">{{ categoryToDelete?.name }}</span>?
              All linked products will also be deleted.
            </p>
            <div class="flex gap-3 mt-6">
              <button @click="deleteCategoryModal = false" class="flex-1 px-4 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">Cancel</button>
              <button @click="deleteCategory" :disabled="savingCategory" class="flex-1 px-4 py-2.5 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-xl transition-colors disabled:opacity-60">
                {{ savingCategory ? 'Deleting…' : 'Delete' }}
              </button>
            </div>
          </div>
        </div>
      </Transition>
    </Teleport>

  </div>
</template>

<script setup lang="ts">
import { ref, reactive, computed, onMounted } from 'vue'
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
interface Category {
  id: number; name: string; slug: string
  description: string | null; products_count: number
}
interface Product {
  id: number; name: string; sku: string | null; barcode: string | null
  description: string | null; price: string; stock: number
  low_stock_threshold: number; image: string | null; image_url: string | null
  is_active: boolean; is_low_stock: boolean
  category: { id: number; name: string } | null; category_id: number
}

// ── Tabs ──────────────────────────────────────────────────────
const activeTab = ref<'products' | 'categories'>('products')
const tabs = [
  { value: 'products',   label: 'Products',   icon: 'M20 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2zM16 3H8l-2 4h12l-2-4z' },
  { value: 'categories', label: 'Categories', icon: 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z' },
]

// ── Data ──────────────────────────────────────────────────────
const products          = ref<Product[]>([])
const categories        = ref<Category[]>([])
const loadingProducts   = ref(false)
const loadingCategories = ref(false)

// ── Filters ───────────────────────────────────────────────────
const search         = ref('')
const filterCategory = ref<number | ''>('')
const filterStatus   = ref('')
const categorySearch = ref('')

const filteredProducts = computed(() => {
  let list = products.value
  if (search.value.trim()) {
    const q = search.value.toLowerCase()
    list = list.filter(p =>
      p.name.toLowerCase().includes(q) ||
      p.sku?.toLowerCase().includes(q) ||
      p.barcode?.toLowerCase().includes(q)
    )
  }
  if (filterCategory.value !== '') list = list.filter(p => p.category_id === filterCategory.value)
  if (filterStatus.value === 'active')    list = list.filter(p => p.is_active)
  if (filterStatus.value === 'inactive')  list = list.filter(p => !p.is_active)
  if (filterStatus.value === 'low_stock') list = list.filter(p => p.is_low_stock)
  return list
})

const filteredCategories = computed(() => {
  if (!categorySearch.value.trim()) return categories.value
  const q = categorySearch.value.toLowerCase()
  return categories.value.filter(c => c.name.toLowerCase().includes(q))
})

// ── Fetch ─────────────────────────────────────────────────────
async function fetchProducts() {
  loadingProducts.value = true
  try { const { data } = await api.get('/api/products'); products.value = data }
  finally { loadingProducts.value = false }
}
async function fetchCategories() {
  loadingCategories.value = true
  try { const { data } = await api.get('/api/categories'); categories.value = data }
  finally { loadingCategories.value = false }
}

// ── Product Panel ─────────────────────────────────────────────
const productPanelOpen   = ref(false)
const isEditingProduct   = ref(false)
const editingProductId   = ref<number | null>(null)
const savingProduct      = ref(false)
const productFormError   = ref('')
const imagePreview       = ref<string | null>(null)
const imageFile          = ref<File | null>(null)
const deleteProductModal = ref(false)
const productToDelete    = ref<Product | null>(null)

const defaultProductForm = () => ({
  name: '', category_id: '' as number | '', price: '' as number | '',
  stock: '' as number | '', low_stock_threshold: 10,
  sku: '', barcode: '', description: '', image_url: '', is_active: true,
})
const productForm = reactive(defaultProductForm())

function openCreateProduct() {
  isEditingProduct.value = false; editingProductId.value = null
  Object.assign(productForm, defaultProductForm())
  imagePreview.value = null; imageFile.value = null; productFormError.value = ''
  productPanelOpen.value = true
}
function openEditProduct(product: Product) {
  isEditingProduct.value = true; editingProductId.value = product.id
  Object.assign(productForm, {
    name: product.name, category_id: product.category_id,
    price: product.price, stock: product.stock,
    low_stock_threshold: product.low_stock_threshold,
    sku: product.sku ?? '', barcode: product.barcode ?? '',
    description: product.description ?? '', image_url: '', is_active: product.is_active,
  })
  imagePreview.value = product.image_url; imageFile.value = null; productFormError.value = ''
  productPanelOpen.value = true
}
function handleImageUpload(e: Event) {
  const file = (e.target as HTMLInputElement).files?.[0]
  if (!file) return
  imageFile.value = file
  imagePreview.value = URL.createObjectURL(file)
  productForm.image_url = ''
}
async function saveProduct() {
  productFormError.value = ''
  if (!productForm.name) { productFormError.value = 'Product name is required.'; return }
  if (!productForm.category_id) { productFormError.value = 'Please select a category.'; return }
  if (productForm.price === '' || Number(productForm.price) < 0) { productFormError.value = 'Please enter a valid price.'; return }
  if (productForm.stock === '' || Number(productForm.stock) < 0) { productFormError.value = 'Please enter a valid stock.'; return }

  savingProduct.value = true
  try {
    const payload = new FormData()
    payload.append('name', productForm.name)
    payload.append('category_id', String(productForm.category_id))
    payload.append('price', String(productForm.price))
    payload.append('stock', String(productForm.stock))
    payload.append('low_stock_threshold', String(productForm.low_stock_threshold ?? 10))
    if (productForm.sku) payload.append('sku', productForm.sku)
    if (productForm.barcode) payload.append('barcode', productForm.barcode)
    if (productForm.description) payload.append('description', productForm.description)
    payload.append('is_active', productForm.is_active ? '1' : '0')
    if (imageFile.value) payload.append('image', imageFile.value)
    else if (productForm.image_url) payload.append('image_url', productForm.image_url)

    if (isEditingProduct.value && editingProductId.value) {
      payload.append('_method', 'PUT')
      const { data } = await api.post(`/api/products/${editingProductId.value}`, payload, {
        headers: { 'Content-Type': 'multipart/form-data' },
      })
      const idx = products.value.findIndex(p => p.id === editingProductId.value)
      if (idx !== -1) products.value[idx] = data
    } else {
      const { data } = await api.post('/api/products', payload, {
        headers: { 'Content-Type': 'multipart/form-data' },
      })
      products.value.unshift(data)
    }
    productPanelOpen.value = false
  } catch (err: any) {
    const errors = err.response?.data?.errors
    productFormError.value = errors
      ? (Object.values(errors).flat()[0] as string)
      : (err.response?.data?.message ?? 'Something went wrong.')
  } finally { savingProduct.value = false }
}
function confirmDeleteProduct(product: Product) {
  productToDelete.value = product; deleteProductModal.value = true
}
async function deleteProduct() {
  if (!productToDelete.value) return
  savingProduct.value = true
  try {
    await api.delete(`/api/products/${productToDelete.value.id}`)
    products.value = products.value.filter(p => p.id !== productToDelete.value!.id)
    deleteProductModal.value = false; productToDelete.value = null
  } finally { savingProduct.value = false }
}

// ── Category Panel ────────────────────────────────────────────
const categoryPanelOpen   = ref(false)
const isEditingCategory   = ref(false)
const editingCategoryId   = ref<number | null>(null)
const savingCategory      = ref(false)
const categoryFormError   = ref('')
const deleteCategoryModal = ref(false)
const categoryToDelete    = ref<Category | null>(null)

const categoryForm = reactive({ name: '', description: '' })

function openCreateCategory() {
  isEditingCategory.value = false; editingCategoryId.value = null
  categoryForm.name = ''; categoryForm.description = ''; categoryFormError.value = ''
  categoryPanelOpen.value = true
}
function openEditCategory(cat: Category) {
  isEditingCategory.value = true; editingCategoryId.value = cat.id
  categoryForm.name = cat.name; categoryForm.description = cat.description ?? ''
  categoryFormError.value = ''; categoryPanelOpen.value = true
}

// Quick-add from inside product form — closes product panel, opens category panel
function quickAddCategory() {
  productPanelOpen.value = false
  setTimeout(() => {
    activeTab.value = 'categories'
    openCreateCategory()
  }, 300)
}

async function saveCategory() {
  categoryFormError.value = ''
  if (!categoryForm.name.trim()) { categoryFormError.value = 'Category name is required.'; return }
  savingCategory.value = true
  try {
    if (isEditingCategory.value && editingCategoryId.value) {
      const { data } = await api.put(`/api/categories/${editingCategoryId.value}`, categoryForm)
      const idx = categories.value.findIndex(c => c.id === editingCategoryId.value)
      if (idx !== -1) categories.value[idx] = data
    } else {
      const { data } = await api.post('/api/categories', categoryForm)
      categories.value.unshift(data)
    }
    categoryPanelOpen.value = false
  } catch (err: any) {
    const errors = err.response?.data?.errors
    categoryFormError.value = errors
      ? (Object.values(errors).flat()[0] as string)
      : (err.response?.data?.message ?? 'Something went wrong.')
  } finally { savingCategory.value = false }
}
function confirmDeleteCategory(cat: Category) {
  categoryToDelete.value = cat; deleteCategoryModal.value = true
}
async function deleteCategory() {
  if (!categoryToDelete.value) return
  savingCategory.value = true
  try {
    await api.delete(`/api/categories/${categoryToDelete.value.id}`)
    categories.value = categories.value.filter(c => c.id !== categoryToDelete.value!.id)
    deleteCategoryModal.value = false; categoryToDelete.value = null
  } finally { savingCategory.value = false }
}

// ── Init ──────────────────────────────────────────────────────
onMounted(() => { fetchProducts(); fetchCategories() })
</script>

<style scoped>
.slideover-enter-active, .slideover-leave-active { transition: transform 0.3s cubic-bezier(0.4,0,0.2,1); }
.slideover-enter-from, .slideover-leave-to { transform: translateX(100%); }
.overlay-enter-active, .overlay-leave-active { transition: opacity 0.25s ease; }
.overlay-enter-from, .overlay-leave-to { opacity: 0; }
</style>