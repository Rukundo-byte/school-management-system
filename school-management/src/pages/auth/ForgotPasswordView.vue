<template>
  <div class="animate-fadeIn">
    <div class="glass rounded-2xl p-8 border border-surface-200/50 dark:border-surface-700/30 shadow-strong">
      <div class="mb-8 text-center">
        <div class="w-14 h-14 rounded-2xl bg-primary-50 dark:bg-primary-500/10 flex items-center justify-center mx-auto mb-4">
          <LockClosedIcon class="w-7 h-7 text-primary-500" />
        </div>
        <h2 class="text-2xl font-bold text-surface-900 dark:text-white mb-1">Forgot Password?</h2>
        <p class="text-sm text-surface-500 dark:text-surface-400">Enter your email and we'll send you a reset link</p>
      </div>

      <form @submit.prevent="handleSubmit" class="space-y-5">
        <FormInput v-model="email" label="Email Address" type="email" :icon="EnvelopeIcon" placeholder="Enter your email" :error="error" />
        <div v-if="success" class="p-3 rounded-xl bg-success/5 border border-success/10 text-sm text-success animate-fadeIn">{{ success }}</div>
        <button type="submit" :disabled="loading" class="w-full py-3 px-4 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all duration-300 disabled:opacity-50 flex items-center justify-center gap-2">
          <svg v-if="loading" class="animate-spin w-4 h-4" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
          {{ loading ? 'Sending...' : 'Send Reset Link' }}
        </button>
        <p class="text-center text-xs text-surface-500 dark:text-surface-400">
          Remember your password?
          <router-link to="/auth/login" class="font-medium text-primary-500 hover:text-primary-600 transition-colors">Sign in</router-link>
        </p>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { forgotPassword } from '@/services/authService'
import FormInput from '@/components/ui/FormInput.vue'
import { EnvelopeIcon, LockClosedIcon } from '@heroicons/vue/24/outline'

const email = ref('')
const error = ref('')
const success = ref('')
const loading = ref(false)

async function handleSubmit() {
  if (!email.value) { error.value = 'Email is required'; return }
  error.value = ''; loading.value = true
  try {
    await forgotPassword(email.value)
    success.value = 'Password reset link sent to your email'
  } catch (e) {
    error.value = e.message || 'Failed to send reset link'
  }
  loading.value = false
}
</script>
