<template>
  <div class="animate-fadeIn">
    <PageHeader :title="isEdit ? 'Edit Student' : 'Add Student'" :subtitle="isEdit ? 'Update student information' : 'Register a new student'" />

    <div class="glass rounded-2xl p-6 border border-surface-200/50 dark:border-surface-700/30 max-w-3xl">
      <form @submit.prevent="handleSubmit" class="space-y-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <FormInput v-model="form.firstName" label="First Name *" placeholder="Enter first name" :error="errors.firstName" />
          <FormInput v-model="form.lastName" label="Last Name *" placeholder="Enter last name" :error="errors.lastName" />
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <FormInput v-model="form.email" label="Email Address" type="email" placeholder="Enter email" :error="errors.email" />
          <FormInput v-model="form.phone" label="Phone Number" placeholder="Enter phone" />
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <SelectDropdown v-model="form.gender" label="Gender" :options="genderOptions" placeholder="Select gender" />
          <SelectDropdown v-model="form.classId" label="Class" :options="classOptions" placeholder="Select class" />
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <FormInput v-model="form.dateOfBirth" label="Date of Birth" type="date" />
          <FormInput v-model="form.enrollmentDate" label="Enrollment Date" type="date" />
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <FormInput v-model="form.address" label="Address" placeholder="Enter address" />
          <div>
            <label class="block text-sm font-medium text-surface-700 dark:text-surface-300 mb-1.5">Profile Image</label>
            <div class="flex items-center gap-4">
              <div class="w-16 h-16 rounded-full overflow-hidden border-2 border-dashed border-surface-300 dark:border-surface-600 flex-shrink-0 bg-surface-50 dark:bg-surface-800 flex items-center justify-center">
                <img v-if="previewImage" :src="previewImage" class="w-full h-full object-cover" />
                <UserIcon v-else class="w-6 h-6 text-surface-400" />
              </div>
              <label class="cursor-pointer px-4 py-2 text-sm font-medium text-primary-600 dark:text-primary-400 bg-primary-50 dark:bg-primary-900/20 rounded-xl hover:bg-primary-100 dark:hover:bg-primary-900/40 transition-colors">
                Choose Image
                <input type="file" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" @change="onImageSelect" class="hidden" />
              </label>
              <button v-if="form.profileImage || previewImage" type="button" @click="removeImage" class="text-sm text-danger hover:text-danger/80 transition-colors">Remove</button>
            </div>
            <p v-if="imageError" class="mt-1 text-xs text-danger">{{ imageError }}</p>
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <FormInput v-model="form.guardianName" label="Guardian Name" placeholder="Enter guardian name" />
          <FormInput v-model="form.guardianPhone" label="Guardian Phone" placeholder="Enter guardian phone" />
        </div>

        <div class="flex items-center gap-3 pt-4 border-t border-surface-200/50 dark:border-surface-700/30">
          <button type="submit" class="px-6 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all">
            {{ isEdit ? 'Update Student' : 'Add Student' }}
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
import { getStudent, createStudent, updateStudent } from '@/services/studentService'
import { getClasses } from '@/services/classService'
import { UserIcon } from '@heroicons/vue/24/outline'

const router = useRouter()
const route = useRoute()
const authStore = useAuthStore()
const id = computed(() => Number(route.params.id))
const isEdit = computed(() => !!id.value)
const loadingForm = ref(false)
const previewImage = ref(null)
const imageError = ref('')

const form = reactive({
  firstName: '', lastName: '', email: '', phone: '',
  gender: '', classId: '', address: '', guardianName: '', guardianPhone: '',
  dateOfBirth: '', enrollmentDate: '', profileImage: null,
})
const errors = reactive({ firstName: '', lastName: '' })

const genderOptions = [
  { label: 'Male', value: 'male' },
  { label: 'Female', value: 'female' },
]
const classOptions = ref([])

function onImageSelect(e) {
  const file = e.target.files[0]
  imageError.value = ''
  if (!file) return
  if (!['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp'].includes(file.type)) {
    imageError.value = 'Only JPG, PNG, GIF, and WebP images are allowed'
    return
  }
  if (file.size > 2 * 1024 * 1024) {
    imageError.value = 'Image must be less than 2MB'
    return
  }
  form.profileImage = file
  previewImage.value = URL.createObjectURL(file)
}

function removeImage() {
  form.profileImage = null
  if (previewImage.value) {
    URL.revokeObjectURL(previewImage.value)
    previewImage.value = null
  }
}

async function handleSubmit() {
  errors.firstName = form.firstName ? '' : 'First name is required'
  errors.lastName = form.lastName ? '' : 'Last name is required'
  if (errors.firstName || errors.lastName) return
  try {
    const payload = {}
    Object.entries(form).forEach(([key, value]) => {
      if (key === 'profileImage' && typeof value === 'string') return
      if (value !== '' && value !== null) payload[key] = value
    })
    if (!isEdit.value) {
      payload.schoolId = authStore.user?.schoolId || 1
    }
    if (isEdit.value) {
      await updateStudent(id.value, payload)
    } else {
      await createStudent(payload)
    }
    router.push('/students')
  } catch (err) {
    console.error('Failed to save student:', err)
  }
}

onMounted(async () => {
  try {
    const classesRes = await getClasses()
    classOptions.value = (classesRes.data || []).map(c => ({ label: c.name, value: c.id }))
  } catch (err) {
    console.error('Failed to load classes:', err)
  }
  if (isEdit.value) {
    loadingForm.value = true
    try {
      const res = await getStudent(id.value)
      if (res.data) {
        Object.assign(form, res.data)
        if (res.data.profileImage) {
          previewImage.value = res.data.profileImage
        }
      }
    } finally {
      loadingForm.value = false
    }
  }
})
</script>