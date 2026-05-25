<template>
  <div class="space-y-1">
    <label v-if="label" :for="name" class="block text-xs font-semibold uppercase tracking-wider text-surface-600 dark:text-surface-400">
      {{ label }} <span v-if="required" class="text-danger">*</span>
    </label>
    <div class="relative">
      <div v-if="$slots.prefix || icon" class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
        <component :is="icon" v-if="icon" class="w-4 h-4 text-surface-400" />
      </div>
      <input
        :id="name"
        :type="showPassword ? 'text' : type"
        :value="modelValue"
        @input="$emit('update:modelValue', $event.target.value)"
        :placeholder="placeholder"
        :class="[
          'w-full px-3 py-2.5 text-sm rounded-xl border transition-all duration-200 bg-white dark:bg-surface-800 text-surface-900 dark:text-white placeholder-surface-400',
          'focus:outline-none focus:ring-2 focus:ring-primary-500/30 focus:border-primary-500',
          error ? 'border-danger/50 focus:ring-danger/30 focus:border-danger' : 'border-surface-200 dark:border-surface-700',
          $slots.prefix || icon ? 'pl-9' : '',
          type === 'password' ? 'pr-10' : '',
          disabled ? 'opacity-50 cursor-not-allowed bg-surface-50 dark:bg-surface-800/50' : '',
        ]"
        :disabled="disabled"
        :autocomplete="autocomplete"
      />
      <button
        v-if="type === 'password'"
        @click="showPassword = !showPassword"
        type="button"
        class="absolute inset-y-0 right-0 flex items-center pr-3 text-surface-400 hover:text-surface-600 dark:hover:text-surface-200"
      >
        <EyeIcon v-if="!showPassword" class="w-4 h-4" />
        <EyeSlashIcon v-else class="w-4 h-4" />
      </button>
    </div>
    <p v-if="error" class="text-xs text-danger mt-1 animate-fadeIn">{{ error }}</p>
    <p v-else-if="hint" class="text-xs text-surface-400 mt-1">{{ hint }}</p>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { EyeIcon, EyeSlashIcon } from '@heroicons/vue/24/outline'

defineProps({
  modelValue: { type: [String, Number], default: '' },
  name: { type: String, default: '' },
  label: { type: String, default: '' },
  type: { type: String, default: 'text' },
  placeholder: { type: String, default: '' },
  required: { type: Boolean, default: false },
  disabled: { type: Boolean, default: false },
  error: { type: String, default: '' },
  hint: { type: String, default: '' },
  icon: { type: Object, default: null },
  autocomplete: { type: String, default: 'off' },
})

defineEmits(['update:modelValue'])

const showPassword = ref(false)
</script>
