<template>
  <div class="animate-fadeIn max-w-5xl mx-auto">
    <PageHeader title="Record Grades" subtitle="Enter student grades for exams">
      <router-link to="/grades" class="flex items-center gap-2 px-4 py-2.5 text-sm font-semibold rounded-xl border border-surface-200 dark:border-surface-700 text-surface-600 dark:text-surface-400 hover:bg-surface-50 dark:hover:bg-surface-800 transition-all">
        <ArrowLeftIcon class="w-4 h-4" />
        Back
      </router-link>
    </PageHeader>

    <div class="glass rounded-2xl p-6 border border-surface-200/50 dark:border-surface-700/30 mb-6">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <SelectDropdown v-model="selectedClass" :options="classOptions" label="Class" placeholder="Select Class" required />
        <SelectDropdown v-model="selectedSubject" :options="subjectOptions" label="Subject" placeholder="Select Subject" required />
        <SelectDropdown v-model="selectedExam" :options="examOptions" label="Exam" placeholder="Select Exam" required />
      </div>

      <div v-if="selectedClass && selectedSubject && selectedExam" class="animate-fadeIn">
        <h3 class="text-sm font-bold text-surface-900 dark:text-white mb-4">{{ studentRows.length }} Students</h3>

        <div class="overflow-x-auto">
          <table class="w-full">
            <thead>
              <tr class="border-b border-surface-200/50 dark:border-surface-700/30 bg-surface-50/50 dark:bg-surface-800/30">
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-surface-500">Student</th>
                <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-surface-500">Score</th>
                <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-surface-500">Grade</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-surface-500">Remarks</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-surface-200/50 dark:divide-surface-700/30">
              <tr v-for="(row, i) in studentRows" :key="row.id" class="hover:bg-surface-50/50 dark:hover:bg-surface-800/30 transition-colors">
                <td class="px-4 py-3">
                  <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-full gradient-primary flex items-center justify-center text-white text-[10px] font-bold">{{ getInitials(row.name) }}</div>
                    <span class="text-sm font-medium text-surface-900 dark:text-white">{{ row.name }}</span>
                  </div>
                </td>
                <td class="px-4 py-3 text-center">
                  <input v-model.number="row.score" type="number" :min="0" :max="maxMarks" @input="updateGrade(row)"
                    class="w-20 px-2 py-1.5 text-sm text-center rounded-xl border border-surface-200 dark:border-surface-700 bg-white dark:bg-surface-800 text-surface-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500/30 transition-all" />
                  <span class="text-xs text-surface-400 ml-1">/ {{ maxMarks }}</span>
                </td>
                <td class="px-4 py-3 text-center">
                  <span :class="['px-2.5 py-1 rounded-full text-xs font-semibold', gradeClass(row.grade)]">{{ row.grade || '-' }}</span>
                </td>
                <td class="px-4 py-3">
                  <input v-model="row.remarks" type="text" placeholder="Optional remarks"
                    class="w-full px-3 py-1.5 text-sm rounded-xl border border-surface-200 dark:border-surface-700 bg-white dark:bg-surface-800 text-surface-900 dark:text-white placeholder-surface-400 focus:outline-none focus:ring-2 focus:ring-primary-500/30 transition-all" />
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-surface-200/50 dark:border-surface-700/30">
          <button @click="resetGrades" class="px-4 py-2.5 text-sm font-medium rounded-xl border border-surface-200 dark:border-surface-700 text-surface-600 dark:text-surface-400 hover:bg-surface-50 dark:hover:bg-surface-800 transition-all">Reset</button>
          <button @click="saveAllGrades" class="flex items-center gap-2 px-6 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all">
            <CheckIcon class="w-4 h-4" />
            Save All Grades
          </button>
        </div>
      </div>

      <div v-else class="py-12 text-center">
        <div class="flex flex-col items-center gap-2 text-surface-400">
          <DocumentTextIcon class="w-10 h-10" />
          <p class="text-sm font-medium">Select a class, subject, and exam to start recording grades</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import PageHeader from '@/components/ui/PageHeader.vue'
import SelectDropdown from '@/components/ui/SelectDropdown.vue'
import { getStudents } from '@/services/studentService'
import { getSubjects } from '@/services/subjectService'
import { getClasses } from '@/services/classService'
import { getExams } from '@/services/examService'
import { createGrade } from '@/services/gradeService'
import { ArrowLeftIcon, CheckIcon, DocumentTextIcon } from '@heroicons/vue/24/outline'
import { getInitials } from '@/utils/formatters'

const selectedClass = ref('')
const selectedSubject = ref('')
const selectedExam = ref('')
const studentRows = ref([])
const loading = ref(false)
const studentsData = ref([])
const subjectsData = ref([])
const classesData = ref([])
const examsData = ref([])

onMounted(async () => {
  try {
    const [studentsRes, subjectsRes, classesRes, examsRes] = await Promise.all([
      getStudents(), getSubjects(), getClasses(), getExams()
    ])
    studentsData.value = studentsRes.data
    subjectsData.value = subjectsRes.data
    classesData.value = classesRes.data
    examsData.value = examsRes.data
  } catch (err) {
    console.error('Failed to load data:', err)
  }
})

const classOptions = computed(() =>
  classesData.value.map(c => ({ label: c.name, value: c.id }))
)

const subjectOptions = computed(() =>
  subjectsData.value.map(s => ({ label: s.name, value: s.id }))
)

const examOptions = computed(() => {
  let filtered = examsData.value
  if (selectedClass.value) filtered = filtered.filter(e => e.classId === Number(selectedClass.value))
  if (selectedSubject.value) filtered = filtered.filter(e => e.subjectId === Number(selectedSubject.value))
  return filtered.map(e => ({ label: e.title, value: e.id }))
})

const maxMarks = computed(() => {
  const exam = examsData.value.find(e => e.id === Number(selectedExam.value))
  return exam?.totalMarks || 100
})

function calculateGrade(score, total) {
  if (score == null || score === '') return null
  const pct = (score / total) * 100
  if (pct >= 90) return 'A'
  if (pct >= 80) return 'B+'
  if (pct >= 70) return 'B'
  if (pct >= 60) return 'C+'
  if (pct >= 50) return 'C'
  if (pct >= 40) return 'D'
  return 'F'
}

function updateGrade(row) {
  row.grade = calculateGrade(row.score, maxMarks.value)
}

function loadStudents() {
  const classId = Number(selectedClass.value)
  const classStudents = studentsData.value.filter(s => s.classId === classId)
  studentRows.value = classStudents.map(s => ({
    id: s.id,
    name: `${s.firstName} ${s.lastName}`,
    score: null,
    grade: null,
    remarks: '',
  }))
}

async function saveAllGrades() {
  loading.value = true
  try {
    const grades = studentRows.value
      .filter(r => r.score != null && r.score !== '')
      .map(r => ({
        studentId: r.id,
        examId: Number(selectedExam.value),
        subjectId: Number(selectedSubject.value),
        classId: Number(selectedClass.value),
        score: r.score,
        totalMarks: maxMarks.value,
        grade: r.grade,
        remarks: r.remarks,
      }))
    for (const g of grades) {
      await createGrade(g)
    }
  } catch (err) {
    console.error('Failed to save grades:', err)
  } finally {
    loading.value = false
  }
}

function resetGrades() {
  studentRows.value.forEach(row => {
    row.score = null
    row.grade = null
    row.remarks = ''
  })
}

watch(selectedExam, () => {
  if (selectedExam.value) loadStudents()
})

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
</script>
