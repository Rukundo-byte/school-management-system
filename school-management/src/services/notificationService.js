import api from './api'

export async function getNotifications(params = {}) {
  const { data } = await api.get('/notifications', { params })
  return data
}

export async function getNotification(id) {
  const { data } = await api.get(`/notifications/${id}`)
  return data
}

export async function createNotification(data) {
  const { data: response } = await api.post('/notifications', data)
  return response
}

export async function markNotificationAsRead(id) {
  const { data } = await api.post(`/notifications/${id}/read`)
  return data
}

export async function markAllNotificationsAsRead() {
  const { data } = await api.post('/notifications/mark-all-read')
  return data
}

export async function deleteNotification(id) {
  const { data } = await api.delete(`/notifications/${id}`)
  return data
}
