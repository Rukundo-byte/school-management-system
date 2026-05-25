<template>
  <div class="animate-fadeIn max-w-3xl mx-auto">
    <PageHeader title="Add Fee" subtitle="Create a new fee structure">
      <router-link to="/fees" class="flex items-center gap-2 px-4 py-2.5 text-sm font-semibold rounded-xl border border-surface-200 dark:border-surface-700 text-surface-600 dark:text-surface-400 hover:bg-surface-50 dark:hover:bg-surface-800 transition-all">
        <ArrowLeftIcon class="w-4 h-4" />
        Back
      </router-link>
    </PageHeader>

    <div class="glass rounded-2xl p-6 border border-surface-200/50 dark:border-surface-700/30">
      <form @submit.prevent="handleSubmit" class="space-y-5">
        <SelectDropdown v-model="form.classId" :options="classOptions" label="Class" placeholder="Select Class" required />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
          <FormInput v-model="form.name" label="Fee Name" name="name" placeholder="e.g. Tuition Fee - Term 1" required />
          <SelectDropdown v-model="form.type" :options="typeOptions" label="Fee Type" placeholder="Select Type" required />
          <FormInput v-model="form.amount" label="Amount" name="amount" type="number" placeholder="e.g. 5000" required />
          <FormInput v-model="form.dueDate" label="Due Date" name="dueDate" type="date" required />
        </div>

        <div class="space-y-1">
          <label class="block text-xs font-semibold uppercase tracking-wider text-surface-600 dark:text-surface-400">Description</label>
          <textarea v-model="form.description" rows="3" placeholder="Enter fee description..."
            class="w-full px-3 py-2.5 text-sm rounded-xl border border-surface-200 dark:border-surface-700 bg-white dark:bg-surface-800 text-surface-900 dark:text-white placeholder-surface-400 focus:outline-none focus:ring-2 focus:ring-primary-500/30 transition-all resize-none"
          ></textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
          <FormInput v-model="form.term" label="Term" name="term" placeholder="e.g. Term 1" />
          <FormInput v-model="form.academicYear" label="Academic Year" name="academicYear" placeholder="e.g. 2025" />
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-surface-200/50 dark:border-surface-700/30">
          <router-link to="/fees" class="px-6 py-2.5 text-sm font-medium rounded-xl border border-surface-200 dark:border-surface-700 text-surface-600 dark:text-surface-400 hover:bg-surface-50 dark:hover:bg-surface-800 transition-all">Cancel</router-link>
          <button type="submit" class="px-6 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all">
            Create Fee
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import PageHeader from '@/components/ui/PageHeader.vue'
import FormInput from '@/components/ui/FormInput.vue'
import SelectDropdown from '@/components/ui/SelectDropdown.vue'
import { getClasses } from '@/services/classService'
import { createFee } from '@/services/feeService'
import { ArrowLeftIcon } from '@heroicons/vue/24/outline'

const router = useRouter()
const classesData = ref([])

onMounted(async () => {
  try {
    const res = await getClasses()
    classesData.value = res.data
  } catch (err) {
    console.error('Failed to load classes:', err)
  }
})

const classOptions = computed(() =>
  classesData.value.map(c => ({ label: c.name, value: c.id }))
)

const typeOptions = [
  { label: 'Tuition', value: 'tuition' },
  { label: 'Library', value: 'library' },
  { label: 'Sports', value: 'sports' },
  { label: 'Transport', value: 'transport' },
  { label: 'Laboratory', value: 'laboratory' },
  { label: 'Other', value: 'other' },
]

const form = ref({
  classId: '',
  name: '',
  type: '',
  amount: '',
  dueDate: '',
  description: '',
  term: '',
  academicYear: '',
})

async function handleSubmit() {
  try {
    await createFee(form.value)
    router.push('/fees')
  } catch (err) {
    console.error('Failed to create fee:', err)
  }
}
</script>
