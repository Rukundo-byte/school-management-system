<template>
  <div class="min-h-screen flex items-center justify-center p-4">
    <div class="text-center max-w-md animate-fadeIn">
      <div class="w-20 h-20 rounded-2xl bg-surface-100 dark:bg-surface-800 flex items-center justify-center mx-auto mb-6">
        <MagnifyingGlassIcon class="w-10 h-10 text-surface-400" />
      </div>
      <h1 class="text-6xl font-bold text-gradient mb-4">404</h1>
      <h2 class="text-xl font-bold text-surface-900 dark:text-white mb-2">Page Not Found</h2>
      <p class="text-sm text-surface-500 dark:text-surface-400 mb-8">The page you're looking for doesn't exist or has been moved.</p>
      <router-link to="/dashboard" class="inline-flex items-center gap-2 py-3 px-6 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all duration-300">
        <ArrowLeftIcon class="w-4 h-4" />
        Back to Dashboard
      </router-link>
    </div>
  </div>
</template>

<script setup>
import { MagnifyingGlassIcon, ArrowLeftIcon } from '@heroicons/vue/24/outline'
</script>
