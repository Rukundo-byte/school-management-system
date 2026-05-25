<template>
  <div :class="['space-y-4 animate-pulse-soft', type === 'card' ? 'glass rounded-2xl p-5' : '']">
    <template v-if="type === 'table'">
      <div v-for="i in rows" :key="i" class="flex gap-4">
        <div v-for="j in cols" :key="j" class="h-4 bg-surface-200 dark:bg-surface-700 rounded-lg" :style="{ width: widths[(j - 1) % widths.length] }"></div>
      </div>
    </template>
    <template v-else-if="type === 'card'">
      <div class="flex items-center gap-4">
        <div class="flex-1 space-y-3">
          <div class="h-3 w-1/3 bg-surface-200 dark:bg-surface-700 rounded-lg"></div>
          <div class="h-6 w-1/2 bg-surface-200 dark:bg-surface-700 rounded-lg"></div>
          <div class="h-3 w-1/4 bg-surface-200 dark:bg-surface-700 rounded-lg"></div>
        </div>
        <div class="w-12 h-12 rounded-xl bg-surface-200 dark:bg-surface-700"></div>
      </div>
    </template>
    <template v-else-if="type === 'chart'">
      <div class="h-4 w-1/4 bg-surface-200 dark:bg-surface-700 rounded-lg mb-6"></div>
      <div class="h-48 bg-surface-200 dark:bg-surface-700 rounded-xl"></div>
    </template>
    <template v-else>
      <div v-for="i in rows" :key="i" class="h-4 bg-surface-200 dark:bg-surface-700 rounded-lg" :style="{ width: widths[(i - 1) % widths.length] }"></div>
    </template>
  </div>
</template>

<script setup>
defineProps({
  type: { type: String, default: 'text' },
  rows: { type: Number, default: 4 },
  cols: { type: Number, default: 4 },
  widths: {
    type: Array,
    default: () => ['100%', '85%', '70%', '90%', '60%', '75%'],
  },
})
</script>
