export const required = (value) => {
  if (value === null || value === undefined || value === '') {
    return 'This field is required'
  }
  if (typeof value === 'string' && value.trim() === '') {
    return 'This field is required'
  }
  return ''
}

export const email = (value) => {
  if (!value) return ''
  const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
  return pattern.test(value) ? '' : 'Please enter a valid email address'
}

export const minLength = (min) => (value) => {
  if (!value) return ''
  return value.length >= min ? '' : `Minimum ${min} characters required`
}

export const maxLength = (max) => (value) => {
  if (!value) return ''
  return value.length <= max ? '' : `Maximum ${max} characters allowed`
}

export const phone = (value) => {
  if (!value) return ''
  const pattern = /^\+?[\d\s-()]{7,15}$/
  return pattern.test(value) ? '' : 'Please enter a valid phone number'
}

export const numeric = (value) => {
  if (!value) return ''
  return /^\d+$/.test(value) ? '' : 'Please enter numbers only'
}

export const validate = (value, rules) => {
  for (const rule of rules) {
    const error = rule(value)
    if (error) return error
  }
  return ''
}
