<template>
  <div class="animate-fadeIn">
    <PageHeader title="Attendance" subtitle="Track student attendance">
      <div class="flex items-center gap-2">
        <SelectDropdown v-model="selectedClass" :options="classOptions" placeholder="Select Class" />
        <FormInput v-model="selectedDate" type="date" label="" name="date" />
        <button @click="saveAttendance" class="flex items-center gap-2 px-4 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all">
          <CheckIcon class="w-4 h-4" />
          Save Attendance
        </button>
      </div>
    </PageHeader>

    <div class="glass rounded-2xl border border-surface-200/50 dark:border-surface-700/30 overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="border-b border-surface-200/50 dark:border-surface-700/30 bg-surface-50/50 dark:bg-surface-800/30">
              <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-surface-500">Student</th>
              <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-surface-500">Present</th>
              <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-surface-500">Absent</th>
              <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-surface-500">Late</th>
              <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-surface-500">Excused</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-surface-200/50 dark:divide-surface-700/30">
            <tr v-for="student in attendanceList" :key="student.id" class="hover:bg-surface-50/50 dark:hover:bg-surface-800/30 transition-colors">
              <td class="px-4 py-3">
                <div class="flex items-center gap-2">
                  <div class="w-8 h-8 rounded-full gradient-primary flex items-center justify-center text-white text-xs font-bold">
                    {{ (student.firstName[0] + student.lastName[0]).toUpperCase() }}
                  </div>
                  <span class="text-sm font-medium text-surface-900 dark:text-white">{{ student.firstName }} {{ student.lastName }}</span>
                </div>
              </td>
              <td class="px-4 py-3 text-center">
                <button @click="setStatus(student.id, 'present')" :class="['w-8 h-8 rounded-xl transition-all duration-200', attendanceStatus[student.id] === 'present' ? 'bg-success text-white shadow-sm shadow-success/30 scale-110' : 'bg-surface-100 dark:bg-surface-700 text-surface-400 hover:bg-success/20']">
                  <CheckIcon class="w-4 h-4 mx-auto" />
                </button>
              </td>
              <td class="px-4 py-3 text-center">
                <button @click="setStatus(student.id, 'absent')" :class="['w-8 h-8 rounded-xl transition-all duration-200', attendanceStatus[student.id] === 'absent' ? 'bg-danger text-white shadow-sm shadow-danger/30 scale-110' : 'bg-surface-100 dark:bg-surface-700 text-surface-400 hover:bg-danger/20']">
                  <XMarkIcon class="w-4 h-4 mx-auto" />
                </button>
              </td>
              <td class="px-4 py-3 text-center">
                <button @click="setStatus(student.id, 'late')" :class="['w-8 h-8 rounded-xl transition-all duration-200', attendanceStatus[student.id] === 'late' ? 'bg-warning text-white shadow-sm shadow-warning/30 scale-110' : 'bg-surface-100 dark:bg-surface-700 text-surface-400 hover:bg-warning/20']">
                  <ClockIcon class="w-4 h-4 mx-auto" />
                </button>
              </td>
              <td class="px-4 py-3 text-center">
                <button @click="setStatus(student.id, 'excused')" :class="['w-8 h-8 rounded-xl transition-all duration-200', attendanceStatus[student.id] === 'excused' ? 'bg-info text-white shadow-sm shadow-info/30 scale-110' : 'bg-surface-100 dark:bg-surface-700 text-surface-400 hover:bg-info/20']">
                  <QuestionMarkCircleIcon class="w-4 h-4 mx-auto" />
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref, computed, watch, onMounted } from 'vue'
import PageHeader from '@/components/ui/PageHeader.vue'
import SelectDropdown from '@/components/ui/SelectDropdown.vue'
import FormInput from '@/components/ui/FormInput.vue'
import { getStudents } from '@/services/studentService'
import { getClasses } from '@/services/classService'
import { markBulkAttendance, getAttendanceRecords } from '@/services/attendanceService'
import { CheckIcon, XMarkIcon, ClockIcon, QuestionMarkCircleIcon } from '@heroicons/vue/24/outline'

const selectedClass = ref('')
const selectedDate = ref(new Date().toISOString().split('T')[0])
const attendanceList = ref([])
const attendanceStatus = reactive({})
const loading = ref(false)
const allStudents = ref([])
const classesData = ref([])

const classOptions = computed(() =>
  classesData.value.map(c => ({ label: c.name, value: c.id }))
)

onMounted(async () => {
  loading.value = true
  try {
    const [studentsRes, classesRes] = await Promise.all([getStudents({ perPage: 10000 }), getClasses()])
    allStudents.value = studentsRes.data
    classesData.value = classesRes.data
  } finally {
    loading.value = false
  }
})

watch([selectedClass, selectedDate], async ([cls, date]) => {
  Object.keys(attendanceStatus).forEach(k => delete attendanceStatus[k])
  if (cls) {
    attendanceList.value = allStudents.value.filter(s => s.classId === Number(cls))
    if (date) {
      try {
        const res = await getAttendanceRecords({ classId: cls, date, perPage: 10000 })
        const existing = res.data || []
        existing.forEach(r => {
          attendanceStatus[r.studentId] = r.status
        })
      } catch {
        // no existing records
      }
    }
  } else {
    attendanceList.value = []
  }
})

function setStatus(id, status) {
  attendanceStatus[id] = attendanceStatus[id] === status ? null : status
}

async function saveAttendance() {
  if (!selectedClass.value) return
  loading.value = true
  try {
    const records = Object.entries(attendanceStatus).map(([studentId, status]) => ({
      studentId: Number(studentId),
      classId: Number(selectedClass.value),
      status,
      date: selectedDate.value,
    }))
    await markBulkAttendance(records)
    Object.keys(attendanceStatus).forEach(k => delete attendanceStatus[k])
  } catch (err) {
    console.error('Failed to save attendance:', err)
  } finally {
    loading.value = false
  }
}
</script>
