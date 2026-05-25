import { computed } from 'vue'
import { useThemeStore } from '@/stores/themeStore'

export function useTheme() {
  const store = useThemeStore()

  const isDark = computed(() => store.mode === 'dark')
  const isLight = computed(() => store.mode === 'light')

  function toggle() {
    store.toggle()
  }

  function setLight() {
    store.setMode('light')
  }

  function setDark() {
    store.setMode('dark')
  }

  return {
    mode: computed(() => store.mode),
    isDark,
    isLight,
    toggle,
    setLight,
    setDark,
  }
}
