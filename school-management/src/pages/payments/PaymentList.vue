<template>
  <div class="animate-fadeIn">
    <PageHeader title="Payments" subtitle="Payment records and transactions">
      <button @click="showPaymentModal = true" class="flex items-center gap-2 px-4 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all">
        <PlusIcon class="w-4 h-4" />
        Record Payment
      </button>
    </PageHeader>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
      <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30 card-hover stagger-1">
        <div class="flex items-center justify-between mb-3">
          <p class="text-xs font-semibold uppercase tracking-wider text-surface-400">Today's Collections</p>
          <div class="w-8 h-8 rounded-xl bg-primary-500/10 text-primary-500 flex items-center justify-center">
            <CalendarDaysIcon class="w-4 h-4" />
          </div>
        </div>
        <p class="text-2xl font-bold text-surface-900 dark:text-white">{{ formatCurrency(todayCollections) }}</p>
        <p class="text-xs text-surface-400 mt-1">{{ todayCount }} transactions</p>
      </div>
      <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30 card-hover stagger-2">
        <div class="flex items-center justify-between mb-3">
          <p class="text-xs font-semibold uppercase tracking-wider text-surface-400">This Month</p>
          <div class="w-8 h-8 rounded-xl bg-success/10 text-success flex items-center justify-center">
            <ChartBarIcon class="w-4 h-4" />
          </div>
        </div>
        <p class="text-2xl font-bold text-surface-900 dark:text-white">{{ formatCurrency(monthlyCollections) }}</p>
        <p class="text-xs text-surface-400 mt-1">{{ monthCount }} payments</p>
      </div>
      <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30 card-hover stagger-3">
        <div class="flex items-center justify-between mb-3">
          <p class="text-xs font-semibold uppercase tracking-wider text-surface-400">Total Collected</p>
          <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-primary-500 to-purple-500 text-white flex items-center justify-center">
            <BanknotesIcon class="w-4 h-4" />
          </div>
        </div>
        <p class="text-2xl font-bold text-surface-900 dark:text-white">{{ formatCurrency(totalCollected) }}</p>
        <p class="text-xs text-surface-400 mt-1">All time</p>
      </div>
    </div>

    <DataTable :columns="columns" :data="enrichedPayments" :per-page="10">
      <template #cell-studentName="{ row }">
        <div class="flex items-center gap-2">
          <div class="w-7 h-7 rounded-full gradient-primary flex items-center justify-center text-white text-[10px] font-bold">{{ getInitials(row.studentName) }}</div>
          <span class="text-sm font-medium text-surface-900 dark:text-white">{{ row.studentName }}</span>
        </div>
      </template>
      <template #cell-amount="{ row }">
        <span class="text-sm font-semibold text-surface-900 dark:text-white">{{ formatCurrency(row.amount) }}</span>
      </template>
      <template #cell-paymentMethod="{ row }">
        <span class="text-sm text-surface-600 dark:text-surface-400 capitalize">{{ row.paymentMethod?.replace('_', ' ') || '-' }}</span>
      </template>
      <template #cell-status="{ row }">
        <StatusBadge :value="row.status" :dot="true" />
      </template>
      <template #actions-cell="{ row }">
        <button @click.stop="viewReceipt(row)" class="p-1.5 rounded-lg hover:bg-surface-100 dark:hover:bg-surface-700 text-surface-400 hover:text-primary-500 transition-colors">
          <DocumentTextIcon class="w-4 h-4" />
        </button>
      </template>
    </DataTable>

    <Modal v-model="showPaymentModal" title="Record Payment">
      <form @submit.prevent="savePayment" class="space-y-4">
        <div class="space-y-1">
          <label class="block text-xs font-semibold uppercase tracking-wider text-surface-600 dark:text-surface-400">Student</label>
          <select v-model="paymentForm.studentId" class="w-full px-3 py-2.5 text-sm rounded-xl border border-surface-200 dark:border-surface-700 bg-white dark:bg-surface-800 text-surface-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500/30 transition-all">
            <option value="" disabled>Select Student</option>
            <option v-for="s in students" :key="s.id" :value="s.id">{{ s.firstName }} {{ s.lastName }}</option>
          </select>
        </div>
        <div class="grid grid-cols-2 gap-4">
          <FormInput v-model="paymentForm.amount" label="Amount" name="amount" type="number" placeholder="0.00" required />
          <SelectDropdown v-model="paymentForm.paymentMethod" :options="paymentMethodOptions" label="Method" placeholder="Select" required />
        </div>
        <FormInput v-model="paymentForm.transactionId" label="Transaction ID" name="transactionId" placeholder="e.g. TXN001" />
        <FormInput v-model="paymentForm.paidDate" label="Payment Date" name="paidDate" type="date" required />
        <div class="space-y-1">
          <label class="block text-xs font-semibold uppercase tracking-wider text-surface-600 dark:text-surface-400">Remarks</label>
          <textarea v-model="paymentForm.remarks" rows="2" placeholder="Optional notes..." class="w-full px-3 py-2.5 text-sm rounded-xl border border-surface-200 dark:border-surface-700 bg-white dark:bg-surface-800 text-surface-900 dark:text-white placeholder-surface-400 focus:outline-none focus:ring-2 focus:ring-primary-500/30 transition-all resize-none"></textarea>
        </div>
        <div class="flex items-center justify-end gap-3 pt-2">
          <button @click="showPaymentModal = false" type="button" class="px-4 py-2.5 text-sm font-medium rounded-xl border border-surface-200 dark:border-surface-700 text-surface-600 dark:text-surface-400 hover:bg-surface-50 dark:hover:bg-surface-800 transition-all">Cancel</button>
          <button type="submit" class="px-6 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all">Save Payment</button>
        </div>
      </form>
    </Modal>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import PageHeader from '@/components/ui/PageHeader.vue'
import DataTable from '@/components/ui/DataTable.vue'
import Modal from '@/components/ui/Modal.vue'
import FormInput from '@/components/ui/FormInput.vue'
import SelectDropdown from '@/components/ui/SelectDropdown.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { getPayments, createPayment } from '@/services/paymentService'
import { getStudents } from '@/services/studentService'
import { PlusIcon, CalendarDaysIcon, ChartBarIcon, BanknotesIcon, DocumentTextIcon } from '@heroicons/vue/24/outline'
import { formatCurrency, getInitials } from '@/utils/formatters'

const showPaymentModal = ref(false)
const loading = ref(false)
const paymentsData = ref([])
const studentsDataList = ref([])
const students = ref([])

onMounted(async () => {
  loading.value = true
  try {
    const [paymentsRes, studentsRes] = await Promise.all([getPayments(), getStudents()])
    paymentsData.value = paymentsRes.data
    studentsDataList.value = studentsRes.data
    students.value = studentsRes.data
  } finally {
    loading.value = false
  }
})

const paymentForm = ref({
  studentId: '',
  amount: '',
  paymentMethod: '',
  transactionId: '',
  paidDate: '',
  remarks: '',
})

const paymentMethodOptions = [
  { label: 'Cash', value: 'cash' },
  { label: 'Bank Transfer', value: 'bank_transfer' },
  { label: 'Credit Card', value: 'credit_card' },
  { label: 'Debit Card', value: 'debit_card' },
  { label: 'Mobile Money', value: 'mobile_money' },
  { label: 'Check', value: 'check' },
]

const studentMap = computed(() => {
  const map = {}
  studentsDataList.value.forEach(s => { map[s.id] = `${s.firstName} ${s.lastName}` })
  return map
})

const enrichedPayments = computed(() =>
  paymentsData.value.map(p => ({
    ...p,
    studentName: studentMap.value[p.studentId] || 'Unknown',
  }))
)

const todayStr = new Date().toISOString().split('T')[0]
const currentMonth = new Date().getMonth()
const currentYear = new Date().getFullYear()

const todayCollections = computed(() =>
  paymentsData.value.filter(p => p.paidDate === todayStr).reduce((s, p) => s + p.paidAmount, 0)
)

const todayCount = computed(() =>
  paymentsData.value.filter(p => p.paidDate === todayStr).length
)

const monthlyCollections = computed(() =>
  paymentsData.value.filter(p => {
    const d = new Date(p.paidDate)
    return d.getMonth() === currentMonth && d.getFullYear() === currentYear
  }).reduce((s, p) => s + p.paidAmount, 0)
)

const monthCount = computed(() =>
  paymentsData.value.filter(p => {
    const d = new Date(p.paidDate)
    return d.getMonth() === currentMonth && d.getFullYear() === currentYear
  }).length
)

const totalCollected = computed(() =>
  paymentsData.value.reduce((s, p) => s + p.paidAmount, 0)
)

const columns = [
  { key: 'transactionId', label: 'Receipt #', sortable: true },
  { key: 'studentName', label: 'Student', type: 'custom', sortable: true },
  { key: 'amount', label: 'Amount', type: 'custom', sortable: true },
  { key: 'paymentMethod', label: 'Method', type: 'custom', sortable: true },
  { key: 'paidDate', label: 'Date', type: 'date', sortable: true },
  { key: 'status', label: 'Status', type: 'custom', sortable: true },
]

function viewReceipt(row) {
  console.log('View receipt:', row.transactionId)
}

async function savePayment() {
  try {
    await createPayment(paymentForm.value)
    const res = await getPayments()
    paymentsData.value = res.data
    showPaymentModal.value = false
    paymentForm.value = { studentId: '', amount: '', paymentMethod: '', transactionId: '', paidDate: '', remarks: '' }
  } catch (err) {
    console.error('Failed to save payment:', err)
  }
}
</script>
