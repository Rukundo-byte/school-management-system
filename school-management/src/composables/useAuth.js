import { computed } from 'vue'
import { useAuthStore } from '@/stores/authStore'

export function useAuth() {
  const store = useAuthStore()

  const user = computed(() => store.user)
  const isAuthenticated = computed(() => store.isAuthenticated)
  const role = computed(() => store.role)

  function hasRole(...roles) {
    return roles.includes(store.role)
  }

  function isAdmin() {
    return ['super_admin', 'school_admin'].includes(store.role)
  }

  return {
    user,
    isAuthenticated,
    role,
    hasRole,
    isAdmin,
    login: store.login,
    logout: store.logout,
  }
}
