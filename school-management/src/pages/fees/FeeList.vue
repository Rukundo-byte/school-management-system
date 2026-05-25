<template>
  <div class="animate-fadeIn">
    <PageHeader title="Fees" subtitle="Manage school fees">
      <router-link to="/fees/create" class="flex items-center gap-2 px-4 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all">
        <PlusIcon class="w-4 h-4" />
        Add Fee
      </router-link>
    </PageHeader>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
      <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30 card-hover stagger-1">
        <div class="flex items-center justify-between mb-3">
          <p class="text-xs font-semibold uppercase tracking-wider text-surface-400">Total Collected</p>
          <div class="w-8 h-8 rounded-xl bg-success/10 text-success flex items-center justify-center">
            <BanknotesIcon class="w-4 h-4" />
          </div>
        </div>
        <p class="text-2xl font-bold text-surface-900 dark:text-white">{{ formatCurrency(totalCollected) }}</p>
        <p class="text-xs text-surface-400 mt-1">Across all fee types</p>
      </div>
      <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30 card-hover stagger-2">
        <div class="flex items-center justify-between mb-3">
          <p class="text-xs font-semibold uppercase tracking-wider text-surface-400">Pending</p>
          <div class="w-8 h-8 rounded-xl bg-warning/10 text-warning flex items-center justify-center">
            <ClockIcon class="w-4 h-4" />
          </div>
        </div>
        <p class="text-2xl font-bold text-surface-900 dark:text-white">{{ formatCurrency(totalPending) }}</p>
        <p class="text-xs text-surface-400 mt-1">Awaiting payment</p>
      </div>
      <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30 card-hover stagger-3">
        <div class="flex items-center justify-between mb-3">
          <p class="text-xs font-semibold uppercase tracking-wider text-surface-400">Overdue</p>
          <div class="w-8 h-8 rounded-xl bg-danger/10 text-danger flex items-center justify-center">
            <ExclamationTriangleIcon class="w-4 h-4" />
          </div>
        </div>
        <p class="text-2xl font-bold text-surface-900 dark:text-white">{{ formatCurrency(totalOverdue) }}</p>
        <p class="text-xs text-surface-400 mt-1">Past due date</p>
      </div>
    </div>

    <DataTable :columns="columns" :data="enrichedFees" :per-page="10">
      <template #cell-className="{ row }">
        <span class="text-sm text-surface-700 dark:text-surface-300">{{ row.className }}</span>
      </template>
      <template #cell-amount="{ row }">
        <span class="text-sm font-semibold text-surface-900 dark:text-white">{{ formatCurrency(row.amount) }}</span>
      </template>
      <template #cell-status="{ row }">
        <StatusBadge :value="row.status" :dot="true" />
      </template>
      <template #cell-dueDate="{ row }">
        <span class="text-sm text-surface-600 dark:text-surface-400">{{ row.dueDate || '-' }}</span>
      </template>
      <template #actions-cell="{ row }">
        <button @click.stop="deleteFee(row)" class="p-1.5 rounded-lg hover:bg-surface-100 dark:hover:bg-surface-700 text-surface-400 hover:text-danger transition-colors">
          <TrashIcon class="w-4 h-4" />
        </button>
      </template>
    </DataTable>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import PageHeader from '@/components/ui/PageHeader.vue'
import DataTable from '@/components/ui/DataTable.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { getFees, deleteFee as deleteFeeApi } from '@/services/feeService'
import { getPayments } from '@/services/paymentService'
import { getClasses } from '@/services/classService'
import { PlusIcon, BanknotesIcon, ClockIcon, ExclamationTriangleIcon, TrashIcon } from '@heroicons/vue/24/outline'
import { formatCurrency } from '@/utils/formatters'

const loading = ref(false)
const feesData = ref([])
const paymentsData = ref([])
const classesData = ref([])

onMounted(async () => {
  loading.value = true
  try {
    const [feesRes, paymentsRes, classesRes] = await Promise.all([getFees(), getPayments(), getClasses()])
    feesData.value = feesRes.data
    paymentsData.value = paymentsRes.data
    classesData.value = classesRes.data
  } finally {
    loading.value = false
  }
})

const classMap = computed(() => {
  const map = {}
  classesData.value.forEach(c => { map[c.id] = c.name })
  return map
})

const enrichedFees = computed(() =>
  feesData.value.map(f => ({
    ...f,
    className: classMap.value[f.classId] || 'All Classes',
  }))
)

const totalCollected = computed(() =>
  paymentsData.value.reduce((sum, p) => sum + (p.status === 'paid' ? p.paidAmount : 0), 0)
)

const totalPending = computed(() =>
  paymentsData.value.reduce((sum, p) => sum + (p.status === 'pending' ? p.amount : 0), 0)
)

const totalOverdue = computed(() => {
  const now = new Date()
  return paymentsData.value
    .filter(p => p.status === 'pending' && feesData.value.find(f => f.id === p.feeId && new Date(f.dueDate) < now))
    .reduce((sum, p) => sum + p.amount, 0)
})

const columns = [
  { key: 'name', label: 'Fee Name', sortable: true },
  { key: 'type', label: 'Type', sortable: true },
  { key: 'className', label: 'Class', type: 'custom', sortable: true },
  { key: 'amount', label: 'Amount', type: 'custom', sortable: true },
  { key: 'dueDate', label: 'Due Date', type: 'custom', sortable: true },
  { key: 'status', label: 'Status', type: 'custom', sortable: true },
]

async function deleteFee(row) {
  if (confirm(`Delete ${row.name}?`)) {
    try {
      await deleteFeeApi(row.id)
      feesData.value = feesData.value.filter(f => f.id !== row.id)
    } catch (err) {
      console.error('Failed to delete fee:', err)
    }
  }
}
</script>
