<template>
  <div class="animate-fadeIn">
    <PageHeader title="Classes" subtitle="School Administration">
      <button @click="router.push('/classes/create')" class="flex items-center gap-2 px-4 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all duration-300">
        <PlusIcon class="w-4 h-4" />
        Add Class
      </button>
    </PageHeader>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <div
        v-for="cls in classes"
        :key="cls.id"
        @click="router.push(`/classes/${cls.id}`)"
        class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30 card-hover cursor-pointer animate-fadeIn"
      >
        <div class="flex items-start justify-between mb-4">
          <div class="w-12 h-12 rounded-xl flex items-center justify-center text-white text-lg font-bold" :class="gradeGradient(cls.grade)">
            {{ cls.grade }}
          </div>
          <StatusBadge :value="cls.status" />
        </div>
        <h3 class="text-lg font-bold text-surface-900 dark:text-white mb-1">{{ cls.name }}</h3>
        <p class="text-sm text-surface-400 mb-4">Section {{ cls.section }}</p>
        <div class="space-y-2">
          <div class="flex items-center gap-2 text-sm text-surface-600 dark:text-surface-400">
            <UserIcon class="w-4 h-4 text-surface-400" />
            <span>{{ teacherName(cls.teacherId) }}</span>
          </div>
          <div class="flex items-center gap-2 text-sm text-surface-600 dark:text-surface-400">
            <MapPinIcon class="w-4 h-4 text-surface-400" />
            <span>Room {{ cls.room }}</span>
          </div>
          <div class="flex items-center gap-2 text-sm text-surface-600 dark:text-surface-400">
            <UsersIcon class="w-4 h-4 text-surface-400" />
            <span>{{ cls.studentCount }} / {{ cls.capacity }} students</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import PageHeader from '@/components/ui/PageHeader.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { getClasses } from '@/services/classService'
import { getTeachers } from '@/services/teacherService'
import { PlusIcon, UserIcon, MapPinIcon, UsersIcon } from '@heroicons/vue/24/outline'

const router = useRouter()
const classes = ref([])
const loading = ref(false)
const teacherMap = ref({})

onMounted(async () => {
  loading.value = true
  try {
    const [classesRes, teachersRes] = await Promise.all([getClasses(), getTeachers()])
    classes.value = classesRes.data
    const map = {}
    teachersRes.data.forEach(t => { map[t.id] = `${t.firstName} ${t.lastName}` })
    teacherMap.value = map
  } finally {
    loading.value = false
  }
})

function teacherName(id) {
  return (teacherMap.value)[id] || 'Unassigned'
}

function gradeGradient(grade) {
  const gradients = {
    9: 'bg-gradient-to-br from-blue-500 to-cyan-500',
    10: 'bg-gradient-to-br from-emerald-500 to-teal-500',
    11: 'bg-gradient-to-br from-orange-500 to-amber-500',
    12: 'bg-gradient-to-br from-rose-500 to-pink-500',
  }
  return gradients[grade] || 'gradient-primary'
}
</script>
