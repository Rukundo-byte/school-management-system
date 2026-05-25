<template>
  <div class="animate-fadeIn space-y-6">
    <!-- Search + actions -->
    <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between">
      <div class="relative flex-1 max-w-md">
        <MagnifyingGlassIcon class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" />
        <input type="text" placeholder="Search books by title, author, or ISBN..." class="w-full pl-9 pr-3 py-2.5 text-sm rounded-xl border border-surface-200 dark:border-surface-700 bg-white dark:bg-surface-800 text-surface-900 dark:text-white placeholder-surface-400 focus:outline-none focus:ring-2 focus:ring-primary-500/30 transition-all">
      </div>
      <div class="flex items-center gap-2">
        <button class="flex items-center gap-2 px-4 py-2.5 bg-surface-100 dark:bg-surface-800 text-surface-600 dark:text-surface-400 text-sm font-medium rounded-xl hover:bg-surface-200 dark:hover:bg-surface-700 transition-colors">
          <FunnelIcon class="w-4 h-4" /> Filter
        </button>
        <button class="flex items-center gap-2 px-4 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg transition-all">
          <PlusIcon class="w-4 h-4" /> Add Book
        </button>
      </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 card-hover">
        <div class="flex items-center gap-3"><div class="w-10 h-10 rounded-xl bg-primary-500/10 flex items-center justify-center"><BookOpenIcon class="w-5 h-5 text-primary-500" /></div><div><p class="text-xl font-bold text-surface-900 dark:text-white">12,450</p><p class="text-xs text-surface-400">Total Books</p></div></div>
      </div>
      <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 card-hover">
        <div class="flex items-center gap-3"><div class="w-10 h-10 rounded-xl bg-success/10 flex items-center justify-center"><CheckCircleIcon class="w-5 h-5 text-success" /></div><div><p class="text-xl font-bold text-success">8,950</p><p class="text-xs text-surface-400">Available</p></div></div>
      </div>
      <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 card-hover">
        <div class="flex items-center gap-3"><div class="w-10 h-10 rounded-xl bg-info/10 flex items-center justify-center"><ArrowRightOnRectangleIcon class="w-5 h-5 text-info" /></div><div><p class="text-xl font-bold text-info">3,200</p><p class="text-xs text-surface-400">Borrowed</p></div></div>
      </div>
      <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 card-hover">
        <div class="flex items-center gap-3"><div class="w-10 h-10 rounded-xl bg-danger/10 flex items-center justify-center"><ExclamationTriangleIcon class="w-5 h-5 text-danger" /></div><div><p class="text-xl font-bold text-danger">300</p><p class="text-xs text-surface-400">Overdue</p></div></div>
      </div>
    </div>

    <!-- Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <ChartCard title="Books by Category" subtitle="Collection distribution">
        <DonutChart :data="categoryData" :height="240" />
      </ChartCard>
      <ChartCard title="Monthly Borrowings" subtitle="Books checked out per month">
        <LineChart :data="borrowingData" :height="240" />
      </ChartCard>
    </div>

    <!-- Recently borrowed + Overdue alerts -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <div class="lg:col-span-2 glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
        <h3 class="text-sm font-bold text-surface-900 dark:text-white mb-4">Recently Borrowed</h3>
        <div class="flex gap-4 overflow-x-auto pb-2 scrollbar-thin">
          <div v-for="b in borrowedBooks" :key="b.id" class="flex-shrink-0 w-48">
            <div class="glass rounded-xl p-4 border border-surface-200/50 dark:border-surface-700/30 card-hover">
              <div class="w-full h-24 rounded-lg gradient-primary flex items-center justify-center text-white text-2xl font-bold mb-3">{{ b.initials }}</div>
              <p class="text-sm font-semibold text-surface-900 dark:text-white truncate">{{ b.title }}</p>
              <p class="text-xs text-surface-400 truncate">{{ b.borrower }}</p>
              <div class="flex items-center justify-between mt-2"><span class="text-[10px] text-surface-400">Due {{ b.dueDate }}</span><StatusBadge :value="b.status" /></div>
            </div>
          </div>
        </div>
      </div>
      <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
        <h3 class="text-sm font-bold text-surface-900 dark:text-white mb-4 flex items-center gap-2">
          <ExclamationTriangleIcon class="w-4 h-4 text-danger" />
          Overdue Alerts
        </h3>
        <div class="space-y-3">
          <div v-for="o in overdueItems" :key="o.id" class="flex items-center gap-3 p-3 rounded-xl bg-danger/5 border border-danger/10">
            <div class="w-8 h-8 rounded-lg bg-danger/10 flex items-center justify-center"><BookOpenIcon class="w-4 h-4 text-danger" /></div>
            <div class="flex-1 min-w-0"><p class="text-sm font-medium text-surface-900 dark:text-white truncate">{{ o.title }}</p><p class="text-xs text-surface-400">{{ o.borrower }} • {{ o.daysOverdue }} days overdue</p></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import ChartCard from '@/components/ui/ChartCard.vue'
import DonutChart from '@/components/charts/DonutChart.vue'
import LineChart from '@/components/charts/LineChart.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import {
  MagnifyingGlassIcon, FunnelIcon, PlusIcon, BookOpenIcon,
  CheckCircleIcon, ArrowRightOnRectangleIcon, ExclamationTriangleIcon,
} from '@heroicons/vue/24/outline'

const categoryData = {
  labels: ['Textbooks', 'Literature', 'Science', 'History', 'Arts', 'Reference'],
  datasets: [{
    data: [3500, 2100, 1800, 1500, 1200, 2350],
    backgroundColor: ['#6366f1', '#10b981', '#f59e0b', '#ef4444', '#3b82f6', '#8b5cf6'],
    borderWidth: 0,
  }],
}

const borrowingData = {
  labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
  datasets: [{
    label: 'Books Borrowed',
    data: [420, 380, 510, 480, 550, 490, 350, 410, 530, 560, 480, 520],
    borderColor: '#8b5cf6',
    backgroundColor: 'rgba(139, 92, 246, 0.1)',
    fill: true,
    tension: 0.4,
  }],
}

const borrowedBooks = [
  { id: 1, initials: 'TP', title: 'The Great Gatsby', borrower: 'Alice Johnson', dueDate: 'Apr 12', status: 'borrowed' },
  { id: 2, initials: 'QC', title: 'Quantum Computing', borrower: 'Bob Williams', dueDate: 'Apr 15', status: 'borrowed' },
  { id: 3, initials: 'TH', title: 'To Kill a Mockingbird', borrower: 'Charlie Brown', dueDate: 'Apr 10', status: 'borrowed' },
  { id: 4, initials: 'CP', title: 'Calculus Primer', borrower: 'Diana Prince', dueDate: 'Apr 18', status: 'borrowed' },
  { id: 5, initials: 'WH', title: 'World History', borrower: 'Eve Davis', dueDate: 'Apr 14', status: 'borrowed' },
]

const overdueItems = [
  { id: 1, title: 'Introduction to AI', borrower: 'Frank Miller', daysOverdue: 5 },
  { id: 2, title: 'Organic Chemistry', borrower: 'Grace Lee', daysOverdue: 3 },
  { id: 3, title: 'Linear Algebra', borrower: 'Henry Wilson', daysOverdue: 7 },
]
</script>
