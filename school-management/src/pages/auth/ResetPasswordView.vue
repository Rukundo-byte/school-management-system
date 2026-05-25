<template>
  <div class="animate-fadeIn">
    <div class="glass rounded-2xl p-8 border border-surface-200/50 dark:border-surface-700/30 shadow-strong">
      <div class="mb-8 text-center">
        <div class="w-14 h-14 rounded-2xl bg-primary-50 dark:bg-primary-500/10 flex items-center justify-center mx-auto mb-4">
          <LockClosedIcon class="w-7 h-7 text-primary-500" />
        </div>
        <h2 class="text-2xl font-bold text-surface-900 dark:text-white mb-1">Reset Password</h2>
        <p class="text-sm text-surface-500 dark:text-surface-400">Enter your new password</p>
      </div>
      <form @submit.prevent="handleSubmit" class="space-y-4">
        <FormInput v-model="form.password" label="New Password" type="password" placeholder="Enter new password" :error="errors.password" />
        <FormInput v-model="form.confirmPassword" label="Confirm Password" type="password" placeholder="Confirm new password" :error="errors.confirmPassword" />
        <button type="submit" :disabled="loading" class="w-full py-3 px-4 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all duration-300 disabled:opacity-50 flex items-center justify-center gap-2">
          <svg v-if="loading" class="animate-spin w-4 h-4" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
          {{ loading ? 'Resetting...' : 'Reset Password' }}
        </button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { resetPassword } from '@/services/authService'
import FormInput from '@/components/ui/FormInput.vue'
import { LockClosedIcon } from '@heroicons/vue/24/outline'

const router = useRouter()
const route = useRoute()
const form = reactive({ password: '', confirmPassword: '' })
const errors = reactive({ password: '', confirmPassword: '' })
const loading = ref(false)

async function handleSubmit() {
  errors.password = form.password ? '' : 'Password is required'
  errors.confirmPassword = form.confirmPassword ? '' : 'Confirm your password'
  if (form.password && form.password.length < 6) errors.password = 'Minimum 6 characters'
  if (form.password !== form.confirmPassword) errors.confirmPassword = 'Passwords do not match'
  if (Object.values(errors).some(e => e)) return
  loading.value = true
  try {
    await resetPassword(route.query.token || '', form.password)
    router.push('/auth/login')
  } catch { loading.value = false }
}
</script>
