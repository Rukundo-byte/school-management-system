import { ref } from 'vue'
import en from './en.json'
import fr from './fr.json'

const messages = { en, fr }
const locale = ref(localStorage.getItem('locale') || 'en')

export function t(key) {
  const keys = key.split('.')
  let value = messages[locale.value]
  for (const k of keys) {
    value = value?.[k]
  }
  return value || key
}

export function setLocale(lang) {
  locale.value = lang
  localStorage.setItem('locale', lang)
}

export function getLocale() {
  return locale.value
}

export function useI18n() {
  return { t, setLocale, getLocale, locale }
}
