<template>
  <div class="animate-fadeIn">
    <PageHeader :title="isEdit ? 'Edit Teacher' : 'Add Teacher'" :subtitle="isEdit ? 'Update teacher information' : 'Register a new teacher'" />

    <div class="glass rounded-2xl p-6 border border-surface-200/50 dark:border-surface-700/30 max-w-3xl">
      <form @submit.prevent="handleSubmit" class="space-y-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <FormInput v-model="form.firstName" label="First Name *" placeholder="Enter first name" :error="errors.firstName" />
          <FormInput v-model="form.lastName" label="Last Name *" placeholder="Enter last name" :error="errors.lastName" />
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <FormInput v-model="form.email" label="Email Address *" type="email" placeholder="Enter email" :error="errors.email" />
          <FormInput v-model="form.phone" label="Phone Number" placeholder="Enter phone" />
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <SelectDropdown v-model="form.gender" label="Gender" :options="genderOptions" placeholder="Select gender" />
          <SelectDropdown v-model="form.qualification" label="Qualification" :options="qualificationOptions" placeholder="Select qualification" />
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <SelectDropdown v-model="form.status" label="Status" :options="statusOptions" placeholder="Select status" />
          <FormInput v-model="form.specialization" label="Specialization" placeholder="e.g. Mathematics" />
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <FormInput v-model="form.dateOfBirth" label="Date of Birth" type="date" />
          <FormInput v-model="form.hireDate" label="Hire Date" type="date" />
        </div>
        <FormInput v-model="form.address" label="Address" placeholder="Enter address" />
        <div>
          <label class="block text-xs font-semibold uppercase tracking-wider text-surface-600 dark:text-surface-400 mb-2">Subjects</label>
          <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
            <label v-for="subj in allSubjects" :key="subj.id" class="flex items-center gap-2 p-2.5 rounded-xl border border-surface-200 dark:border-surface-700 cursor-pointer hover:bg-surface-50 dark:hover:bg-surface-800 transition-colors" :class="{ 'border-primary-500/50 bg-primary-50 dark:bg-primary-500/10': form.subjectIds.includes(subj.id) }">
              <input type="checkbox" :value="subj.id" v-model="form.subjectIds" class="rounded text-primary-500 focus:ring-primary-500/30" />
              <span class="text-sm text-surface-700 dark:text-surface-300">{{ subj.name }}</span>
            </label>
          </div>
        </div>

        <div class="flex items-center gap-3 pt-4 border-t border-surface-200/50 dark:border-surface-700/30">
          <button type="submit" class="px-6 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all">
            {{ isEdit ? 'Update Teacher' : 'Add Teacher' }}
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
import { getTeacher, createTeacher, updateTeacher } from '@/services/teacherService'
import { getSubjects } from '@/services/subjectService'

const router = useRouter()
const route = useRoute()
const authStore = useAuthStore()
const id = computed(() => Number(route.params.id))
const isEdit = computed(() => !!id.value)
const loadingForm = ref(false)

const form = reactive({
  firstName: '', lastName: '', email: '', phone: '',
  gender: '', qualification: '', status: 'active', specialization: '',
  address: '', dateOfBirth: '', hireDate: '', subjectIds: [],
})
const errors = reactive({ firstName: '', lastName: '', email: '' })

const allSubjects = ref([])

const genderOptions = [
  { label: 'Male', value: 'male' },
  { label: 'Female', value: 'female' },
]

const qualificationOptions = [
  { label: 'B.Sc', value: 'B.Sc' },
  { label: 'M.Sc', value: 'M.Sc' },
  { label: 'M.Ed', value: 'M.Ed' },
  { label: 'M.A.', value: 'M.A.' },
  { label: 'Ph.D.', value: 'Ph.D.' },
  { label: 'B.A.', value: 'B.A.' },
]

const statusOptions = [
  { label: 'Active', value: 'active' },
  { label: 'Inactive', value: 'inactive' },
]

async function handleSubmit() {
  errors.firstName = form.firstName ? '' : 'First name is required'
  errors.lastName = form.lastName ? '' : 'Last name is required'
  errors.email = form.email ? '' : 'Email is required'
  if (errors.firstName || errors.lastName || errors.email) return
  try {
    const payload = { ...form }
    if (!isEdit.value) {
      payload.schoolId = authStore.user?.schoolId || 1
    }
    if (isEdit.value) {
      await updateTeacher(id.value, payload)
    } else {
      await createTeacher(payload)
    }
    router.push('/teachers')
  } catch (err) {
    console.error('Failed to save teacher:', err)
  }
}

onMounted(async () => {
  try {
    const res = await getSubjects()
    allSubjects.value = res.data || []
  } catch (err) {
    console.error('Failed to load subjects:', err)
  }
  if (isEdit.value) {
    loadingForm.value = true
    try {
      const res = await getTeacher(id.value)
      if (res.data) Object.assign(form, res.data)
    } finally {
      loadingForm.value = false
    }
  }
})
</script>