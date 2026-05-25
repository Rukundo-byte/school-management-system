<template>
  <div class="flex flex-col items-center justify-center py-16 px-4">
    <div class="w-16 h-16 rounded-2xl bg-surface-100 dark:bg-surface-800 flex items-center justify-center mb-4">
      <component :is="icon" class="w-8 h-8 text-surface-400" />
    </div>
    <h3 class="text-lg font-semibold text-surface-900 dark:text-white mb-1">{{ title }}</h3>
    <p class="text-sm text-surface-500 dark:text-surface-400 text-center max-w-sm">{{ description }}</p>
    <slot />
  </div>
</template>

<script setup>
defineProps({
  icon: { type: Object, required: true },
  title: { type: String, default: 'Nothing here yet' },
  description: { type: String, default: '' },
})
</script>
