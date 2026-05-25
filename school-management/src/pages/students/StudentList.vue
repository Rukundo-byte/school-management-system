<template>
  <div class="animate-fadeIn">
    <PageHeader title="Students" subtitle="School Administration">
      <button @click="router.push('/students/create')" class="flex items-center gap-2 px-4 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all duration-300">
        <PlusIcon class="w-4 h-4" />
        Add Student
      </button>
    </PageHeader>

    <DataTable
      :columns="columns"
      :data="students"
      @row-click="(row) => router.push(`/students/${row.id}`)"
    >
      <template #cell-status="{ value }">
        <StatusBadge :value="value" />
      </template>
      <template #cell-firstName="{ row }">
        <div class="flex items-center gap-2">
          <div v-if="row.profileImage" class="w-8 h-8 rounded-full overflow-hidden flex-shrink-0">
            <img :src="row.profileImage" class="w-full h-full object-cover" />
          </div>
          <div v-else class="w-8 h-8 rounded-full gradient-primary flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
            {{ (row.firstName[0] + row.lastName[0]).toUpperCase() }}
          </div>
          <span class="font-medium text-surface-900 dark:text-white">{{ row.firstName }} {{ row.lastName }}</span>
        </div>
      </template>
      <template #cell-option="{ row }">
        <div class="flex items-center gap-1.5">
          <button @click.stop="router.push(`/students/${row.id}`)" class="p-1.5 rounded-lg bg-info/10 text-info hover:bg-info/20 transition-colors" title="View">
            <EyeIcon class="w-4 h-4" />
          </button>
          <button @click.stop="router.push(`/students/${row.id}/edit`)" class="p-1.5 rounded-lg bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400 hover:bg-primary-100 dark:hover:bg-primary-900/40 transition-colors" title="Update">
            <PencilIcon class="w-4 h-4" />
          </button>
          <button @click.stop="confirmDelete(row)" class="p-1.5 rounded-lg bg-danger/10 text-danger hover:bg-danger/20 transition-colors" title="Delete">
            <TrashIcon class="w-4 h-4" />
          </button>
        </div>
      </template>
    </DataTable>

    <Modal v-model="showDeleteModal" title="Delete Student">
      <p class="text-sm text-surface-600 dark:text-surface-400">Are you sure you want to delete {{ selectedStudent?.firstName }} {{ selectedStudent?.lastName }}? This action cannot be undone.</p>
      <template #footer>
        <button @click="showDeleteModal = false" class="px-4 py-2 text-sm font-medium text-surface-600 dark:text-surface-400 hover:bg-surface-100 dark:hover:bg-surface-800 rounded-xl transition-colors">Cancel</button>
        <button @click="handleDelete" class="px-4 py-2 text-sm font-medium text-white bg-danger rounded-xl hover:bg-danger/90 transition-colors">Delete</button>
      </template>
    </Modal>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import PageHeader from '@/components/ui/PageHeader.vue'
import DataTable from '@/components/ui/DataTable.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import Modal from '@/components/ui/Modal.vue'
import { getStudents, deleteStudent } from '@/services/studentService'
import { PlusIcon, EyeIcon, PencilIcon, TrashIcon } from '@heroicons/vue/24/outline'

const router = useRouter()
const students = ref([])
const loading = ref(false)
const showDeleteModal = ref(false)
const selectedStudent = ref(null)

onMounted(async () => {
  loading.value = true
  try {
    const res = await getStudents()
    students.value = res.data
  } finally {
    loading.value = false
  }
})

const columns = [
  { key: 'firstName', label: 'Name', type: 'avatar', sortable: true },
  { key: 'email', label: 'Email', sortable: true },
  { key: 'className', label: 'Class' },
  { key: 'gender', label: 'Gender' },
  { key: 'status', label: 'Status', sortable: true },
  { key: 'enrollmentDate', label: 'Enrolled', type: 'date', sortable: true },
  { key: 'option', label: 'Option', sortable: false },
]

function confirmDelete(student) {
  selectedStudent.value = student
  showDeleteModal.value = true
}

async function handleDelete() {
  try {
    await deleteStudent(selectedStudent.value.id)
    students.value = students.value.filter(s => s.id !== selectedStudent.value.id)
  } finally {
    showDeleteModal.value = false
  }
}
</script>
