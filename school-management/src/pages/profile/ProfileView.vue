<template>
  <div class="animate-fadeIn">
    <div class="relative mb-20">
      <div class="h-48 rounded-2xl gradient-primary"></div>
      <div class="absolute -bottom-12 left-8 flex items-end gap-6">
        <div class="w-24 h-24 rounded-2xl bg-white dark:bg-surface-800 p-1 shadow-strong">
          <div class="w-full h-full rounded-xl gradient-primary flex items-center justify-center text-white text-3xl font-bold">JD</div>
        </div>
      </div>
    </div>

    <div class="flex items-end justify-between mb-8 px-2">
      <div>
        <h1 class="text-2xl font-bold text-surface-900 dark:text-white">John Doe</h1>
        <p class="text-sm text-surface-400">School Admin</p>
      </div>
      <button class="px-4 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all">Edit Profile</button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <div class="lg:col-span-2 space-y-6">
        <!-- About -->
        <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
          <h3 class="text-sm font-bold text-surface-900 dark:text-white mb-4">About</h3>
          <p class="text-sm text-surface-600 dark:text-surface-400">Experienced school administrator with over 10 years in education management. Passionate about leveraging technology to improve learning outcomes.</p>
          <div class="grid grid-cols-2 gap-4 mt-4">
            <div>
              <p class="text-xs text-surface-400">Email</p>
              <p class="text-sm font-medium text-surface-900 dark:text-white">john@school.com</p>
            </div>
            <div>
              <p class="text-xs text-surface-400">Phone</p>
              <p class="text-sm font-medium text-surface-900 dark:text-white">+1 (555) 123-4567</p>
            </div>
            <div>
              <p class="text-xs text-surface-400">Location</p>
              <p class="text-sm font-medium text-surface-900 dark:text-white">Springfield, IL</p>
            </div>
            <div>
              <p class="text-xs text-surface-400">Joined</p>
              <p class="text-sm font-medium text-surface-900 dark:text-white">January 2025</p>
            </div>
          </div>
        </div>

        <!-- Recent Activity -->
        <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
          <h3 class="text-sm font-bold text-surface-900 dark:text-white mb-4">Recent Activity</h3>
          <div class="space-y-3">
            <div v-for="a in activities" :key="a.id" class="flex items-start gap-3 p-3 rounded-xl bg-surface-50 dark:bg-surface-800/50 animate-fadeIn">
              <div class="w-8 h-8 rounded-xl bg-primary-500/10 flex items-center justify-center flex-shrink-0">
                <component :is="a.icon" class="w-4 h-4 text-primary-500" />
              </div>
              <div class="flex-1">
                <p class="text-sm text-surface-700 dark:text-surface-300">{{ a.text }}</p>
                <p class="text-xs text-surface-400 mt-0.5">{{ a.time }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Sidebar -->
      <div class="space-y-6">
        <!-- Stats -->
        <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
          <h3 class="text-sm font-bold text-surface-900 dark:text-white mb-4">Stats</h3>
          <div class="space-y-4">
            <div class="flex items-center justify-between">
              <span class="text-sm text-surface-500">Students</span>
              <span class="text-sm font-bold text-surface-900 dark:text-white">520</span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-sm text-surface-500">Teachers</span>
              <span class="text-sm font-bold text-surface-900 dark:text-white">45</span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-sm text-surface-500">Classes</span>
              <span class="text-sm font-bold text-surface-900 dark:text-white">18</span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-sm text-surface-500">Years Exp</span>
              <span class="text-sm font-bold text-surface-900 dark:text-white">10+</span>
            </div>
          </div>
        </div>

        <!-- Skills -->
        <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
          <h3 class="text-sm font-bold text-surface-900 dark:text-white mb-4">Skills</h3>
          <div class="flex flex-wrap gap-2">
            <span v-for="skill in skills" :key="skill" class="px-3 py-1.5 text-xs font-medium rounded-full bg-primary-50 dark:bg-primary-500/10 text-primary-600 dark:text-primary-400">{{ skill }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { UsersIcon, UserGroupIcon, CreditCardIcon, BookOpenIcon } from '@heroicons/vue/24/outline'
import { formatDate } from '@/utils/formatters'

const activities = [
  { id: 1, icon: UsersIcon, text: 'New student enrolled: Alice Johnson', time: '2 hours ago' },
  { id: 2, icon: CreditCardIcon, text: 'Payment received from Bob Williams - $500', time: '4 hours ago' },
  { id: 3, icon: UserGroupIcon, text: 'New teacher hired: Emily Wilson', time: '1 day ago' },
  { id: 4, icon: BookOpenIcon, text: 'Midterm exams scheduled for Grade 10', time: '2 days ago' },
]

const skills = ['Administration', 'Curriculum Design', 'Staff Management', 'Budget Planning', 'Data Analysis', 'EdTech']
</script>
