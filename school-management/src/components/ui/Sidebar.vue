<template>
  <aside
    :class="[
      'fixed top-0 left-0 z-40 h-screen transition-all duration-300 flex flex-col',
      collapsed ? 'w-[72px]' : 'w-[260px]',
      'bg-white/80 dark:bg-surface-900/80 backdrop-blur-xl border-r border-surface-200/50 dark:border-surface-700/30',
    ]"
  >
    <!-- Logo Area -->
    <div class="flex items-center h-16 px-4 border-b border-surface-200/50 dark:border-surface-700/30 flex-shrink-0">
      <div v-if="!collapsed" class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl gradient-primary flex items-center justify-center shadow-glow-purple relative">
          <span class="text-white font-bold text-sm relative z-10" style="font-family: 'Poppins', sans-serif;">E</span>
        </div>
        <div>
          <h1 class="text-base font-bold text-surface-900 dark:text-white" style="font-family: 'Poppins', sans-serif;">EduNova</h1>
          <p class="text-[9px] text-surface-400 dark:text-surface-500 tracking-wider uppercase">School Management</p>
        </div>
      </div>
      <div v-else class="w-full flex justify-center">
        <div class="w-9 h-9 rounded-xl gradient-primary flex items-center justify-center shadow-glow-purple">
          <span class="text-white font-bold text-sm" style="font-family: 'Poppins', sans-serif;">E</span>
        </div>
      </div>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto scrollbar-thin px-2.5 py-4 space-y-0.5">
      <template v-for="item in menuItems" :key="item.route">
        <div
          v-if="item.divider"
          class="my-3 border-t border-surface-200/50 dark:border-surface-700/30"
        ></div>
        <div
          v-else-if="item.label === 'Overview'"
          class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-[0.15em] text-surface-400 dark:text-surface-500"
        >
          {{ collapsed ? '' : item.label }}
        </div>
        <router-link
          v-else
          :to="item.route"
          class="group relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200"
          :class="isActive(item.route)
            ? 'text-primary-600 dark:text-primary-400'
            : 'text-surface-600 dark:text-surface-400 hover:bg-surface-100 dark:hover:bg-surface-800/50 hover:text-surface-900 dark:hover:text-white'"
        >
          <!-- Active Indicator Bar -->
          <div
            v-if="isActive(item.route)"
            class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full gradient-primary"
          ></div>

          <!-- Active Background -->
          <div
            v-if="isActive(item.route)"
            class="absolute inset-0 rounded-xl bg-primary-50 dark:bg-primary-500/10"
          ></div>

          <!-- Icon -->
          <component
            :is="getIcon(item.icon)"
            :class="[
              'w-5 h-5 flex-shrink-0 relative z-10 transition-all duration-200',
              isActive(item.route)
                ? 'text-primary-500'
                : 'text-surface-400 dark:text-surface-500 group-hover:scale-110 group-hover:text-surface-600 dark:group-hover:text-surface-300',
            ]"
          />

          <!-- Label -->
          <span v-if="!collapsed" class="flex-1 truncate relative z-10">{{ item.label }}</span>

          <!-- Badge -->
          <span
            v-if="item.badge && !collapsed"
            class="px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-danger/10 text-danger relative z-10"
          >
            {{ item.badge > 99 ? '99+' : item.badge }}
          </span>
        </router-link>
      </template>
    </nav>

    <!-- User Section -->
    <div class="border-t border-surface-200/50 dark:border-surface-700/30 p-3 flex-shrink-0">
      <div v-if="!collapsed" class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-full gradient-primary flex items-center justify-center text-white text-xs font-bold flex-shrink-0 ring-2 ring-white dark:ring-surface-800 shadow-glow-purple">
          {{ initials }}
        </div>
        <div class="flex-1 min-w-0">
          <p class="text-sm font-semibold text-surface-900 dark:text-white truncate">{{ user?.firstName }} {{ user?.lastName }}</p>
          <p class="text-[10px] text-surface-500 dark:text-surface-400 uppercase tracking-wider font-medium">{{ roleLabel }}</p>
        </div>
        <button @click="logout" class="p-1.5 rounded-lg hover:bg-surface-100 dark:hover:bg-surface-800 text-surface-400 hover:text-danger transition-colors relative z-10">
          <ArrowRightOnRectangleIcon class="w-4 h-4" />
        </button>
      </div>
      <div v-else class="flex justify-center">
        <div class="w-9 h-9 rounded-full gradient-primary flex items-center justify-center text-white text-xs font-bold ring-2 ring-white dark:ring-surface-800 shadow-glow-purple cursor-pointer" @click="$emit('toggle')">
          {{ initials }}
        </div>
      </div>
    </div>

    <!-- Mobile Overlay -->
    <Transition name="fade">
      <div
        v-if="mobileOpen"
        class="fixed inset-0 bg-black/40 backdrop-blur-sm z-30 lg:hidden"
        @click="$emit('close-mobile')"
      ></div>
    </Transition>
  </aside>
</template>

<script setup>
import { computed } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'
import { useAppStore } from '@/stores/appStore'
import { iconMap } from '@/router/menuConfig'
import { ROLE_LABELS } from '@/utils/constants'
import { ArrowRightOnRectangleIcon } from '@heroicons/vue/24/outline'

defineProps({
  collapsed: { type: Boolean, default: false },
  mobileOpen: { type: Boolean, default: false },
})

defineEmits(['toggle', 'close-mobile'])

const router = useRouter()
const route = useRoute()
const authStore = useAuthStore()
const appStore = useAppStore()

const user = computed(() => authStore.user)
const menuItems = computed(() => appStore.menuItems)
const roleLabel = computed(() => ROLE_LABELS[authStore.role] || '')

const initials = computed(() => {
  const u = authStore.user
  if (!u) return '?'
  return (u.firstName?.[0] || '') + (u.lastName?.[0] || '')
})

function isActive(path) {
  if (path === '/dashboard') return route.path === '/dashboard'
  return route.path.startsWith(path)
}

function getIcon(iconName) {
  return iconMap[iconName]
}

function logout() {
  authStore.logout()
  router.push({ name: 'Login' })
}
</script>
