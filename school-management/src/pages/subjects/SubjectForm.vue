<template>
  <div class="animate-fadeIn">
    <PageHeader :title="isEdit ? 'Edit Subject' : 'Add Subject'" :subtitle="isEdit ? 'Update subject information' : 'Create a new subject'" />

    <div class="glass rounded-2xl p-6 border border-surface-200/50 dark:border-surface-700/30 max-w-3xl">
      <form @submit.prevent="handleSubmit" class="space-y-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <FormInput v-model="form.name" label="Subject Name *" placeholder="e.g. Mathematics" :error="errors.name" />
          <FormInput v-model="form.code" label="Subject Code *" placeholder="e.g. MATH101" :error="errors.code" />
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <SelectDropdown v-model="form.classId" label="Class" :options="classOptions" placeholder="Select class" />
          <SelectDropdown v-model="form.teacherId" label="Teacher" :options="teacherOptions" placeholder="Select teacher" />
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <FormInput v-model="form.credits" label="Credits" type="number" placeholder="e.g. 3" />
          <SelectDropdown v-model="form.status" label="Status" :options="statusOptions" placeholder="Select status" />
        </div>

        <div class="flex items-center gap-3 pt-4 border-t border-surface-200/50 dark:border-surface-700/30">
          <button type="submit" class="px-6 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all">
            {{ isEdit ? 'Update Subject' : 'Add Subject' }}
          </button>
          <button type="button" @click="router.back()" class="px-6 py-2.5 text-sm font-medium text-surface-600 dark:text-surface-400 hover:bg-surface-100 dark:hover:bg-surface-800 rounded-xl transition-colors">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { reactive, computed, ref, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'
import PageHeader from '@/components/ui/PageHeader.vue'
import FormInput from '@/components/ui/FormInput.vue'
import SelectDropdown from '@/components/ui/SelectDropdown.vue'
import { getSubject, createSubject, updateSubject } from '@/services/subjectService'
import { getClasses } from '@/services/classService'
import { getTeachers } from '@/services/teacherService'

const router = useRouter()
const route = useRoute()
const authStore = useAuthStore()
const id = computed(() => Number(route.params.id))
const isEdit = computed(() => !!id.value)
const loadingForm = ref(false)

const form = reactive({
  name: '', code: '', classId: '', teacherId: '',
  credits: '', status: 'active',
})
const errors = reactive({ name: '', code: '' })

const classOptions = ref([])
const teacherOptions = ref([])
const statusOptions = [
  { label: 'Active', value: 'active' },
  { label: 'Inactive', value: 'inactive' },
]

async function handleSubmit() {
  errors.name = form.name ? '' : 'Subject name is required'
  errors.code = form.code ? '' : 'Subject code is required'
  if (errors.name || errors.code) return
  try {
    const payload = { ...form }
    if (!isEdit.value) {
      payload.schoolId = authStore.user?.schoolId || 1
    }
    if (isEdit.value) {
      await updateSubject(id.value, payload)
    } else {
      await createSubject(payload)
    }
    router.push('/subjects')
  } catch (err) {
    console.error('Failed to save subject:', err)
  }
}

onMounted(async () => {
  try {
    const [classesRes, teachersRes] = await Promise.all([getClasses(), getTeachers()])
    classOptions.value = (classesRes.data || []).map(c => ({ label: c.name, value: c.id }))
    teacherOptions.value = (teachersRes.data || []).map(t => ({
      label: `${t.firstName || ''} ${t.lastName || ''}`.trim() || t.name || t.email,
      value: t.id,
    }))
  } catch (err) {
    console.error('Failed to load options:', err)
  }
  if (isEdit.value) {
    loadingForm.value = true
    try {
      const res = await getSubject(id.value)
      if (res.data) Object.assign(form, res.data)
    } finally {
      loadingForm.value = false
    }
  }
})
</script>
