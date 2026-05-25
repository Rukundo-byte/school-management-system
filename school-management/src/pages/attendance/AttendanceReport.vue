<template>
  <div class="animate-fadeIn">
    <PageHeader title="Attendance Report" subtitle="Monthly attendance analytics" />

    <div v-if="loading" class="text-center py-8 text-surface-400">Loading...</div>

    <template v-else>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30 text-center card-hover">
          <p class="text-3xl font-bold text-success">{{ overallRate }}%</p>
          <p class="text-xs text-surface-400 mt-1">Overall Attendance</p>
        </div>
        <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30 text-center card-hover">
          <p class="text-3xl font-bold text-danger">{{ absentRate }}%</p>
          <p class="text-xs text-surface-400 mt-1">Absent Rate</p>
        </div>
        <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30 text-center card-hover">
          <p class="text-3xl font-bold text-warning">{{ lateRate }}%</p>
          <p class="text-xs text-surface-400 mt-1">Late Rate</p>
        </div>
        <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30 text-center card-hover">
          <p class="text-3xl font-bold text-info">{{ excusedRate }}%</p>
          <p class="text-xs text-surface-400 mt-1">Excused Rate</p>
        </div>
      </div>

      <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
        <h3 class="text-sm font-bold text-surface-900 dark:text-white mb-4">Detailed Report</h3>
        <DataTable :columns="reportColumns" :data="studentReports" :show-search="true" :per-page="8">
          <template #cell-studentName="{ row }">
            <div class="flex items-center gap-2">
              <div class="w-7 h-7 rounded-full gradient-primary flex items-center justify-center text-white text-[10px] font-bold">{{ getInitials(row.studentName) }}</div>
              <span class="text-sm font-medium text-surface-900 dark:text-white">{{ row.studentName }}</span>
            </div>
          </template>
          <template #cell-rate="{ row }">
            <div class="flex items-center gap-1">
              <div class="w-2 h-2 rounded-full" :class="row.rate >= 90 ? 'bg-success' : row.rate >= 75 ? 'bg-warning' : 'bg-danger'"></div>
              <span class="text-sm font-medium" :class="row.rate >= 90 ? 'text-success' : row.rate >= 75 ? 'text-warning' : 'text-danger'">{{ row.rate }}%</span>
            </div>
          </template>
        </DataTable>
      </div>
    </template>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import PageHeader from '@/components/ui/PageHeader.vue'
import DataTable from '@/components/ui/DataTable.vue'
import { getAttendanceRecords } from '@/services/attendanceService'
import { getStudents } from '@/services/studentService'
import { getInitials } from '@/utils/formatters'

const loading = ref(true)
const records = ref([])
const students = ref([])

onMounted(async () => {
  try {
    const [attRes, stuRes] = await Promise.all([getAttendanceRecords({ perPage: 1000 }), getStudents()])
    records.value = attRes.data || []
    students.value = stuRes.data || []
  } finally {
    loading.value = false
  }
})

const totalCount = computed(() => records.value.length)
const presentCount = computed(() => records.value.filter(r => r.status === 'present').length)
const absentCount = computed(() => records.value.filter(r => r.status === 'absent').length)
const lateCount = computed(() => records.value.filter(r => r.status === 'late').length)
const excusedCount = computed(() => records.value.filter(r => r.status === 'excused').length)

const overallRate = computed(() => totalCount.value ? Math.round((presentCount.value / totalCount.value) * 100) : 0)
const absentRate = computed(() => totalCount.value ? Math.round((absentCount.value / totalCount.value) * 100) : 0)
const lateRate = computed(() => totalCount.value ? Math.round((lateCount.value / totalCount.value) * 100) : 0)
const excusedRate = computed(() => totalCount.value ? Math.round((excusedCount.value / totalCount.value) * 100) : 0)

const studentReports = computed(() => {
  const map = {}
  records.value.forEach(r => {
    if (!map[r.studentId]) {
      map[r.studentId] = { studentId: r.studentId, studentName: r.studentName || 'Unknown', total: 0, present: 0, absent: 0, late: 0, excused: 0 }
    }
    map[r.studentId].total++
    map[r.studentId][r.status]++
  })
  return Object.values(map).map(s => ({
    ...s,
    rate: s.total ? Math.round((s.present / s.total) * 100) : 0,
  }))
})

const reportColumns = [
  { key: 'studentName', label: 'Student', type: 'custom', sortable: true },
  { key: 'rate', label: 'Attendance', type: 'custom', sortable: true },
  { key: 'present', label: 'Present', sortable: true },
  { key: 'absent', label: 'Absent', sortable: true },
  { key: 'late', label: 'Late', sortable: true },
]
</script>
