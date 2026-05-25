<template>
  <div class="animate-fadeIn">
    <PageHeader :title="student ? `${student.firstName} ${student.lastName}` : 'Student Details'" subtitle="Student Information">
      <button @click="router.push(`/students/${id}/edit`)" class="flex items-center gap-2 px-4 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all">Edit Student</button>
    </PageHeader>

    <div v-if="loading" class="text-center py-8 text-surface-400">Loading...</div>

    <div v-else-if="student" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <div class="lg:col-span-1">
        <div class="glass rounded-2xl p-6 border border-surface-200/50 dark:border-surface-700/30 text-center">
          <div v-if="student.profileImage" class="w-20 h-20 rounded-full overflow-hidden mx-auto mb-4 ring-2 ring-primary-500/20">
            <img :src="student.profileImage" class="w-full h-full object-cover" />
          </div>
          <div v-else class="w-20 h-20 rounded-full gradient-primary flex items-center justify-center text-white text-2xl font-bold mx-auto mb-4">
            {{ (student.firstName[0] + student.lastName[0]).toUpperCase() }}
          </div>
          <h2 class="text-lg font-bold text-surface-900 dark:text-white">{{ student.firstName }} {{ student.lastName }}</h2>
          <StatusBadge :value="student.status" class="mt-2" />
          <div class="mt-4 space-y-2 text-left">
            <div class="flex justify-between text-sm"><span class="text-surface-400">Email</span><span class="text-surface-700 dark:text-surface-300">{{ student.email || '-' }}</span></div>
            <div class="flex justify-between text-sm"><span class="text-surface-400">Phone</span><span class="text-surface-700 dark:text-surface-300">{{ student.phone || '-' }}</span></div>
            <div class="flex justify-between text-sm"><span class="text-surface-400">Gender</span><span class="text-surface-700 dark:text-surface-300 capitalize">{{ student.gender || '-' }}</span></div>
            <div class="flex justify-between text-sm"><span class="text-surface-400">Class</span><span class="text-surface-700 dark:text-surface-300">{{ className }}</span></div>
            <div class="flex justify-between text-sm"><span class="text-surface-400">Guardian</span><span class="text-surface-700 dark:text-surface-300">{{ student.guardianName || '-' }}</span></div>
          </div>
        </div>
      </div>
      <div class="lg:col-span-2 space-y-6">
        <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
          <h3 class="text-sm font-bold text-surface-900 dark:text-white mb-4">Attendance Summary</h3>
          <div class="grid grid-cols-3 gap-4">
            <div class="text-center p-3 rounded-xl bg-success/5"><p class="text-2xl font-bold text-success">{{ attendanceStats.present }}%</p><p class="text-xs text-surface-400">Present</p></div>
            <div class="text-center p-3 rounded-xl bg-danger/5"><p class="text-2xl font-bold text-danger">{{ attendanceStats.absent }}%</p><p class="text-xs text-surface-400">Absent</p></div>
            <div class="text-center p-3 rounded-xl bg-warning/5"><p class="text-2xl font-bold text-warning">{{ attendanceStats.late }}%</p><p class="text-xs text-surface-400">Late</p></div>
          </div>
        </div>
        <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
          <h3 class="text-sm font-bold text-surface-900 dark:text-white mb-4">Payment History</h3>
          <p v-if="payments.length === 0" class="text-sm text-surface-400">No payments recorded</p>
          <div v-else class="space-y-2">
            <div v-for="p in payments" :key="p.id" class="flex items-center justify-between p-3 rounded-xl bg-surface-50 dark:bg-surface-800/50">
              <div>
                <p class="text-sm font-medium text-surface-900 dark:text-white">{{ formatCurrency(p.paidAmount) }}</p>
                <p class="text-xs text-surface-400">{{ p.paidDate }}</p>
              </div>
              <StatusBadge :value="p.status" />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import PageHeader from '@/components/ui/PageHeader.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { getStudent } from '@/services/studentService'
import { getClasses } from '@/services/classService'
import { getAttendanceRecords } from '@/services/attendanceService'
import { getPayments } from '@/services/paymentService'
import { formatCurrency } from '@/utils/formatters'

const route = useRoute()
const router = useRouter()
const id = computed(() => Number(route.params.id))
const student = ref(null)
const loading = ref(true)
const attendance = ref([])
const payments = ref([])
const classes = ref([])

const className = computed(() => {
  const c = classes.value.find(cl => cl.id === student.value?.classId)
  return c ? c.name : 'N/A'
})

const attendanceStats = computed(() => {
  const total = attendance.value.length || 1
  const present = Math.round((attendance.value.filter(a => a.status === 'present').length / total) * 100)
  const absent = Math.round((attendance.value.filter(a => a.status === 'absent').length / total) * 100)
  const late = Math.round((attendance.value.filter(a => a.status === 'late').length / total) * 100)
  return { present, absent, late }
})

onMounted(async () => {
  try {
    const [stuRes, clsRes, attRes, payRes] = await Promise.all([
      getStudent(id.value),
      getClasses(),
      getAttendanceRecords({ studentId: id.value, perPage: 500 }),
      getPayments({ studentId: id.value, perPage: 500 }),
    ])
    student.value = stuRes.data
    classes.value = clsRes.data
    attendance.value = attRes.data || []
    payments.value = payRes.data || []
  } catch (err) {
    console.error('Failed to load student details:', err)
  } finally {
    loading.value = false
  }
})
</script>
