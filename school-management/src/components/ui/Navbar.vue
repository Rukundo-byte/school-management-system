<template>
  <header class="sticky top-0 z-30 h-16 bg-white/80 dark:bg-surface-900/80 backdrop-blur-xl border-b border-surface-200/50 dark:border-surface-700/30 flex items-center justify-between px-4 lg:px-6">
    <div class="flex items-center gap-3">
      <button
        class="p-2 rounded-xl text-surface-500 hover:bg-surface-100 dark:hover:bg-surface-800 hover:text-surface-700 dark:hover:text-surface-200 transition-all lg:hidden"
        @click="$emit('toggle-sidebar')"
      >
        <Bars3Icon class="w-5 h-5" />
      </button>
      <div class="hidden sm:flex items-center gap-2">
        <h2 class="text-lg font-bold text-surface-900 dark:text-white" style="font-family: 'Poppins', sans-serif;">{{ pageTitle }}</h2>
      </div>
    </div>

    <div class="flex items-center gap-1.5">
      <!-- Premium Search -->
      <div class="relative hidden md:block group">
        <MagnifyingGlassIcon class="absolute left-3.5 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-surface-400 transition-colors duration-200 group-focus-within:text-primary-500" />
        <input
          v-model="searchQuery"
          type="text"
          placeholder="Search... (Ctrl+K)"
          class="w-56 lg:w-72 pl-9.5 pr-3 py-2 text-sm rounded-xl border border-surface-200 dark:border-surface-700 bg-surface-50 dark:bg-surface-800 text-surface-900 dark:text-white placeholder-surface-400 outline-none transition-all duration-200 focus:border-primary-500/50 focus:ring-2 focus:ring-primary-500/20 group-focus-within:shadow-glow-purple"
          @keydown.ctrl.k.prevent="$emit('open-search')"
        />
      </div>

      <!-- Theme Toggle -->
      <ThemeToggle />

      <!-- Language Selector -->
      <div class="relative">
        <button
          @click="langOpen = !langOpen"
          class="px-2.5 py-1.5 rounded-xl text-xs font-medium text-surface-600 dark:text-surface-400 hover:bg-surface-100 dark:hover:bg-surface-800 transition-all flex items-center gap-1.5"
        >
          <span class="w-5 h-3.5 rounded-sm flex items-center justify-center text-[8px] font-bold bg-surface-200 dark:bg-surface-700 text-surface-600 dark:text-surface-400">EN</span>
          <ChevronDownIcon class="w-3 h-3" />
        </button>
        <Transition name="fade">
          <div
            v-if="langOpen"
            class="absolute right-0 mt-2 w-32 glass rounded-xl border border-surface-200/50 dark:border-surface-700/30 shadow-medium py-1 z-50"
          >
            <button
              v-for="lang in languages"
              :key="lang.code"
              @click="switchLang(lang.code)"
              class="w-full px-3 py-2 text-xs text-left text-surface-700 dark:text-surface-300 hover:bg-surface-100 dark:hover:bg-surface-800 hover:text-primary-600 dark:hover:text-primary-400 transition-colors"
            >
              {{ lang.label }}
            </button>
          </div>
        </Transition>
      </div>

      <!-- Notification Bell -->
      <div class="relative">
        <button
          @click="notifOpen = !notifOpen"
          class="relative p-2 rounded-xl text-surface-400 hover:text-surface-600 dark:hover:text-surface-200 hover:bg-surface-100 dark:hover:bg-surface-800 transition-all"
        >
          <BellIcon class="w-5 h-5" />
          <span
            v-if="unreadCount > 0"
            class="absolute -top-0.5 -right-0.5 w-4.5 h-4.5 bg-danger text-white text-[9px] font-bold rounded-full flex items-center justify-center ring-2 ring-white dark:ring-surface-900 animate-pulse-soft"
          >
            {{ unreadCount > 9 ? '9+' : unreadCount }}
          </span>
        </button>
        <Transition name="fade">
          <div
            v-if="notifOpen"
            class="absolute right-0 mt-2 w-80 z-50"
          >
            <NotificationPanel
              :notifications="notifications"
              :unread-count="unreadCount"
              @mark-read="markRead"
              @mark-all-read="markAllRead"
            />
          </div>
        </Transition>
      </div>

      <!-- User Menu -->
      <div class="relative">
        <button
          @click="userMenuOpen = !userMenuOpen"
          class="flex items-center gap-2 p-1 rounded-xl hover:bg-surface-100 dark:hover:bg-surface-800 transition-all ml-1"
        >
          <div class="w-8 h-8 rounded-full gradient-primary flex items-center justify-center text-white text-xs font-bold ring-2 ring-white dark:ring-surface-800 shadow-glow-purple">
            {{ initials }}
          </div>
          <ChevronDownIcon class="w-4 h-4 text-surface-400 hidden sm:block transition-transform duration-200" :class="userMenuOpen ? 'rotate-180' : ''" />
        </button>
        <Transition name="fade">
          <div
            v-if="userMenuOpen"
            class="absolute right-0 mt-2 w-48 glass rounded-xl border border-surface-200/50 dark:border-surface-700/30 shadow-medium py-1 z-50"
          >
            <div class="px-3 py-2.5 border-b border-surface-200/50 dark:border-surface-700/30 mb-1">
              <p class="text-sm font-semibold text-surface-900 dark:text-white truncate">{{ user?.firstName }} {{ user?.lastName }}</p>
              <p class="text-[10px] text-surface-500 dark:text-surface-400 font-medium uppercase tracking-wider">{{ roleLabel }}</p>
            </div>
            <button
              v-for="opt in userMenuOptions"
              :key="opt.label"
              @click="opt.action(); userMenuOpen = false"
              class="w-full flex items-center gap-2.5 px-3 py-2.5 text-xs font-medium text-surface-700 dark:text-surface-300 hover:bg-surface-100 dark:hover:bg-surface-800 hover:text-primary-600 dark:hover:text-primary-400 transition-colors"
            >
              <component :is="opt.icon" class="w-4 h-4" />
              {{ opt.label }}
            </button>
          </div>
        </Transition>
      </div>
    </div>
  </header>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'
import { useThemeStore } from '@/stores/themeStore'
import { useNotificationStore } from '@/stores/notificationStore'
import { useAppStore } from '@/stores/appStore'
import { getInitials } from '@/utils/formatters'
import {
  Bars3Icon, MagnifyingGlassIcon, BellIcon,
  ChevronDownIcon,
  ArrowRightOnRectangleIcon, UserCircleIcon, Cog6ToothIcon,
} from '@heroicons/vue/24/outline'
import ThemeToggle from '@/components/ui/ThemeToggle.vue'
import NotificationPanel from '@/components/ui/NotificationPanel.vue'

defineEmits(['toggle-sidebar', 'open-search'])

const router = useRouter()
const authStore = useAuthStore()
const themeStore = useThemeStore()
const notifStore = useNotificationStore()
const appStore = useAppStore()

const searchQuery = ref('')
const notifOpen = ref(false)
const langOpen = ref(false)
const userMenuOpen = ref(false)

const user = computed(() => authStore.user)
const roleLabel = computed(() => {
  const labels = { admin: 'Administrator', teacher: 'Teacher', student: 'Student', parent: 'Parent', librarian: 'Librarian' }
  return labels[authStore.role] || ''
})
const initials = computed(() => getInitials(user.value?.firstName + ' ' + user.value?.lastName))
const pageTitle = computed(() => appStore.pageTitle)
const notifications = computed(() => notifStore.notifications || [])
const unreadCount = computed(() => notifStore.unreadCount || 0)

const languages = [
  { code: 'en', label: 'English' },
  { code: 'fr', label: 'Français' },
  { code: 'rw', label: 'Kinyarwanda' },
]

function switchLang(code) {
  langOpen.value = false
}

const userMenuOptions = [
  { label: 'Profile', icon: UserCircleIcon, action: () => router.push({ name: 'Profile' }) },
  { label: 'Settings', icon: Cog6ToothIcon, action: () => router.push({ name: 'Settings' }) },
  { label: 'Logout', icon: ArrowRightOnRectangleIcon, action: () => { authStore.logout(); router.push({ name: 'Login' }) } },
]

function markRead(id) {
  notifStore.markRead(id)
}

function markAllRead() {
  notifStore.markAllRead()
}

function closeDropdowns(e) {
  if (!e.target.closest('[class*="relative"]')) {
    notifOpen.value = false
    langOpen.value = false
    userMenuOpen.value = false
  }
}

onMounted(() => document.addEventListener('click', closeDropdowns))
onUnmounted(() => document.removeEventListener('click', closeDropdowns))
</script>
