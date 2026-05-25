<template>
  <div class="animate-fadeIn max-w-3xl mx-auto">
    <PageHeader :title="isEdit ? 'Edit Exam' : 'Create Exam'" :subtitle="isEdit ? 'Update exam details' : 'Schedule a new examination'">
      <router-link to="/exams" class="flex items-center gap-2 px-4 py-2.5 text-sm font-semibold rounded-xl border border-surface-200 dark:border-surface-700 text-surface-600 dark:text-surface-400 hover:bg-surface-50 dark:hover:bg-surface-800 transition-all">
        <ArrowLeftIcon class="w-4 h-4" />
        Back
      </router-link>
    </PageHeader>

    <div class="glass rounded-2xl p-6 border border-surface-200/50 dark:border-surface-700/30">
      <form @submit.prevent="handleSubmit" class="space-y-5">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
          <div class="md:col-span-2">
            <FormInput v-model="form.title" label="Exam Title" name="title" placeholder="e.g. Midterm Examination" required />
          </div>
          <SelectDropdown v-model="form.subjectId" :options="subjectOptions" label="Subject" placeholder="Select Subject" required />
          <SelectDropdown v-model="form.classId" :options="classOptions" label="Class" placeholder="Select Class" required />
          <FormInput v-model="form.date" label="Exam Date" name="date" type="date" required />
          <div class="grid grid-cols-2 gap-4">
            <FormInput v-model="form.startTime" label="Start Time" name="startTime" type="time" required />
            <FormInput v-model="form.endTime" label="End Time" name="endTime" type="time" required />
          </div>
          <FormInput v-model="form.totalMarks" label="Max Marks" name="totalMarks" type="number" placeholder="e.g. 100" required />
          <FormInput v-model="form.passingMarks" label="Passing Marks" name="passingMarks" type="number" placeholder="e.g. 40" required />
          <div class="md:col-span-2">
            <SelectDropdown v-model="form.type" :options="typeOptions" label="Exam Type" placeholder="Select Type" required />
          </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-surface-200/50 dark:border-surface-700/30">
          <router-link to="/exams" class="px-6 py-2.5 text-sm font-medium rounded-xl border border-surface-200 dark:border-surface-700 text-surface-600 dark:text-surface-400 hover:bg-surface-50 dark:hover:bg-surface-800 transition-all">Cancel</router-link>
          <button type="submit" class="px-6 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all">
            {{ isEdit ? 'Update Exam' : 'Create Exam' }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import PageHeader from '@/components/ui/PageHeader.vue'
import FormInput from '@/components/ui/FormInput.vue'
import SelectDropdown from '@/components/ui/SelectDropdown.vue'
import { getSubjects } from '@/services/subjectService'
import { getClasses } from '@/services/classService'
import { getExam, createExam, updateExam } from '@/services/examService'
import { ArrowLeftIcon } from '@heroicons/vue/24/outline'

const route = useRoute()
const router = useRouter()
const isEdit = computed(() => !!route.params.id)
const loadingForm = ref(false)
const subjects = ref([])
const classes = ref([])

const subjectOptions = computed(() =>
  subjects.value.map(s => ({ label: `${s.name} (${s.code})`, value: s.id }))
)

const classOptions = computed(() =>
  classes.value.map(c => ({ label: c.name, value: c.id }))
)

const typeOptions = [
  { label: 'Quiz', value: 'quiz' },
  { label: 'Midterm', value: 'midterm' },
  { label: 'Final', value: 'final' },
  { label: 'Assignment', value: 'assignment' },
  { label: 'Practical', value: 'practical' },
]

const form = ref({
  title: '',
  subjectId: '',
  classId: '',
  date: '',
  startTime: '',
  endTime: '',
  totalMarks: '',
  passingMarks: '',
  type: '',
})

onMounted(async () => {
  try {
    const [subjectsRes, classesRes] = await Promise.all([getSubjects(), getClasses()])
    subjects.value = subjectsRes.data
    classes.value = classesRes.data
  } catch (err) {
    console.error('Failed to load options:', err)
  }
  if (isEdit.value) {
    loadingForm.value = true
    try {
      const res = await getExam(Number(route.params.id))
      if (res.data) {
        form.value = {
          title: res.data.title || '',
          subjectId: res.data.subjectId || '',
          classId: res.data.classId || '',
          date: res.data.date || '',
          startTime: res.data.startTime || '',
          endTime: res.data.endTime || '',
          totalMarks: res.data.totalMarks || '',
          passingMarks: res.data.passingMarks || '',
          type: res.data.type || '',
        }
      }
    } finally {
      loadingForm.value = false
    }
  }
})

async function handleSubmit() {
  try {
    if (isEdit.value) {
      await updateExam(Number(route.params.id), form.value)
    } else {
      await createExam(form.value)
    }
    router.push('/exams')
  } catch (err) {
    console.error('Failed to save exam:', err)
  }
}
</script>
