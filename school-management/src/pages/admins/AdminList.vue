<template>
  <div class="animate-fadeIn">
    <PageHeader title="School Administrators" subtitle="Manage school admin accounts">
      <button @click="openAddModal" class="flex items-center gap-2 px-4 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all duration-300">
        <PlusIcon class="w-4 h-4" />
        Add Admin
      </button>
    </PageHeader>

    <!-- Stats summary -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
      <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 flex items-center gap-4">
        <div class="w-10 h-10 rounded-xl bg-primary-500/10 flex items-center justify-center">
          <ShieldCheckIcon class="w-5 h-5 text-primary-500" />
        </div>
        <div>
          <p class="text-2xl font-bold text-surface-900 dark:text-white">{{ admins.length }}</p>
          <p class="text-xs text-surface-400">Total Admins</p>
        </div>
      </div>
      <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 flex items-center gap-4">
        <div class="w-10 h-10 rounded-xl bg-success/10 flex items-center justify-center">
          <CheckBadgeIcon class="w-5 h-5 text-success" />
        </div>
        <div>
          <p class="text-2xl font-bold text-success">{{ activeCount }}</p>
          <p class="text-xs text-surface-400">Active</p>
        </div>
      </div>
      <div class="glass rounded-2xl p-4 border border-surface-200/50 dark:border-surface-700/30 flex items-center gap-4">
        <div class="w-10 h-10 rounded-xl bg-danger/10 flex items-center justify-center">
          <NoSymbolIcon class="w-5 h-5 text-danger" />
        </div>
        <div>
          <p class="text-2xl font-bold text-danger">{{ inactiveCount }}</p>
          <p class="text-xs text-surface-400">Inactive</p>
        </div>
      </div>
    </div>

    <!-- Admins table -->
    <DataTable
      :columns="columns"
      :data="admins"
      :show-search="true"
      :per-page="8"
    >
      <template #cell-name="{ row }">
        <div class="flex items-center gap-3">
          <div class="w-9 h-9 rounded-full gradient-primary flex items-center justify-center text-white text-xs font-bold">
            {{ (row.firstName[0] + row.lastName[0]).toUpperCase() }}
          </div>
          <div>
            <p class="text-sm font-semibold text-surface-900 dark:text-white">{{ row.firstName }} {{ row.lastName }}</p>
            <p class="text-[10px] text-surface-400">{{ row.email }}</p>
          </div>
        </div>
      </template>
      <template #cell-status="{ value }">
        <StatusBadge :value="value" :dot="true" />
      </template>
      <template #cell-schoolName="{ value }">
        <span class="text-sm text-surface-700 dark:text-surface-300">{{ value || '-' }}</span>
      </template>
      <template #actions-cell="{ row }">
        <button @click.stop="loginAsAdmin(row)" class="p-1.5 rounded-lg hover:bg-surface-100 dark:hover:bg-surface-700 text-surface-400 hover:text-primary-500 transition-colors" title="Login as this admin">
          <ArrowRightOnRectangleIcon class="w-4 h-4" />
        </button>
        <button @click.stop="toggleStatus(row)" class="p-1.5 rounded-lg hover:bg-surface-100 dark:hover:bg-surface-700 text-surface-400 hover:text-primary-500 transition-colors" :title="row.status === 'active' ? 'Deactivate' : 'Activate'">
          <ArrowPathIcon v-if="row.status === 'active'" class="w-4 h-4" />
          <CheckBadgeIcon v-else class="w-4 h-4" />
        </button>
        <button @click.stop="confirmDelete(row)" class="p-1.5 rounded-lg hover:bg-surface-100 dark:hover:bg-surface-700 text-surface-400 hover:text-danger transition-colors" title="Remove Admin">
          <TrashIcon class="w-4 h-4" />
        </button>
      </template>
    </DataTable>

    <!-- Add Admin Modal -->
    <Modal v-model="showModal" :title="isEditing ? 'Edit Admin' : 'Add New Admin'">
      <form @submit.prevent="saveAdmin" class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <FormInput v-model="form.firstName" label="First Name" placeholder="Enter first name" :error="errors.firstName" />
          <FormInput v-model="form.lastName" label="Last Name" placeholder="Enter last name" :error="errors.lastName" />
        </div>
        <FormInput v-model="form.email" label="Email Address" type="email" placeholder="Enter email" :error="errors.email" />
        <FormInput v-model="form.phone" label="Phone Number" placeholder="Enter phone" :error="errors.phone" />
        <FormInput v-model="form.schoolName" label="School Name" placeholder="Enter school name" :error="errors.schoolName" />
        <FormInput v-if="!isEditing" v-model="form.password" label="Password" type="password" placeholder="Set password" :error="errors.password" />
        <SelectDropdown v-model="form.status" label="Status" :options="statusOptions" />
        <div class="flex items-center gap-3 pt-4 border-t border-surface-200/50 dark:border-surface-700/30">
          <button type="submit" class="px-6 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all flex items-center gap-2">
            <PlusIcon v-if="!isEditing" class="w-4 h-4" />
            {{ isEditing ? 'Update Admin' : 'Add Admin' }}
          </button>
          <button type="button" @click="showModal = false" class="px-6 py-2.5 text-sm font-medium text-surface-600 dark:text-surface-400 hover:bg-surface-100 dark:hover:bg-surface-800 rounded-xl transition-colors">Cancel</button>
        </div>
      </form>
    </Modal>

    <!-- Delete Confirmation -->
    <Modal v-model="showDeleteModal" title="Remove Admin">
      <p class="text-sm text-surface-600 dark:text-surface-400">Are you sure you want to remove <span class="font-semibold text-surface-900 dark:text-white">{{ selectedAdmin?.firstName }} {{ selectedAdmin?.lastName }}</span>? They will lose access to the system.</p>
      <template #footer>
        <button @click="showDeleteModal = false" class="px-4 py-2 text-sm font-medium text-surface-600 dark:text-surface-400 hover:bg-surface-100 dark:hover:bg-surface-800 rounded-xl transition-colors">Cancel</button>
        <button @click="handleDelete" class="px-4 py-2 text-sm font-medium text-white bg-danger rounded-xl hover:bg-danger/90 transition-colors">Remove Admin</button>
      </template>
    </Modal>
  </div>
</template>

<script setup>
import { ref, computed, reactive, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'
import PageHeader from '@/components/ui/PageHeader.vue'
import DataTable from '@/components/ui/DataTable.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import FormInput from '@/components/ui/FormInput.vue'
import SelectDropdown from '@/components/ui/SelectDropdown.vue'
import Modal from '@/components/ui/Modal.vue'
import {
  getAdmins, createAdmin, updateAdmin, deleteAdmin, toggleAdminStatus,
} from '@/services/adminService'
import {
  PlusIcon, TrashIcon, ArrowPathIcon, ArrowRightOnRectangleIcon,
  ShieldCheckIcon, CheckBadgeIcon, NoSymbolIcon,
} from '@heroicons/vue/24/outline'

const router = useRouter()
const authStore = useAuthStore()
const admins = ref([])
const loading = ref(true)

const activeCount = computed(() => admins.value.filter(a => a.status === 'active').length)
const inactiveCount = computed(() => admins.value.filter(a => a.status !== 'active').length)

const columns = [
  { key: 'firstName', label: 'Admin', type: 'custom', sortable: true },
  { key: 'schoolName', label: 'School', type: 'custom', sortable: true },
  { key: 'phone', label: 'Phone', sortable: true },
  { key: 'status', label: 'Status', type: 'custom', sortable: true },
  { key: 'createdAt', label: 'Created', type: 'date', sortable: true },
]

const showModal = ref(false)
const showDeleteModal = ref(false)
const isEditing = ref(false)
const selectedAdmin = ref(null)

const form = reactive({
  firstName: '', lastName: '', email: '', phone: '',
  schoolName: '', password: '', status: 'active',
})
const errors = reactive({
  firstName: '', lastName: '', email: '', phone: '',
  schoolName: '', password: '',
})

const statusOptions = [
  { label: 'Active', value: 'active' },
  { label: 'Inactive', value: 'inactive' },
]

async function fetchAdmins() {
  loading.value = true
  try {
    const response = await getAdmins()
    admins.value = response.data || []
  } catch {
    admins.value = []
  } finally {
    loading.value = false
  }
}

function resetForm() {
  Object.assign(form, { firstName: '', lastName: '', email: '', phone: '', schoolName: '', password: '', status: 'active' })
  Object.assign(errors, { firstName: '', lastName: '', email: '', phone: '', schoolName: '', password: '' })
  isEditing.value = false
}

function openAddModal() {
  resetForm()
  showModal.value = true
}

function validate() {
  let valid = true
  const fields = ['firstName', 'lastName', 'email', 'phone', 'schoolName']
  fields.forEach(f => {
    errors[f] = form[f] ? '' : `${f.replace(/([A-Z])/g, ' $1')} is required`
    if (!form[f]) valid = false
  })
  if (!isEditing.value && !form.password) {
    errors.password = 'Password is required'
    valid = false
  }
  if (form.email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email)) {
    errors.email = 'Invalid email format'
    valid = false
  }
  return valid
}

async function saveAdmin() {
  if (!validate()) return
  try {
    if (isEditing.value && selectedAdmin.value) {
      await updateAdmin(selectedAdmin.value.id, {
        firstName: form.firstName, lastName: form.lastName,
        email: form.email, phone: form.phone,
        schoolName: form.schoolName, status: form.status,
      })
    } else {
      await createAdmin({
        firstName: form.firstName,
        lastName: form.lastName,
        email: form.email,
        password: form.password,
        role: 'school_admin',
        phone: form.phone,
        status: form.status,
      })
    }
    showModal.value = false
    await fetchAdmins()
  } catch {
    // handle error
  }
}

function confirmDelete(admin) {
  selectedAdmin.value = admin
  showDeleteModal.value = true
}

async function handleDelete() {
  try {
    await deleteAdmin(selectedAdmin.value.id)
    showDeleteModal.value = false
    await fetchAdmins()
  } catch {
    // handle error
  }
}

async function toggleStatus(admin) {
  try {
    await toggleAdminStatus(admin.id)
    await fetchAdmins()
  } catch {
    // handle error
  }
}

async function loginAsAdmin(admin) {
  const ok = await authStore.impersonateUser(admin.id)
  if (ok) router.push('/dashboard')
}

onMounted(fetchAdmins)
</script>
