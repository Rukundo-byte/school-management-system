<template>
  <div class="glass rounded-2xl border border-surface-200/50 dark:border-surface-700/30 overflow-hidden">
    <div v-if="$slots.header || showSearch || showFilters" class="p-4 border-b border-surface-200/50 dark:border-surface-700/30">
      <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between">
        <div class="flex items-center gap-3 flex-1">
          <div v-if="showSearch" class="relative flex-1 max-w-xs">
            <MagnifyingGlassIcon class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" />
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Search..."
              class="w-full pl-9 pr-3 py-2 text-sm rounded-xl border border-surface-200 dark:border-surface-700 bg-white dark:bg-surface-800 text-surface-900 dark:text-white placeholder-surface-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 transition-all"
            />
          </div>
          <slot name="filters" />
        </div>
        <div class="flex items-center gap-2">
          <slot name="actions" />
        </div>
      </div>
    </div>

    <div class="overflow-x-auto scrollbar-thin">
      <table class="w-full">
        <thead>
          <tr class="border-b border-surface-200/50 dark:border-surface-700/30 bg-surface-50/50 dark:bg-surface-800/30">
            <th
              v-for="col in columns"
              :key="col.key"
              @click="col.sortable !== false && toggleSort(col.key)"
              :class="[
                'px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-surface-500 dark:text-surface-400',
                col.sortable !== false ? 'cursor-pointer hover:text-surface-700 dark:hover:text-surface-200' : '',
              ]"
            >
              <div class="flex items-center gap-1">
                <span>{{ col.label }}</span>
                <span v-if="sortKey === col.key" class="text-primary-500">
                  <ChevronUpIcon v-if="sortDir === 'asc'" class="w-3 h-3" />
                  <ChevronDownIcon v-else class="w-3 h-3" />
                </span>
              </div>
            </th>
            <th v-if="$slots.actions" class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-surface-500">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-surface-200/50 dark:divide-surface-700/30">
          <tr
            v-for="(row, i) in paginatedData"
            :key="row.id || i"
            @click="$emit('row-click', row)"
            class="hover:bg-surface-50/50 dark:hover:bg-surface-800/30 transition-colors duration-150 cursor-pointer"
          >
            <td v-for="col in columns" :key="col.key" class="px-4 py-3 text-sm">
              <slot :name="`cell-${col.key}`" :row="row" :value="row[col.key]">
                <span v-if="col.type === 'status'" :class="statusClass(row[col.key])" class="px-2.5 py-1 rounded-full text-xs font-medium">
                  {{ row[col.key] }}
                </span>
                <span v-else-if="col.type === 'avatar'" class="flex items-center gap-2">
                  <div class="w-8 h-8 rounded-full gradient-primary flex items-center justify-center text-white text-xs font-bold">
                    {{ getInitials(row[col.key] || `${row.firstName} ${row.lastName}`) }}
                  </div>
                  <span class="font-medium text-surface-900 dark:text-white">{{ row[col.key] || `${row.firstName} ${row.lastName}` }}</span>
                </span>
                <span v-else-if="col.type === 'currency'" class="font-medium">{{ formatCurrency(row[col.key]) }}</span>
                <span v-else-if="col.type === 'date'" class="text-surface-500">{{ formatDate(row[col.key]) }}</span>
                <span v-else>{{ row[col.key] }}</span>
              </slot>
            </td>
            <td v-if="$slots.actions" class="px-4 py-3 text-right" @click.stop>
              <slot name="actions-cell" :row="row" />
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-if="!paginatedData.length" class="py-12 text-center">
      <slot name="empty">
        <div class="flex flex-col items-center gap-2 text-surface-400">
          <InboxArrowDownIcon class="w-10 h-10" />
          <p class="text-sm font-medium">No data found</p>
        </div>
      </slot>
    </div>

    <div v-if="showPagination && totalPages > 1" class="flex items-center justify-between px-4 py-3 border-t border-surface-200/50 dark:border-surface-700/30 bg-surface-50/50 dark:bg-surface-800/30">
      <p class="text-xs text-surface-500">
        Showing {{ ((currentPage - 1) * perPage) + 1 }} to {{ Math.min(currentPage * perPage, totalItems) }} of {{ totalItems }}
      </p>
      <div class="flex items-center gap-1">
        <button @click="currentPage = Math.max(1, currentPage - 1)" :disabled="currentPage === 1"
          class="p-1.5 rounded-lg hover:bg-surface-200 dark:hover:bg-surface-700 text-surface-500 disabled:opacity-30 transition-colors">
          <ChevronLeftIcon class="w-4 h-4" />
        </button>
        <template v-for="p in visiblePages" :key="p">
          <button
            v-if="p === '...'"
            class="px-2 py-1 text-xs text-surface-400"
          >...</button>
          <button
            v-else
            @click="currentPage = p"
            :class="[
              'px-2.5 py-1 text-xs font-medium rounded-lg transition-all',
              p === currentPage ? 'bg-primary-500 text-white shadow-sm' : 'text-surface-600 dark:text-surface-400 hover:bg-surface-200 dark:hover:bg-surface-700',
            ]"
          >{{ p }}</button>
        </template>
        <button @click="currentPage = Math.min(totalPages, currentPage + 1)" :disabled="currentPage === totalPages"
          class="p-1.5 rounded-lg hover:bg-surface-200 dark:hover:bg-surface-700 text-surface-500 disabled:opacity-30 transition-colors">
          <ChevronRightIcon class="w-4 h-4" />
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import { MagnifyingGlassIcon, ChevronUpIcon, ChevronDownIcon, ChevronLeftIcon, ChevronRightIcon, InboxArrowDownIcon } from '@heroicons/vue/24/outline'
import { formatCurrency, formatDate, getInitials as getInitialsUtil } from '@/utils/formatters'

const props = defineProps({
  columns: { type: Array, required: true },
  data: { type: Array, default: () => [] },
  showSearch: { type: Boolean, default: true },
  showFilters: { type: Boolean, default: false },
  showPagination: { type: Boolean, default: true },
  perPage: { type: Number, default: 10 },
})

defineEmits(['row-click'])

const searchQuery = ref('')
const sortKey = ref('')
const sortDir = ref('asc')
const currentPage = ref(1)

const filteredData = computed(() => {
  let result = [...props.data]
  if (searchQuery.value) {
    const q = searchQuery.value.toLowerCase()
    result = result.filter(row =>
      Object.values(row).some(v =>
        String(v || '').toLowerCase().includes(q)
      )
    )
  }
  if (sortKey.value) {
    result.sort((a, b) => {
      const aVal = a[sortKey.value]
      const bVal = b[sortKey.value]
      if (typeof aVal === 'string') {
        return sortDir.value === 'asc'
          ? aVal.localeCompare(bVal)
          : bVal.localeCompare(aVal)
      }
      return sortDir.value === 'asc' ? aVal - bVal : bVal - aVal
    })
  }
  return result
})

const totalItems = computed(() => filteredData.value.length)
const totalPages = computed(() => Math.ceil(totalItems.value / props.perPage))

const paginatedData = computed(() => {
  const start = (currentPage.value - 1) * props.perPage
  return filteredData.value.slice(start, start + props.perPage)
})

const visiblePages = computed(() => {
  const pages = []
  const total = totalPages.value
  const current = currentPage.value
  if (total <= 7) {
    for (let i = 1; i <= total; i++) pages.push(i)
  } else {
    pages.push(1)
    if (current > 3) pages.push('...')
    for (let i = Math.max(2, current - 1); i <= Math.min(total - 1, current + 1); i++) pages.push(i)
    if (current < total - 2) pages.push('...')
    pages.push(total)
  }
  return pages
})

function toggleSort(key) {
  if (sortKey.value === key) {
    sortDir.value = sortDir.value === 'asc' ? 'desc' : 'asc'
  } else {
    sortKey.value = key
    sortDir.value = 'asc'
  }
}

function statusClass(value) {
  const map = {
    active: 'bg-success/10 text-success',
    inactive: 'bg-surface-100 dark:bg-surface-700 text-surface-500',
    pending: 'bg-warning/10 text-warning',
    paid: 'bg-success/10 text-success',
    overdue: 'bg-danger/10 text-danger',
    present: 'bg-success/10 text-success',
    absent: 'bg-danger/10 text-danger',
    late: 'bg-warning/10 text-warning',
    available: 'bg-success/10 text-success',
    borrowed: 'bg-info/10 text-info',
    male: 'bg-info/10 text-info',
    female: 'bg-danger/10 text-danger',
  }
  return map[value?.toLowerCase()] || 'bg-surface-100 dark:bg-surface-700 text-surface-500'
}

function getInitials(name) {
  return getInitialsUtil(name)
}

watch(searchQuery, () => { currentPage.value = 1 })
</script>
