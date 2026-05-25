<template>
  <div class="animate-fadeIn">
    <PageHeader title="Settings" subtitle="Manage your preferences" />

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
      <!-- Settings sidebar -->
      <div class="lg:col-span-1">
        <div class="glass rounded-2xl border border-surface-200/50 dark:border-surface-700/30 overflow-hidden">
          <div
            v-for="tab in tabs"
            :key="tab.id"
            @click="activeTab = tab.id"
            :class="[
              'flex items-center gap-3 px-4 py-3 cursor-pointer transition-all duration-150 text-sm',
              activeTab === tab.id
                ? 'bg-primary-50 dark:bg-primary-500/10 text-primary-600 dark:text-primary-400 font-semibold border-l-2 border-primary-500'
                : 'text-surface-600 dark:text-surface-400 hover:bg-surface-50 dark:hover:bg-surface-800/50'
            ]"
          >
            <component :is="tabIcons[tab.id]" class="w-5 h-5" />
            {{ tab.label }}
          </div>
        </div>
      </div>

      <!-- Settings content -->
      <div class="lg:col-span-3">
        <div class="glass rounded-2xl p-6 border border-surface-200/50 dark:border-surface-700/30">
          <!-- General Settings -->
          <template v-if="activeTab === 'general'">
            <h3 class="text-lg font-bold text-surface-900 dark:text-white mb-6">General Settings</h3>
            <div class="space-y-5">
              <FormInput v-model="settings.schoolName" label="School Name" placeholder="Enter school name" />
              <FormInput v-model="settings.address" label="School Address" placeholder="Enter address" />
              <div class="grid grid-cols-2 gap-4">
                <FormInput v-model="settings.phone" label="Phone Number" placeholder="Enter phone" />
                <FormInput v-model="settings.email" label="Email" type="email" placeholder="Enter email" />
              </div>
              <SelectDropdown v-model="settings.timezone" label="Timezone" :options="timezoneOptions" />
              <div class="flex items-center justify-between p-3 rounded-xl bg-surface-50 dark:bg-surface-800/50">
                <div>
                  <p class="text-sm font-medium text-surface-900 dark:text-white">Maintenance Mode</p>
                  <p class="text-xs text-surface-400">Disable access for non-admin users</p>
                </div>
                <button @click="settings.maintenance = !settings.maintenance" :class="['w-11 h-6 rounded-full transition-colors duration-200 relative', settings.maintenance ? 'bg-primary-500' : 'bg-surface-300 dark:bg-surface-600']">
                  <div :class="['w-5 h-5 bg-white rounded-full shadow-sm transition-transform duration-200 absolute top-0.5', settings.maintenance ? 'translate-x-[22px]' : 'translate-x-0.5']"></div>
                </button>
              </div>
              <button class="px-6 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all">Save Changes</button>
            </div>
          </template>

          <!-- Theme Settings -->
          <template v-if="activeTab === 'theme'">
            <h3 class="text-lg font-bold text-surface-900 dark:text-white mb-6">Theme Settings</h3>
            <div class="space-y-6">
              <div>
                <p class="text-sm font-medium text-surface-900 dark:text-white mb-3">Appearance</p>
                <div class="flex gap-3">
                  <button @click="themeStore.setMode('light')" :class="['flex flex-col items-center gap-2 p-4 rounded-xl border-2 transition-all flex-1', themeStore.mode === 'light' ? 'border-primary-500 bg-primary-50 dark:bg-primary-500/10' : 'border-surface-200 dark:border-surface-700 hover:border-surface-300']">
                    <SunIcon class="w-6 h-6 text-warning" />
                    <span class="text-xs font-medium text-surface-600 dark:text-surface-400">Light</span>
                  </button>
                  <button @click="themeStore.setMode('dark')" :class="['flex flex-col items-center gap-2 p-4 rounded-xl border-2 transition-all flex-1', themeStore.mode === 'dark' ? 'border-primary-500 bg-primary-50 dark:bg-primary-500/10' : 'border-surface-200 dark:border-surface-700 hover:border-surface-300']">
                    <MoonIcon class="w-6 h-6 text-primary-500" />
                    <span class="text-xs font-medium text-surface-600 dark:text-surface-400">Dark</span>
                  </button>
                </div>
              </div>
              <div>
                <p class="text-sm font-medium text-surface-900 dark:text-white mb-3">Primary Color</p>
                <div class="flex gap-3">
                  <button v-for="color in colors" :key="color" @click="changePrimaryColor(color)" :class="['w-8 h-8 rounded-full transition-all', settings.primaryColor === color ? 'ring-2 ring-offset-2 ring-surface-400 dark:ring-surface-500 scale-110' : '']" :style="{ backgroundColor: color }"></button>
                </div>
              </div>
            </div>
          </template>

          <!-- Profile -->
          <template v-if="activeTab === 'profile'">
            <h3 class="text-lg font-bold text-surface-900 dark:text-white mb-6">Profile Settings</h3>
            <div class="space-y-5">
              <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-full gradient-primary flex items-center justify-center text-white text-xl font-bold">JD</div>
                <div>
                  <button class="px-4 py-2 text-sm font-medium gradient-primary text-white rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all">Change Photo</button>
                  <p class="text-xs text-surface-400 mt-1">JPG, PNG or GIF. Max 2MB.</p>
                </div>
              </div>
              <div class="grid grid-cols-2 gap-4">
                <FormInput v-model="settings.firstName" label="First Name" />
                <FormInput v-model="settings.lastName" label="Last Name" />
              </div>
              <FormInput v-model="settings.email" label="Email" type="email" />
              <FormInput v-model="settings.phone" label="Phone" />
              <button class="px-6 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all">Update Profile</button>
            </div>
          </template>

          <!-- Notifications -->
          <template v-if="activeTab === 'notifications'">
            <h3 class="text-lg font-bold text-surface-900 dark:text-white mb-6">Notification Preferences</h3>
            <div class="space-y-4">
              <div v-for="pref in notificationPrefs" :key="pref.key" class="flex items-center justify-between p-4 rounded-xl bg-surface-50 dark:bg-surface-800/50">
                <div>
                  <p class="text-sm font-medium text-surface-900 dark:text-white">{{ pref.label }}</p>
                  <p class="text-xs text-surface-400">{{ pref.desc }}</p>
                </div>
                <button @click="pref.enabled = !pref.enabled" :class="['w-11 h-6 rounded-full transition-colors duration-200 relative flex-shrink-0', pref.enabled ? 'bg-primary-500' : 'bg-surface-300 dark:bg-surface-600']">
                  <div :class="['w-5 h-5 bg-white rounded-full shadow-sm transition-transform duration-200 absolute top-0.5', pref.enabled ? 'translate-x-[22px]' : 'translate-x-0.5']"></div>
                </button>
              </div>
              <button class="px-6 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all">Save Preferences</button>
            </div>
          </template>

          <!-- Language -->
          <template v-if="activeTab === 'language'">
            <h3 class="text-lg font-bold text-surface-900 dark:text-white mb-6">Language Settings</h3>
            <div class="space-y-4">
              <div class="flex gap-3">
                <button @click="currentLocale = 'en'" :class="['flex items-center gap-3 p-4 rounded-xl border-2 transition-all flex-1', currentLocale === 'en' ? 'border-primary-500 bg-primary-50 dark:bg-primary-500/10' : 'border-surface-200 dark:border-surface-700']">
                  <span class="text-2xl">🇺🇸</span>
                  <div>
                    <p class="text-sm font-medium text-surface-900 dark:text-white">English</p>
                    <p class="text-xs text-surface-400">English (US)</p>
                  </div>
                </button>
                <button @click="currentLocale = 'fr'" :class="['flex items-center gap-3 p-4 rounded-xl border-2 transition-all flex-1', currentLocale === 'fr' ? 'border-primary-500 bg-primary-50 dark:bg-primary-500/10' : 'border-surface-200 dark:border-surface-700']">
                  <span class="text-2xl">🇫🇷</span>
                  <div>
                    <p class="text-sm font-medium text-surface-900 dark:text-white">French</p>
                    <p class="text-xs text-surface-400">Fran&ccedil;ais (FR)</p>
                  </div>
                </button>
              </div>
            </div>
          </template>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue'
import PageHeader from '@/components/ui/PageHeader.vue'
import FormInput from '@/components/ui/FormInput.vue'
import SelectDropdown from '@/components/ui/SelectDropdown.vue'
import { useThemeStore } from '@/stores/themeStore'
import { SunIcon, MoonIcon } from '@heroicons/vue/24/outline'
import { Cog6ToothIcon, UserCircleIcon, BellIcon, LanguageIcon } from '@heroicons/vue/24/outline'

const themeStore = useThemeStore()
const currentLocale = ref('en')

const activeTab = ref('general')

const tabs = [
  { id: 'general', label: 'General', icon: 'Cog6ToothIcon' },
  { id: 'theme', label: 'Theme', icon: 'SunIcon' },
  { id: 'profile', label: 'Profile', icon: 'UserCircleIcon' },
  { id: 'notifications', label: 'Notifications', icon: 'BellIcon' },
  { id: 'language', label: 'Language', icon: 'LanguageIcon' },
]

const tabIcons = {
  general: Cog6ToothIcon,
  theme: SunIcon,
  profile: UserCircleIcon,
  notifications: BellIcon,
  language: LanguageIcon,
}

const settings = reactive({
  schoolName: 'Springfield International School',
  address: '123 Education Lane, Springfield',
  phone: '+1 (555) 123-4567',
  email: 'admin@springfield.edu',
  timezone: 'UTC-5',
  maintenance: false,
  firstName: 'John',
  lastName: 'Doe',
  primaryColor: '#6366f1',
})

const timezoneOptions = [
  { label: 'UTC-5 (Eastern)', value: 'UTC-5' },
  { label: 'UTC-6 (Central)', value: 'UTC-6' },
  { label: 'UTC-7 (Mountain)', value: 'UTC-7' },
  { label: 'UTC-8 (Pacific)', value: 'UTC-8' },
]

const colors = ['#6366f1', '#10b981', '#f59e0b', '#ef4444', '#3b82f6', '#8b5cf6']

const notificationPrefs = reactive([
  { key: 'email', label: 'Email Notifications', desc: 'Receive notifications via email', enabled: true },
  { key: 'push', label: 'Push Notifications', desc: 'Receive push notifications in browser', enabled: true },
  { key: 'sms', label: 'SMS Notifications', desc: 'Receive notifications via SMS', enabled: false },
  { key: 'attendance', label: 'Attendance Alerts', desc: 'Get alerts for student attendance', enabled: true },
  { key: 'grades', label: 'Grade Updates', desc: 'Notifications when grades are posted', enabled: true },
  { key: 'fees', label: 'Fee Reminders', desc: 'Payment due date reminders', enabled: true },
])

function hexToRgb(hex) {
  const result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex)
  return result ? `${parseInt(result[1], 16)}, ${parseInt(result[2], 16)}, ${parseInt(result[3], 16)}` : '99, 102, 241'
}

function generatePalette(hex) {
  const r = parseInt(hex.slice(1, 3), 16)
  const g = parseInt(hex.slice(3, 5), 16)
  const b = parseInt(hex.slice(5, 7), 16)
  return {
    50: `rgba(${r}, ${g}, ${b}, 0.08)`,
    100: `rgba(${r}, ${g}, ${b}, 0.16)`,
    200: `rgba(${r}, ${g}, ${b}, 0.32)`,
    300: `rgba(${r}, ${g}, ${b}, 0.48)`,
    400: `rgba(${r}, ${g}, ${b}, 0.64)`,
    500: hex,
    600: `rgb(${Math.max(r - 30, 0)}, ${Math.max(g - 30, 0)}, ${Math.max(b - 30, 0)})`,
    700: `rgb(${Math.max(r - 60, 0)}, ${Math.max(g - 60, 0)}, ${Math.max(b - 60, 0)})`,
    800: `rgb(${Math.max(r - 90, 0)}, ${Math.max(g - 90, 0)}, ${Math.max(b - 90, 0)})`,
    900: `rgb(${Math.max(r - 120, 0)}, ${Math.max(g - 120, 0)}, ${Math.max(b - 120, 0)})`,
    950: `rgb(${Math.max(r - 150, 0)}, ${Math.max(g - 150, 0)}, ${Math.max(b - 150, 0)})`,
  }
}

function changePrimaryColor(hex) {
  settings.primaryColor = hex
  const palette = generatePalette(hex)
  const root = document.documentElement
  Object.entries(palette).forEach(([shade, value]) => {
    root.style.setProperty(`--color-primary-${shade}`, value)
  })
  localStorage.setItem('primary_color', hex)
}

// Restore saved primary color on mount
const savedColor = localStorage.getItem('primary_color')
if (savedColor) {
  settings.primaryColor = savedColor
  changePrimaryColor(savedColor)
}
</script>
