<template>
  <div class="animate-fadeIn">
    <PageHeader title="Library" subtitle="Browse &amp; manage books" />

    <!-- Search bar -->
    <div class="relative mb-6">
      <MagnifyingGlassIcon class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-surface-400" />
      <input
        v-model="searchQuery"
        type="text"
        placeholder="Search by title, author, or ISBN..."
        class="w-full pl-12 pr-4 py-3 text-sm rounded-2xl glass border border-surface-200/50 dark:border-surface-700/30 text-surface-900 dark:text-white placeholder-surface-400 focus:outline-none focus:ring-2 focus:ring-primary-500/30 transition-all"
      />
    </div>

    <!-- Filter tabs -->
    <div class="flex gap-2 mb-6 overflow-x-auto pb-2 scrollbar-thin">
      <button
        v-for="tab in filterTabs"
        :key="tab"
        @click="selectedFilter = tab"
        :class="[
          'px-5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 whitespace-nowrap',
          selectedFilter === tab
            ? 'gradient-primary text-white shadow-md'
            : 'glass border border-surface-200/50 dark:border-surface-700/30 text-surface-600 dark:text-surface-400 hover:bg-surface-100 dark:hover:bg-surface-800'
        ]"
      >{{ tab.label }}</button>
    </div>

    <!-- Book grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
      <div
        v-for="book in filteredBooks"
        :key="book.id"
        @click="viewBook(book)"
        class="glass rounded-2xl border border-surface-200/50 dark:border-surface-700/30 overflow-hidden card-hover cursor-pointer animate-fadeIn"
      >
        <!-- Cover placeholder -->
        <div class="h-40 relative" :class="coverGradient(book.category)">
          <div class="absolute inset-0 flex items-center justify-center">
            <BookOpenIcon class="w-12 h-12 text-white/40" />
          </div>
          <div class="absolute top-3 right-3">
            <StatusBadge :value="book.status" :dot="true" />
          </div>
        </div>
        <div class="p-4">
          <h4 class="text-sm font-bold text-surface-900 dark:text-white truncate">{{ book.title }}</h4>
          <p class="text-xs text-surface-400 mt-1">{{ book.author }}</p>
          <p class="text-[10px] text-surface-500 dark:text-surface-500 mt-1 font-mono">{{ book.isbn }}</p>
          <div class="flex items-center justify-between mt-3 pt-3 border-t border-surface-200/50 dark:border-surface-700/30">
            <span class="text-xs text-surface-400">{{ book.category }}</span>
            <span class="text-xs font-medium" :class="book.availableCopies > 0 ? 'text-success' : 'text-danger'">{{ book.availableCopies }}/{{ book.copies }} available</span>
          </div>
        </div>
      </div>
    </div>

    <div v-if="!filteredBooks.length" class="glass rounded-2xl p-12 text-center border border-surface-200/50 dark:border-surface-700/30 mt-6">
      <BookOpenIcon class="w-12 h-12 mx-auto text-surface-300 dark:text-surface-600 mb-3" />
      <p class="text-sm font-medium text-surface-500">No books found</p>
      <p class="text-xs text-surface-400 mt-1">Try adjusting your search or filter</p>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import PageHeader from '@/components/ui/PageHeader.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { MagnifyingGlassIcon, BookOpenIcon } from '@heroicons/vue/24/outline'
import { getBooks } from '@/services/libraryService'

const router = useRouter()
const searchQuery = ref('')
const selectedFilter = ref('All')
const loading = ref(false)
const booksData = ref([])

onMounted(async () => {
  loading.value = true
  try {
    const res = await getBooks()
    booksData.value = res.data
  } finally {
    loading.value = false
  }
})

const filterTabs = [
  { label: 'All Books', value: 'All' },
  { label: 'Available', value: 'available' },
  { label: 'Borrowed', value: 'borrowed' },
  { label: 'Overdue', value: 'overdue' },
]

const filteredBooks = computed(() => {
  let result = [...booksData.value]
  if (searchQuery.value) {
    const q = searchQuery.value.toLowerCase()
    result = result.filter(b =>
      b.title.toLowerCase().includes(q) ||
      b.author.toLowerCase().includes(q) ||
      b.isbn.toLowerCase().includes(q)
    )
  }
  if (selectedFilter.value !== 'All') {
    result = result.filter(b => b.status === selectedFilter.value)
  }
  return result
})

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

function viewBook(book) {
  router.push(`/library/${book.id}`)
}
</script>
