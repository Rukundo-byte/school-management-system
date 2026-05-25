<template>
  <div class="animate-fadeIn">
    <div class="glass rounded-2xl p-8 border border-surface-200/50 dark:border-surface-700/30 shadow-strong">
      <div class="mb-8">
        <h2 class="text-2xl font-bold text-surface-900 dark:text-white mb-1">Welcome Back</h2>
        <p class="text-sm text-surface-500 dark:text-surface-400">Sign in to your account to continue</p>
      </div>

      <form @submit.prevent="handleLogin" class="space-y-4">
        <FormInput
          v-model="form.email"
          label="Email Address"
          name="email"
          type="email"
          placeholder="Enter your email"
          :icon="EnvelopeIcon"
          :error="errors.email"
          autocomplete="email"
        />
        <FormInput
          v-model="form.password"
          label="Password"
          name="password"
          type="password"
          placeholder="Enter your password"
          :icon="LockClosedIcon"
          :error="errors.password"
          autocomplete="current-password"
        />

        <div>
          <label class="block text-xs font-semibold text-surface-600 dark:text-surface-400 mb-1.5">Login as</label>
          <div class="grid grid-cols-2 sm:grid-cols-4 gap-1.5">
            <button
              v-for="r in roles"
              :key="r.value"
              type="button"
              @click="form.role = r.value"
              :class="[
                'px-2.5 py-2 rounded-lg text-[10px] font-semibold uppercase tracking-wider transition-all duration-200 border',
                form.role === r.value
                  ? 'bg-primary-500 text-white border-primary-500 shadow-sm shadow-primary-500/20'
                  : 'bg-surface-50 dark:bg-surface-800 text-surface-500 dark:text-surface-400 border-surface-200 dark:border-surface-700 hover:border-primary-300 dark:hover:border-primary-600',
              ]"
            >
              {{ r.label }}
            </button>
          </div>
        </div>

        <div class="flex items-center justify-between">
          <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" v-model="remember" class="w-4 h-4 rounded border-surface-300 dark:border-surface-600 text-primary-500 focus:ring-primary-500/30">
            <span class="text-xs text-surface-600 dark:text-surface-400">Remember me</span>
          </label>
          <router-link to="/auth/forgot-password" class="text-xs font-medium text-primary-500 hover:text-primary-600 transition-colors">Forgot Password?</router-link>
        </div>

        <div v-if="authStore.error" class="p-3 rounded-xl bg-danger/5 border border-danger/10 text-sm text-danger animate-fadeIn">
          {{ authStore.error }}
        </div>

        <button
          type="submit"
          :disabled="authStore.loading"
          class="w-full py-3 px-4 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2"
        >
          <svg v-if="authStore.loading" class="animate-spin w-4 h-4" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"/>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
          </svg>
          {{ authStore.loading ? 'Signing in...' : 'Sign In' }}
        </button>

        <div class="relative my-6">
          <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-surface-200 dark:border-surface-700"></div></div>
          <div class="relative flex justify-center"><span class="px-3 text-xs text-surface-400 bg-white dark:bg-surface-800">Demo Credentials</span></div>
        </div>

        <div class="p-3 rounded-xl bg-surface-50 dark:bg-surface-800/50 text-xs text-surface-500 dark:text-surface-400">
          <p class="font-medium mb-1">Quick Login:</p>
          <p>Email: <span class="text-surface-700 dark:text-surface-300">admin@edunova.com</span></p>
          <p>Password: <span class="text-surface-700 dark:text-surface-300">password</span></p>
        </div>

        <p class="text-center text-xs text-surface-500 dark:text-surface-400">
          Don't have an account?
          <router-link to="/auth/register" class="font-medium text-primary-500 hover:text-primary-600 transition-colors">Create one</router-link>
        </p>
      </form>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'
import FormInput from '@/components/ui/FormInput.vue'
import { EnvelopeIcon, LockClosedIcon } from '@heroicons/vue/24/outline'

const router = useRouter()
const route = useRoute()
const authStore = useAuthStore()

const form = reactive({ email: '', password: '', role: '' })
const errors = reactive({ email: '', password: '' })
const remember = ref(false)

const roles = [
  { label: 'Super Admin', value: 'super_admin' },
  { label: 'Admin', value: 'school_admin' },
  { label: 'Teacher', value: 'teacher' },
  { label: 'Student', value: 'student' },
  { label: 'Parent', value: 'parent' },
  { label: 'Librarian', value: 'librarian' },
  { label: 'Accountant', value: 'accountant' },
]

async function handleLogin() {
  errors.email = form.email ? '' : 'Email is required'
  errors.password = form.password ? '' : 'Password is required'
  if (errors.email || errors.password) return

  const success = await authStore.login(form.email, form.password, form.role || null)
  if (success) {
    const redirect = route.query.redirect || '/dashboard'
    router.push(redirect)
  }
}
</script>
