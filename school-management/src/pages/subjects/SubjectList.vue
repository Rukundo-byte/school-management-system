<template>
  <div class="animate-fadeIn">
    <PageHeader title="Subjects" subtitle="School Administration">
      <button @click="router.push('/subjects/create')" class="flex items-center gap-2 px-4 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all duration-300">
        <PlusIcon class="w-4 h-4" />
        Add Subject
      </button>
    </PageHeader>

    <DataTable
      :columns="columns"
      :data="subjects"
      @row-click="(row) => router.push(`/subjects/${row.id}`)"
    >
      <template #cell-status="{ value }">
        <StatusBadge :value="value" />
      </template>
      <template #cell-teacherId="{ row }">
        <span class="text-surface-700 dark:text-surface-300">{{ getTeacherName(row.teacherId) }}</span>
      </template>
      <template #cell-classId="{ row }">
        <span class="text-surface-700 dark:text-surface-300">{{ getClassName(row.classId) }}</span>
      </template>
      <template #actions-cell="{ row }">
        <button @click.stop="router.push(`/subjects/${row.id}/edit`)" class="p-1.5 rounded-lg hover:bg-surface-100 dark:hover:bg-surface-700 text-surface-400 hover:text-primary-500 transition-colors">
          <PencilIcon class="w-4 h-4" />
        </button>
        <button @click.stop="confirmDelete(row)" class="p-1.5 rounded-lg hover:bg-surface-100 dark:hover:bg-surface-700 text-surface-400 hover:text-danger transition-colors">
          <TrashIcon class="w-4 h-4" />
        </button>
      </template>
    </DataTable>

    <Modal v-model="showDeleteModal" title="Delete Subject">
      <p class="text-sm text-surface-600 dark:text-surface-400">Are you sure you want to delete {{ selectedSubject?.name }}? This action cannot be undone.</p>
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
import { getSubjects, deleteSubject } from '@/services/subjectService'
import { getTeachers } from '@/services/teacherService'
import { getClasses } from '@/services/classService'
import { PlusIcon, PencilIcon, TrashIcon } from '@heroicons/vue/24/outline'

const router = useRouter()
const subjects = ref([])
const loading = ref(false)
const showDeleteModal = ref(false)
const selectedSubject = ref(null)
const teachers = ref([])
const classes = ref([])

const columns = [
  { key: 'name', label: 'Name', sortable: true },
  { key: 'code', label: 'Code', sortable: true },
  { key: 'teacherId', label: 'Teacher', sortable: true },
  { key: 'classId', label: 'Class' },
  { key: 'credits', label: 'Credits', sortable: true },
  { key: 'status', label: 'Status', sortable: true },
]

onMounted(async () => {
  loading.value = true
  try {
    const [subjectsRes, teachersRes, classesRes] = await Promise.all([getSubjects(), getTeachers(), getClasses()])
    subjects.value = subjectsRes.data
    teachers.value = teachersRes.data
    classes.value = classesRes.data
  } finally {
    loading.value = false
  }
})

function getTeacherName(teacherId) {
  const t = teachers.value.find(te => te.id === teacherId)
  return t ? `${t.firstName} ${t.lastName}` : 'Unassigned'
}

function getClassName(classId) {
  const c = classes.value.find(cl => cl.id === classId)
  return c ? c.name : 'N/A'
}

function confirmDelete(subject) {
  selectedSubject.value = subject
  showDeleteModal.value = true
}

async function handleDelete() {
  try {
    await deleteSubject(selectedSubject.value.id)
    subjects.value = subjects.value.filter(s => s.id !== selectedSubject.value.id)
  } finally {
    showDeleteModal.value = false
  }
}
</script>
