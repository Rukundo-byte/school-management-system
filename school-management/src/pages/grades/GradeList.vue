<template>
  <div class="animate-fadeIn">
    <PageHeader title="Grades" subtitle="Student grade management">
      <router-link to="/grades/entry" class="flex items-center gap-2 px-4 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all">
        <PlusIcon class="w-4 h-4" />
        Record Grades
      </router-link>
    </PageHeader>

    <div class="flex flex-wrap items-center gap-3 mb-6">
      <SelectDropdown v-model="filters.classId" :options="classOptions" placeholder="All Classes" />
      <SelectDropdown v-model="filters.subjectId" :options="subjectOptions" placeholder="All Subjects" />
      <SelectDropdown v-model="filters.examType" :options="examTypeOptions" placeholder="All Types" />
      <button @click="clearFilters" class="px-3 py-2 text-xs font-medium rounded-xl border border-surface-200 dark:border-surface-700 text-surface-500 hover:bg-surface-50 dark:hover:bg-surface-800 transition-all">Clear Filters</button>
    </div>

    <DataTable :columns="columns" :data="filteredGrades" :per-page="10">
      <template #cell-studentName="{ row }">
        <div class="flex items-center gap-2">
          <div class="w-7 h-7 rounded-full gradient-primary flex items-center justify-center text-white text-[10px] font-bold">{{ getInitials(row.studentName) }}</div>
          <span class="text-sm font-medium text-surface-900 dark:text-white">{{ row.studentName }}</span>
        </div>
      </template>
      <template #cell-score="{ row }">
        <span class="text-sm font-medium text-surface-900 dark:text-white">{{ row.score }}/{{ row.totalMarks }}</span>
      </template>
      <template #cell-grade="{ row }">
        <span :class="['px-2.5 py-1 rounded-full text-xs font-semibold', gradeClass(row.grade)]">{{ row.grade || '-' }}</span>
      </template>
    </DataTable>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import PageHeader from '@/components/ui/PageHeader.vue'
import DataTable from '@/components/ui/DataTable.vue'
import SelectDropdown from '@/components/ui/SelectDropdown.vue'
import { getGrades } from '@/services/gradeService'
import { getStudents } from '@/services/studentService'
import { getSubjects } from '@/services/subjectService'
import { getClasses } from '@/services/classService'
import { getExams } from '@/services/examService'
import { PlusIcon } from '@heroicons/vue/24/outline'
import { getInitials } from '@/utils/formatters'

const filters = ref({ classId: '', subjectId: '', examType: '' })
const loading = ref(false)
const gradesData = ref([])
const studentsData = ref([])
const subjectsData = ref([])
const classesData = ref([])
const examsData = ref([])

onMounted(async () => {
  loading.value = true
  try {
    const [gradesRes, studentsRes, subjectsRes, classesRes, examsRes] = await Promise.all([
      getGrades(), getStudents(), getSubjects(), getClasses(), getExams()
    ])
    gradesData.value = gradesRes.data
    studentsData.value = studentsRes.data
    subjectsData.value = subjectsRes.data
    classesData.value = classesRes.data
    examsData.value = examsRes.data
  } finally {
    loading.value = false
  }
})

const classOptions = computed(() =>
  classesData.value.map(c => ({ label: c.name, value: c.id }))
)

const subjectOptions = computed(() =>
  subjectsData.value.map(s => ({ label: s.name, value: s.id }))
)

const examTypeOptions = computed(() => {
  const types = [...new Set(examsData.value.map(e => e.type))]
  return types.map(t => ({ label: t.charAt(0).toUpperCase() + t.slice(1), value: t }))
})

const studentMap = computed(() => {
  const map = {}
  studentsData.value.forEach(s => { map[s.id] = `${s.firstName} ${s.lastName}` })
  return map
})

const subjectMap = computed(() => {
  const map = {}
  subjectsData.value.forEach(s => { map[s.id] = s.name })
  return map
})

const gradeExamMap = computed(() => {
  const map = {}
  examsData.value.forEach(e => { map[e.id] = e })
  return map
})

const enrichedGrades = computed(() =>
  gradesData.value.map(g => ({
    ...g,
    studentName: studentMap.value[g.studentId] || 'Unknown',
    subject: subjectMap.value[g.subjectId] || 'Unknown',
    examType: gradeExamMap.value[g.examId]?.type || 'Unknown',
    date: g.createdAt,
  }))
)

const filteredGrades = computed(() => {
  let data = enrichedGrades.value
  if (filters.value.classId) data = data.filter(g => g.classId === Number(filters.value.classId))
  if (filters.value.subjectId) data = data.filter(g => g.subjectId === Number(filters.value.subjectId))
  if (filters.value.examType) data = data.filter(g => g.examType === filters.value.examType)
  return data
})

const columns = [
  { key: 'studentName', label: 'Student', type: 'custom', sortable: true },
  { key: 'subject', label: 'Subject', sortable: true },
  { key: 'examType', label: 'Exam Type', sortable: true },
  { key: 'score', label: 'Score', type: 'custom', sortable: true },
  { key: 'grade', label: 'Grade', type: 'custom', sortable: true },
  { key: 'date', label: 'Date', type: 'date', sortable: true },
]

function gradeClass(grade) {
  if (!grade) return 'bg-surface-100 dark:bg-surface-700 text-surface-500'
  const g = grade[0]
  if (g === 'A') return 'bg-success/10 text-success'
  if (g === 'B') return 'bg-info/10 text-info'
  if (g === 'C') return 'bg-warning/10 text-warning'
  if (g === 'D') return 'bg-danger/10 text-danger'
  if (g === 'F') return 'bg-danger/20 text-danger'
  return 'bg-surface-100 dark:bg-surface-700 text-surface-500'
}

function clearFilters() {
  filters.value = { classId: '', subjectId: '', examType: '' }
}
</script>
