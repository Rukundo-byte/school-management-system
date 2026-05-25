<template>
  <div class="min-h-screen bg-surface-50 dark:bg-surface-950">
    <!-- Sidebar -->
    <Sidebar
      :collapsed="appStore.sidebarCollapsed"
      :mobile-open="appStore.mobileSidebarOpen"
      @toggle="appStore.toggleSidebar()"
      @close-mobile="appStore.closeSidebar()"
    />

    <!-- Main content -->
    <div
      :class="[
        'transition-all duration-300 min-h-screen flex flex-col',
        appStore.sidebarCollapsed ? 'lg:ml-[72px]' : 'lg:ml-[260px]',
      ]"
    >
      <!-- Navbar -->
      <Navbar />

      <!-- Page content -->
      <main class="flex-1 p-4 sm:p-6 lg:p-8">
        <router-view v-slot="{ Component }">
          <transition name="page" mode="out-in">
            <component :is="Component" />
          </transition>
        </router-view>
      </main>

      <!-- Footer -->
      <footer class="px-6 py-4 border-t border-surface-200/50 dark:border-surface-700/30">
        <div class="flex items-center justify-between text-xs text-surface-400">
          <p>&copy; {{ new Date().getFullYear() }} EduNova. All rights reserved.</p>
          <div class="flex items-center gap-4">
            <a href="#" class="hover:text-surface-600 dark:hover:text-surface-200 transition-colors">Privacy</a>
            <a href="#" class="hover:text-surface-600 dark:hover:text-surface-200 transition-colors">Terms</a>
            <a href="#" class="hover:text-surface-600 dark:hover:text-surface-200 transition-colors">Support</a>
          </div>
        </div>
      </footer>
    </div>
  </div>
</template>

<script setup>
import { onMounted } from 'vue'
import { useAppStore } from '@/stores/appStore'
import Sidebar from '@/components/ui/Sidebar.vue'
import Navbar from '@/components/ui/Navbar.vue'

const appStore = useAppStore()

onMounted(() => {
  const handleResize = () => {
    if (window.innerWidth < 1024) {
      appStore.sidebarCollapsed = true
    }
  }
  handleResize()
  window.addEventListener('resize', handleResize)
})
</script>

<style>
.page-enter-active, .page-leave-active {
  transition: opacity 0.2s ease, transform 0.2s ease;
}
.page-enter-from {
  opacity: 0;
  transform: translateY(8px);
}
.page-leave-to {
  opacity: 0;
  transform: translateY(-8px);
}
</style>
