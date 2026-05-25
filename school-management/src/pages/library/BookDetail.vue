<template>
  <div class="animate-fadeIn" v-if="book">
    <div class="flex items-center gap-3 mb-6">
      <button @click="router.back()" class="p-2 rounded-xl hover:bg-surface-100 dark:hover:bg-surface-800 text-surface-500 transition-colors">
        <ArrowLeftIcon class="w-5 h-5" />
      </button>
      <PageHeader :title="book.title" subtitle="Book Details" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <div class="lg:col-span-2 space-y-6">
        <!-- Book cover + quick info -->
        <div class="glass rounded-2xl p-6 border border-surface-200/50 dark:border-surface-700/30 flex gap-6">
          <div class="w-32 h-44 rounded-xl flex-shrink-0 flex items-center justify-center" :class="coverGradient(book.category)">
            <BookOpenIcon class="w-10 h-10 text-white/40" />
          </div>
          <div class="flex-1">
            <h2 class="text-xl font-bold text-surface-900 dark:text-white">{{ book.title }}</h2>
            <p class="text-sm text-surface-400 mt-1">by {{ book.author }}</p>
            <div class="flex flex-wrap gap-4 mt-4">
              <div>
                <p class="text-xs text-surface-400">ISBN</p>
                <p class="text-sm font-medium text-surface-900 dark:text-white font-mono">{{ book.isbn }}</p>
              </div>
              <div>
                <p class="text-xs text-surface-400">Publisher</p>
                <p class="text-sm font-medium text-surface-900 dark:text-white">{{ book.publisher }}</p>
              </div>
              <div>
                <p class="text-xs text-surface-400">Year</p>
                <p class="text-sm font-medium text-surface-900 dark:text-white">{{ book.year }}</p>
              </div>
              <div>
                <p class="text-xs text-surface-400">Category</p>
                <p class="text-sm font-medium text-surface-900 dark:text-white">{{ book.category }}</p>
              </div>
            </div>
            <div class="flex items-center gap-3 mt-4 pt-4 border-t border-surface-200/50 dark:border-surface-700/30">
              <StatusBadge :value="book.status" :dot="true" />
              <span class="text-xs text-surface-400">Shelf: {{ book.shelf }}</span>
              <span class="text-xs" :class="book.availableCopies > 0 ? 'text-success' : 'text-danger'">
                {{ book.availableCopies }}/{{ book.copies }} available
              </span>
            </div>
          </div>
        </div>

        <!-- Borrowing history -->
        <div class="glass rounded-2xl border border-surface-200/50 dark:border-surface-700/30 overflow-hidden">
          <div class="p-4 border-b border-surface-200/50 dark:border-surface-700/30 flex items-center justify-between">
            <h3 class="text-sm font-bold text-surface-900 dark:text-white">Borrowing History</h3>
            <span class="text-xs text-surface-400">{{ borrowHistory.length }} records</span>
          </div>
          <div class="overflow-x-auto scrollbar-thin">
            <table class="w-full">
              <thead>
                <tr class="border-b border-surface-200/50 dark:border-surface-700/30 bg-surface-50/50 dark:bg-surface-800/30">
                  <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-surface-500">Borrower</th>
                  <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-surface-500">Borrowed</th>
                  <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-surface-500">Due</th>
                  <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-surface-500">Returned</th>
                  <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-surface-500">Status</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-surface-200/50 dark:divide-surface-700/30">
                <tr v-for="record in borrowHistory" :key="record.id" class="hover:bg-surface-50/50 dark:hover:bg-surface-800/30 transition-colors">
                  <td class="px-4 py-3">
                    <div class="flex items-center gap-2">
                      <div class="w-7 h-7 rounded-full gradient-primary flex items-center justify-center text-white text-[10px] font-bold">{{ getInitials(record.borrower) }}</div>
                      <span class="text-sm font-medium text-surface-900 dark:text-white">{{ record.borrower }}</span>
                    </div>
                  </td>
                  <td class="px-4 py-3 text-sm text-surface-500">{{ formatDate(record.borrowedDate) }}</td>
                  <td class="px-4 py-3 text-sm text-surface-500">{{ formatDate(record.dueDate) }}</td>
                  <td class="px-4 py-3 text-sm text-surface-500">{{ record.returnedDate ? formatDate(record.returnedDate) : '&mdash;' }}</td>
                  <td class="px-4 py-3"><StatusBadge :value="record.status" :dot="true" /></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Sidebar -->
      <div class="space-y-6">
        <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
          <h3 class="text-sm font-bold text-surface-900 dark:text-white mb-4">Availability</h3>
          <div class="space-y-3">
            <div class="flex items-center justify-between">
              <span class="text-sm text-surface-500">Total Copies</span>
              <span class="text-sm font-bold text-surface-900 dark:text-white">{{ book.copies }}</span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-sm text-surface-500">Available</span>
              <span class="text-sm font-bold text-success">{{ book.availableCopies }}</span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-sm text-surface-500">Borrowed</span>
              <span class="text-sm font-bold text-warning">{{ book.copies - book.availableCopies }}</span>
            </div>
            <div class="w-full bg-surface-200 dark:bg-surface-700 rounded-full h-2 mt-2">
              <div class="h-2 rounded-full bg-success transition-all duration-500" :style="{ width: `${(book.availableCopies / book.copies) * 100}%` }"></div>
            </div>
          </div>
        </div>
        <div class="glass rounded-2xl p-5 border border-surface-200/50 dark:border-surface-700/30">
          <h3 class="text-sm font-bold text-surface-900 dark:text-white mb-4">Actions</h3>
          <div class="space-y-3">
            <button :disabled="book.availableCopies <= 0" class="w-full px-4 py-2.5 gradient-primary text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
              <ArrowRightEndOnRectangleIcon class="w-4 h-4" />
              Check Out
            </button>
            <button class="w-full px-4 py-2.5 glass border border-surface-200/50 dark:border-surface-700/30 text-sm font-semibold rounded-xl hover:bg-surface-100 dark:hover:bg-surface-800 transition-all flex items-center justify-center gap-2">
              <ArrowLeftEndOnRectangleIcon class="w-4 h-4" />
              Check In
            </button>
            <button class="w-full px-4 py-2.5 glass border border-surface-200/50 dark:border-surface-700/30 text-sm font-semibold rounded-xl hover:bg-surface-100 dark:hover:bg-surface-800 transition-all flex items-center justify-center gap-2">
              <PencilSquareIcon class="w-4 h-4" />
              Edit Book
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div v-else class="flex items-center justify-center py-20">
    <div class="glass rounded-2xl p-8 text-center border border-surface-200/50 dark:border-surface-700/30">
      <BookOpenIcon class="w-12 h-12 mx-auto text-surface-300 dark:text-surface-600 mb-3" />
      <p class="text-sm font-medium text-surface-500">Book not found</p>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import PageHeader from '@/components/ui/PageHeader.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { ArrowLeftIcon, BookOpenIcon, ArrowRightEndOnRectangleIcon, ArrowLeftEndOnRectangleIcon, PencilSquareIcon } from '@heroicons/vue/24/outline'
import { formatDate, getInitials } from '@/utils/formatters'
import { getBook } from '@/services/libraryService'

const route = useRoute()
const router = useRouter()
const book = ref(null)
const loading = ref(false)

onMounted(async () => {
  loading.value = true
  try {
    const res = await getBook(Number(route.params.id))
    book.value = res.data || null
  } finally {
    loading.value = false
  }
})

const borrowHistory = ref([
  { id: 1, borrower: 'Alice Johnson', borrowedDate: '2025-03-15', dueDate: '2025-04-15', returnedDate: '2025-04-10', status: 'returned' },
  { id: 2, borrower: 'Bob Williams', borrowedDate: '2025-03-20', dueDate: '2025-04-20', returnedDate: null, status: 'borrowed' },
  { id: 3, borrower: 'Charlie Brown', borrowedDate: '2025-02-10', dueDate: '2025-03-10', returnedDate: '2025-03-08', status: 'returned' },
  { id: 4, borrower: 'Diana Ross', borrowedDate: '2025-04-01', dueDate: '2025-05-01', returnedDate: null, status: 'borrowed' },
  { id: 5, borrower: 'Ethan Hunt', borrowedDate: '2025-01-05', dueDate: '2025-02-05', returnedDate: '2025-01-28', status: 'returned' },
])

function coverGradient(category) {
  const map = {
    Fiction: 'bg-gradient-to-br from-purple-500 to-pink-500',
    Mathematics: 'bg-gradient-to-br from-blue-500 to-cyan-500',
    Science: 'bg-gradient-to-br from-emerald-500 to-teal-500',
    History: 'bg-gradient-to-br from-amber-500 to-orange-500',
    Literature: 'bg-gradient-to-br from-rose-500 to-red-500',
  }
  return map[category] || 'bg-gradient-to-br from-surface-400 to-surface-600'
}
</script>
