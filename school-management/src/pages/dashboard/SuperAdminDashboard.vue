<template>
  <div class="space-y-6">
    <!-- Welcome Header -->
    <div class="animate-fadeIn">
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-surface-900 dark:text-white">Welcome back, {{ authStore.user?.firstName || 'Admin' }}</h1>
          <p class="text-sm text-surface-400 mt-1">Here's what's happening across your schools today.</p>
        </div>
        <div class="flex items-center gap-3">
          <span class="px-3 py-1.5 rounded-xl bg-primary-50 dark:bg-primary-500/10 text-primary-600 dark:text-primary-400 text-xs font-medium">{{ formatDate(new Date(), 'full') }}</span>
        </div>
      </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
      <div v-for="(card, i) in statCards" :key="card.label" class="relative rounded-2xl p-5 overflow-hidden card-hover animate-fadeIn"
        :class="card.bg"
        :style="{ animationDelay: `${i * 0.1}s` }"
      >
        <div class="absolute top-0 right-0 w-32 h-32 opacity-10">
          <svg viewBox="0 0 100 100" class="w-full h-full">
            <circle cx="80" cy="20" r="40" fill="white" />
          </svg>
        </div>
        <div class="relative z-10">
          <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center backdrop-blur-sm">
              <component :is="card.icon" class="w-5 h-5 text-white" />
            </div>
            <span class="px-2 py-0.5 rounded-lg bg-white/20 text-white text-[10px] font-medium backdrop-blur-sm">
              {{ card.change }}
            </span>
          </div>
          <p class="text-2xl font-bold text-white">{{ card.value }}</p>
          <p class="text-xs text-white/70 mt-1">{{ card.label }}</p>
          <div class="mt-3 h-8">
            <svg viewBox="0 0 100 20" class="w-full h-full opacity-60">
              <path d="M0,15 Q10,12 20,14 T40,10 T60,8 T80,5 T100,3" fill="none" stroke="white" stroke-width="1.5" class="drop-shadow-sm" />
              <path d="M0,15 Q10,12 20,14 T40,10 T60,8 T80,5 T100,3 L100,20 L0,20 Z" fill="white" opacity="0.1" />
            </svg>
          </div>
        </div>
      </div>
    </div>

    <!-- Charts Row 1 -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
      <!-- Student Growth Line Chart -->
      <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 card-hover animate-fadeIn stagger-1">
        <div class="flex items-center justify-between mb-2">
          <h3 class="text-sm font-bold text-surface-900 dark:text-white">Student Growth</h3>
          <span class="px-2 py-0.5 rounded-lg bg-primary-50 dark:bg-primary-500/10 text-primary-600 dark:text-primary-400 text-[10px] font-medium">+12.5%</span>
        </div>
        <div class="relative">
          <LineChart :data="studentGrowthData" :height="130" />
        </div>
      </div>

      <!-- School Distribution Donut -->
      <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 card-hover animate-fadeIn stagger-2">
        <div class="flex items-center justify-between mb-2">
          <h3 class="text-sm font-bold text-surface-900 dark:text-white">School Distribution</h3>
        </div>
        <div class="relative flex items-center justify-center">
          <DonutChart :data="schoolDistributionData" :height="130" />
          <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
            <div class="text-center">
              <p class="text-lg font-bold text-surface-900 dark:text-white">{{ totalStudents }}</p>
              <p class="text-[9px] text-surface-400">Total</p>
            </div>
          </div>
        </div>
        <div class="flex items-center justify-center gap-3 mt-1">
          <div v-for="(item, i) in donutLegend" :key="i" class="flex items-center gap-1">
            <div class="w-2 h-2 rounded-full" :style="{ background: item.color }"></div>
            <span class="text-[9px] text-surface-500">{{ item.label }}</span>
          </div>
        </div>
      </div>

      <!-- Attendance Radial -->
      <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 card-hover animate-fadeIn stagger-3">
        <div class="flex items-center justify-between mb-2">
          <h3 class="text-sm font-bold text-surface-900 dark:text-white">Attendance Rate</h3>
        </div>
        <div class="flex items-center justify-center">
          <div class="relative w-28 h-28">
            <svg class="w-full h-full -rotate-90" viewBox="0 0 160 160">
              <circle cx="80" cy="80" r="70" fill="none" stroke="#e2e8f0" stroke-width="8" class="dark:stroke-surface-700" />
              <circle cx="80" cy="80" r="70" fill="none" stroke="#10B981" stroke-width="8"
                stroke-dasharray="439.8"
                :stroke-dashoffset="439.8 - (439.8 * attendanceRate) / 100"
                stroke-linecap="round"
                class="transition-all duration-1000 ease-out"
              />
            </svg>
            <div class="absolute inset-0 flex items-center justify-center">
              <div class="text-center">
                <p class="text-xl font-bold text-surface-900 dark:text-white">{{ attendanceRate }}%</p>
                <p class="text-[9px] text-surface-400">Attendance</p>
              </div>
            </div>
          </div>
        </div>
        <div class="flex items-center justify-center gap-4 text-[10px] text-surface-500 mt-1">
          <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-success"></span>Present</span>
          <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-warning"></span>Late</span>
          <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-danger"></span>Absent</span>
        </div>
      </div>
    </div>

    <!-- Revenue Row -->
    <div class="grid grid-cols-1 gap-5">
      <!-- Revenue Analytics -->
      <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 card-hover animate-fadeIn stagger-4">
        <div class="flex items-center justify-between mb-3">
          <div>
            <h3 class="text-sm font-bold text-surface-900 dark:text-white">Revenue Analytics</h3>
            <p class="text-xs text-surface-400 mt-0.5">Monthly collection overview</p>
          </div>
          <span class="px-2.5 py-1 rounded-lg bg-success/10 text-success text-[10px] font-medium">+8.3% vs last month</span>
        </div>
        <BarChart :data="revenueData" :height="180" />
      </div>
    </div>

    <!-- Bottom Sections -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
      <!-- Recent Activities -->
      <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30 card-hover animate-fadeIn stagger-5">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-sm font-bold text-surface-900 dark:text-white">Recent Activities</h3>
          <button class="text-[10px] font-medium text-primary-500 hover:text-primary-600 transition-colors">View All</button>
        </div>
        <div class="space-y-3">
          <div v-for="(a, i) in activities" :key="i" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-surface-50 dark:hover:bg-surface-800/50 transition-colors">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0" :class="a.iconBg">
              <component :is="a.icon" class="w-4 h-4" :class="a.iconColor" />
            </div>
            <div class="flex-1 min-w-0">
              <p class="text-xs font-medium text-surface-700 dark:text-surface-300">{{ a.text }}</p>
              <p class="text-[10px] text-surface-400 mt-0.5">{{ a.time }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Top Performing Schools -->
      <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30 card-hover animate-fadeIn stagger-6">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-sm font-bold text-surface-900 dark:text-white">Top Schools</h3>
          <button class="text-[10px] font-medium text-primary-500 hover:text-primary-600 transition-colors">View All</button>
        </div>
        <div class="space-y-4">
          <div v-for="(school, i) in topSchools" :key="i" class="group">
            <div class="flex items-center justify-between mb-1.5">
              <div class="flex items-center gap-2.5">
                <div class="w-6 h-6 rounded-lg flex items-center justify-center text-[10px] font-bold text-white"
                  :class="['bg-gradient-to-br', school.badge]">
                  {{ i + 1 }}
                </div>
                <span class="text-xs font-medium text-surface-700 dark:text-surface-300">{{ school.name }}</span>
              </div>
              <span class="text-xs font-semibold" :class="school.color">{{ school.score }}%</span>
            </div>
            <div class="w-full h-1.5 rounded-full bg-surface-100 dark:bg-surface-800 overflow-hidden">
              <div class="h-full rounded-full transition-all duration-700 ease-out group-hover:opacity-80"
                :style="{ width: school.score + '%' }"
                :class="school.bar"
              ></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Pending Approvals -->
      <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30 card-hover animate-fadeIn stagger-7">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-sm font-bold text-surface-900 dark:text-white">Pending Approvals</h3>
          <span class="px-2 py-0.5 rounded-lg bg-warning/10 text-warning text-[10px] font-medium">{{ pendingCount }} pending</span>
        </div>
        <div class="space-y-3">
          <div v-for="(p, i) in pendingApprovals" :key="i" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-surface-50 dark:hover:bg-surface-800/50 transition-colors">
            <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold" :class="p.avatarBg">
              {{ p.initials }}
            </div>
            <div class="flex-1 min-w-0">
              <p class="text-xs font-medium text-surface-700 dark:text-surface-300">{{ p.name }}</p>
              <p class="text-[10px] text-surface-400">{{ p.detail }}</p>
            </div>
            <div class="flex items-center gap-1">
              <button class="p-1.5 rounded-lg hover:bg-success/10 text-success transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
              </button>
              <button class="p-1.5 rounded-lg hover:bg-danger/10 text-danger transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Floating Metrics -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
      <div v-for="(m, i) in metrics" :key="i" class="glass rounded-xl px-4 py-3 border border-surface-200/50 dark:border-surface-700/30 flex items-center gap-3 animate-fadeIn"
        :style="{ animationDelay: `${(i + 4) * 0.1}s` }">
        <div class="w-8 h-8 rounded-lg flex items-center justify-center" :class="m.bg">
          <component :is="m.icon" class="w-4 h-4" :class="m.color" />
        </div>
        <div>
          <p class="text-sm font-bold text-surface-900 dark:text-white">{{ m.value }}</p>
          <p class="text-[10px] text-surface-400">{{ m.label }}</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref, onMounted } from 'vue'
import { useAuthStore } from '@/stores/authStore'
import { useDashboardStore } from '@/stores/dashboardStore'
import { formatDate, formatNumber } from '@/utils/formatters'
import LineChart from '@/components/charts/LineChart.vue'
import DonutChart from '@/components/charts/DonutChart.vue'
import BarChart from '@/components/charts/BarChart.vue'
import {
  UserGroupIcon, BuildingLibraryIcon, AcademicCapIcon, BanknotesIcon,
  ArrowTrendingUpIcon, ArrowPathIcon, CheckBadgeIcon, ClockIcon,
  UserPlusIcon, BookOpenIcon, ShieldCheckIcon, ChartBarIcon,
  CalendarDaysIcon, CreditCardIcon, ClipboardDocumentListIcon,
} from '@heroicons/vue/24/outline'

const authStore = useAuthStore()
const dashboardStore = useDashboardStore()
const stats = computed(() => dashboardStore.stats || {})

const totalStudents = computed(() => stats.value.totalStudents || 0)
const attendanceRate = computed(() => stats.value.attendanceRate || 98)

const statCards = computed(() => [
  {
    label: 'Total Students',
    value: formatNumber(totalStudents.value),
    change: '+12.5%',
    icon: UserGroupIcon,
    bg: 'bg-gradient-to-br from-[#7C3AED] to-[#A78BFA] shadow-glow-purple',
  },
  {
    label: 'Total Teachers',
    value: formatNumber(stats.value.totalTeachers || 0),
    change: '+8.2%',
    icon: AcademicCapIcon,
    bg: 'bg-gradient-to-br from-[#2563EB] to-[#60A5FA] shadow-glow-blue',
  },
  {
    label: 'Active Schools',
    value: stats.value.totalSchools || 0,
    change: '+5.7%',
    icon: BuildingLibraryIcon,
    bg: 'bg-gradient-to-br from-[#10B981] to-[#34D399] shadow-glow-green',
  },
  {
    label: 'Total Revenue',
    value: `FRW ${formatNumber(stats.value.totalRevenue || 0)}`,
    change: '+18.3%',
    icon: BanknotesIcon,
    bg: 'bg-gradient-to-br from-[#F59E0B] to-[#FBBF24] shadow-glow-orange',
  },
])

const studentGrowthData = computed(() => ({
  labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
  datasets: [{
    label: 'Enrolled Students',
    data: [420, 480, 520, 580, 640, 720, 780, 850, 920, 980, 1050, totalStudents.value || 1120],
    borderColor: '#7C3AED',
    backgroundColor: (ctx) => {
      const gradient = ctx.chart.ctx.createLinearGradient(0, 0, 0, 280)
      gradient.addColorStop(0, 'rgba(124, 58, 237, 0.3)')
      gradient.addColorStop(1, 'rgba(124, 58, 237, 0.01)')
      return gradient
    },
    fill: true,
    tension: 0.4,
    pointBackgroundColor: '#7C3AED',
    pointBorderColor: '#fff',
    pointBorderWidth: 2,
    pointRadius: 4,
    pointHoverRadius: 6,
    borderWidth: 3,
  }],
}))

const schoolDistributionData = computed(() => {
  const total = totalStudents.value || 1
  const active = stats.value.activeStudents || 0
  const inactive = Math.max(0, total - active)
  return {
    labels: ['Active', 'Inactive'],
    datasets: [{
      data: [active, inactive],
      backgroundColor: ['#7C3AED', '#e2e8f0'],
      borderWidth: 0,
      hoverOffset: 8,
    }],
  }
})

const donutLegend = [
  { label: 'Active Students', color: '#7C3AED' },
  { label: 'Inactive', color: '#e2e8f0' },
]

const revenueData = computed(() => ({
  labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
  datasets: [{
    label: 'Revenue',
    data: [12000, 18000, 15000, 22000, 19000, 25000, 21000, 28000, 24000, 30000, 27000, stats.value.totalRevenue || 35000],
    backgroundColor: [
      'rgba(124, 58, 237, 0.6)', 'rgba(37, 99, 235, 0.6)', 'rgba(16, 185, 129, 0.6)',
      'rgba(245, 158, 11, 0.6)', 'rgba(236, 72, 153, 0.6)', 'rgba(124, 58, 237, 0.6)',
      'rgba(37, 99, 235, 0.6)', 'rgba(16, 185, 129, 0.6)', 'rgba(245, 158, 11, 0.6)',
      'rgba(236, 72, 153, 0.6)', 'rgba(124, 58, 237, 0.6)', 'rgba(37, 99, 235, 0.6)',
    ],
    borderRadius: 6,
    borderSkipped: false,
  }],
}))

const activities = [
  { text: 'New student enrolled in Grade 10A', time: '2 minutes ago', icon: UserPlusIcon, iconBg: 'bg-green-50 dark:bg-green-500/10', iconColor: 'text-green-500' },
  { text: 'Fee payment of FRW 150,000 received', time: '15 minutes ago', icon: BanknotesIcon, iconBg: 'bg-blue-50 dark:bg-blue-500/10', iconColor: 'text-blue-500' },
  { text: 'Attendance marked for Grade 11B', time: '1 hour ago', icon: ClipboardDocumentListIcon, iconBg: 'bg-purple-50 dark:bg-purple-500/10', iconColor: 'text-purple-500' },
  { text: 'New teacher account created', time: '2 hours ago', icon: UserGroupIcon, iconBg: 'bg-orange-50 dark:bg-orange-500/10', iconColor: 'text-orange-500' },
  { text: 'Exam results published for Term 1', time: '3 hours ago', icon: AcademicCapIcon, iconBg: 'bg-pink-50 dark:bg-pink-500/10', iconColor: 'text-pink-500' },
]

const topSchools = [
  { name: 'Green Hills Academy', score: 96, badge: 'from-[#7C3AED] to-[#A78BFA]', bar: 'bg-gradient-to-r from-[#7C3AED] to-[#A78BFA]', color: 'text-[#7C3AED]' },
  { name: 'Rwanda Leadership Academy', score: 88, badge: 'from-[#2563EB] to-[#60A5FA]', bar: 'bg-gradient-to-r from-[#2563EB] to-[#60A5FA]', color: 'text-[#2563EB]' },
  { name: 'Lycée de Kigali', score: 82, badge: 'from-[#10B981] to-[#34D399]', bar: 'bg-gradient-to-r from-[#10B981] to-[#34D399]', color: 'text-[#10B981]' },
  { name: 'FAWE Girls School', score: 79, badge: 'from-[#F59E0B] to-[#FBBF24]', bar: 'bg-gradient-to-r from-[#F59E0B] to-[#FBBF24]', color: 'text-[#F59E0B]' },
  { name: 'Ecole Internationale', score: 71, badge: 'from-[#EC4899] to-[#F472B6]', bar: 'bg-gradient-to-r from-[#EC4899] to-[#F472B6]', color: 'text-[#EC4899]' },
]

const pendingApprovals = [
  { name: 'Alice Mukamana', detail: 'New School Registration', initials: 'AM', avatarBg: 'gradient-purple' },
  { name: 'Jean Pierre', detail: 'Teacher Verification', initials: 'JP', avatarBg: 'gradient-blue' },
  { name: 'Grace Uwimana', detail: 'Fee Waiver Request', initials: 'GU', avatarBg: 'gradient-green' },
]

const pendingCount = pendingApprovals.length

const metrics = [
  { label: 'New This Month', value: formatNumber(stats.value.newEnrollmentsThisMonth || 0), icon: UserPlusIcon, bg: 'bg-primary-50 dark:bg-primary-500/10', color: 'text-primary-500' },
  { label: 'Subjects', value: stats.value.totalSubjects || 0, icon: BookOpenIcon, bg: 'bg-blue-50 dark:bg-blue-500/10', color: 'text-blue-500' },
  { label: 'Pending', value: stats.value.pendingApprovals || 0, icon: ClockIcon, bg: 'bg-orange-50 dark:bg-orange-500/10', color: 'text-orange-500' },
  { label: 'Assignments', value: stats.value.totalAssignments || 0, icon: ClipboardDocumentListIcon, bg: 'bg-pink-50 dark:bg-pink-500/10', color: 'text-pink-500' },
]

onMounted(() => {
  dashboardStore.fetchStats(authStore.role)
})
</script>
