<template>
  <div class="animate-fadeIn">
    <PageHeader title="Reports" subtitle="Analytics and insights" />

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <router-link to="/attendance/report" class="glass rounded-2xl p-6 border border-surface-200/50 dark:border-surface-700/30 card-hover group stagger-1">
        <div class="w-12 h-12 rounded-2xl bg-success/10 text-success flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
          <ClipboardDocumentCheckIcon class="w-6 h-6" />
        </div>
        <h3 class="text-lg font-bold text-surface-900 dark:text-white mb-1">Attendance Report</h3>
        <p class="text-sm text-surface-400 mb-4">Monthly attendance analytics with trends, class-wise breakdown, and detailed student records.</p>
        <div class="flex items-center gap-1 text-success text-xs font-semibold">
          <span>View Report</span>
          <ArrowRightIcon class="w-3 h-3 transition-transform group-hover:translate-x-1" />
        </div>
      </router-link>

      <router-link to="/grades" class="glass rounded-2xl p-6 border border-surface-200/50 dark:border-surface-700/30 card-hover group stagger-2">
        <div class="w-12 h-12 rounded-2xl bg-info/10 text-info flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
          <ChartBarSquareIcon class="w-6 h-6" />
        </div>
        <h3 class="text-lg font-bold text-surface-900 dark:text-white mb-1">Grade Report</h3>
        <p class="text-sm text-surface-400 mb-4">Student grade summaries, class performance, subject-wise analysis, and grade distribution.</p>
        <div class="flex items-center gap-1 text-info text-xs font-semibold">
          <span>View Report</span>
          <ArrowRightIcon class="w-3 h-3 transition-transform group-hover:translate-x-1" />
        </div>
      </router-link>

      <router-link to="/fees" class="glass rounded-2xl p-6 border border-surface-200/50 dark:border-surface-700/30 card-hover group stagger-3">
        <div class="w-12 h-12 rounded-2xl bg-warning/10 text-warning flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
          <BanknotesIcon class="w-6 h-6" />
        </div>
        <h3 class="text-lg font-bold text-surface-900 dark:text-white mb-1">Financial Report</h3>
        <p class="text-sm text-surface-400 mb-4">Fee collection summaries, revenue trends, outstanding balances, and payment histories.</p>
        <div class="flex items-center gap-1 text-warning text-xs font-semibold">
          <span>View Report</span>
          <ArrowRightIcon class="w-3 h-3 transition-transform group-hover:translate-x-1" />
        </div>
      </router-link>

      <router-link to="/reports/performance" class="glass rounded-2xl p-6 border border-surface-200/50 dark:border-surface-700/30 card-hover group stagger-4">
        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-primary-500 to-purple-500 text-white flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
          <AcademicCapIcon class="w-6 h-6" />
        </div>
        <h3 class="text-lg font-bold text-surface-900 dark:text-white mb-1">Performance Report</h3>
        <p class="text-sm text-surface-400 mb-4">Student performance metrics, top performers, improvement areas, and progress tracking.</p>
        <div class="flex items-center gap-1 text-primary-500 text-xs font-semibold">
          <span>View Report</span>
          <ArrowRightIcon class="w-3 h-3 transition-transform group-hover:translate-x-1" />
        </div>
      </router-link>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
      <div class="glass rounded-2xl p-6 border border-surface-200/50 dark:border-surface-700/30">
        <h3 class="text-sm font-bold text-surface-900 dark:text-white mb-1">Quick Stats</h3>
        <p class="text-xs text-surface-400 mb-5">Key metrics at a glance</p>
        <div class="grid grid-cols-2 gap-4">
          <div class="p-4 rounded-xl bg-surface-50 dark:bg-surface-800/50">
            <p class="text-2xl font-bold text-surface-900 dark:text-white">12</p>
            <p class="text-xs text-surface-400">Active Reports</p>
          </div>
          <div class="p-4 rounded-xl bg-surface-50 dark:bg-surface-800/50">
            <p class="text-2xl font-bold text-surface-900 dark:text-white">8</p>
            <p class="text-xs text-surface-400">Data Sources</p>
          </div>
          <div class="p-4 rounded-xl bg-surface-50 dark:bg-surface-800/50">
            <p class="text-2xl font-bold text-surface-900 dark:text-white">94%</p>
            <p class="text-xs text-surface-400">Data Accuracy</p>
          </div>
          <div class="p-4 rounded-xl bg-surface-50 dark:bg-surface-800/50">
            <p class="text-2xl font-bold text-surface-900 dark:text-white">24h</p>
            <p class="text-xs text-surface-400">Update Frequency</p>
          </div>
        </div>
      </div>

      <div class="glass rounded-2xl p-6 border border-surface-200/50 dark:border-surface-700/30">
        <h3 class="text-sm font-bold text-surface-900 dark:text-white mb-1">Recent Reports Generated</h3>
        <p class="text-xs text-surface-400 mb-5">Last 5 generated reports</p>
        <div class="space-y-3">
          <div v-for="(r, i) in recentReports" :key="i" class="flex items-center gap-3 p-3 rounded-xl bg-surface-50 dark:bg-surface-800/50 hover:bg-surface-100 dark:hover:bg-surface-700/50 transition-colors cursor-pointer">
            <div :class="['w-8 h-8 rounded-xl flex items-center justify-center text-white text-xs font-bold', r.color]">
              <component :is="r.icon" class="w-4 h-4" />
            </div>
            <div class="flex-1 min-w-0">
              <p class="text-sm font-medium text-surface-900 dark:text-white">{{ r.name }}</p>
              <p class="text-xs text-surface-400">{{ r.date }}</p>
            </div>
            <DocumentArrowDownIcon class="w-4 h-4 text-surface-400 hover:text-primary-500 transition-colors" />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import PageHeader from '@/components/ui/PageHeader.vue'
import {
  ClipboardDocumentCheckIcon, ChartBarSquareIcon, BanknotesIcon,
  AcademicCapIcon, ArrowRightIcon, DocumentArrowDownIcon,
  UsersIcon, BookOpenIcon, CreditCardIcon,
} from '@heroicons/vue/24/outline'

const recentReports = [
  { name: 'Monthly Attendance Summary', date: '2 hours ago', icon: ClipboardDocumentCheckIcon, color: 'bg-success' },
  { name: 'Grade Distribution Report', date: 'Yesterday', icon: ChartBarSquareIcon, color: 'bg-info' },
  { name: 'Fee Collection Overview', date: '2 days ago', icon: BanknotesIcon, color: 'bg-warning' },
  { name: 'Student Performance Review', date: '3 days ago', icon: AcademicCapIcon, color: 'bg-primary-500' },
  { name: 'Class Enrollment Report', date: '1 week ago', icon: UsersIcon, color: 'bg-purple-500' },
]
</script>
