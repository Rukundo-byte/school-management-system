<template>
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
      <p v-if="subtitle" class="text-xs font-semibold uppercase tracking-wider text-primary-500 mb-1">{{ subtitle }}</p>
      <h1 class="text-2xl font-bold text-surface-900 dark:text-white">{{ title }}</h1>
    </div>
    <div class="flex items-center gap-2">
      <slot />
    </div>
  </div>
</template>

<script setup>
defineProps({
  title: { type: String, required: true },
  subtitle: { type: String, default: '' },
})
</script>
