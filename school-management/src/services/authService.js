import api from './api'

export async function login(email, password, role = null) {
  const payload = { email, password }
  if (role) payload.role = role
  const { data } = await api.post('/auth/login', payload)
  return data
}

export async function register(data) {
  const { data: response } = await api.post('/auth/register', data)
  return response
}

export async function forgotPassword(email) {
  const { data } = await api.post('/auth/forgot-password', { email })
  return data
}

export async function resetPassword(token, password, passwordConfirmation) {
  const { data } = await api.post('/auth/reset-password', {
    token,
    password,
    password_confirmation: passwordConfirmation,
  })
  return data
}

export async function getCurrentUser() {
  const { data } = await api.get('/auth/user')
  return data
}

export async function impersonate(userId) {
  const { data } = await api.post(`/auth/impersonate/${userId}`)
  return data
}
