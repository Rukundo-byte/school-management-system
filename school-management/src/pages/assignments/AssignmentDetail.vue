<template>
  <div class="animate-fadeIn" v-if="assignment">
    <div class="flex items-center gap-3 mb-6">
      <button @click="router.back()" class="p-2 rounded-xl hover:bg-surface-100 dark:hover:bg-surface-800 text-surface-500 transition-colors">
        <ArrowLeftIcon class="w-5 h-5" />
      </button>
      <PageHeader :title="assignment.title" :subtitle="`${assignment.subject} &bull; ${assignment.className}`" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <div class="lg:col-span-2 space-y-6">
        <!-- Info cards -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
          <div class="glass rounded-xl p-4 border border-surface-200/50 dark:border-surface-700/30 text-center">
            <p class="text-xs text-surface-400 mb-1">Due Date</p>
            <p class="text-sm font-bold" :class="isOverdue(assignment.dueDate) ? 'text-danger' : 'text-surface-900 dark:text-white'">{{ formatDate(assignment.dueDate) }}</p>
          </div>
          <div class="glass rounded-xl p-4 border border-surface-200/50 dark:border-surface-700/30 text-center">
            <p class="text-xs text-surface-400 mb-1">Subject</p>
            <p class="text-sm font-bold text-surface-900 dark:text-white">{{ assignment.subject }}</p>
          </div>
          <div class="glass rounded-xl p-4 border border-surface-200/50 dark:border-surface-700/30 text-center">
            <p class="text-xs text-surface-400 mb-1">Class</p>
            <p class="text-sm font-bold text-surface-900 dark:text-white">{{ assignment.className }}</p>
          </div>
          <div class="glass rounded-xl p-4 border border-surface-200/50 dark:border-surface-700/30 text-center">
            <p class="text-xs text-surface-400 mb-1">Total Marks</p>
            <p class="text-sm font-bold text-surface-900 dark:text-white">{{ assignment.totalMarks }}</p>
          </div>
        </div>

        <!-- Description -->
        <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
          <h3 class="text-sm font-bold text-surface-900 dark:text-white mb-3">Description</h3>
          <p class="text-sm text-surface-600 dark:text-surface-400 leading-relaxed">{{ assignment.description }}</p>
          <div class="flex items-center gap-4 mt-4 pt-4 border-t border-surface-200/50 dark:border-surface-700/30">
            <div class="flex items-center gap-2 text-xs text-surface-400">
              <UserIcon class="w-4 h-4" />
              Teacher: <span class="font-medium text-surface-700 dark:text-surface-300">{{ assignment.teacher }}</span>
            </div>
            <div class="flex items-center gap-2 text-xs text-surface-400">
              <CalendarDaysIcon class="w-4 h-4" />
              Created: <span class="font-medium text-surface-700 dark:text-surface-300">{{ formatDate(assignment.createdAt) }}</span>
            </div>
            <StatusBadge :value="assignment.status" :dot="true" />
          </div>
        </div>

        <!-- Submissions -->
        <div class="glass rounded-2xl border border-surface-200/50 dark:border-surface-700/30 overflow-hidden">
          <div class="p-4 border-b border-surface-200/50 dark:border-surface-700/30">
            <h3 class="text-sm font-bold text-surface-900 dark:text-white">Submissions</h3>
          </div>
          <div class="overflow-x-auto scrollbar-thin">
            <table class="w-full">
              <thead>
                <tr class="border-b border-surface-200/50 dark:border-surface-700/30 bg-surface-50/50 dark:bg-surface-800/30">
                  <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-surface-500">Student</th>
                  <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-surface-500">Submitted</th>
                  <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-surface-500">Status</th>
                  <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-surface-500">Grade</th>
                  <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-surface-500">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-surface-200/50 dark:divide-surface-700/30">
                <tr v-for="sub in submissions" :key="sub.id" class="hover:bg-surface-50/50 dark:hover:bg-surface-800/30 transition-colors">
                  <td class="px-4 py-3">
                    <div class="flex items-center gap-2">
                      <div class="w-8 h-8 rounded-full bg-primary-500/10 flex items-center justify-center text-xs font-bold text-primary-500">{{ getInitials(sub.studentName) }}</div>
                      <span class="text-sm font-medium text-surface-900 dark:text-white">{{ sub.studentName }}</span>
                    </div>
                  </td>
                  <td class="px-4 py-3 text-sm text-surface-500">{{ formatDate(sub.submittedDate) }}</td>
                  <td class="px-4 py-3"><StatusBadge :value="sub.status" :dot="true" /></td>
                  <td class="px-4 py-3">
                    <span v-if="sub.grade !== null" class="text-sm font-bold" :class="gradeColor(sub.grade)">{{ sub.grade }}/{{ assignment.totalMarks }}</span>
                    <span v-else class="text-sm text-surface-400">&mdash;</span>
                  </td>
                  <td class="px-4 py-3 text-right">
                    <div class="flex items-center justify-end gap-1">
                      <button class="p-1.5 rounded-lg hover:bg-surface-100 dark:hover:bg-surface-800 text-surface-400 transition-colors" title="Grade">
                        <PencilSquareIcon class="w-4 h-4" />
                      </button>
                      <button class="p-1.5 rounded-lg hover:bg-surface-100 dark:hover:bg-surface-800 text-surface-400 transition-colors" title="Feedback">
                        <ChatBubbleLeftEllipsisIcon class="w-4 h-4" />
                      </button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Sidebar -->
      <div class="space-y-6">
        <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
          <h3 class="text-sm font-bold text-surface-900 dark:text-white mb-4">Actions</h3>
          <div class="space-y-3">
            <button class="w-full px-4 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all flex items-center justify-center gap-2">
              <PencilSquareIcon class="w-4 h-4" />
              Edit Assignment
            </button>
            <button class="w-full px-4 py-2.5 glass border border-surface-200/50 dark:border-surface-700/30 text-sm font-semibold rounded-xl hover:bg-surface-100 dark:hover:bg-surface-800 transition-all flex items-center justify-center gap-2">
              <DocumentDuplicateIcon class="w-4 h-4" />
              Duplicate
            </button>
            <button class="w-full px-4 py-2.5 glass border border-danger/20 text-sm font-semibold text-danger rounded-xl hover:bg-danger/5 transition-all flex items-center justify-center gap-2">
              <TrashIcon class="w-4 h-4" />
              Delete
            </button>
          </div>
        </div>
        <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
          <h3 class="text-sm font-bold text-surface-900 dark:text-white mb-4">Summary</h3>
          <div class="space-y-3">
            <div class="flex items-center justify-between">
              <span class="text-sm text-surface-500">Submitted</span>
              <span class="text-sm font-bold text-success">{{ submittedCount }}</span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-sm text-surface-500">Pending</span>
              <span class="text-sm font-bold text-warning">{{ pendingCount }}</span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-sm text-surface-500">Graded</span>
              <span class="text-sm font-bold text-primary-500">{{ gradedCount }}</span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-sm text-surface-500">Average</span>
              <span class="text-sm font-bold text-surface-900 dark:text-white">{{ averageGrade }}%</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div v-else class="flex items-center justify-center py-20">
    <LoadingSkeleton class="w-full max-w-2xl" />
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import PageHeader from '@/components/ui/PageHeader.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import LoadingSkeleton from '@/components/ui/LoadingSkeleton.vue'
import { ArrowLeftIcon, PencilSquareIcon, DocumentDuplicateIcon, TrashIcon, ChatBubbleLeftEllipsisIcon, UserIcon, CalendarDaysIcon } from '@heroicons/vue/24/outline'
import { formatDate, getInitials } from '@/utils/formatters'
import { getAssignment } from '@/services/assignmentService'
import { getSubjects } from '@/services/subjectService'
import { getClasses } from '@/services/classService'
import { getTeachers } from '@/services/teacherService'

const route = useRoute()
const router = useRouter()
const assignment = ref(null)
const loading = ref(false)
const subjectsData = ref([])
const classesData = ref([])
const teachersData = ref([])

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

onMounted(async () => {
  loading.value = true
  try {
    const [assignmentRes, subjectsRes, classesRes, teachersRes] = await Promise.all([
      getAssignment(Number(route.params.id)), getSubjects(), getClasses(), getTeachers()
    ])
    subjectsData.value = subjectsRes.data
    classesData.value = classesRes.data
    teachersData.value = teachersRes.data
    const found = assignmentRes.data
    if (found) {
      assignment.value = {
        ...found,
        subject: subjectMap.value[found.subjectId] || 'Unknown',
        className: classMap.value[found.classId] || 'Unknown',
        teacher: teacherMap.value[found.teacherId] || 'Unknown',
      }
    }
  } finally {
    loading.value = false
  }
})

const submissions = ref([
  { id: 1, studentName: 'Alice Johnson', submittedDate: '2025-04-09', status: 'graded', grade: 42 },
  { id: 2, studentName: 'Bob Williams', submittedDate: '2025-04-08', status: 'graded', grade: 38 },
  { id: 3, studentName: 'Charlie Brown', submittedDate: '2025-04-10', status: 'pending', grade: null },
  { id: 4, studentName: 'Diana Ross', submittedDate: '2025-04-07', status: 'graded', grade: 45 },
  { id: 5, studentName: 'Ethan Hunt', submittedDate: '2025-04-10', status: 'pending', grade: null },
  { id: 6, studentName: 'Fiona Green', submittedDate: '2025-04-06', status: 'graded', grade: 40 },
  { id: 7, studentName: 'George Clark', submittedDate: '2025-04-10', status: 'late', grade: null },
  { id: 8, studentName: 'Hannah Lee', submittedDate: '2025-04-05', status: 'graded', grade: 48 },
])

const submittedCount = computed(() => submissions.value.filter(s => s.status !== 'pending').length)
const pendingCount = computed(() => submissions.value.filter(s => s.status === 'pending').length)
const gradedCount = computed(() => submissions.value.filter(s => s.grade !== null).length)
const averageGrade = computed(() => {
  const graded = submissions.value.filter(s => s.grade !== null)
  if (!graded.length || !assignment.value) return 0
  const total = graded.reduce((sum, s) => sum + s.grade, 0)
  return Math.round((total / (graded.length * assignment.value.totalMarks)) * 100)
})

function isOverdue(date) {
  return new Date(date) < new Date()
}

function gradeColor(grade) {
  if (!assignment.value) return ''
  const pct = (grade / assignment.value.totalMarks) * 100
  if (pct >= 80) return 'text-success'
  if (pct >= 60) return 'text-warning'
  return 'text-danger'
}
</script>
