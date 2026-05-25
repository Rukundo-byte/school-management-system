import { defineStore } from 'pinia'
import { ref, watch } from 'vue'

export const useThemeStore = defineStore('theme', () => {
  const mode = ref(localStorage.getItem('theme_mode') || 'light')

  function applyTheme() {
    if (mode.value === 'dark') {
      document.documentElement.classList.add('dark')
    } else {
      document.documentElement.classList.remove('dark')
    }
  }

  function setMode(newMode) {
    mode.value = newMode
    localStorage.setItem('theme_mode', newMode)
    applyTheme()
  }

  function toggle() {
    setMode(mode.value === 'light' ? 'dark' : 'light')
  }

  watch(mode, applyTheme, { immediate: true })

  return { mode, setMode, toggle }
})
