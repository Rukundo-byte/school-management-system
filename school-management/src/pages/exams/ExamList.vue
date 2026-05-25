<template>
  <div class="animate-fadeIn">
    <PageHeader title="Exams" subtitle="Manage examinations">
      <router-link to="/exams/create" class="flex items-center gap-2 px-4 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all">
        <PlusIcon class="w-4 h-4" />
        Create Exam
      </router-link>
    </PageHeader>

    <DataTable :columns="columns" :data="examList" :per-page="10" @row-click="viewExam">
      <template #cell-title="{ row }">
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-xl gradient-primary flex items-center justify-center text-white text-xs font-bold">
            {{ row.title.substring(0, 2).toUpperCase() }}
          </div>
          <span class="text-sm font-medium text-surface-900 dark:text-white">{{ row.title }}</span>
        </div>
      </template>
      <template #cell-status="{ row }">
        <StatusBadge :value="row.status" :dot="true" />
      </template>
      <template #cell-duration="{ row }">
        <span class="text-sm text-surface-600 dark:text-surface-400">{{ row.startTime }} - {{ row.endTime }}</span>
      </template>
      <template #actions-cell="{ row }">
        <div class="flex items-center gap-1 justify-end">
          <router-link :to="`/exams/${row.id}/edit`" @click.stop class="p-1.5 rounded-lg hover:bg-surface-100 dark:hover:bg-surface-700 text-surface-400 hover:text-primary-500 transition-colors">
            <PencilIcon class="w-4 h-4" />
          </router-link>
          <button @click.stop="confirmDelete(row)" class="p-1.5 rounded-lg hover:bg-surface-100 dark:hover:bg-surface-700 text-surface-400 hover:text-danger transition-colors">
            <TrashIcon class="w-4 h-4" />
          </button>
        </div>
      </template>
    </DataTable>

    <Modal v-model="showDeleteModal" title="Delete Exam">
      <p class="text-sm text-surface-600 dark:text-surface-400">Are you sure you want to delete <span class="font-semibold text-surface-900 dark:text-white">{{ deleteTarget?.title }}</span>? This action cannot be undone.</p>
      <template #footer>
        <button @click="showDeleteModal = false" class="px-4 py-2 text-sm font-medium rounded-xl border border-surface-200 dark:border-surface-700 text-surface-600 dark:text-surface-400 hover:bg-surface-50 dark:hover:bg-surface-800 transition-all">Cancel</button>
        <button @click="deleteExam" class="px-4 py-2 text-sm font-medium rounded-xl bg-danger text-white hover:shadow-lg hover:shadow-danger/25 transition-all">Delete</button>
      </template>
    </Modal>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import PageHeader from '@/components/ui/PageHeader.vue'
import DataTable from '@/components/ui/DataTable.vue'
import Modal from '@/components/ui/Modal.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { getExams, deleteExam as deleteExamApi } from '@/services/examService'
import { getSubjects } from '@/services/subjectService'
import { getClasses } from '@/services/classService'
import { PlusIcon, PencilIcon, TrashIcon } from '@heroicons/vue/24/outline'

const router = useRouter()
const showDeleteModal = ref(false)
const deleteTarget = ref(null)
const examList = ref([])
const loading = ref(false)
const subjectMap = ref({})
const classMap = ref({})

onMounted(async () => {
  loading.value = true
  try {
    const [examsRes, subjectsRes, classesRes] = await Promise.all([getExams(), getSubjects(), getClasses()])
    examList.value = examsRes.data
    const sMap = {}
    subjectsRes.data.forEach(s => { sMap[s.id] = s.name })
    subjectMap.value = sMap
    const cMap = {}
    classesRes.data.forEach(c => { cMap[c.id] = c.name })
    classMap.value = cMap
  } finally {
    loading.value = false
  }
})

const enrichedExams = computed(() =>
  examList.value.map(e => ({
    ...e,
    subject: subjectMap.value[e.subjectId] || 'Unknown',
    class: classMap.value[e.classId] || 'Unknown',
  }))
)

const columns = [
  { key: 'title', label: 'Title', type: 'custom', sortable: true },
  { key: 'subject', label: 'Subject', sortable: true },
  { key: 'class', label: 'Class', sortable: true },
  { key: 'date', label: 'Date', type: 'date', sortable: true },
  { key: 'duration', label: 'Time', type: 'custom', sortable: false },
  { key: 'totalMarks', label: 'Max Marks', sortable: true },
  { key: 'status', label: 'Status', type: 'custom', sortable: true },
]

function viewExam(row) {
  router.push(`/exams/${row.id}/edit`)
}

function confirmDelete(row) {
  deleteTarget.value = row
  showDeleteModal.value = true
}

async function deleteExam() {
  if (deleteTarget.value) {
    try {
      await deleteExamApi(deleteTarget.value.id)
      examList.value = examList.value.filter(e => e.id !== deleteTarget.value.id)
    } finally {
      showDeleteModal.value = false
      deleteTarget.value = null
    }
  }
}
</script>
