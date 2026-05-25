<template>
  <div class="animate-fadeIn h-[calc(100vh-8rem)]">
    <div class="glass rounded-2xl border border-surface-200/50 dark:border-surface-700/30 h-full flex overflow-hidden">
      <!-- Conversations list -->
      <div class="w-80 border-r border-surface-200/50 dark:border-surface-700/30 flex flex-col flex-shrink-0">
        <div class="p-4 border-b border-surface-200/50 dark:border-surface-700/30">
          <div class="relative">
            <MagnifyingGlassIcon class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" />
            <input v-model="searchQuery" type="text" placeholder="Search conversations..." class="w-full pl-9 pr-3 py-2 text-sm rounded-xl bg-surface-100 dark:bg-surface-800 border-0 text-surface-900 dark:text-white placeholder-surface-400 focus:outline-none focus:ring-2 focus:ring-primary-500/30">
          </div>
        </div>
        <div class="flex-1 overflow-y-auto scrollbar-thin">
          <div
            v-for="conv in filteredConversations"
            :key="conv.id"
            @click="selectedConversation = conv"
            :class="[
              'flex items-center gap-3 p-3 cursor-pointer transition-all duration-150 mx-2 rounded-xl',
              selectedConversation?.id === conv.id
                ? 'bg-primary-50 dark:bg-primary-500/10'
                : 'hover:bg-surface-50 dark:hover:bg-surface-800/30'
            ]"
          >
            <div class="relative flex-shrink-0">
              <div class="w-10 h-10 rounded-full gradient-primary flex items-center justify-center text-white text-xs font-bold">{{ getInitials(conv.name) }}</div>
              <div v-if="conv.online" class="absolute bottom-0 right-0 w-3 h-3 bg-success rounded-full ring-2 ring-white dark:ring-surface-900"></div>
            </div>
            <div class="flex-1 min-w-0">
              <div class="flex items-center justify-between">
                <h4 class="text-sm font-semibold text-surface-900 dark:text-white truncate">{{ conv.name }}</h4>
                <span class="text-[10px] text-surface-400">{{ conv.time }}</span>
              </div>
              <p class="text-xs text-surface-500 dark:text-surface-400 truncate">{{ conv.lastMessage }}</p>
            </div>
            <div v-if="conv.unread" class="w-2 h-2 rounded-full bg-primary-500 flex-shrink-0"></div>
          </div>
        </div>
      </div>

      <!-- Chat area -->
      <div class="flex-1 flex flex-col min-w-0">
        <div v-if="selectedConversation" class="flex-1 flex flex-col">
          <div class="p-4 border-b border-surface-200/50 dark:border-surface-700/30 flex items-center justify-between">
            <div class="flex items-center gap-3">
              <div class="w-9 h-9 rounded-full gradient-primary flex items-center justify-center text-white text-xs font-bold">{{ getInitials(selectedConversation.name) }}</div>
              <div>
                <h3 class="text-sm font-semibold text-surface-900 dark:text-white">{{ selectedConversation.name }}</h3>
                <p class="text-[10px]" :class="selectedConversation.online ? 'text-success' : 'text-surface-400'">{{ selectedConversation.online ? 'Online' : 'Offline' }}</p>
              </div>
            </div>
            <div class="flex items-center gap-1">
              <button class="p-2 rounded-lg hover:bg-surface-100 dark:hover:bg-surface-800 text-surface-400 transition-colors"><PhoneIcon class="w-4 h-4" /></button>
              <button class="p-2 rounded-lg hover:bg-surface-100 dark:hover:bg-surface-800 text-surface-400 transition-colors"><VideoCameraIcon class="w-4 h-4" /></button>
            </div>
          </div>
          <div class="flex-1 overflow-y-auto p-4 space-y-3 scrollbar-thin">
            <div v-for="msg in messages" :key="msg.id" class="flex" :class="msg.sender === 'me' ? 'justify-end' : 'justify-start'">
              <div :class="[
                'max-w-[70%] p-3 rounded-2xl text-sm',
                msg.sender === 'me'
                  ? 'gradient-primary text-white rounded-br-md'
                  : 'bg-surface-100 dark:bg-surface-800 text-surface-700 dark:text-surface-300 rounded-bl-md'
              ]">{{ msg.text }}</div>
            </div>
          </div>
          <div class="p-4 border-t border-surface-200/50 dark:border-surface-700/30">
            <div class="flex items-center gap-2">
              <button class="p-2 rounded-lg hover:bg-surface-100 dark:hover:bg-surface-800 text-surface-400 transition-colors"><PaperClipIcon class="w-5 h-5" /></button>
              <input v-model="newMessage" @keyup.enter="sendMessage" type="text" placeholder="Type a message..." class="flex-1 px-4 py-2.5 text-sm rounded-xl bg-surface-100 dark:bg-surface-800 border-0 text-surface-900 dark:text-white placeholder-surface-400 focus:outline-none focus:ring-2 focus:ring-primary-500/30">
              <button @click="sendMessage" class="p-2.5 rounded-xl gradient-primary text-white hover:shadow-lg hover:shadow-primary-500/25 transition-all">
                <PaperAirplaneIcon class="w-5 h-5" />
              </button>
            </div>
          </div>
        </div>
        <div v-else class="flex-1 flex items-center justify-center text-surface-400">
          <div class="text-center">
            <EnvelopeIcon class="w-16 h-16 mx-auto mb-4 opacity-30" />
            <p class="text-sm font-medium">Select a conversation</p>
            <p class="text-xs mt-1">Choose a conversation from the left panel</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { getInitials } from '@/utils/formatters'
import { MagnifyingGlassIcon, PhoneIcon, VideoCameraIcon, PaperClipIcon, PaperAirplaneIcon, EnvelopeIcon } from '@heroicons/vue/24/outline'

const searchQuery = ref('')
const newMessage = ref('')
const selectedConversation = ref(null)

const conversations = ref([
  { id: 1, name: 'Sarah Johnson', role: 'Teacher', lastMessage: 'The assignment is due next Friday', time: '2m ago', online: true, unread: true },
  { id: 2, name: 'Dr. Robert Lee', role: 'Principal', lastMessage: 'Please review the new policy', time: '1h ago', online: true, unread: true },
  { id: 3, name: 'Alice Johnson', role: 'Student', lastMessage: 'Thank you for the feedback!', time: '3h ago', online: false, unread: false },
  { id: 4, name: 'Mike Brown', role: 'Coach', lastMessage: 'Practice tomorrow at 3pm', time: '5h ago', online: false, unread: false },
  { id: 5, name: 'Laura Adams', role: 'Teacher', lastMessage: 'The history project grades are ready', time: '1d ago', online: false, unread: false },
  { id: 6, name: 'Emily Wilson', role: 'Teacher', lastMessage: 'Can we reschedule the meeting?', time: '2d ago', online: false, unread: false },
  { id: 7, name: 'Dr. Maria Garcia', role: 'Teacher', lastMessage: 'Lab results are in', time: '3d ago', online: false, unread: true },
])

const filteredConversations = computed(() => {
  if (!searchQuery.value) return conversations.value
  const q = searchQuery.value.toLowerCase()
  return conversations.value.filter(c => c.name.toLowerCase().includes(q))
})

const messages = ref([
  { id: 1, sender: 'them', text: 'Hello! How can I help you?' },
  { id: 2, sender: 'me', text: 'Hi, I had a question about the upcoming exam.' },
  { id: 3, sender: 'them', text: 'Sure, what would you like to know?' },
  { id: 4, sender: 'me', text: 'Will the exam cover chapters 5-8 or just 5-7?' },
  { id: 5, sender: 'them', text: 'It will cover chapters 5 through 8 inclusive.' },
])

function sendMessage() {
  if (!newMessage.value.trim()) return
  messages.value.push({ id: Date.now(), sender: 'me', text: newMessage.value })
  newMessage.value = ''
}
</script>
