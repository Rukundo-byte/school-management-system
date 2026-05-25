<template>
  <div class="animate-fadeIn">
    <PageHeader :title="teacher ? `${teacher.firstName} ${teacher.lastName}` : 'Teacher Details'" subtitle="Teacher Information">
      <button @click="router.push(`/teachers/${id}/edit`)" class="flex items-center gap-2 px-4 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all">Edit Teacher</button>
    </PageHeader>

    <div v-if="teacher" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <div class="lg:col-span-1">
        <div class="glass rounded-2xl p-6 border border-surface-200/50 dark:border-surface-700/30 text-center">
          <div class="w-20 h-20 rounded-full gradient-primary flex items-center justify-center text-white text-2xl font-bold mx-auto mb-4">
            {{ (teacher.firstName[0] + teacher.lastName[0]).toUpperCase() }}
          </div>
          <h2 class="text-lg font-bold text-surface-900 dark:text-white">{{ teacher.firstName }} {{ teacher.lastName }}</h2>
          <StatusBadge :value="teacher.status" class="mt-2" />
          <div class="mt-4 space-y-2 text-left">
            <div class="flex justify-between text-sm"><span class="text-surface-400">Email</span><span class="text-surface-700 dark:text-surface-300">{{ teacher.email }}</span></div>
            <div class="flex justify-between text-sm"><span class="text-surface-400">Phone</span><span class="text-surface-700 dark:text-surface-300">{{ teacher.phone }}</span></div>
            <div class="flex justify-between text-sm"><span class="text-surface-400">Qualification</span><span class="text-surface-700 dark:text-surface-300">{{ teacher.qualification }}</span></div>
            <div class="flex justify-between text-sm"><span class="text-surface-400">Specialization</span><span class="text-surface-700 dark:text-surface-300 capitalize">{{ teacher.specialization }}</span></div>
            <div class="flex justify-between text-sm"><span class="text-surface-400">Hire Date</span><span class="text-surface-700 dark:text-surface-300">{{ formatDate(teacher.hireDate) }}</span></div>
          </div>
        </div>
      </div>
      <div class="lg:col-span-2 space-y-6">
        <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
          <h3 class="text-sm font-bold text-surface-900 dark:text-white mb-4">Subjects Taught</h3>
          <div class="flex flex-wrap gap-2">
            <span v-for="subj in teacherSubjects" :key="subj.id" class="px-3 py-1.5 rounded-xl text-xs font-medium bg-primary-50 dark:bg-primary-500/10 text-primary-600 dark:text-primary-400">
              {{ subj.name }} ({{ subj.code }})
            </span>
            <p v-if="!teacherSubjects.length" class="text-sm text-surface-400">No subjects assigned</p>
          </div>
        </div>
        <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
          <h3 class="text-sm font-bold text-surface-900 dark:text-white mb-4">Assigned Classes</h3>
          <div class="space-y-3">
            <div v-for="cls in assignedClasses" :key="cls.id" class="flex items-center justify-between p-3 rounded-xl bg-surface-50 dark:bg-surface-800/50 animate-fadeIn">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white text-xs font-bold" :class="gradeGradient(cls.grade)">
                  {{ cls.grade }}
                </div>
                <div>
                  <p class="text-sm font-medium text-surface-900 dark:text-white">{{ cls.name }}</p>
                  <p class="text-xs text-surface-400">Room {{ cls.room }} &bull; {{ cls.studentCount }} students</p>
                </div>
              </div>
              <router-link :to="`/classes/${cls.id}`" class="px-3 py-1.5 text-xs font-medium text-primary-500 bg-primary-50 dark:bg-primary-500/10 rounded-lg hover:bg-primary-100 dark:hover:bg-primary-500/20 transition-colors">View</router-link>
            </div>
            <p v-if="!assignedClasses.length" class="text-sm text-surface-400">No classes assigned</p>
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
import { getTeacher } from '@/services/teacherService'
import { getSubjects } from '@/services/subjectService'
import { getClasses } from '@/services/classService'
import { formatDate } from '@/utils/formatters'

const route = useRoute()
const router = useRouter()
const id = computed(() => Number(route.params.id))
const teacher = ref(null)
const loading = ref(false)
const allSubjects = ref([])
const allClasses = ref([])

const teacherSubjects = computed(() =>
  teacher.value ? allSubjects.value.filter(s => teacher.value.subjectIds?.includes(s.id)) : []
)

const assignedClasses = computed(() =>
  allClasses.value.filter(c => c.teacherId === id.value)
)

function gradeGradient(grade) {
  const gradients = {
    9: 'bg-gradient-to-br from-blue-500 to-cyan-500',
    10: 'bg-gradient-to-br from-emerald-500 to-teal-500',
    11: 'bg-gradient-to-br from-orange-500 to-amber-500',
    12: 'bg-gradient-to-br from-rose-500 to-pink-500',
  }
  return gradients[grade] || 'gradient-primary'
}

onMounted(async () => {
  loading.value = true
  try {
    const [teacherRes, subjectsRes, classesRes] = await Promise.all([getTeacher(id.value), getSubjects(), getClasses()])
    teacher.value = teacherRes.data
    allSubjects.value = subjectsRes.data
    allClasses.value = classesRes.data
  } finally {
    loading.value = false
  }
})
</script>
