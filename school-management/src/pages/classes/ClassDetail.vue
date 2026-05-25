<template>
  <div class="animate-fadeIn">
    <PageHeader :title="cls?.name || 'Class Details'" subtitle="Class Information">
      <button @click="router.push(`/classes/${id}/edit`)" class="flex items-center gap-2 px-4 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all">Edit Class</button>
    </PageHeader>

    <div v-if="cls" class="space-y-6">
      <div class="glass rounded-2xl p-6 border border-surface-200/50 dark:border-surface-700/30">
        <div class="grid grid-cols-2 md:grid-cols-5 gap-6">
          <div class="text-center p-3 rounded-xl bg-surface-50 dark:bg-surface-800/50">
            <p class="text-xs text-surface-400 uppercase tracking-wider">Grade</p>
            <p class="text-lg font-bold text-surface-900 dark:text-white mt-1">{{ cls.grade }}</p>
          </div>
          <div class="text-center p-3 rounded-xl bg-surface-50 dark:bg-surface-800/50">
            <p class="text-xs text-surface-400 uppercase tracking-wider">Section</p>
            <p class="text-lg font-bold text-surface-900 dark:text-white mt-1">{{ cls.section }}</p>
          </div>
          <div class="text-center p-3 rounded-xl bg-surface-50 dark:bg-surface-800/50">
            <p class="text-xs text-surface-400 uppercase tracking-wider">Room</p>
            <p class="text-lg font-bold text-surface-900 dark:text-white mt-1">{{ cls.room }}</p>
          </div>
          <div class="text-center p-3 rounded-xl bg-surface-50 dark:bg-surface-800/50">
            <p class="text-xs text-surface-400 uppercase tracking-wider">Students</p>
            <p class="text-lg font-bold text-surface-900 dark:text-white mt-1">{{ cls.studentCount }}/{{ cls.capacity }}</p>
          </div>
          <div class="text-center p-3 rounded-xl bg-surface-50 dark:bg-surface-800/50">
            <p class="text-xs text-surface-400 uppercase tracking-wider">Status</p>
            <div class="mt-1"><StatusBadge :value="cls.status" /></div>
          </div>
        </div>
      </div>

      <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
        <h3 class="text-sm font-bold text-surface-900 dark:text-white mb-4">Class Teacher</h3>
        <div class="flex items-center gap-4 p-4 rounded-xl bg-surface-50 dark:bg-surface-800/50">
          <div class="w-12 h-12 rounded-full gradient-primary flex items-center justify-center text-white font-bold">
            {{ classTeacher ? (classTeacher.firstName[0] + classTeacher.lastName[0]).toUpperCase() : '??' }}
          </div>
          <div>
            <p class="text-sm font-semibold text-surface-900 dark:text-white">{{ classTeacher ? `${classTeacher.firstName} ${classTeacher.lastName}` : 'Unassigned' }}</p>
            <p class="text-xs text-surface-400">{{ classTeacher?.email || '' }}</p>
          </div>
          <router-link v-if="classTeacher" :to="`/teachers/${classTeacher.id}`" class="ml-auto px-3 py-1.5 text-xs font-medium text-primary-500 bg-primary-50 dark:bg-primary-500/10 rounded-lg hover:bg-primary-100 dark:hover:bg-primary-500/20 transition-colors">View Profile</router-link>
        </div>
      </div>

      <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
        <h3 class="text-sm font-bold text-surface-900 dark:text-white mb-4">Subjects</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
          <div v-for="subj in classSubjects" :key="subj.id" class="flex items-center gap-3 p-3 rounded-xl bg-surface-50 dark:bg-surface-800/50">
            <div class="w-10 h-10 rounded-xl gradient-primary flex items-center justify-center text-white text-xs font-bold">{{ subj.code }}</div>
            <div>
              <p class="text-sm font-medium text-surface-900 dark:text-white">{{ subj.name }}</p>
              <p class="text-xs text-surface-400">{{ getTeacherName(subj.teacherId) }}</p>
            </div>
          </div>
          <p v-if="!classSubjects.length" class="text-sm text-surface-400 col-span-full">No subjects assigned</p>
        </div>
      </div>

      <div class="glass rounded-2xl border border-surface-200/50 dark:border-surface-700/30 overflow-hidden">
        <div class="px-5 py-4 border-b border-surface-200/50 dark:border-surface-700/30">
          <h3 class="text-sm font-bold text-surface-900 dark:text-white">Students ({{ classStudents.length }})</h3>
        </div>
        <DataTable :columns="studentColumns" :data="classStudents" :showSearch="false" :showPagination="false">
          <template #cell-status="{ value }">
            <StatusBadge :value="value" />
          </template>
          <template #cell-firstName="{ row }">
            <div class="flex items-center gap-2">
              <div class="w-8 h-8 rounded-full gradient-primary flex items-center justify-center text-white text-xs font-bold">
                {{ (row.firstName[0] + row.lastName[0]).toUpperCase() }}
              </div>
              <span class="font-medium text-surface-900 dark:text-white">{{ row.firstName }} {{ row.lastName }}</span>
            </div>
          </template>
        </DataTable>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import PageHeader from '@/components/ui/PageHeader.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import DataTable from '@/components/ui/DataTable.vue'
import { getClass } from '@/services/classService'
import { getTeachers } from '@/services/teacherService'
import { getStudents } from '@/services/studentService'
import { getSubjects } from '@/services/subjectService'

const route = useRoute()
const router = useRouter()
const id = computed(() => Number(route.params.id))
const cls = ref(null)
const loading = ref(false)
const allStudents = ref([])
const allTeachers = ref([])
const allSubjects = ref([])

const classStudents = computed(() => allStudents.value.filter(s => s.classId === id.value))
const classSubjects = computed(() => allSubjects.value.filter(s => s.classId === id.value))
const classTeacher = computed(() => allTeachers.value.find(t => t.id === cls.value?.teacherId))

const studentColumns = [
  { key: 'firstName', label: 'Name', type: 'avatar', sortable: true },
  { key: 'email', label: 'Email' },
  { key: 'gender', label: 'Gender' },
  { key: 'status', label: 'Status' },
]

function getTeacherName(teacherId) {
  const t = allTeachers.value.find(te => te.id === teacherId)
  return t ? `${t.firstName} ${t.lastName}` : 'Unassigned'
}

onMounted(async () => {
  loading.value = true
  try {
    const [classRes, teachersRes, studentsRes, subjectsRes] = await Promise.all([
      getClass(id.value), getTeachers(), getStudents(), getSubjects()
    ])
    cls.value = classRes.data
    allTeachers.value = teachersRes.data
    allStudents.value = studentsRes.data
    allSubjects.value = subjectsRes.data
  } finally {
    loading.value = false
  }
})
</script>
