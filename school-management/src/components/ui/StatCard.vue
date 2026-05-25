<template>
  <div :class="[
    'relative overflow-hidden rounded-2xl p-5 transition-all duration-300 card-hover',
    variant === 'gradient'
      ? 'gradient-primary text-white'
      : 'glass border border-surface-200/50 dark:border-surface-700/30',
  ]">
    <div class="flex items-start justify-between">
      <div class="space-y-2">
        <p :class="[
          'text-xs font-semibold uppercase tracking-wider',
          variant === 'gradient' ? 'text-white/70' : 'text-surface-500 dark:text-surface-400'
        ]">{{ label }}</p>
        <p :class="[
          'text-2xl font-bold tracking-tight',
          variant === 'gradient' ? 'text-white' : 'text-surface-900 dark:text-white'
        ]">{{ prefix }}{{ animatedValue }}{{ suffix }}</p>
        <p v-if="change !== undefined" class="flex items-center gap-1 text-xs font-medium">
          <ArrowTrendingUpIcon v-if="change > 0" class="w-3.5 h-3.5 text-success" />
          <ArrowTrendingDownIcon v-else class="w-3.5 h-3.5 text-danger" />
          <span :class="change > 0 ? 'text-success' : 'text-danger'">{{ Math.abs(change) }}%</span>
          <span class="text-surface-400 dark:text-surface-500">vs last month</span>
        </p>
      </div>
      <div :class="[
        'p-3 rounded-xl',
        variant === 'gradient' ? 'bg-white/10' : 'bg-primary-50 dark:bg-primary-500/10'
      ]">
        <component :is="icon" :class="[
          'w-6 h-6',
          variant === 'gradient' ? 'text-white' : 'text-primary-500'
        ]" />
      </div>
    </div>
    <div v-if="variant === 'gradient'" class="absolute -top-6 -right-6 w-24 h-24 rounded-full bg-white/5"></div>
    <div v-if="variant === 'gradient'" class="absolute -bottom-4 -right-4 w-16 h-16 rounded-full bg-white/5"></div>
  </div>
</template>

<script setup>
import { ref, watch, onMounted } from 'vue'
import { ArrowTrendingUpIcon, ArrowTrendingDownIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
  label: { type: String, required: true },
  value: { type: Number, required: true },
  icon: { type: Object, required: true },
  variant: { type: String, default: 'default' },
  prefix: { type: String, default: '' },
  suffix: { type: String, default: '' },
  change: { type: Number, default: undefined },
  duration: { type: Number, default: 1000 },
})

const animatedValue = ref(0)

function animateTo(target) {
  const start = animatedValue.value
  const diff = target - start
  const startTime = performance.now()
  function step(now) {
    const elapsed = now - startTime
    const progress = Math.min(elapsed / props.duration, 1)
    const eased = 1 - Math.pow(1 - progress, 3)
    animatedValue.value = Math.round(start + diff * eased)
    if (progress < 1) requestAnimationFrame(step)
  }
  requestAnimationFrame(step)
}

watch(() => props.value, (val) => animateTo(val), { immediate: true })
onMounted(() => { if (animatedValue.value === 0) animateTo(props.value) })
</script>
