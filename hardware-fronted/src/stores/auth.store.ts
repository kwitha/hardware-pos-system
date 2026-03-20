import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import axios from 'axios'
import type { User, LoginPayload, RegisterPayload } from '@/types/auth'

const api = axios.create({
  baseURL: 'http://127.0.0.1:8000',
  headers: {
    'Accept': 'application/json',
    'Content-Type': 'application/json',
  },
})

api.interceptors.request.use((config) => {
  const token = localStorage.getItem('auth_token')
  if (token) config.headers.Authorization = `Bearer ${token}`
  return config
})

export const useAuthStore = defineStore('auth', () => {
  const user    = ref<User | null>(null)
  const loading = ref(false)

  const isAdmin    = computed(() => user.value?.role === 'admin')
  const isCashier  = computed(() => user.value?.role === 'cashier')
  const isLoggedIn = computed(() => !!user.value)

  async function login(payload: LoginPayload) {
    loading.value = true
    try {
      const { data } = await api.post('/api/auth/login', payload)
      localStorage.setItem('auth_token', data.token)
      user.value = data.user
    } finally {
      loading.value = false
    }
  }

  async function register(payload: RegisterPayload) {
    loading.value = true
    try {
      const { data } = await api.post('/api/auth/register', payload)
      localStorage.setItem('auth_token', data.token)
      user.value = data.user
    } finally {
      loading.value = false
    }
  }

  async function logout() {
    try {
      await api.post('/api/auth/logout')
    } finally {
      localStorage.removeItem('auth_token')
      user.value = null
    }
  }

  async function fetchUser() {
    const token = localStorage.getItem('auth_token')
    if (!token) return
    try {
      const { data } = await api.get('/api/auth/me')
      user.value = data.user
    } catch {
      localStorage.removeItem('auth_token')
      user.value = null
    }
  }

  return { user, loading, isAdmin, isCashier, isLoggedIn, login, register, logout, fetchUser }
})