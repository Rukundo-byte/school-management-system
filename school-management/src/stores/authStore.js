import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import {
  login as apiLogin,
  register as apiRegister,
  getCurrentUser as apiGetCurrentUser,
  impersonate as apiImpersonate,
} from '@/services/authService'
import api from '@/services/api'

export const useAuthStore = defineStore('auth', () => {
  const user = ref(null)
  const token = ref(localStorage.getItem('auth_token') || null)
  const loading = ref(false)
  const error = ref(null)

  const isAuthenticated = computed(() => !!token.value && !!user.value)
  const role = computed(() => user.value?.role || null)
  const fullName = computed(() =>
    user.value ? `${user.value.firstName} ${user.value.lastName}` : '',
  )

  async function login(email, password, role = null) {
    loading.value = true
    error.value = null
    try {
      const response = await apiLogin(email, password, role)
      user.value = response.data.user
      token.value = response.data.token
      localStorage.setItem('auth_token', token.value)
      localStorage.setItem('auth_user', JSON.stringify(user.value))
      return true
    } catch (err) {
      if (err.isNetworkError) {
        error.value = 'Cannot connect to server. Make sure the backend is running on port 8000.'
      } else {
        error.value = err.message || err?.data?.message || 'Login failed'
      }
      return false
    } finally {
      loading.value = false
    }
  }

  async function impersonateUser(userId) {
    loading.value = true
    error.value = null
    try {
      const response = await apiImpersonate(userId)
      user.value = response.data.user
      token.value = response.data.token
      localStorage.setItem('auth_token', token.value)
      localStorage.setItem('auth_user', JSON.stringify(user.value))
      return true
    } catch (err) {
      if (err.isNetworkError) {
        error.value = 'Cannot connect to server. Make sure the backend is running on port 8000.'
      } else {
        error.value = err.message || 'Impersonation failed'
      }
      return false
    } finally {
      loading.value = false
    }
  }

  async function register(data) {
    loading.value = true
    error.value = null
    try {
      const response = await apiRegister(data)
      user.value = response.data.user
      token.value = response.data.token
      localStorage.setItem('auth_token', token.value)
      localStorage.setItem('auth_user', JSON.stringify(user.value))
      return true
    } catch (err) {
      error.value = err.message || 'Registration failed'
      return false
    } finally {
      loading.value = false
    }
  }

  async function fetchUser() {
    try {
      const response = await apiGetCurrentUser()
      user.value = response.data.user
    } catch {
      logout()
    }
  }

  async function logout() {
    try {
      await api.post('/auth/logout')
    } catch {
      // proceed with local logout even if API call fails
    }
    user.value = null
    token.value = null
    error.value = null
    localStorage.removeItem('auth_token')
    localStorage.removeItem('auth_user')
  }

  function restoreSession() {
    const stored = localStorage.getItem('auth_user')
    const storedToken = localStorage.getItem('auth_token')
    if (stored && storedToken) {
      try {
        user.value = JSON.parse(stored)
        token.value = storedToken
      } catch {
        logout()
      }
    }
  }

  restoreSession()

  return {
    user,
    token,
    loading,
    error,
    isAuthenticated,
    role,
    fullName,
    login,
    register,
    impersonateUser,
    fetchUser,
    logout,
    restoreSession,
  }
})
