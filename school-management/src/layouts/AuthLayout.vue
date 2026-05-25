<template>
  <div class="min-h-screen flex">
    <!-- Left side - Auth form -->
    <div class="flex-1 flex items-center justify-center p-4 sm:p-8 lg:p-12">
      <div class="w-full max-w-md animate-fadeIn">
        <!-- Logo -->
        <div class="flex items-center gap-3 mb-8">
          <div class="w-10 h-10 rounded-xl gradient-primary flex items-center justify-center">
            <span class="text-white font-bold text-lg">E</span>
          </div>
          <div>
            <h1 class="text-lg font-bold text-surface-900 dark:text-white">EduNova</h1>
            <p class="text-xs text-surface-500">School Management System</p>
          </div>
        </div>
        <!-- Router view -->
        <router-view />
      </div>
    </div>
    <!-- Right side - Branding -->
    <div class="hidden lg:flex flex-1 relative overflow-hidden gradient-primary">
      <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAwIiBoZWlnaHQ9IjYwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZGVmcz48cGF0dGVybiBpZD0iZyIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSIgd2lkdGg9IjYwIiBoZWlnaHQ9IjYwIj48cGF0aCBkPSJNMzAgMzBtMCAwIiBmaWxsPSJub25lIiBzdHJva2U9InJnYmEoMjU1LDI1NSwyNTUsMC4wNSkiIHN0cm9rZS13aWR0aD0iMSIvPjwvcGF0dGVybj48L2RlZnM+PHJlY3Qgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgZmlsbD0idXJsKCNnKSIvPjwvc3ZnPg==')] opacity-30"></div>
      <div class="absolute -bottom-20 -left-20 w-80 h-80 rounded-full bg-white/5 blur-3xl"></div>
      <div class="absolute -top-20 -right-20 w-96 h-96 rounded-full bg-white/5 blur-3xl"></div>
      <div class="relative z-10 flex flex-col items-center justify-center w-full p-12 text-white">
        <div class="w-20 h-20 rounded-2xl bg-white/10 backdrop-blur-xl flex items-center justify-center mb-6">
          <AcademicCapIcon class="w-10 h-10" />
        </div>
        <h2 class="text-3xl font-bold mb-3 text-center">Welcome to EduNova</h2>
        <p class="text-white/70 text-center max-w-md text-lg">A modern school management platform designed for the future of education.</p>
        <div class="mt-12 grid grid-cols-3 gap-6 w-full max-w-sm">
          <div class="text-center">
            <p class="text-3xl font-bold">5K+</p>
            <p class="text-white/60 text-sm">Students</p>
          </div>
          <div class="text-center">
            <p class="text-3xl font-bold">200+</p>
            <p class="text-white/60 text-sm">Teachers</p>
          </div>
          <div class="text-center">
            <p class="text-3xl font-bold">98%</p>
            <p class="text-white/60 text-sm">Satisfaction</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { AcademicCapIcon } from '@heroicons/vue/24/outline'
</script>
