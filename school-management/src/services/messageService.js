import api from './api'

export async function getMessages(params = {}) {
  const { data } = await api.get('/messages', { params })
  return data
}

export async function getMessage(id) {
  const { data } = await api.get(`/messages/${id}`)
  return data
}

export async function sendMessage(data) {
  const { data: response } = await api.post('/messages', data)
  return response
}

export async function markAsRead(id) {
  const { data } = await api.post(`/messages/${id}/read`)
  return data
}

export async function deleteMessage(id) {
  const { data } = await api.delete(`/messages/${id}`)
  return data
}
