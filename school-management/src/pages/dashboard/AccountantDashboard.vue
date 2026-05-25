<template>
  <div class="animate-fadeIn space-y-6">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-bold text-surface-900 dark:text-white">Financial Dashboard</h1>
        <p class="text-sm text-surface-400">Springfield International School</p>
      </div>
      <div class="flex items-center gap-2">
        <button class="flex items-center gap-2 px-4 py-2 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg transition-all">
          <PlusIcon class="w-4 h-4" /> Record Payment
        </button>
        <button class="flex items-center gap-2 px-4 py-2 bg-surface-100 dark:bg-surface-800 text-surface-600 dark:text-surface-400 text-sm font-medium rounded-xl hover:bg-surface-200 dark:hover:bg-surface-700 transition-colors">
          <DocumentArrowDownIcon class="w-4 h-4" /> Export
        </button>
      </div>
    </div>

    <!-- Revenue chart + quick stats -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
      <div class="lg:col-span-3">
        <ChartCard title="Revenue Overview" subtitle="Monthly collections for 2025">
          <BarChart :data="revenueData" :height="220" />
        </ChartCard>
      </div>
      <div class="space-y-4">
        <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30">
          <p class="text-xs text-surface-400 uppercase tracking-wider">Total Revenue</p>
          <p class="text-2xl font-bold text-surface-900 dark:text-white mt-1">$2,600,000</p>
          <p class="text-xs text-success mt-1">↑ 12% vs last year</p>
        </div>
        <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30">
          <p class="text-xs text-surface-400 uppercase tracking-wider">Pending</p>
          <p class="text-2xl font-bold text-warning mt-1">$350,000</p>
          <p class="text-xs text-surface-400 mt-1">28 outstanding invoices</p>
        </div>
        <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30">
          <p class="text-xs text-surface-400 uppercase tracking-wider">Overdue</p>
          <p class="text-2xl font-bold text-danger mt-1">$45,000</p>
          <p class="text-xs text-danger mt-1">12 accounts overdue</p>
        </div>
      </div>
    </div>

    <!-- Stats row -->
    <div class="grid grid-cols-3 gap-4">
      <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 card-hover">
        <div class="flex items-center justify-between"><div><p class="text-xs text-surface-400">Today's Collection</p><p class="text-xl font-bold text-surface-900 dark:text-white mt-1">$12,500</p></div><div class="w-10 h-10 rounded-xl bg-success/10 flex items-center justify-center"><BanknotesIcon class="w-5 h-5 text-success" /></div></div>
      </div>
      <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 card-hover">
        <div class="flex items-center justify-between"><div><p class="text-xs text-surface-400">This Month</p><p class="text-xl font-bold text-surface-900 dark:text-white mt-1">$185,000</p></div><div class="w-10 h-10 rounded-xl bg-primary-500/10 flex items-center justify-center"><ArrowTrendingUpIcon class="w-5 h-5 text-primary-500" /></div></div>
      </div>
      <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 card-hover">
        <div class="flex items-center justify-between"><div><p class="text-xs text-surface-400">Outstanding</p><p class="text-xl font-bold text-danger mt-1">$395,000</p></div><div class="w-10 h-10 rounded-xl bg-danger/10 flex items-center justify-center"><ExclamationTriangleIcon class="w-5 h-5 text-danger" /></div></div>
      </div>
    </div>

    <!-- Transactions + Payment Methods -->
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
      <div class="lg:col-span-3 glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-sm font-bold text-surface-900 dark:text-white">Recent Transactions</h3>
          <router-link to="/payments" class="text-xs font-medium text-primary-500">View All</router-link>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead><tr class="border-b border-surface-200/50 dark:border-surface-700/30"><th class="px-2 py-2 text-left text-[10px] font-semibold uppercase text-surface-500">Date</th><th class="px-2 py-2 text-left text-[10px] font-semibold uppercase text-surface-500">Description</th><th class="px-2 py-2 text-right text-[10px] font-semibold uppercase text-surface-500">Amount</th><th class="px-2 py-2 text-right text-[10px] font-semibold uppercase text-surface-500">Status</th></tr></thead>
            <tbody class="divide-y divide-surface-200/50 dark:divide-surface-700/30">
              <tr v-for="t in transactions" :key="t.id" class="hover:bg-surface-50/50 dark:hover:bg-surface-800/30 transition-colors text-sm">
                <td class="px-2 py-2.5 text-surface-500">{{ formatDate(t.date, 'short') }}</td>
                <td class="px-2 py-2.5 text-surface-700 dark:text-surface-300">{{ t.desc }}</td>
                <td class="px-2 py-2.5 text-right font-semibold text-surface-900 dark:text-white">${{ t.amount }}</td>
                <td class="px-2 py-2.5 text-right"><StatusBadge :value="t.status" /></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="lg:col-span-2">
        <ChartCard title="Payment Methods" subtitle="Distribution by type">
          <DonutChart :data="paymentMethodData" :height="220" />
        </ChartCard>
      </div>
    </div>
  </div>
</template>

<script setup>
import { formatDate } from '@/utils/formatters'
import ChartCard from '@/components/ui/ChartCard.vue'
import BarChart from '@/components/charts/BarChart.vue'
import DonutChart from '@/components/charts/DonutChart.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import {
  PlusIcon, DocumentArrowDownIcon, BanknotesIcon,
  ArrowTrendingUpIcon, ExclamationTriangleIcon,
} from '@heroicons/vue/24/outline'

const revenueData = {
  labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
  datasets: [{
    label: 'Revenue',
    data: [120000, 145000, 132000, 158000, 165000, 142000, 138000, 155000, 172000, 185000, 168000, 195000],
    backgroundColor: 'rgba(16, 185, 129, 0.6)',
    borderRadius: 4,
  }],
}

const paymentMethodData = {
  labels: ['Card', 'Cash', 'Bank Transfer', 'Mobile Money'],
  datasets: [{
    data: [45, 25, 20, 10],
    backgroundColor: ['#6366f1', '#10b981', '#f59e0b', '#3b82f6'],
    borderWidth: 0,
  }],
}

const transactions = [
  { id: 1, date: '2025-04-04', desc: 'Tuition - Alice Johnson', amount: 500, status: 'paid' },
  { id: 2, date: '2025-04-04', desc: 'Lab Fee - Bob Williams', amount: 200, status: 'paid' },
  { id: 3, date: '2025-04-03', desc: 'Tuition - Charlie Brown', amount: 500, status: 'pending' },
  { id: 4, date: '2025-04-03', desc: 'Sports Fee - Diana Prince', amount: 150, status: 'paid' },
  { id: 5, date: '2025-04-02', desc: 'Tuition - Eve Davis', amount: 350, status: 'overdue' },
]
</script>
