<template>
  <div class="animate-fadeIn">
    <div class="glass rounded-2xl p-8 border border-surface-200/50 dark:border-surface-700/30 shadow-strong">
      <div class="mb-8">
        <h2 class="text-2xl font-bold text-surface-900 dark:text-white mb-1">Create Account</h2>
        <p class="text-sm text-surface-500 dark:text-surface-400">Join EduNova School Management</p>
      </div>

      <form @submit.prevent="handleRegister" class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <FormInput v-model="form.firstName" label="First Name" placeholder="John" :error="errors.firstName" />
          <FormInput v-model="form.lastName" label="Last Name" placeholder="Doe" :error="errors.lastName" />
        </div>
        <FormInput v-model="form.email" label="Email Address" type="email" :icon="EnvelopeIcon" placeholder="john@example.com" :error="errors.email" />
        <FormInput v-model="form.password" label="Password" type="password" :icon="LockClosedIcon" placeholder="Create a password" :error="errors.password" />
        <FormInput v-model="form.confirmPassword" label="Confirm Password" type="password" placeholder="Confirm your password" :error="errors.confirmPassword" />

        <div class="flex items-start gap-2">
          <input type="checkbox" v-model="agree" class="w-4 h-4 rounded border-surface-300 dark:border-surface-600 text-primary-500 focus:ring-primary-500/30 mt-0.5">
          <span class="text-xs text-surface-500 dark:text-surface-400">I agree to the Terms of Service and Privacy Policy</span>
        </div>

        <div v-if="authStore.error" class="p-3 rounded-xl bg-danger/5 border border-danger/10 text-sm text-danger animate-fadeIn">{{ authStore.error }}</div>

        <button
          type="submit"
          :disabled="authStore.loading || !agree"
          class="w-full py-3 px-4 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2"
        >
          <svg v-if="authStore.loading" class="animate-spin w-4 h-4" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
          {{ authStore.loading ? 'Creating Account...' : 'Create Account' }}
        </button>

        <p class="text-center text-xs text-surface-500 dark:text-surface-400">
          Already have an account?
          <router-link to="/auth/login" class="font-medium text-primary-500 hover:text-primary-600 transition-colors">Sign in</router-link>
        </p>
      </form>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'
import FormInput from '@/components/ui/FormInput.vue'
import { EnvelopeIcon, LockClosedIcon } from '@heroicons/vue/24/outline'

const router = useRouter()
const authStore = useAuthStore()
const form = reactive({ firstName: '', lastName: '', email: '', password: '', confirmPassword: '' })
const errors = reactive({ firstName: '', lastName: '', email: '', password: '', confirmPassword: '' })
const agree = ref(false)

async function handleRegister() {
  Object.keys(form).forEach(k => { errors[k] = form[k] ? '' : `${k.replace(/([A-Z])/g, ' $1')} is required` })
  if (form.password && form.password.length < 6) errors.password = 'Password must be at least 6 characters'
  if (form.password !== form.confirmPassword) errors.confirmPassword = 'Passwords do not match'
  if (Object.values(errors).some(e => e)) return

  const success = await authStore.register(form)
  if (success) router.push('/dashboard')
}
</script>
