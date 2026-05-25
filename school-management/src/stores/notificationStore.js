import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import {
  getNotifications as apiGetNotifications,
  markNotificationAsRead as apiMarkRead,
  markAllNotificationsAsRead as apiMarkAllRead,
} from '@/services/notificationService'

export const useNotificationStore = defineStore('notifications', () => {
  const notifications = ref([])
  const loading = ref(false)

  const unreadCount = computed(() => notifications.value.filter((n) => !n.read).length)

  async function fetchNotifications() {
    loading.value = true
    try {
      const response = await apiGetNotifications()
      notifications.value = response.data || []
    } catch {
      notifications.value = []
    } finally {
      loading.value = false
    }
  }

  async function markAsRead(id) {
    try {
      await apiMarkRead(id)
      const n = notifications.value.find((n) => n.id === id)
      if (n) n.read = true
    } catch {
      // silently fail
    }
  }

  async function markAllAsRead() {
    try {
      await apiMarkAllRead()
      notifications.value.forEach((n) => { n.read = true })
    } catch {
      // silently fail
    }
  }

  function addNotification(notification) {
    notifications.value.unshift({
      id: Date.now(),
      timestamp: new Date().toISOString(),
      read: false,
      ...notification,
    })
  }

  return {
    notifications,
    loading,
    unreadCount,
    fetchNotifications,
    markAsRead,
    markAllAsRead,
    addNotification,
  }
})
