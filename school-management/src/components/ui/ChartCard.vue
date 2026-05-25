<template>
  <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
    <div class="flex items-center justify-between mb-4">
      <div>
        <h3 class="text-sm font-bold text-surface-900 dark:text-white">{{ title }}</h3>
        <p v-if="subtitle" class="text-xs text-surface-400 mt-0.5">{{ subtitle }}</p>
      </div>
      <slot name="actions" />
    </div>
    <slot />
  </div>
</template>

<script setup>
defineProps({
  title: { type: String, required: true },
  subtitle: { type: String, default: '' },
})
</script>
