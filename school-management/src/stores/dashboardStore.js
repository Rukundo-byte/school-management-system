import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '@/services/api'

export const useDashboardStore = defineStore('dashboard', () => {
  const stats = ref(null)
  const loading = ref(false)

  async function fetchStats(role = 'school_admin') {
    loading.value = true
    try {
      const { data } = await api.get('/dashboard')
      stats.value = data.data
    } catch {
      stats.value = null
    } finally {
      loading.value = false
    }
  }

  return { stats, loading, fetchStats }
})
