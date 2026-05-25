<template>
  <div class="animate-fadeIn">
    <PageHeader title="Teachers" subtitle="School Administration">
      <button @click="router.push('/teachers/create')" class="flex items-center gap-2 px-4 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all duration-300">
        <PlusIcon class="w-4 h-4" />
        Add Teacher
      </button>
    </PageHeader>

    <DataTable
      :columns="columns"
      :data="teachers"
      @row-click="(row) => router.push(`/teachers/${row.id}`)"
    >
      <template #cell-status="{ value }">
        <StatusBadge :value="value" />
      </template>
      <template #cell-firstName="{ row }">
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-full gradient-primary flex items-center justify-center text-white text-xs font-bold">
            {{ (row.firstName[0] + row.lastName[0]).toUpperCase() }}
          </div>
          <span class="font-medium text-surface-900 dark:text-white">{{ row.firstName }} {{ row.lastName }}</span>
        </div>
      </template>
      <template #cell-subjects="{ row }">
        <span class="text-surface-700 dark:text-surface-300">{{ row.subjectIds.map(id => subjectMap[id]).filter(Boolean).join(', ') }}</span>
      </template>
      <template #actions-cell="{ row }">
        <button @click.stop="router.push(`/teachers/${row.id}/edit`)" class="p-1.5 rounded-lg hover:bg-surface-100 dark:hover:bg-surface-700 text-surface-400 hover:text-primary-500 transition-colors">
          <PencilIcon class="w-4 h-4" />
        </button>
        <button @click.stop="confirmDelete(row)" class="p-1.5 rounded-lg hover:bg-surface-100 dark:hover:bg-surface-700 text-surface-400 hover:text-danger transition-colors">
          <TrashIcon class="w-4 h-4" />
        </button>
      </template>
    </DataTable>

    <Modal v-model="showDeleteModal" title="Delete Teacher">
      <p class="text-sm text-surface-600 dark:text-surface-400">Are you sure you want to delete {{ selectedTeacher?.firstName }} {{ selectedTeacher?.lastName }}? This action cannot be undone.</p>
      <template #footer>
        <button @click="showDeleteModal = false" class="px-4 py-2 text-sm font-medium text-surface-600 dark:text-surface-400 hover:bg-surface-100 dark:hover:bg-surface-800 rounded-xl transition-colors">Cancel</button>
        <button @click="handleDelete" class="px-4 py-2 text-sm font-medium text-white bg-danger rounded-xl hover:bg-danger/90 transition-colors">Delete</button>
      </template>
    </Modal>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import PageHeader from '@/components/ui/PageHeader.vue'
import DataTable from '@/components/ui/DataTable.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import Modal from '@/components/ui/Modal.vue'
import { getTeachers, deleteTeacher } from '@/services/teacherService'
import { getSubjects } from '@/services/subjectService'
import { PlusIcon, PencilIcon, TrashIcon } from '@heroicons/vue/24/outline'

const router = useRouter()
const teachers = ref([])
const loading = ref(false)
const showDeleteModal = ref(false)
const selectedTeacher = ref(null)

const subjectMap = ref({})

onMounted(async () => {
  loading.value = true
  try {
    const [teachersRes, subjectsRes] = await Promise.all([getTeachers(), getSubjects()])
    teachers.value = teachersRes.data
    const map = {}
    subjectsRes.data.forEach(s => { map[s.id] = s.name })
    subjectMap.value = map
  } finally {
    loading.value = false
  }
})

const columns = [
  { key: 'firstName', label: 'Name', type: 'avatar', sortable: true },
  { key: 'email', label: 'Email', sortable: true },
  { key: 'phone', label: 'Phone' },
  { key: 'subjects', label: 'Subjects' },
  { key: 'status', label: 'Status', sortable: true },
]

function confirmDelete(teacher) {
  selectedTeacher.value = teacher
  showDeleteModal.value = true
}

async function handleDelete() {
  try {
    await deleteTeacher(selectedTeacher.value.id)
    teachers.value = teachers.value.filter(t => t.id !== selectedTeacher.value.id)
  } finally {
    showDeleteModal.value = false
  }
}
</script>
