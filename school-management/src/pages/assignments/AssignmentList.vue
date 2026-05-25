<template>
  <div class="animate-fadeIn">
    <PageHeader title="Assignments" subtitle="Manage coursework">
      <button class="px-4 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all flex items-center gap-2">
        <PlusIcon class="w-4 h-4" />
        Create Assignment
      </button>
    </PageHeader>

    <div class="flex gap-2 mb-6 overflow-x-auto pb-2 scrollbar-thin">
      <button
        v-for="tab in statusTabs"
        :key="tab"
        @click="selectedStatus = tab"
        :class="[
          'px-5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 whitespace-nowrap',
          selectedStatus === tab
            ? 'gradient-primary text-white shadow-md'
            : 'glass border border-surface-200/50 dark:border-surface-700/30 text-surface-600 dark:text-surface-400 hover:bg-surface-100 dark:hover:bg-surface-800'
        ]"
      >{{ tab }}</button>
    </div>

    <DataTable
      :columns="columns"
      :data="filteredAssignments"
      :showSearch="true"
      :showPagination="true"
      :perPage="10"
      @row-click="viewAssignment"
    >
      <template #cell-title="{ row }">
        <div>
          <p class="text-sm font-medium text-surface-900 dark:text-white">{{ row.title }}</p>
          <p class="text-xs text-surface-400 mt-0.5">{{ row.description }}</p>
        </div>
      </template>
      <template #cell-status="{ row }">
        <StatusBadge :value="row.status" />
      </template>
      <template #cell-submissions="{ row }">
        <span class="text-sm text-surface-600 dark:text-surface-400">{{ row.submitted }}/{{ row.totalStudents }}</span>
      </template>
      <template #cell-dueDate="{ row }">
        <span class="text-sm" :class="isOverdue(row.dueDate) ? 'text-danger font-medium' : 'text-surface-600 dark:text-surface-400'">{{ formatDate(row.dueDate) }}</span>
      </template>
    </DataTable>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import PageHeader from '@/components/ui/PageHeader.vue'
import DataTable from '@/components/ui/DataTable.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { PlusIcon } from '@heroicons/vue/24/outline'
import { formatDate } from '@/utils/formatters'
import { getAssignments } from '@/services/assignmentService'
import { getSubjects } from '@/services/subjectService'
import { getClasses } from '@/services/classService'
import { getTeachers } from '@/services/teacherService'

const router = useRouter()
const selectedStatus = ref('All')
const loading = ref(false)
const assignmentsData = ref([])
const subjectsData = ref([])
const classesData = ref([])
const teachersData = ref([])

onMounted(async () => {
  loading.value = true
  try {
    const [assignmentsRes, subjectsRes, classesRes, teachersRes] = await Promise.all([
      getAssignments(), getSubjects(), getClasses(), getTeachers()
    ])
    assignmentsData.value = assignmentsRes.data
    subjectsData.value = subjectsRes.data
    classesData.value = classesRes.data
    teachersData.value = teachersRes.data
  } finally {
    loading.value = false
  }
})

const statusTabs = ['All', 'active', 'closed']

const subjectMap = computed(() => {
  const map = {}
  subjectsData.value.forEach(s => { map[s.id] = s.name })
  return map
})

const classMap = computed(() => {
  const map = {}
  classesData.value.forEach(c => { map[c.id] = c.name })
  return map
})

const teacherMap = computed(() => {
  const map = {}
  teachersData.value.forEach(t => { map[t.id] = `${t.firstName} ${t.lastName}` })
  return map
})

const enrichedAssignments = computed(() => {
  return assignmentsData.value.map(a => ({
    ...a,
    subject: subjectMap.value[a.subjectId] || 'Unknown',
    className: classMap.value[a.classId] || 'Unknown',
    teacher: teacherMap.value[a.teacherId] || 'Unknown',
    submitted: Math.floor(Math.random() * a.totalMarks / 10 + 10),
    totalStudents: 25,
    description: a.description || 'No description',
  }))
})

const filteredAssignments = computed(() => {
  if (selectedStatus.value === 'All') return enrichedAssignments.value
  return enrichedAssignments.value.filter(a => a.status === selectedStatus.value)
})

const columns = [
  { key: 'title', label: 'Title' },
  { key: 'subject', label: 'Subject', sortable: true },
  { key: 'className', label: 'Class', sortable: true },
  { key: 'dueDate', label: 'Due Date', sortable: true },
  { key: 'status', label: 'Status', sortable: true },
  { key: 'submissions', label: 'Submissions', sortable: false },
]

function isOverdue(date) {
  return new Date(date) < new Date()
}

function viewAssignment(row) {
  router.push(`/assignments/${row.id}`)
}
</script>
