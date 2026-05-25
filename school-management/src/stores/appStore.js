import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { useAuthStore } from './authStore'
import { menuConfig } from '@/router/menuConfig'

export const useAppStore = defineStore('app', () => {
  const sidebarOpen = ref(true)
  const sidebarCollapsed = ref(false)
  const mobileSidebarOpen = ref(false)
  const currentPageTitle = ref('')

  const authStore = useAuthStore()

  const menuItems = computed(() => {
    const role = authStore.role
    if (!role || !menuConfig[role]) return []
    return menuConfig[role]
  })

  function toggleSidebar() {
    sidebarCollapsed.value = !sidebarCollapsed.value
  }

  function closeSidebar() {
    sidebarOpen.value = false
    mobileSidebarOpen.value = false
  }

  function openSidebar() {
    sidebarOpen.value = true
  }

  function setPageTitle(title) {
    currentPageTitle.value = title
  }

  return {
    sidebarOpen,
    sidebarCollapsed,
    mobileSidebarOpen,
    currentPageTitle,
    menuItems,
    toggleSidebar,
    closeSidebar,
    openSidebar,
    setPageTitle,
  }
})
