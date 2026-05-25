<template>
  <div class="animate-fadeIn">
    <PageHeader title="Timetable" subtitle="Class schedule">
      <div class="flex items-center gap-2">
        <SelectDropdown v-model="selectedClass" :options="classOptions" placeholder="Select Class" />
        <button class="p-2 rounded-xl bg-surface-100 dark:bg-surface-800 text-surface-500 hover:bg-surface-200 dark:hover:bg-surface-700 transition-colors">
          <ArrowPathIcon class="w-5 h-5" />
        </button>
      </div>
    </PageHeader>

    <!-- Day tabs -->
    <div class="flex gap-2 mb-6 overflow-x-auto pb-2 scrollbar-thin">
      <button
        v-for="day in days"
        :key="day"
        @click="selectedDay = day"
        :class="[
          'px-5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 whitespace-nowrap',
          selectedDay === day
            ? 'gradient-primary text-white shadow-md'
            : 'glass border border-surface-200/50 dark:border-surface-700/30 text-surface-600 dark:text-surface-400 hover:bg-surface-100 dark:hover:bg-surface-800'
        ]"
      >{{ day }}</button>
    </div>

    <!-- Timetable grid -->
    <div class="space-y-3">
      <div
        v-for="slot in filteredSchedule"
        :key="slot.id"
        class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 card-hover animate-slideInLeft"
        :style="{ animationDelay: `${slot.id * 50}ms` }"
      >
        <div class="flex items-center gap-4">
          <div class="w-16 text-center">
            <p class="text-xs font-bold text-surface-400">{{ slot.startTime }}</p>
            <div class="w-px h-8 bg-surface-200 dark:bg-surface-700 mx-auto my-1"></div>
            <p class="text-xs font-bold text-surface-400">{{ slot.endTime }}</p>
          </div>
          <div class="w-1 h-12 rounded-full" :class="subjectColor(slot.subjectName)"></div>
          <div class="flex-1">
            <h4 class="text-sm font-bold text-surface-900 dark:text-white">{{ slot.subjectName }}</h4>
            <p class="text-xs text-surface-400">{{ slot.teacherName }} &bull; {{ slot.room }}</p>
          </div>
          <span :class="['px-3 py-1 rounded-full text-xs font-medium', classBadge(slot.className)]">{{ slot.className }}</span>
        </div>
      </div>
      <div v-if="!filteredSchedule.length" class="glass rounded-2xl p-8 text-center border border-surface-200/50 dark:border-surface-700/30">
        <p class="text-sm text-surface-400">No classes scheduled for {{ selectedDay }}</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import PageHeader from '@/components/ui/PageHeader.vue'
import SelectDropdown from '@/components/ui/SelectDropdown.vue'
import { ArrowPathIcon } from '@heroicons/vue/24/outline'
import { getTimetableEntries } from '@/services/timetableService'
import { getClasses } from '@/services/classService'

const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday']
const selectedDay = ref('Monday')
const selectedClass = ref('')
const schedule = ref([])
const classOptions = ref([{ label: 'All Classes', value: '' }])
const loading = ref(false)

const filteredSchedule = computed(() => {
  return schedule.value.filter(s => {
    const dayMatch = s.dayOfWeek === selectedDay.value
    const classMatch = !selectedClass.value || String(s.classId) === String(selectedClass.value)
    return dayMatch && classMatch
  })
})

const subjectColorMap = {}

function subjectColor(subjectName) {
  const colors = [
    'bg-primary-500', 'bg-success', 'bg-warning', 'bg-danger',
    'bg-info', 'bg-emerald-500', 'bg-orange-500', 'bg-purple-500',
    'bg-teal-500', 'bg-cyan-500', 'bg-pink-500', 'bg-violet-500',
  ]
  if (!subjectColorMap[subjectName]) {
    subjectColorMap[subjectName] = colors[Object.keys(subjectColorMap).length % colors.length]
  }
  return subjectColorMap[subjectName]
}

const classBadgeMap = {}

function classBadge(className) {
  const colors = [
    'bg-primary-500/10 text-primary-500', 'bg-success/10 text-success',
    'bg-warning/10 text-warning', 'bg-info/10 text-info',
    'bg-danger/10 text-danger', 'bg-emerald-500/10 text-emerald-500',
    'bg-purple-500/10 text-purple-500', 'bg-orange-500/10 text-orange-500',
  ]
  if (!classBadgeMap[className]) {
    classBadgeMap[className] = colors[Object.keys(classBadgeMap).length % colors.length]
  }
  return classBadgeMap[className]
}

onMounted(async () => {
  loading.value = true
  try {
    const [timetableRes, classesRes] = await Promise.all([
      getTimetableEntries({ perPage: 100 }),
      getClasses({ perPage: 100 }),
    ])
    schedule.value = timetableRes.data || []
    const clsOpts = (classesRes.data || []).map(c => ({ label: c.name, value: c.id }))
    classOptions.value = [{ label: 'All Classes', value: '' }, ...clsOpts]
  } catch (err) {
    console.error('Failed to load timetable:', err)
  } finally {
    loading.value = false
  }
})
</script>
