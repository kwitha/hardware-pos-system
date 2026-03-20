<template>
  <div class="min-h-screen bg-gray-50">

    <!-- Page Header -->
    <div class="bg-white border-b border-gray-200 px-6 py-5">
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-xl font-bold text-gray-900 tracking-tight">Cashiers</h1>
          <p class="text-sm text-gray-500 mt-0.5">Manage cashier accounts and access</p>
        </div>
        <button @click="openCreate"
          class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition-colors shadow-sm">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
          Add Cashier
        </button>
      </div>
    </div>

    <!-- Filters -->
    <div class="px-6 py-4 flex flex-wrap gap-3 items-center bg-white border-b border-gray-100">
      <div class="relative flex-1 min-w-[220px] max-w-sm">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
        </svg>
        <input v-model="search" type="text" placeholder="Search by name or email…"
          class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-gray-50"/>
      </div>
      <select v-model="filterStatus"
        class="text-sm border border-gray-200 rounded-lg px-3 py-2 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-gray-700">
        <option value="">All Status</option>
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
      </select>
      <span class="ml-auto text-xs text-gray-400">{{ filteredCashiers.length }} cashiers</span>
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
          <span class="ml-3 text-sm text-gray-500">Loading cashiers…</span>
        </div>

        <!-- Empty -->
        <div v-else-if="filteredCashiers.length === 0" class="flex flex-col items-center justify-center py-20 text-center">
          <div class="w-14 h-14 rounded-2xl bg-gray-100 flex items-center justify-center mb-4">
            <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
          </div>
          <p class="text-gray-700 font-semibold">No cashiers found</p>
          <p class="text-sm text-gray-400 mt-1">Add your first cashier to get started.</p>
          <button @click="openCreate"
            class="mt-4 inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2 rounded-xl transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Cashier
          </button>
        </div>

        <!-- Table -->
        <table v-else class="w-full text-sm">
          <thead>
            <tr class="border-b border-gray-100 bg-gray-50">
              <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Cashier</th>
              <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Email</th>
              <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Role</th>
              <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
              <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Created</th>
              <th class="px-4 py-3"></th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-50">
            <tr v-for="cashier in filteredCashiers" :key="cashier.id"
              class="hover:bg-gray-50 transition-colors group">

              <!-- Name + Avatar -->
              <td class="px-4 py-3">
                <div class="flex items-center gap-3">
                  <div class="w-9 h-9 rounded-full bg-indigo-100 flex items-center justify-center flex-shrink-0 border border-indigo-200">
                    <span class="text-sm font-bold text-indigo-600">{{ initials(cashier.name) }}</span>
                  </div>
                  <span class="font-semibold text-gray-900">{{ cashier.name }}</span>
                </div>
              </td>

              <!-- Email -->
              <td class="px-4 py-3 text-gray-500">{{ cashier.email }}</td>

              <!-- Role -->
              <td class="px-4 py-3">
                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-violet-50 text-violet-700 border border-violet-100">
                  Cashier
                </span>
              </td>

              <!-- Status -->
              <td class="px-4 py-3 text-center">
                <button @click="toggleStatus(cashier)"
                  :class="['inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold transition-colors cursor-pointer',
                    cashier.is_active
                      ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100'
                      : 'bg-gray-100 text-gray-500 border border-gray-200 hover:bg-gray-200']">
                  <span class="w-1.5 h-1.5 rounded-full mr-1.5"
                    :class="cashier.is_active ? 'bg-emerald-500' : 'bg-gray-400'"></span>
                  {{ cashier.is_active ? 'Active' : 'Inactive' }}
                </button>
              </td>

              <!-- Created -->
              <td class="px-4 py-3 text-gray-400 text-xs">{{ formatDate(cashier.created_at) }}</td>

              <!-- Actions -->
              <td class="px-4 py-3">
                <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                  <button @click="openEdit(cashier)"
                    class="p-1.5 rounded-lg hover:bg-indigo-50 text-gray-400 hover:text-indigo-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                  </button>
                  <button @click="confirmDelete(cashier)"
                    class="p-1.5 rounded-lg hover:bg-red-50 text-gray-400 hover:text-red-600 transition-colors">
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

    <!-- ─── SLIDE-OVER PANEL ─── -->
    <Teleport to="body">
      <Transition name="overlay">
        <div v-if="panelOpen" class="fixed inset-0 bg-black/40 z-40 backdrop-blur-sm" @click="panelOpen = false"/>
      </Transition>
      <Transition name="slideover">
        <div v-if="panelOpen" class="fixed top-0 right-0 h-full w-full max-w-md bg-white z-50 shadow-2xl flex flex-col">

          <!-- Panel Header -->
          <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100 bg-gray-950">
            <div>
              <h2 class="text-lg font-bold text-white">{{ isEditing ? 'Edit Cashier' : 'Add Cashier' }}</h2>
              <p class="text-xs text-gray-400 mt-0.5">{{ isEditing ? 'Update cashier details' : 'Create a new cashier account' }}</p>
            </div>
            <button @click="panelOpen = false" class="p-2 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800 transition-colors">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>

          <!-- Panel Body -->
          <div class="flex-1 overflow-y-auto px-6 py-6 space-y-5">

            <!-- Avatar preview -->
            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl border border-gray-100">
              <div class="w-12 h-12 rounded-full bg-indigo-100 border border-indigo-200 flex items-center justify-center flex-shrink-0">
                <span class="text-lg font-bold text-indigo-600">{{ initials(form.name || '?') }}</span>
              </div>
              <div>
                <p class="font-semibold text-gray-800 text-sm">{{ form.name || 'New Cashier' }}</p>
                <p class="text-xs text-gray-400">{{ form.email || 'email@example.com' }}</p>
              </div>
            </div>

            <!-- Name -->
            <div>
              <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Full Name <span class="text-red-400">*</span></label>
              <input v-model="form.name" type="text" placeholder="e.g. Jane Doe"
                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 text-gray-900"/>
            </div>

            <!-- Email -->
            <div>
              <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Email Address <span class="text-red-400">*</span></label>
              <input v-model="form.email" type="email" placeholder="cashier@example.com"
                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 text-gray-900"/>
            </div>

            <!-- Password -->
            <div>
              <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                Password <span class="text-red-400">*</span>
                <span v-if="isEditing" class="normal-case font-normal text-gray-400 ml-1">(leave blank to keep current)</span>
              </label>
              <div class="relative">
                <input v-model="form.password" :type="showPassword ? 'text' : 'password'"
                  :placeholder="isEditing ? '••••••••' : 'Min. 8 characters'"
                  :required="!isEditing"
                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 pr-10 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 text-gray-900"/>
                <button type="button" @click="showPassword = !showPassword"
                  class="absolute inset-y-0 right-3 flex items-center text-gray-400 hover:text-gray-600 transition-colors">
                  <svg v-if="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                  </svg>
                  <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                  </svg>
                </button>
              </div>
            </div>

            <!-- Form Error -->
            <div v-if="formError"
              class="flex items-center gap-2 bg-red-50 border border-red-200 text-red-600 text-sm rounded-xl px-4 py-3">
              <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
              </svg>
              {{ formError }}
            </div>
          </div>

          <!-- Panel Footer -->
          <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex items-center justify-end gap-3">
            <button @click="panelOpen = false"
              class="px-4 py-2.5 text-sm font-medium text-gray-600 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
              Cancel
            </button>
            <button @click="saveCashier" :disabled="saving"
              class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl transition-colors disabled:opacity-60 shadow-sm">
              <svg v-if="saving" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
              </svg>
              {{ saving ? 'Saving…' : isEditing ? 'Update Cashier' : 'Add Cashier' }}
            </button>
          </div>
        </div>
      </Transition>
    </Teleport>

    <!-- ─── DELETE MODAL ─── -->
    <Teleport to="body">
      <Transition name="overlay">
        <div v-if="deleteModal" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center px-4 backdrop-blur-sm">
          <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6">
            <div class="flex items-center justify-center w-12 h-12 rounded-2xl bg-red-50 mx-auto mb-4">
              <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
              </svg>
            </div>
            <h3 class="text-center text-lg font-bold text-gray-900">Delete Cashier</h3>
            <p class="text-center text-sm text-gray-500 mt-2">
              Are you sure you want to delete <span class="font-semibold text-gray-700">{{ cashierToDelete?.name }}</span>? This cannot be undone.
            </p>
            <div class="flex gap-3 mt-6">
              <button @click="deleteModal = false"
                class="flex-1 px-4 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">
                Cancel
              </button>
              <button @click="deleteCashier" :disabled="saving"
                class="flex-1 px-4 py-2.5 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-xl transition-colors disabled:opacity-60">
                {{ saving ? 'Deleting…' : 'Delete' }}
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
interface Cashier {
  id: number
  name: string
  email: string
  role: string
  is_active: boolean
  created_at: string
}

// ── State ─────────────────────────────────────────────────────
const cashiers       = ref<Cashier[]>([])
const loading        = ref(false)
const saving         = ref(false)
const panelOpen      = ref(false)
const deleteModal    = ref(false)
const isEditing      = ref(false)
const editingId      = ref<number | null>(null)
const cashierToDelete = ref<Cashier | null>(null)
const formError      = ref('')
const showPassword   = ref(false)
const search         = ref('')
const filterStatus   = ref('')

const defaultForm = () => ({ name: '', email: '', password: '' })
const form = reactive(defaultForm())

// ── Computed ──────────────────────────────────────────────────
const filteredCashiers = computed(() => {
  let list = cashiers.value
  if (search.value.trim()) {
    const q = search.value.toLowerCase()
    list = list.filter(c =>
      c.name.toLowerCase().includes(q) ||
      c.email.toLowerCase().includes(q)
    )
  }
  if (filterStatus.value === 'active')   list = list.filter(c => c.is_active)
  if (filterStatus.value === 'inactive') list = list.filter(c => !c.is_active)
  return list
})

// ── Helpers ───────────────────────────────────────────────────
function initials(name: string) {
  return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2)
}
function formatDate(date: string) {
  return new Date(date).toLocaleDateString('en-KE', { day: 'numeric', month: 'short', year: 'numeric' })
}

// ── Fetch ─────────────────────────────────────────────────────
async function fetchCashiers() {
  loading.value = true
  try {
    const { data } = await api.get('/api/cashiers')
    cashiers.value = data
  } finally {
    loading.value = false
  }
}

// ── Panel ─────────────────────────────────────────────────────
function openCreate() {
  isEditing.value = false
  editingId.value = null
  Object.assign(form, defaultForm())
  showPassword.value = false
  formError.value = ''
  panelOpen.value = true
}

function openEdit(cashier: Cashier) {
  isEditing.value = true
  editingId.value = cashier.id
  form.name     = cashier.name
  form.email    = cashier.email
  form.password = ''
  showPassword.value = false
  formError.value = ''
  panelOpen.value = true
}

// ── Save ──────────────────────────────────────────────────────
async function saveCashier() {
  formError.value = ''
  if (!form.name.trim())  { formError.value = 'Full name is required.'; return }
  if (!form.email.trim()) { formError.value = 'Email address is required.'; return }
  if (!isEditing.value && !form.password) { formError.value = 'Password is required.'; return }

  saving.value = true
  try {
    const payload: Record<string, string> = { name: form.name, email: form.email }
    if (form.password) payload.password = form.password

    if (isEditing.value && editingId.value) {
      const { data } = await api.put(`/api/cashiers/${editingId.value}`, payload)
      const idx = cashiers.value.findIndex(c => c.id === editingId.value)
      if (idx !== -1) cashiers.value[idx] = data
    } else {
      const { data } = await api.post('/api/cashiers', payload)
      cashiers.value.unshift(data)
    }
    panelOpen.value = false
  } catch (err: any) {
    const errors = err.response?.data?.errors
    formError.value = errors
      ? (Object.values(errors).flat()[0] as string)
      : (err.response?.data?.message ?? 'Something went wrong.')
  } finally {
    saving.value = false
  }
}

// ── Toggle Status ─────────────────────────────────────────────
async function toggleStatus(cashier: Cashier) {
  try {
    const { data } = await api.patch(`/api/cashiers/${cashier.id}/toggle`)
    const idx = cashiers.value.findIndex(c => c.id === cashier.id)
    if (idx !== -1) cashiers.value[idx] = data
  } catch {
    // silently fail — could add a toast here
  }
}

// ── Delete ────────────────────────────────────────────────────
function confirmDelete(cashier: Cashier) {
  cashierToDelete.value = cashier
  deleteModal.value = true
}
async function deleteCashier() {
  if (!cashierToDelete.value) return
  saving.value = true
  try {
    await api.delete(`/api/cashiers/${cashierToDelete.value.id}`)
    cashiers.value = cashiers.value.filter(c => c.id !== cashierToDelete.value!.id)
    deleteModal.value = false
    cashierToDelete.value = null
  } finally {
    saving.value = false
  }
}

// ── Init ──────────────────────────────────────────────────────
onMounted(fetchCashiers)
</script>

<style scoped>
.slideover-enter-active, .slideover-leave-active { transition: transform 0.3s cubic-bezier(0.4,0,0.2,1); }
.slideover-enter-from, .slideover-leave-to { transform: translateX(100%); }
.overlay-enter-active, .overlay-leave-active { transition: opacity 0.25s ease; }
.overlay-enter-from, .overlay-leave-to { opacity: 0; }
</style>