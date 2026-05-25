<template>
  <div class="animate-fadeIn">
    <PageHeader title="Parents" subtitle="School Administration">
      <button @click="openAddModal" class="flex items-center gap-2 px-4 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all duration-300">
        <PlusIcon class="w-4 h-4" />
        Add Parent
      </button>
    </PageHeader>

    <DataTable
      :columns="columns"
      :data="parents"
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
      <template #actions-cell="{ row }">
        <button @click.stop="openEditModal(row)" class="p-1.5 rounded-lg hover:bg-surface-100 dark:hover:bg-surface-700 text-surface-400 hover:text-primary-500 transition-colors">
          <PencilIcon class="w-4 h-4" />
        </button>
        <button @click.stop="confirmDelete(row)" class="p-1.5 rounded-lg hover:bg-surface-100 dark:hover:bg-surface-700 text-surface-400 hover:text-danger transition-colors">
          <TrashIcon class="w-4 h-4" />
        </button>
      </template>
    </DataTable>

    <Modal v-model="showModal" :title="isEditing ? 'Edit Parent' : 'Add Parent'">
      <form @submit.prevent="saveParent" class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <FormInput v-model="form.firstName" label="First Name *" placeholder="Enter first name" :error="errors.firstName" />
          <FormInput v-model="form.lastName" label="Last Name *" placeholder="Enter last name" :error="errors.lastName" />
        </div>
        <div class="grid grid-cols-2 gap-4">
          <FormInput v-model="form.email" label="Email" type="email" placeholder="Enter email" />
          <FormInput v-model="form.phone" label="Phone" placeholder="Enter phone" />
        </div>
        <FormInput v-model="form.occupation" label="Occupation" placeholder="Enter occupation" />
        <FormInput v-model="form.address" label="Address" placeholder="Enter address" />
        <SelectDropdown v-model="form.status" label="Status" :options="statusOptions" />
        <div class="flex items-center gap-3 pt-4 border-t border-surface-200/50 dark:border-surface-700/30">
          <button type="submit" class="px-6 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all">
            {{ isEditing ? 'Update' : 'Add' }} Parent
          </button>
          <button type="button" @click="showModal = false" class="px-6 py-2.5 text-sm font-medium text-surface-600 dark:text-surface-400 hover:bg-surface-100 dark:hover:bg-surface-800 rounded-xl transition-colors">Cancel</button>
        </div>
      </form>
    </Modal>

    <Modal v-model="showDeleteModal" title="Delete Parent">
      <p class="text-sm text-surface-600 dark:text-surface-400">Are you sure you want to delete {{ selectedParent?.firstName }} {{ selectedParent?.lastName }}? This action cannot be undone.</p>
      <template #footer>
        <button @click="showDeleteModal = false" class="px-4 py-2 text-sm font-medium text-surface-600 dark:text-surface-400 hover:bg-surface-100 dark:hover:bg-surface-800 rounded-xl transition-colors">Cancel</button>
        <button @click="handleDelete" class="px-4 py-2 text-sm font-medium text-white bg-danger rounded-xl hover:bg-danger/90 transition-colors">Delete</button>
      </template>
    </Modal>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import PageHeader from '@/components/ui/PageHeader.vue'
import DataTable from '@/components/ui/DataTable.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import FormInput from '@/components/ui/FormInput.vue'
import SelectDropdown from '@/components/ui/SelectDropdown.vue'
import Modal from '@/components/ui/Modal.vue'
import { getParents, createParent, updateParent, deleteParent } from '@/services/parentService'
import { PlusIcon, PencilIcon, TrashIcon } from '@heroicons/vue/24/outline'

const parents = ref([])
const loading = ref(false)
const showModal = ref(false)
const showDeleteModal = ref(false)
const isEditing = ref(false)
const selectedParent = ref(null)

const form = reactive({
  firstName: '', lastName: '', email: '', phone: '',
  occupation: '', address: '', status: 'active',
})
const errors = reactive({ firstName: '', lastName: '' })

const statusOptions = [
  { label: 'Active', value: 'active' },
  { label: 'Inactive', value: 'inactive' },
]

const columns = [
  { key: 'firstName', label: 'Name', type: 'avatar', sortable: true },
  { key: 'email', label: 'Email', sortable: true },
  { key: 'phone', label: 'Phone' },
  { key: 'occupation', label: 'Occupation' },
  { key: 'status', label: 'Status', sortable: true },
]

async function fetchParents() {
  loading.value = true
  try {
    const res = await getParents()
    parents.value = res.data || []
  } finally {
    loading.value = false
  }
}

function resetForm() {
  Object.assign(form, { firstName: '', lastName: '', email: '', phone: '', occupation: '', address: '', status: 'active' })
  Object.assign(errors, { firstName: '', lastName: '' })
  isEditing.value = false
}

function openAddModal() {
  resetForm()
  showModal.value = true
}

function openEditModal(parent) {
  isEditing.value = true
  selectedParent.value = parent
  Object.assign(form, { firstName: parent.firstName, lastName: parent.lastName, email: parent.email || '', phone: parent.phone || '', occupation: parent.occupation || '', address: parent.address || '', status: parent.status })
  showModal.value = true
}

function validate() {
  let valid = true
  if (!form.firstName) { errors.firstName = 'First name is required'; valid = false } else { errors.firstName = '' }
  if (!form.lastName) { errors.lastName = 'Last name is required'; valid = false } else { errors.lastName = '' }
  return valid
}

async function saveParent() {
  if (!validate()) return
  try {
    if (isEditing.value && selectedParent.value) {
      await updateParent(selectedParent.value.id, form)
    } else {
      await createParent(form)
    }
    showModal.value = false
    await fetchParents()
  } catch (err) {
    console.error('Failed to save parent:', err)
  }
}

function confirmDelete(parent) {
  selectedParent.value = parent
  showDeleteModal.value = true
}

async function handleDelete() {
  try {
    await deleteParent(selectedParent.value.id)
    showDeleteModal.value = false
    await fetchParents()
  } catch (err) {
    console.error('Failed to delete parent:', err)
  }
}

onMounted(fetchParents)
</script>
