import { computed } from 'vue'
import { useNotificationStore } from '@/stores/notificationStore'

export function useNotifications() {
  const store = useNotificationStore()

  const unreadCount = computed(() => store.unreadCount)
  const notifications = computed(() => store.notifications)

  function markAsRead(id) {
    store.markAsRead(id)
  }

  function markAllAsRead() {
    store.markAllAsRead()
  }

  return {
    notifications,
    unreadCount,
    markAsRead,
    markAllAsRead,
    fetch: store.fetchNotifications,
  }
}
