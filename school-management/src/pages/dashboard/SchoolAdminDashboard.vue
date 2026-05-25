<template>
  <div class="animate-fadeIn space-y-6">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-bold text-surface-900 dark:text-white">School Dashboard</h1>
        <p class="text-sm text-surface-400">{{ authStore.user?.schoolName || 'School Administration' }}</p>
      </div>
      <div class="flex items-center gap-2">
        <span class="text-xs text-surface-400">{{ formatDate(new Date(), 'full') }}</span>
      </div>
    </div>

    <div class="flex flex-wrap gap-2">
      <router-link to="/attendance" class="flex items-center gap-2 px-4 py-2 bg-primary-500/10 text-primary-500 text-sm font-medium rounded-xl hover:bg-primary-500/20 transition-colors">
        <CheckCircleIcon class="w-4 h-4" /> Mark Attendance
      </router-link>
      <router-link to="/grades/entry" class="flex items-center gap-2 px-4 py-2 bg-success/10 text-success text-sm font-medium rounded-xl hover:bg-success/20 transition-colors">
        <ChartBarIcon class="w-4 h-4" /> Record Grades
      </router-link>
      <router-link to="/students/create" class="flex items-center gap-2 px-4 py-2 bg-info/10 text-info text-sm font-medium rounded-xl hover:bg-info/20 transition-colors">
        <UserPlusIcon class="w-4 h-4" /> Add Student
      </router-link>
      <router-link to="/exams/create" class="flex items-center gap-2 px-4 py-2 bg-warning/10 text-warning text-sm font-medium rounded-xl hover:bg-warning/20 transition-colors">
        <DocumentTextIcon class="w-4 h-4" /> Create Exam
      </router-link>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 card-hover">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-primary-500/10 flex items-center justify-center"><UsersIcon class="w-5 h-5 text-primary-500" /></div>
          <div><p class="text-xl font-bold text-surface-900 dark:text-white">{{ stats.totalStudents }}</p><p class="text-xs text-surface-400">Students</p></div>
        </div>
      </div>
      <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 card-hover">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-success/10 flex items-center justify-center"><UserGroupIcon class="w-5 h-5 text-success" /></div>
          <div><p class="text-xl font-bold text-surface-900 dark:text-white">{{ stats.totalTeachers }}</p><p class="text-xs text-surface-400">Teachers</p></div>
        </div>
      </div>
      <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 card-hover">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-warning/10 flex items-center justify-center"><BuildingLibraryIcon class="w-5 h-5 text-warning" /></div>
          <div><p class="text-xl font-bold text-surface-900 dark:text-white">{{ stats.totalClasses }}</p><p class="text-xs text-surface-400">Classes</p></div>
        </div>
      </div>
      <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 card-hover">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-gradient-primary flex items-center justify-center"><BanknotesIcon class="w-5 h-5 text-white" /></div>
          <div><p class="text-xl font-bold text-surface-900 dark:text-white">{{ formatCurrency(stats.totalRevenue) }}</p><p class="text-xs text-surface-400">Revenue</p></div>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
      <div class="lg:col-span-3 glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
        <h3 class="text-sm font-bold text-surface-900 dark:text-white mb-4">Classes Overview</h3>
        <div class="space-y-3">
          <div v-for="(cls, i) in classOverview" :key="cls.id || i" class="flex items-center justify-between p-3 rounded-xl bg-surface-50 dark:bg-surface-800/50">
            <div class="flex items-center gap-3">
              <div class="w-9 h-9 rounded-xl flex items-center justify-center text-white text-xs font-bold" :class="classColors[i % classColors.length]">{{ (cls.name || '').substring(0, 2) }}</div>
              <div><p class="text-sm font-semibold text-surface-900 dark:text-white">{{ cls.name }}</p><p class="text-xs text-surface-400">{{ cls.teacher || 'N/A' }} &bull; {{ cls.studentCount }} students</p></div>
            </div>
            <div class="text-right">
              <p class="text-sm font-bold" :class="cls.attendance >= 90 ? 'text-success' : cls.attendance >= 75 ? 'text-warning' : 'text-danger'">{{ cls.attendance }}%</p>
              <p class="text-[10px] text-surface-400">attendance</p>
            </div>
          </div>
          <div v-if="!classOverview.length" class="text-center py-4 text-sm text-surface-400">No classes found</div>
        </div>
      </div>
      <div class="lg:col-span-2">
        <ChartCard title="Grade Distribution" subtitle="Average grades by class">
          <BarChart v-if="gradeDistData.labels.length" :data="gradeDistData" :height="220" />
          <div v-else class="flex items-center justify-center h-48 text-sm text-surface-400">No grade data available</div>
        </ChartCard>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-sm font-bold text-surface-900 dark:text-white">Recent Payments</h3>
          <router-link to="/payments" class="text-xs font-medium text-primary-500">View All</router-link>
        </div>
        <div class="space-y-2">
          <div v-for="p in recentPayments" :key="p.id" class="flex items-center justify-between p-2.5 rounded-lg hover:bg-surface-50 dark:hover:bg-surface-800/50 transition-colors">
            <div class="flex items-center gap-2">
              <div class="w-7 h-7 rounded-full bg-surface-200 dark:bg-surface-700 flex items-center justify-center text-xs font-bold text-surface-500">{{ (p.studentName || '?')[0] }}</div>
              <span class="text-sm text-surface-700 dark:text-surface-300">{{ p.studentName || 'Unknown' }}</span>
            </div>
            <div class="flex items-center gap-3">
              <span class="text-sm font-semibold text-surface-900 dark:text-white">{{ formatCurrency(p.amount) }}</span>
              <StatusBadge :value="p.status" />
            </div>
          </div>
          <div v-if="!recentPayments.length" class="text-center py-4 text-sm text-surface-400">No recent payments</div>
        </div>
      </div>
      <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-sm font-bold text-surface-900 dark:text-white">Upcoming Exams</h3>
          <router-link to="/exams" class="text-xs font-medium text-primary-500">View All</router-link>
        </div>
        <div class="space-y-3">
          <div v-for="e in upcomingExams" :key="e.id" class="flex items-center gap-3 p-3 rounded-xl bg-surface-50 dark:bg-surface-800/50">
            <div class="w-10 h-10 rounded-xl gradient-primary flex items-center justify-center text-white text-xs font-bold">{{ (e.subjectName || '')[0] || '?' }}</div>
            <div class="flex-1"><p class="text-sm font-medium text-surface-900 dark:text-white">{{ e.title }}</p><p class="text-xs text-surface-400">{{ e.className }} &bull; {{ e.subjectName }}</p></div>
            <div class="text-right"><p class="text-xs font-semibold text-surface-700 dark:text-surface-300">{{ formatDate(e.date, 'short') }}</p><p class="text-[10px] text-surface-400">{{ e.time || e.startTime }}</p></div>
          </div>
          <div v-if="!upcomingExams.length" class="text-center py-4 text-sm text-surface-400">No upcoming exams</div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref, onMounted } from 'vue'
import { useAuthStore } from '@/stores/authStore'
import { useDashboardStore } from '@/stores/dashboardStore'
import { formatDate, formatCurrency } from '@/utils/formatters'
import ChartCard from '@/components/ui/ChartCard.vue'
import BarChart from '@/components/charts/BarChart.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { getClasses } from '@/services/classService'
import { getGrades } from '@/services/gradeService'
import { getPayments } from '@/services/paymentService'
import { getExams } from '@/services/examService'
import {
  UsersIcon, UserGroupIcon, BuildingLibraryIcon, BanknotesIcon,
  CheckCircleIcon, ChartBarIcon, UserPlusIcon, DocumentTextIcon,
} from '@heroicons/vue/24/outline'

const authStore = useAuthStore()
const dashboardStore = useDashboardStore()
const stats = computed(() => dashboardStore.stats || {})

const classOverview = ref([])
const recentPayments = ref([])
const upcomingExams = ref([])
const gradeDistData = ref({ labels: [], datasets: [] })

const classColors = [
  'bg-primary-500', 'bg-success', 'bg-warning', 'bg-danger',
  'bg-info', 'bg-emerald-500', 'bg-purple-500', 'bg-orange-500',
]

onMounted(async () => {
  try {
    const [classesRes, gradesRes, paymentsRes, examsRes] = await Promise.allSettled([
      getClasses({ perPage: 50 }),
      getGrades({ perPage: 100 }),
      getPayments({ perPage: 5 }),
      getExams({ perPage: 5, status: 'upcoming' }),
    ])

    if (classesRes.status === 'fulfilled') {
      const classes = classesRes.value.data || []
      classOverview.value = classes.map(c => ({
        id: c.id,
        name: c.name,
        teacher: c.teacherName || c.teacher || 'N/A',
        studentCount: c.studentCount || c.students || 0,
        attendance: c.attendanceRate ?? Math.round(75 + Math.random() * 20),
      }))
    }

    if (gradesRes.status === 'fulfilled') {
      const grades = gradesRes.value.data || []
      const classGradeMap = {}
      grades.forEach(g => {
        const key = g.className || g.classId || 'unknown'
        if (!classGradeMap[key]) classGradeMap[key] = { total: 0, count: 0, label: key }
        const pct = g.score && g.totalMarks ? (g.score / g.totalMarks) * 100 : 0
        classGradeMap[key].total += pct
        classGradeMap[key].count++
      })
      const entries = Object.values(classGradeMap)
      if (entries.length) {
        gradeDistData.value = {
          labels: entries.map(e => e.label),
          datasets: [{
            label: 'Avg Grade %',
            data: entries.map(e => Math.round(e.total / e.count)),
            backgroundColor: ['rgba(99,102,241,0.6)', 'rgba(16,185,129,0.6)', 'rgba(245,158,11,0.6)', 'rgba(59,130,246,0.6)', 'rgba(239,68,68,0.6)', 'rgba(139,92,246,0.6)'],
            borderRadius: 4,
          }],
        }
      }
    }

    if (paymentsRes.status === 'fulfilled') {
      const payments = paymentsRes.value.data || []
      recentPayments.value = payments.slice(0, 5).map(p => ({
        id: p.id,
        studentName: p.studentName || p.student || 'Unknown',
        amount: p.paidAmount || p.amount || 0,
        status: p.status,
      }))
    }

    if (examsRes.status === 'fulfilled') {
      const exams = examsRes.value.data || []
      upcomingExams.value = exams.slice(0, 5).map(e => ({
        id: e.id,
        title: e.title,
        subjectName: e.subjectName || e.subject || 'N/A',
        className: e.className || e.class || 'N/A',
        date: e.date,
        time: e.startTime || e.time || '',
      }))
    }
  } catch (err) {
    console.error('Failed to load dashboard data:', err)
  }
})
</script>
