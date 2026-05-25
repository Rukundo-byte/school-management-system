<template>
  <span :class="[
    'inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium transition-all duration-200',
    variantClasses,
    animated ? 'hover:scale-105 cursor-default' : '',
  ]">
    <span v-if="dot" class="w-1.5 h-1.5 rounded-full mr-1.5" :class="dotClass"></span>
    <slot>{{ label || value }}</slot>
  </span>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  value: { type: String, default: '' },
  label: { type: String, default: '' },
  variant: { type: String, default: '' },
  dot: { type: Boolean, default: false },
  animated: { type: Boolean, default: true },
})

const variantClasses = computed(() => {
  const v = props.variant || props.value?.toLowerCase()
  const map = {
    active: 'bg-success/10 text-success',
    inactive: 'bg-surface-100 dark:bg-surface-700 text-surface-500',
    pending: 'bg-warning/10 text-warning',
    paid: 'bg-success/10 text-success',
    overdue: 'bg-danger/10 text-danger',
    present: 'bg-success/10 text-success',
    absent: 'bg-danger/10 text-danger',
    late: 'bg-warning/10 text-warning',
    available: 'bg-success/10 text-success',
    borrowed: 'bg-info/10 text-info',
    reserved: 'bg-warning/10 text-warning',
    lost: 'bg-danger/10 text-danger',
    success: 'bg-success/10 text-success',
    warning: 'bg-warning/10 text-warning',
    danger: 'bg-danger/10 text-danger',
    info: 'bg-info/10 text-info',
  }
  return map[v] || 'bg-surface-100 dark:bg-surface-700 text-surface-500'
})

const dotClass = computed(() => {
  const v = props.variant || props.value?.toLowerCase()
  const map = {
    active: 'bg-success',
    inactive: 'bg-surface-400',
    pending: 'bg-warning',
    present: 'bg-success',
    absent: 'bg-danger',
    late: 'bg-warning',
    available: 'bg-success',
    borrowed: 'bg-info',
  }
  return map[v] || 'bg-surface-400'
})
</script>
