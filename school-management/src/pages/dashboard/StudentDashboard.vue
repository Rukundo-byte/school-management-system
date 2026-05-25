<template>
  <div class="animate-fadeIn space-y-6">
    <div class="glass rounded-2xl p-6 border border-surface-200/50 dark:border-surface-700/30 flex flex-col md:flex-row items-start md:items-center gap-6">
      <div class="relative w-24 h-24 flex-shrink-0">
        <svg class="w-24 h-24 -rotate-90" viewBox="0 0 100 100">
          <circle cx="50" cy="50" r="42" fill="none" stroke="currentColor" stroke-width="8" class="text-surface-200 dark:text-surface-700"/>
          <circle cx="50" cy="50" r="42" fill="none" stroke="currentColor" stroke-width="8" stroke-dasharray="263.89" :stroke-dashoffset="263.89 * (1 - gpa / 4.0)" class="text-primary-500" stroke-linecap="round"/>
        </svg>
        <div class="absolute inset-0 flex items-center justify-center">
          <div class="text-center"><span class="text-2xl font-bold text-surface-900 dark:text-white">{{ gpa.toFixed(1) }}</span><span class="text-xs text-surface-400">/4.0</span></div>
        </div>
      </div>
      <div class="flex-1">
        <h1 class="text-xl font-bold text-surface-900 dark:text-white">Welcome{{ authStore.fullName ? ', ' + authStore.fullName : '' }} 🌟</h1>
        <p class="text-sm text-surface-400 mt-1" v-if="gpa >= 3.5">You're maintaining excellent grades this semester. Keep it up!</p>
        <p class="text-sm text-surface-400 mt-1" v-else-if="gpa >= 2.5">Good progress! Keep working hard.</p>
        <p class="text-sm text-surface-400 mt-1" v-else>Don't give up! There's room for improvement.</p>
        <div class="flex flex-wrap gap-2 mt-3">
          <span v-for="g in gradeTags" :key="g.subject" class="px-3 py-1 text-xs font-medium rounded-full" :class="g.color">{{ g.subject }}: {{ g.grade }}</span>
        </div>
      </div>
      <div class="flex-shrink-0 text-right">
        <p class="text-2xl font-bold" :class="attendanceRate >= 75 ? 'text-success' : 'text-danger'">{{ attendanceRate }}%</p>
        <p class="text-xs text-surface-400">Attendance</p>
      </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 card-hover">
        <div class="flex items-center gap-3"><div class="w-10 h-10 rounded-xl bg-success/10 flex items-center justify-center"><ClipboardDocumentCheckIcon class="w-5 h-5 text-success" /></div><div><p class="text-xl font-bold text-surface-900 dark:text-white">{{ attendanceRate }}%</p><p class="text-xs text-surface-400">Attendance</p></div></div>
      </div>
      <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 card-hover">
        <div class="flex items-center gap-3"><div class="w-10 h-10 rounded-xl bg-info/10 flex items-center justify-center"><BookOpenIcon class="w-5 h-5 text-info" /></div><div><p class="text-xl font-bold text-surface-900 dark:text-white">{{ stats.totalSubjects || 0 }}</p><p class="text-xs text-surface-400">Subjects</p></div></div>
      </div>
      <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 card-hover">
        <div class="flex items-center gap-3"><div class="w-10 h-10 rounded-xl bg-warning/10 flex items-center justify-center"><PencilSquareIcon class="w-5 h-5 text-warning" /></div><div><p class="text-xl font-bold text-warning">{{ stats.pendingAssignments || 0 }}</p><p class="text-xs text-surface-400">Pending Work</p></div></div>
      </div>
      <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 card-hover">
        <div class="flex items-center gap-3"><div class="w-10 h-10 rounded-xl bg-success/10 flex items-center justify-center"><BanknotesIcon class="w-5 h-5 text-success" /></div><div><p class="text-xl font-bold text-success">{{ formatCurrency(stats.pendingFees || 0) }}</p><p class="text-xs text-surface-400">Fee Balance</p></div></div>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
      <div class="lg:col-span-3">
        <ChartCard title="My Grades" subtitle="Current performance by subject">
          <BarChart v-if="gradeData.labels.length" :data="gradeData" :height="240" />
          <div v-else class="flex items-center justify-center h-48 text-sm text-surface-400">No grades available yet</div>
        </ChartCard>
      </div>
      <div class="lg:col-span-2 glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
        <h3 class="text-sm font-bold text-surface-900 dark:text-white mb-3">Today</h3>
        <div class="space-y-2">
          <div v-for="(s, i) in todaySchedule" :key="i" class="flex items-center gap-3 p-2.5 rounded-xl bg-surface-50 dark:bg-surface-800/50">
            <div class="w-1 h-8 rounded-full" :class="subjectColors[i % subjectColors.length]"></div>
            <div class="flex-1"><p class="text-sm font-medium text-surface-900 dark:text-white">{{ s.subjectName }}</p><p class="text-xs text-surface-400">{{ s.startTime }} - {{ s.endTime }}</p></div>
            <span class="text-xs text-surface-400">{{ s.room }}</span>
          </div>
          <div v-if="!todaySchedule.length" class="text-center py-4 text-sm text-surface-400">No classes today</div>
        </div>
      </div>
    </div>

    <div>
      <h3 class="text-sm font-bold text-surface-900 dark:text-white mb-3">Upcoming Deadlines</h3>
      <div class="flex gap-4 overflow-x-auto pb-2 scrollbar-thin">
        <div v-for="(d, i) in deadlines" :key="i" class="flex-shrink-0 w-56 glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 card-hover">
          <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-danger/10 text-danger">{{ d.type }}</span>
            <span class="text-xs font-bold" :class="d.days <= 2 ? 'text-danger' : 'text-surface-400'">{{ d.days }} days</span>
          </div>
          <p class="text-sm font-semibold text-surface-900 dark:text-white">{{ d.title }}</p>
          <p class="text-xs text-surface-400 mt-1">{{ d.subject }} &bull; {{ d.date }}</p>
        </div>
      </div>
    </div>

    <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
      <h3 class="text-sm font-bold text-surface-900 dark:text-white mb-4">Recent Activity</h3>
      <div class="space-y-3">
        <div v-for="a in activities" :key="a.id" class="flex items-start gap-3">
          <div class="w-8 h-8 rounded-xl bg-primary-500/10 flex items-center justify-center"><AcademicCapIcon class="w-4 h-4 text-primary-500" /></div>
          <div class="flex-1"><p class="text-sm text-surface-700 dark:text-surface-300">{{ a.text }}</p><p class="text-xs text-surface-400 mt-0.5">{{ a.time }}</p></div>
        </div>
        <div v-if="!activities.length" class="text-center py-4 text-sm text-surface-400">No recent activity</div>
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
import { getTimetableEntries } from '@/services/timetableService'
import { getGrades } from '@/services/gradeService'
import { getExams } from '@/services/examService'
import { getAssignments } from '@/services/assignmentService'
import { getStudentReport } from '@/services/gradeService'
import {
  ClipboardDocumentCheckIcon, BookOpenIcon, PencilSquareIcon, BanknotesIcon,
  AcademicCapIcon,
} from '@heroicons/vue/24/outline'

const authStore = useAuthStore()
const dashboardStore = useDashboardStore()
const stats = computed(() => dashboardStore.stats || {})

const gradesList = ref([])
const todaySchedule = ref([])
const deadlines = ref([])
const activities = ref([])
const attendanceRate = computed(() => stats.value.attendanceRate || 0)
const gpa = ref(0)
const gradeTags = ref([])

const subjectColors = ['bg-primary-500', 'bg-success', 'bg-warning', 'bg-info', 'bg-danger', 'bg-emerald-500']

const gradeData = computed(() => {
  if (!gradesList.value.length) return { labels: [], datasets: [] }
  return {
    labels: gradesList.value.map(g => g.subjectName),
    datasets: [{
      label: 'My Grades',
      data: gradesList.value.map(g => {
        if (g.score && g.totalMarks) return Math.round((g.score / g.totalMarks) * 100)
        return 0
      }),
      backgroundColor: [
        'rgba(99,102,241,0.6)', 'rgba(16,185,129,0.6)', 'rgba(245,158,11,0.6)',
        'rgba(59,130,246,0.6)', 'rgba(239,68,68,0.6)', 'rgba(139,92,246,0.6)',
      ],
      borderRadius: 4,
    }],
  }
})

const gradeColorMap = {
  'A': 'bg-primary-500/10 text-primary-500',
  'A-': 'bg-success/10 text-success',
  'B+': 'bg-warning/10 text-warning',
  'B': 'bg-info/10 text-info',
  'B-': 'bg-danger/10 text-danger',
  'C+': 'bg-orange-500/10 text-orange-500',
  'C': 'bg-surface-500/10 text-surface-500',
}

onMounted(async () => {
  const now = new Date()
  const dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday']
  const todayName = dayNames[now.getDay()]

  try {
    const [timetableRes, gradesRes, examsRes, assignmentsRes] = await Promise.allSettled([
      getTimetableEntries({ dayOfWeek: todayName, perPage: 20 }),
      getGrades({ perPage: 50 }),
      getExams({ perPage: 10 }),
      getAssignments({ perPage: 10 }),
    ])

    if (timetableRes.status === 'fulfilled') {
      todaySchedule.value = timetableRes.value.data || []
    }

    if (gradesRes.status === 'fulfilled') {
      const grades = gradesRes.value.data || []
      gradesList.value = grades

      const pcts = grades.map(g => g.score && g.totalMarks ? (g.score / g.totalMarks) : 0)
      const avgPct = pcts.length ? pcts.reduce((a, b) => a + b, 0) / pcts.length : 0
      gpa.value = Math.min(4.0, Math.round((avgPct / 100) * 4.0 * 10) / 10)

      gradeTags.value = grades.slice(0, 6).map(g => ({
        subject: g.subjectName || 'N/A',
        grade: g.grade || 'N/A',
        color: gradeColorMap[g.grade] || 'bg-surface-100 text-surface-500',
      }))
    }

    if (examsRes.status === 'fulfilled') {
      const exams = (examsRes.value.data || []).filter(e => e.status === 'upcoming')
      deadlines.value = [
        ...exams.slice(0, 3).map(e => ({
          title: e.title,
          subject: e.subjectName || 'N/A',
          date: e.date ? formatDate(e.date, 'short') : 'TBD',
          days: e.date ? Math.max(0, Math.ceil((new Date(e.date) - now) / (1000 * 60 * 60 * 24))) : 99,
          type: 'exam',
        })),
      ]
    }

    if (assignmentsRes.status === 'fulfilled') {
      const assignments = (assignmentsRes.value.data || []).filter(a => a.status === 'active' && a.dueDate)
      const assignmentDeadlines = assignments.slice(0, 3).map(a => ({
        title: a.title || 'Untitled',
        subject: a.subjectName || 'N/A',
        date: a.dueDate ? formatDate(a.dueDate, 'short') : 'TBD',
        days: a.dueDate ? Math.max(0, Math.ceil((new Date(a.dueDate) - now) / (1000 * 60 * 60 * 24))) : 99,
        type: 'assignment',
      }))
      deadlines.value = [...deadlines.value, ...assignmentDeadlines].sort((a, b) => a.days - b.days)
    }

    activities.value = [
      { id: 1, text: 'Dashboard loaded successfully', time: 'just now' },
      ...(gradesList.value.length ? [{ id: 2, text: `${gradesList.value.length} grades loaded`, time: 'just now' }] : []),
    ]
  } catch (err) {
    console.error('Failed to load student dashboard:', err)
  }
})
</script>