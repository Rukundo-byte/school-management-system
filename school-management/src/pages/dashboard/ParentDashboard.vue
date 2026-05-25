<template>
  <div class="animate-fadeIn space-y-6">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-bold text-surface-900 dark:text-white">Family Dashboard</h1>
        <p class="text-sm text-surface-400">{{ formatDate(new Date(), 'full') }}</p>
      </div>
      <button class="flex items-center gap-2 px-4 py-2 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg transition-all">
        <EnvelopeIcon class="w-4 h-4" />
        Contact School
      </button>
    </div>

    <!-- Children cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div v-for="child in children" :key="child.id" class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30 card-hover">
        <div class="flex items-start gap-4">
          <div class="w-14 h-14 rounded-2xl gradient-primary flex items-center justify-center text-white text-lg font-bold flex-shrink-0">{{ child.initials }}</div>
          <div class="flex-1">
            <h3 class="text-lg font-bold text-surface-900 dark:text-white">{{ child.name }}</h3>
            <p class="text-xs text-surface-400">{{ child.class }} • {{ child.section }}</p>
            <div class="mt-3 space-y-2">
              <div class="flex items-center justify-between text-sm"><span class="text-surface-500">Grade</span><span class="font-semibold text-surface-900 dark:text-white">{{ child.grade }}</span></div>
              <div class="flex items-center justify-between text-sm"><span class="text-surface-500">Attendance</span>
                <div class="flex items-center gap-2"><div class="w-20 h-1.5 bg-surface-200 dark:bg-surface-700 rounded-full overflow-hidden"><div class="h-full rounded-full" :class="child.attendance >= 90 ? 'bg-success' : child.attendance >= 75 ? 'bg-warning' : 'bg-danger'" :style="{width: child.attendance + '%'}"></div></div><span class="text-xs font-bold" :class="child.attendance >= 90 ? 'text-success' : child.attendance >= 75 ? 'text-warning' : 'text-danger'">{{ child.attendance }}%</span></div>
              </div>
              <div class="flex items-center justify-between text-sm"><span class="text-surface-500">Fee Status</span><StatusBadge :value="child.feeStatus" :dot="true" /></div>
            </div>
            <div class="flex gap-2 mt-4">
              <router-link :to="`/students/${child.id}`" class="flex-1 text-center py-2 text-xs font-semibold rounded-xl bg-primary-500/10 text-primary-500 hover:bg-primary-500/20 transition-colors">View Report</router-link>
              <router-link to="/messages" class="flex-1 text-center py-2 text-xs font-semibold rounded-xl bg-surface-100 dark:bg-surface-800 text-surface-600 dark:text-surface-400 hover:bg-surface-200 dark:hover:bg-surface-700 transition-colors">Message Teacher</router-link>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-primary-500/10 flex items-center justify-center"><HeartIcon class="w-5 h-5 text-primary-500" /></div>
        <div><p class="text-lg font-bold text-surface-900 dark:text-white">{{ children.length }}</p><p class="text-xs text-surface-400">Children</p></div>
      </div>
      <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-success/10 flex items-center justify-center"><ClipboardDocumentCheckIcon class="w-5 h-5 text-success" /></div>
        <div><p class="text-lg font-bold text-success">92%</p><p class="text-xs text-surface-400">Avg Attendance</p></div>
      </div>
      <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-warning/10 flex items-center justify-center"><ChartBarIcon class="w-5 h-5 text-warning" /></div>
        <div><p class="text-lg font-bold text-warning">B+</p><p class="text-xs text-surface-400">Avg Grade</p></div>
      </div>
      <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-success/10 flex items-center justify-center"><BanknotesIcon class="w-5 h-5 text-success" /></div>
        <div><p class="text-lg font-bold text-success">$2,500</p><p class="text-xs text-surface-400">Fees Paid</p></div>
      </div>
    </div>

    <!-- Fees + Announcements -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-sm font-bold text-surface-900 dark:text-white">Fee Payment Status</h3>
          <router-link to="/fees" class="text-xs font-medium text-primary-500">View All</router-link>
        </div>
        <div class="space-y-2">
          <div v-for="f in feeItems" :key="f.id" class="flex items-center justify-between p-3 rounded-xl bg-surface-50 dark:bg-surface-800/50">
            <div><p class="text-sm font-medium text-surface-900 dark:text-white">{{ f.item }}</p><p class="text-xs text-surface-400">{{ f.child }} • Due {{ formatDate(f.dueDate, 'short') }}</p></div>
            <div class="flex items-center gap-3"><span class="text-sm font-semibold text-surface-900 dark:text-white">${{ f.amount }}</span><StatusBadge :value="f.status" /></div>
          </div>
        </div>
      </div>
      <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
        <h3 class="text-sm font-bold text-surface-900 dark:text-white mb-4">School Announcements</h3>
        <div class="space-y-3">
          <div v-for="a in announcements" :key="a.id" class="p-3 rounded-xl bg-surface-50 dark:bg-surface-800/50">
            <div class="flex items-center gap-2 mb-1"><span class="text-xs font-semibold text-primary-500">{{ a.tag }}</span><span class="text-[10px] text-surface-400">{{ a.date }}</span></div>
            <p class="text-sm text-surface-700 dark:text-surface-300">{{ a.text }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Attendance comparison -->
    <ChartCard title="Attendance Comparison" subtitle="Monthly attendance for your children">
      <LineChart :data="attendanceComparisonData" :height="220" />
    </ChartCard>
  </div>
</template>

<script setup>
import { formatDate } from '@/utils/formatters'
import ChartCard from '@/components/ui/ChartCard.vue'
import LineChart from '@/components/charts/LineChart.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import {
  HeartIcon, ClipboardDocumentCheckIcon, ChartBarIcon, BanknotesIcon,
  EnvelopeIcon,
} from '@heroicons/vue/24/outline'

const children = [
  { id: 1, initials: 'AJ', name: 'Alice Johnson', class: 'Grade 10A', section: 'Section A', grade: 'A- (88%)', attendance: 95, feeStatus: 'paid' },
  { id: 2, initials: 'BJ', name: 'Bob Johnson', class: 'Grade 8B', section: 'Section B', grade: 'B+ (82%)', attendance: 88, feeStatus: 'pending' },
]

const feeItems = [
  { id: 1, item: 'Tuition Fee - Semester 2', child: 'Alice', amount: 1500, dueDate: '2025-04-01', status: 'paid' },
  { id: 2, item: 'Lab Fee', child: 'Alice', amount: 200, dueDate: '2025-04-01', status: 'paid' },
  { id: 3, item: 'Tuition Fee - Semester 2', child: 'Bob', amount: 1500, dueDate: '2025-04-01', status: 'pending' },
  { id: 4, item: 'Sports Fee', child: 'Bob', amount: 100, dueDate: '2025-04-15', status: 'overdue' },
]

const announcements = [
  { id: 1, tag: 'General', date: 'Apr 4', text: 'Parent-Teacher meeting scheduled for April 20th at 2:00 PM.' },
  { id: 2, tag: 'Exam', date: 'Apr 3', text: 'Midterm exam results will be published on April 15th.' },
  { id: 3, tag: 'Event', date: 'Apr 1', text: 'Annual Sports Day is coming up on May 5th. Register by April 25th.' },
]

const attendanceComparisonData = {
  labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
  datasets: [
    { label: 'Alice', data: [95, 92, 96, 94, 97, 95], borderColor: '#6366f1', backgroundColor: 'rgba(99,102,241,0.1)', fill: true, tension: 0.4 },
    { label: 'Bob', data: [88, 85, 90, 87, 86, 89], borderColor: '#10b981', backgroundColor: 'rgba(16,185,129,0.1)', fill: true, tension: 0.4 },
  ],
}
</script>
