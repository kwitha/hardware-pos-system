<template>
  <div class="min-h-screen bg-gray-950 flex items-center justify-center px-4 relative overflow-hidden">

    <!-- Background decorations -->
    <div class="absolute inset-0 opacity-5 pointer-events-none"
      style="background-image: linear-gradient(#ffffff 1px, transparent 1px), linear-gradient(90deg, #ffffff 1px, transparent 1px); background-size: 40px 40px;">
    </div>
    <div class="absolute -top-32 -left-32 w-96 h-96 rounded-full bg-indigo-600 opacity-10 blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 -right-32 w-96 h-96 rounded-full bg-violet-600 opacity-10 blur-3xl pointer-events-none"></div>

    <div class="w-full max-w-md z-10">

      <!-- Brand -->
      <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-indigo-600 mb-4 shadow-lg shadow-indigo-900/50">
          <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M9 7H6a2 2 0 00-2 2v9a2 2 0 002 2h12a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1-4H9m4 0a1 1 0 11-2 0 1 1 0 012 0zm-4 4h6"/>
          </svg>
        </div>
        <h1 class="text-2xl font-bold text-white tracking-tight">SwiftPOS</h1>
        <p class="text-gray-500 text-sm mt-1">Point of Sale Management System</p>
      </div>

      <!-- Tab Toggle -->
      <div class="flex bg-gray-900 rounded-xl p-1 mb-6 border border-gray-800" role="tablist">
        <button
          v-for="tab in tabs"
          :key="tab.value"
          type="button"
          role="tab"
          @click="activeTab = tab.value"
          :class="['flex-1 py-2.5 rounded-lg text-sm font-medium transition-all duration-200',
            activeTab === tab.value
              ? 'bg-indigo-600 text-white shadow-md shadow-indigo-900/40'
              : 'text-gray-400 hover:text-gray-300']">
          {{ tab.label }}
        </button>
      </div>

      <!-- LOGIN TAB -->
      <div v-if="activeTab === 'login'" class="bg-gray-900 border border-gray-800 rounded-2xl p-8 shadow-2xl">

        <transition name="fade">
          <div v-if="detectedRole" class="flex items-center gap-2 mb-5">
            <span class="w-2 h-2 rounded-full"
              :class="detectedRole === 'admin' ? 'bg-violet-400' : 'bg-emerald-400'"></span>
            <span class="text-xs font-semibold uppercase tracking-widest"
              :class="detectedRole === 'admin' ? 'text-violet-400' : 'text-emerald-400'">
              {{ detectedRole === 'admin' ? 'Administrator' : 'Cashier Account' }}
            </span>
          </div>
        </transition>

        <form @submit.prevent="handleLogin" class="space-y-5">

          <!-- Email -->
          <div>
            <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">
              Email Address
            </label>
            <div class="relative">
              <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
              </div>
              <input
                v-model="loginForm.email"
                type="email"
                placeholder="Enter your email"
                required
                @input="detectRole"
                class="w-full bg-gray-800 border text-white placeholder-gray-600 rounded-xl py-3 pl-10 pr-4 text-sm focus:outline-none focus:ring-1 transition-colors"
                :class="detectedRole === 'admin'
                  ? 'border-violet-700 focus:border-violet-500 focus:ring-violet-500'
                  : detectedRole === 'cashier'
                  ? 'border-emerald-700 focus:border-emerald-500 focus:ring-emerald-500'
                  : 'border-gray-700 focus:border-indigo-500 focus:ring-indigo-500'"
              />
            </div>
          </div>

          <!-- Password -->
          <div>
            <div class="flex items-center justify-between mb-2">
              <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">Password</label>
              <a href="#" class="text-xs text-indigo-400 hover:text-indigo-300 transition-colors">Forgot password?</a>
            </div>
            <div class="relative">
              <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
              </div>
              <input
                v-model="loginForm.password"
                :type="showPassword ? 'text' : 'password'"
                placeholder="••••••••"
                required
                class="w-full bg-gray-800 border border-gray-700 text-white placeholder-gray-600 rounded-xl py-3 pl-10 pr-12 text-sm focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors"
              />
              <button type="button" @click="showPassword = !showPassword"
                class="absolute inset-y-0 right-3 flex items-center text-gray-500 hover:text-gray-300 transition-colors">
                <svg v-if="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                </svg>
              </button>
            </div>
          </div>

          <!-- Error -->
          <div v-if="loginError"
            class="flex items-center gap-2 bg-red-950 border border-red-800 text-red-400 text-sm rounded-xl px-4 py-3">
            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            {{ loginError }}
          </div>

          <!-- Submit -->
          <button
            type="submit"
            :disabled="auth.loading"
            :class="['w-full py-3 rounded-xl text-sm font-semibold transition-all duration-200 flex items-center justify-center gap-2 mt-1',
              detectedRole === 'admin'
                ? 'bg-violet-600 hover:bg-violet-500 text-white shadow-lg shadow-violet-900/40'
                : 'bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-900/40',
              auth.loading ? 'opacity-60 cursor-not-allowed' : '']">
            <svg v-if="auth.loading" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
            </svg>
            {{ auth.loading ? 'Signing in...' : 'Sign In' }}
          </button>

        </form>

        <p class="text-center text-xs text-gray-600 mt-5">
          New cashier?
          <button type="button" @click="activeTab = 'register'"
            class="text-indigo-400 hover:text-indigo-300 transition-colors font-medium">
            Create an account
          </button>
        </p>
      </div>

      <!-- REGISTER TAB -->
      <div v-if="activeTab === 'register'" class="bg-gray-900 border border-gray-800 rounded-2xl p-8 shadow-2xl">

        <div class="flex items-center gap-2 mb-5">
          <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
          <span class="text-xs font-semibold uppercase tracking-widest text-emerald-400">New Cashier Registration</span>
        </div>

        <form @submit.prevent="handleRegister" class="space-y-4">

          <!-- Name -->
          <div>
            <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Full Name</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
              </div>
              <input v-model="registerForm.name" type="text" placeholder="John Doe" required
                class="w-full bg-gray-800 border border-gray-700 text-white placeholder-gray-600 rounded-xl py-3 pl-10 pr-4 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-colors"/>
            </div>
          </div>

          <!-- Email -->
          <div>
            <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Email Address</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
              </div>
              <input v-model="registerForm.email" type="email" placeholder="cashier@example.com" required
                class="w-full bg-gray-800 border text-white placeholder-gray-600 rounded-xl py-3 pl-10 pr-4 text-sm focus:outline-none transition-colors"
                :class="'border-gray-700 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500'"/>
            </div>
          </div>

          <!-- Password -->
          <div>
            <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Password</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
              </div>
              <input v-model="registerForm.password" :type="showRegPassword ? 'text' : 'password'"
                placeholder="Min. 8 characters" required minlength="8"
                class="w-full bg-gray-800 border border-gray-700 text-white placeholder-gray-600 rounded-xl py-3 pl-10 pr-12 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-colors"/>
              <button type="button" @click="showRegPassword = !showRegPassword"
                class="absolute inset-y-0 right-3 flex items-center text-gray-500 hover:text-gray-300 transition-colors">
                <svg v-if="!showRegPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                </svg>
              </button>
            </div>
          </div>

          <!-- Confirm Password -->
          <div>
            <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Confirm Password</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
              </div>
              <input v-model="registerForm.passwordConfirm" :type="showRegPassword ? 'text' : 'password'"
                placeholder="Re-enter password" required
                class="w-full bg-gray-800 border text-white placeholder-gray-600 rounded-xl py-3 pl-10 pr-4 text-sm focus:outline-none transition-colors"
                :class="passwordMismatch
                  ? 'border-red-600 focus:border-red-500 focus:ring-1 focus:ring-red-500'
                  : 'border-gray-700 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500'"/>
            </div>
            <p v-if="passwordMismatch" class="text-xs text-red-400 mt-1.5">Passwords do not match.</p>
          </div>

          <!-- Register Error -->
          <div v-if="registerError"
            class="flex items-center gap-2 bg-red-950 border border-red-800 text-red-400 text-sm rounded-xl px-4 py-3">
            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            {{ registerError }}
          </div>

          <!-- Register Success -->
          <div v-if="registerSuccess"
            class="flex items-center gap-2 bg-emerald-950 border border-emerald-800 text-emerald-400 text-sm rounded-xl px-4 py-3">
            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            Account created! Redirecting to sign in...
          </div>

          <button
            type="submit"
            :disabled="auth.loading || passwordMismatch"
            class="w-full py-3 rounded-xl text-sm font-semibold transition-all duration-200 flex items-center justify-center gap-2 mt-1 bg-emerald-600 hover:bg-emerald-500 text-white shadow-lg shadow-emerald-900/40 disabled:opacity-50 disabled:cursor-not-allowed">
            <svg v-if="auth.loading" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
            </svg>
            {{ auth.loading ? 'Creating Account...' : 'Create Cashier Account' }}
          </button>

        </form>

        <p class="text-center text-xs text-gray-600 mt-5">
          Already have an account?
          <button type="button" @click="activeTab = 'login'"
            class="text-indigo-400 hover:text-indigo-300 transition-colors font-medium">
            Sign in
          </button>
        </p>
      </div>

      <p class="text-center text-xs text-gray-700 mt-6">&copy; {{ new Date().getFullYear() }} SwiftPOS</p>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, computed } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/auth.store'
import type { ApiError } from '@/types/auth'
import axios from 'axios'

const router = useRouter()
const route  = useRoute()
const auth   = useAuthStore()

const activeTab       = ref<'login' | 'register'>('login')
const detectedRole    = ref<'admin' | 'cashier' | null>(null)
const showPassword    = ref(false)
const showRegPassword = ref(false)
const loginError      = ref('')
const registerError   = ref('')
const registerSuccess = ref(false)

const tabs = [
  { value: 'login',    label: 'Sign In'        },
  { value: 'register', label: 'Create Account' },
]

const loginForm    = reactive({ email: '', password: '' })
const registerForm = reactive({ name: '', email: '', password: '', passwordConfirm: '' })

const passwordMismatch = computed(() =>
  registerForm.passwordConfirm.length > 0 &&
  registerForm.password !== registerForm.passwordConfirm
)

function detectRole() {
  const email = loginForm.email.toLowerCase().trim()
  detectedRole.value = email ? 'cashier' : null
  // Role will be confirmed by backend — this is just a visual hint
}

async function handleLogin() {
  loginError.value = ''
  try {
    await auth.login({ email: loginForm.email, password: loginForm.password })
    const redirect = route.query.redirect as string | undefined
    if (redirect) {
      router.push(redirect)
    } else {
      router.push(auth.isAdmin ? { name: 'admin.dashboard' } : { name: 'cashier.dashboard' })
    }
  } catch (err) {
    if (axios.isAxiosError(err)) {
      const data = err.response?.data as ApiError
      loginError.value = data?.message ?? 'Invalid email or password.'
    } else {
      loginError.value = 'Network error. Please check your connection.'
    }
  }
}

async function handleRegister() {
  if (passwordMismatch.value) return
  registerError.value = ''
  registerSuccess.value = false
  try {
    await auth.register({
      name: registerForm.name,
      email: registerForm.email,
      password: registerForm.password,
      password_confirmation: registerForm.passwordConfirm,
    })
    registerSuccess.value = true
    setTimeout(() => {
      activeTab.value = 'login'
      loginForm.email = registerForm.email
      registerSuccess.value = false
    }, 1800)
  } catch (err) {
    if (axios.isAxiosError(err)) {
      const data = err.response?.data as ApiError
      const firstError = data?.errors ? Object.values(data.errors)[0]?.[0] : undefined
      registerError.value = firstError ?? data?.message ?? 'Registration failed.'
    } else {
      registerError.value = 'Network error. Please check your connection.'
    }
  }
}
</script>

<style scoped>
.fade-enter-active, .fade-leave-active { transition: opacity 0.2s ease; }
.fade-enter-from, .fade-leave-to       { opacity: 0; }
</style>