<template>
  <div :class="[
    'relative flex items-center justify-center rounded-full font-bold text-white flex-shrink-0',
    sizeClasses,
    gradient ? 'gradient-primary' : 'bg-primary-500',
  ]" :style="{ width: size + 'px', height: size + 'px', fontSize: (size * 0.4) + 'px' }">
    {{ initials }}
    <span v-if="online" class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-success rounded-full ring-2 ring-white dark:ring-surface-900"></span>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { getInitials } from '@/utils/formatters'

const props = defineProps({
  name: { type: String, default: 'User' },
  size: { type: Number, default: 36 },
  gradient: { type: Boolean, default: true },
  online: { type: Boolean, default: false },
})

const initials = computed(() => getInitials(props.name))
const sizeClasses = computed(() => '')
</script>
