<template>
  <div class="animate-fadeIn space-y-6">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-bold text-surface-900 dark:text-white">Good morning{{ authStore.fullName ? ', ' + authStore.fullName : '' }} 👋</h1>
        <p class="text-sm text-surface-400">{{ formatDate(new Date(), 'full') }}</p>
      </div>
      <div v-if="todaySchedule.some(s => s.isCurrent)" class="flex items-center gap-2 px-4 py-2 glass rounded-xl border border-surface-200/50 dark:border-surface-700/30">
        <div class="w-2 h-2 rounded-full bg-success animate-pulse-soft"></div>
        <span class="text-xs font-medium text-surface-600 dark:text-surface-400">Currently teaching</span>
      </div>
    </div>

    <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
      <div class="flex items-center justify-between mb-4">
        <h3 class="text-sm font-bold text-surface-900 dark:text-white flex items-center gap-2">
          <CalendarDaysIcon class="w-4 h-4 text-primary-500" />
          Today's Schedule
        </h3>
        <router-link to="/timetable" class="text-xs font-medium text-primary-500 hover:text-primary-600">Full Timetable →</router-link>
      </div>
      <div class="space-y-1">
        <div v-for="(slot, i) in todaySchedule" :key="i" class="flex items-center gap-4 p-3 rounded-xl hover:bg-surface-50 dark:hover:bg-surface-800/50 transition-colors">
          <div class="w-16 text-right">
            <p class="text-xs font-bold text-surface-400">{{ slot.startTime }} - {{ slot.endTime }}</p>
          </div>
          <div class="w-0.5 h-10 rounded-full" :class="slot.color"></div>
          <div class="flex-1">
            <p class="text-sm font-semibold text-surface-900 dark:text-white">{{ slot.subjectName }}</p>
            <p class="text-xs text-surface-400">{{ slot.className }}</p>
          </div>
          <span class="text-xs text-surface-400 bg-surface-100 dark:bg-surface-800 px-2 py-1 rounded-lg">{{ slot.room }}</span>
          <span v-if="slot.isCurrent" class="px-2 py-0.5 text-[10px] font-bold bg-success/10 text-success rounded-full">NOW</span>
        </div>
        <div v-if="!todaySchedule.length" class="text-center py-4 text-sm text-surface-400">No classes scheduled today</div>
      </div>
    </div>

    <div class="grid grid-cols-3 gap-4">
      <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 card-hover">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-primary-500/10 flex items-center justify-center"><UsersIcon class="w-5 h-5 text-primary-500" /></div>
          <div><p class="text-xl font-bold text-surface-900 dark:text-white">{{ stats.totalStudents || 0 }}</p><p class="text-xs text-surface-400">My Students</p></div>
        </div>
      </div>
      <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 card-hover">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-success/10 flex items-center justify-center"><BuildingLibraryIcon class="w-5 h-5 text-success" /></div>
          <div><p class="text-xl font-bold text-surface-900 dark:text-white">{{ stats.totalClasses || 0 }}</p><p class="text-xs text-surface-400">My Classes</p></div>
        </div>
      </div>
      <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 card-hover">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-warning/10 flex items-center justify-center"><PencilIcon class="w-5 h-5 text-warning" /></div>
          <div><p class="text-xl font-bold text-warning">{{ stats.totalSubjects || 0 }}</p><p class="text-xs text-surface-400">Subjects</p></div>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
        <h3 class="text-sm font-bold text-surface-900 dark:text-white mb-4">Recent Student Performance</h3>
        <div class="space-y-2">
          <div v-for="(s, i) in studentPerformance" :key="i" class="flex items-center justify-between p-2.5 rounded-lg hover:bg-surface-50 dark:hover:bg-surface-800/50 transition-colors">
            <div class="flex items-center gap-2">
              <div class="w-7 h-7 rounded-full bg-surface-200 dark:bg-surface-700 flex items-center justify-center text-xs font-bold text-surface-500">{{ (s.studentName || '?')[0] }}</div>
              <div><p class="text-sm text-surface-700 dark:text-surface-300">{{ s.studentName || 'Unknown' }}</p><p class="text-[10px] text-surface-400">{{ s.subjectName }}</p></div>
            </div>
            <div class="flex items-center gap-2">
              <span class="text-sm font-bold" :class="s.percentage >= 80 ? 'text-success' : s.percentage >= 65 ? 'text-warning' : 'text-danger'">{{ s.percentage }}%</span>
            </div>
          </div>
          <div v-if="!studentPerformance.length" class="text-center py-4 text-sm text-surface-400">No grades recorded yet</div>
        </div>
      </div>
      <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
        <h3 class="text-sm font-bold text-surface-900 dark:text-white mb-4">Upcoming Tasks</h3>
        <div class="space-y-2">
          <div v-for="(t, i) in tasks" :key="i" class="flex items-center gap-3 p-3 rounded-xl bg-surface-50 dark:bg-surface-800/50">
            <div :class="['w-8 h-8 rounded-lg flex items-center justify-center', t.color]"><ClipboardDocumentCheckIcon class="w-4 h-4 text-white" /></div>
            <div class="flex-1"><p class="text-sm font-medium text-surface-900 dark:text-white">{{ t.label }}</p><p class="text-xs text-surface-400">{{ t.desc }}</p></div>
            <span :class="['text-xs font-medium px-2 py-0.5 rounded-full', t.badgeColor]">{{ t.badge }}</span>
          </div>
          <div v-if="!tasks.length" class="text-center py-4 text-sm text-surface-400">No upcoming tasks</div>
        </div>
      </div>
    </div>

    <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
      <div class="flex items-center justify-between mb-4">
        <h3 class="text-sm font-bold text-surface-900 dark:text-white">Attendance Overview</h3>
        <span class="text-sm font-bold" :class="attendanceRate >= 90 ? 'text-success' : 'text-warning'">{{ attendanceRate }}%</span>
      </div>
      <div class="flex items-center gap-6">
        <div class="w-24 h-24">
          <DonutChart v-if="attendanceData.labels.length" :data="attendanceData" :height="96" />
          <div v-else class="w-24 h-24 flex items-center justify-center text-xs text-surface-400">N/A</div>
        </div>
        <div class="flex gap-6">
          <div class="text-center"><p class="text-lg font-bold text-success">{{ attendanceBreakdown.present }}</p><p class="text-[10px] text-surface-400">Present</p></div>
          <div class="text-center"><p class="text-lg font-bold text-danger">{{ attendanceBreakdown.absent }}</p><p class="text-[10px] text-surface-400">Absent</p></div>
          <div class="text-center"><p class="text-lg font-bold text-warning">{{ attendanceBreakdown.late }}</p><p class="text-[10px] text-surface-400">Late</p></div>
          <div class="text-center"><p class="text-lg font-bold text-info">{{ attendanceBreakdown.excused }}</p><p class="text-[10px] text-surface-400">Excused</p></div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref, onMounted } from 'vue'
import { useAuthStore } from '@/stores/authStore'
import { useDashboardStore } from '@/stores/dashboardStore'
import { formatDate } from '@/utils/formatters'
import DonutChart from '@/components/charts/DonutChart.vue'
import { getTimetableEntries } from '@/services/timetableService'
import { getGrades } from '@/services/gradeService'
import { getAssignments } from '@/services/assignmentService'
import { getAttendanceRecords } from '@/services/attendanceService'
import {
  CalendarDaysIcon, UsersIcon, BuildingLibraryIcon, PencilIcon,
  ClipboardDocumentCheckIcon,
} from '@heroicons/vue/24/outline'

const authStore = useAuthStore()
const dashboardStore = useDashboardStore()
const stats = computed(() => dashboardStore.stats || {})

const todaySchedule = ref([])
const studentPerformance = ref([])
const tasks = ref([])
const attendanceBreakdown = ref({ present: 0, absent: 0, late: 0, excused: 0 })

const attendanceRate = computed(() => {
  const total = attendanceBreakdown.value.present + attendanceBreakdown.value.absent + attendanceBreakdown.value.late + attendanceBreakdown.value.excused
  return total > 0 ? Math.round((attendanceBreakdown.value.present / total) * 100) : stats.value.attendanceRate || 0
})

const attendanceData = computed(() => {
  const { present, absent, late, excused } = attendanceBreakdown.value
  if (!present && !absent && !late && !excused) return { labels: [], datasets: [] }
  return {
    labels: ['Present', 'Absent', 'Late', 'Excused'],
    datasets: [{
      data: [present, absent, late, excused],
      backgroundColor: ['#10b981', '#ef4444', '#f59e0b', '#3b82f6'],
      borderWidth: 0,
    }],
  }
})

const colors = ['bg-primary-500', 'bg-success', 'bg-warning', 'bg-danger', 'bg-info', 'bg-emerald-500']

onMounted(async () => {
  try {
    const now = new Date()
    const dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday']
    const todayName = dayNames[now.getDay()]

    const [timetableRes, gradesRes, assignmentsRes, attendanceRes] = await Promise.allSettled([
      getTimetableEntries({ dayOfWeek: todayName, perPage: 20 }),
      getGrades({ perPage: 10 }),
      getAssignments({ perPage: 10 }),
      getAttendanceRecords({ perPage: 100 }),
    ])

    if (timetableRes.status === 'fulfilled') {
      const entries = timetableRes.value.data || []
      const currentTime = now.getHours() * 60 + now.getMinutes()
      todaySchedule.value = entries.map((e, idx) => {
        const [h, m] = (e.startTime || '00:00').split(':').map(Number)
        const startMins = h * 60 + m
        return {
          ...e,
          color: colors[idx % colors.length],
          isCurrent: startMins <= currentTime && currentTime < startMins + 60,
        }
      })
    }

    if (gradesRes.status === 'fulfilled') {
      const grades = gradesRes.value.data || []
      studentPerformance.value = grades.slice(0, 5).map(g => ({
        studentName: g.studentName || 'Unknown',
        subjectName: g.subjectName || 'N/A',
        percentage: g.score && g.totalMarks ? Math.round((g.score / g.totalMarks) * 100) : 0,
      }))
    }

    if (assignmentsRes.status === 'fulfilled') {
      const assignments = assignmentsRes.value.data || []
      tasks.value = assignments.filter(a => a.status === 'active').slice(0, 5).map(a => ({
        label: a.title || 'Untitled',
        desc: a.description ? (a.description.length > 40 ? a.description.substring(0, 40) + '...' : a.description) : 'No description',
        badge: a.dueDate ? formatDate(a.dueDate, 'short') : 'Open',
        badgeColor: 'bg-primary-500/10 text-primary-500',
        color: 'bg-primary-500',
      }))
    }

    if (attendanceRes.status === 'fulfilled') {
      const records = attendanceRes.value.data || []
      attendanceBreakdown.value = {
        present: records.filter(r => r.status === 'present').length,
        absent: records.filter(r => r.status === 'absent').length,
        late: records.filter(r => r.status === 'late').length,
        excused: records.filter(r => r.status === 'excused').length,
      }
    }
  } catch (err) {
    console.error('Failed to load teacher dashboard:', err)
  }
})
</script>