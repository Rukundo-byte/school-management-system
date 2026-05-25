<template>
  <div class="animate-fadeIn">
    <PageHeader :title="isEdit ? 'Edit Class' : 'Add Class'" :subtitle="isEdit ? 'Update class information' : 'Create a new class'" />

    <div class="glass rounded-2xl p-6 border border-surface-200/50 dark:border-surface-700/30 max-w-3xl">
      <form @submit.prevent="handleSubmit" class="space-y-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <FormInput v-model="form.name" label="Class Name *" placeholder="e.g. Grade 10A" :error="errors.name" />
          <FormInput v-model="form.grade" label="Grade *" type="number" placeholder="e.g. 10" :error="errors.grade" />
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <FormInput v-model="form.section" label="Section *" placeholder="e.g. A" :error="errors.section" />
          <FormInput v-model="form.room" label="Room" placeholder="e.g. Room 101" />
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <FormInput v-model="form.capacity" label="Capacity" type="number" placeholder="e.g. 30" />
          <SelectDropdown v-model="form.teacherId" label="Teacher" :options="teacherOptions" placeholder="Select teacher" />
        </div>
        <SelectDropdown v-model="form.status" label="Status" :options="statusOptions" placeholder="Select status" />

        <div class="flex items-center gap-3 pt-4 border-t border-surface-200/50 dark:border-surface-700/30">
          <button type="submit" class="px-6 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all">
            {{ isEdit ? 'Update Class' : 'Add Class' }}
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
import { getClass, createClass, updateClass } from '@/services/classService'
import { getTeachers } from '@/services/teacherService'

const router = useRouter()
const route = useRoute()
const authStore = useAuthStore()
const id = computed(() => Number(route.params.id))
const isEdit = computed(() => !!id.value)
const loadingForm = ref(false)

const form = reactive({
  name: '', grade: '', section: '', room: '',
  capacity: '', teacherId: '', status: 'active',
})
const errors = reactive({ name: '', grade: '', section: '' })

const teacherOptions = ref([])
const statusOptions = [
  { label: 'Active', value: 'active' },
  { label: 'Inactive', value: 'inactive' },
]

async function handleSubmit() {
  errors.name = form.name ? '' : 'Class name is required'
  errors.grade = form.grade ? '' : 'Grade is required'
  errors.section = form.section ? '' : 'Section is required'
  if (errors.name || errors.grade || errors.section) return
  try {
    const payload = { ...form }
    if (!isEdit.value) {
      payload.schoolId = authStore.user?.schoolId || 1
    }
    if (isEdit.value) {
      await updateClass(id.value, payload)
    } else {
      await createClass(payload)
    }
    router.push('/classes')
  } catch (err) {
    console.error('Failed to save class:', err)
  }
}

onMounted(async () => {
  try {
    const teachersRes = await getTeachers()
    teacherOptions.value = (teachersRes.data || []).map(t => ({
      label: `${t.firstName || ''} ${t.lastName || ''}`.trim() || t.name || t.email,
      value: t.id,
    }))
  } catch (err) {
    console.error('Failed to load teachers:', err)
  }
  if (isEdit.value) {
    loadingForm.value = true
    try {
      const res = await getClass(id.value)
      if (res.data) Object.assign(form, res.data)
    } finally {
      loadingForm.value = false
    }
  }
})
</script>