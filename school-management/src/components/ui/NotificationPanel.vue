<template>
  <div class="glass rounded-2xl border border-surface-200/50 dark:border-surface-700/30 shadow-strong max-h-96 overflow-hidden">
    <div class="flex items-center justify-between p-4 border-b border-surface-200/50 dark:border-surface-700/30">
      <h3 class="text-sm font-bold text-surface-900 dark:text-white">Notifications</h3>
      <button v-if="unreadCount" @click="$emit('mark-all-read')" class="text-xs font-medium text-primary-500 hover:text-primary-600 transition-colors">Mark all read</button>
    </div>
    <div class="overflow-y-auto max-h-72 scrollbar-thin">
      <div
        v-for="n in notifications"
        :key="n.id"
        @click="$emit('mark-read', n.id)"
        :class="[
          'flex items-start gap-3 p-3 transition-colors duration-150 cursor-pointer',
          n.read ? 'hover:bg-surface-50 dark:hover:bg-surface-800/30' : 'bg-primary-50/50 dark:bg-primary-500/5',
        ]"
      >
        <div :class="['w-8 h-8 rounded-xl flex items-center justify-center flex-shrink-0', iconBg(n.type)]">
          <BellIcon class="w-4 h-4 text-white" />
        </div>
        <div class="flex-1 min-w-0">
          <p class="text-sm text-surface-900 dark:text-white line-clamp-2">{{ n.message }}</p>
          <p class="text-xs text-surface-400 mt-0.5">{{ timeAgo(n.timestamp) }}</p>
        </div>
        <div v-if="!n.read" class="w-2 h-2 rounded-full bg-primary-500 mt-1.5 flex-shrink-0"></div>
      </div>
      <div v-if="!notifications.length" class="p-6 text-center text-sm text-surface-400">No notifications</div>
    </div>
    <div class="p-3 border-t border-surface-200/50 dark:border-surface-700/30 text-center">
      <router-link to="/notifications" class="text-xs font-medium text-primary-500 hover:text-primary-600 transition-colors">View all notifications</router-link>
    </div>
  </div>
</template>

<script setup>
import { BellIcon } from '@heroicons/vue/24/outline'
import { timeAgo } from '@/utils/formatters'

defineProps({
  notifications: { type: Array, default: () => [] },
  unreadCount: { type: Number, default: 0 },
})

defineEmits(['mark-read', 'mark-all-read'])

function iconBg(type) {
  const map = {
    student: 'bg-primary-500',
    payment: 'bg-success',
    attendance: 'bg-warning',
    exam: 'bg-danger',
    teacher: 'bg-info',
    user: 'bg-primary-500',
    school: 'bg-success',
    assignment: 'bg-warning',
    grade: 'bg-info',
    message: 'bg-primary-500',
    system: 'bg-surface-500',
  }
  return map[type] || 'bg-primary-500'
}
</script>
