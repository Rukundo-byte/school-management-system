<template>
  <div class="animate-fadeIn">
    <PageHeader title="Notifications" subtitle="Stay updated">
      <button
        @click="markAllRead"
        class="px-4 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all flex items-center gap-2"
      >
        <CheckIcon class="w-4 h-4" />
        Mark All Read
      </button>
    </PageHeader>

    <!-- Filter tabs -->
    <div class="flex gap-2 mb-6 overflow-x-auto pb-2 scrollbar-thin">
      <button
        v-for="tab in filterTabs"
        :key="tab"
        @click="selectedFilter = tab"
        :class="[
          'px-5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 whitespace-nowrap',
          selectedFilter === tab
            ? 'gradient-primary text-white shadow-md'
            : 'glass border border-surface-200/50 dark:border-surface-700/30 text-surface-600 dark:text-surface-400 hover:bg-surface-100 dark:hover:bg-surface-800'
        ]"
      >{{ tab }}</button>
    </div>

    <!-- Notifications list -->
    <div class="space-y-3">
      <div
        v-for="(notification, index) in paginatedNotifications"
        :key="notification.id"
        @click="markRead(notification)"
        :class="[
          'glass rounded-2xl p-4 border card-hover cursor-pointer transition-all duration-200 animate-fadeIn',
          notification.read
            ? 'border-surface-200/50 dark:border-surface-700/30 opacity-80'
            : 'border-primary-500/20 dark:border-primary-500/30 bg-primary-50/30 dark:bg-primary-500/5',
        ]"
        :style="{ animationDelay: `${index * 50}ms` }"
      >
        <div class="flex items-start gap-4">
          <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0" :class="typeIconBg(notification.type)">
            <component :is="typeIcon(notification.type)" class="w-5 h-5" :class="typeIconColor(notification.type)" />
          </div>
          <div class="flex-1 min-w-0">
            <div class="flex items-start justify-between gap-2">
              <div>
                <h4 class="text-sm font-semibold" :class="notification.read ? 'text-surface-700 dark:text-surface-300' : 'text-surface-900 dark:text-white'">{{ notification.title }}</h4>
                <p class="text-xs text-surface-500 dark:text-surface-400 mt-0.5">{{ notification.message }}</p>
              </div>
              <div v-if="!notification.read" class="w-2 h-2 rounded-full bg-primary-500 flex-shrink-0 mt-1.5"></div>
            </div>
            <div class="flex items-center gap-3 mt-2">
              <span class="text-[10px] text-surface-400">{{ timeAgo(notification.timestamp) }}</span>
              <span class="text-[10px] px-2 py-0.5 rounded-full bg-surface-100 dark:bg-surface-800 text-surface-500 capitalize">{{ notification.type }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-if="!paginatedNotifications.length" class="glass rounded-2xl p-12 text-center border border-surface-200/50 dark:border-surface-700/30 mt-6">
      <BellSlashIcon class="w-12 h-12 mx-auto text-surface-300 dark:text-surface-600 mb-3" />
      <p class="text-sm font-medium text-surface-500">No notifications</p>
      <p class="text-xs text-surface-400 mt-1">You're all caught up!</p>
    </div>

    <!-- Pagination -->
    <div v-if="totalPages > 1" class="flex items-center justify-center gap-2 mt-6">
      <button
        @click="currentPage = Math.max(1, currentPage - 1)"
        :disabled="currentPage === 1"
        class="p-2 rounded-xl glass border border-surface-200/50 dark:border-surface-700/30 text-surface-500 hover:bg-surface-100 dark:hover:bg-surface-800 disabled:opacity-30 transition-all"
      >
        <ChevronLeftIcon class="w-4 h-4" />
      </button>
      <button
        v-for="p in visiblePages"
        :key="p"
        :class="[
          'px-3 py-1.5 text-xs font-medium rounded-xl transition-all',
          p === currentPage
            ? 'gradient-primary text-white shadow-md'
            : 'glass border border-surface-200/50 dark:border-surface-700/30 text-surface-600 dark:text-surface-400 hover:bg-surface-100 dark:hover:bg-surface-800'
        ]"
      >{{ p }}</button>
      <button
        @click="currentPage = Math.min(totalPages, currentPage + 1)"
        :disabled="currentPage === totalPages"
        class="p-2 rounded-xl glass border border-surface-200/50 dark:border-surface-700/30 text-surface-500 hover:bg-surface-100 dark:hover:bg-surface-800 disabled:opacity-30 transition-all"
      >
        <ChevronRightIcon class="w-4 h-4" />
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import PageHeader from '@/components/ui/PageHeader.vue'
import { CheckIcon, ChevronLeftIcon, ChevronRightIcon, BellSlashIcon } from '@heroicons/vue/24/outline'
import { AcademicCapIcon, CreditCardIcon, CalendarDaysIcon, DocumentTextIcon, InformationCircleIcon } from '@heroicons/vue/24/outline'
import { timeAgo } from '@/utils/formatters'
import { getNotifications, markNotificationAsRead, markAllNotificationsAsRead } from '@/services/notificationService'

const selectedFilter = ref('All')
const currentPage = ref(1)
const perPage = 5
const loading = ref(false)

const filterTabs = ['All', 'Unread', 'Read']

const notifications = ref([])

onMounted(async () => {
  loading.value = true
  try {
    const res = await getNotifications()
    notifications.value = res.data || []
  } finally {
    loading.value = false
  }
})

const filteredNotifications = computed(() => {
  let result = notifications.value
  if (selectedFilter.value === 'Unread') result = result.filter(n => !n.read)
  else if (selectedFilter.value === 'Read') result = result.filter(n => n.read)
  return result.sort((a, b) => new Date(b.timestamp) - new Date(a.timestamp))
})

const totalPages = computed(() => Math.ceil(filteredNotifications.value.length / perPage))

const paginatedNotifications = computed(() => {
  const start = (currentPage.value - 1) * perPage
  return filteredNotifications.value.slice(start, start + perPage)
})

const visiblePages = computed(() => {
  const pages = []
  const total = totalPages.value
  const current = currentPage.value
  if (total <= 5) {
    for (let i = 1; i <= total; i++) pages.push(i)
  } else {
    pages.push(1)
    if (current > 3) pages.push('...')
    for (let i = Math.max(2, current - 1); i <= Math.min(total - 1, current + 1); i++) pages.push(i)
    if (current < total - 2) pages.push('...')
    pages.push(total)
  }
  return pages
})

function typeIcon(type) {
  const map = {
    attendance: AcademicCapIcon,
    payment: CreditCardIcon,
    exam: CalendarDaysIcon,
    assignment: DocumentTextIcon,
    general: InformationCircleIcon,
  }
  return map[type] || InformationCircleIcon
}

function typeIconBg(type) {
  const map = {
    attendance: 'bg-info/10',
    payment: 'bg-success/10',
    exam: 'bg-warning/10',
    assignment: 'bg-primary-500/10',
    general: 'bg-surface-100 dark:bg-surface-800',
  }
  return map[type] || 'bg-surface-100 dark:bg-surface-800'
}

function typeIconColor(type) {
  const map = {
    attendance: 'text-info',
    payment: 'text-success',
    exam: 'text-warning',
    assignment: 'text-primary-500',
    general: 'text-surface-500',
  }
  return map[type] || 'text-surface-500'
}

async function markRead(notification) {
  try {
    await markNotificationAsRead(notification.id)
    notification.read = true
  } catch (err) {
    console.error('Failed to mark notification as read:', err)
  }
}

async function markAllRead() {
  try {
    await markAllNotificationsAsRead()
    notifications.value.forEach(n => { n.read = true })
  } catch (err) {
    console.error('Failed to mark all as read:', err)
  }
}

// Reset pagination when filter changes
import { watch } from 'vue'
watch(selectedFilter, () => { currentPage.value = 1 })
</script>
