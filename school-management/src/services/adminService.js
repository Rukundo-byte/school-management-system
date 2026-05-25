import api from './api'

export async function getAdmins(params = {}) {
  const { data } = await api.get('/admins', { params })
  return data
}

export async function createAdmin(data) {
  const { data: response } = await api.post('/admins', data)
  return response
}

export async function updateAdmin(id, data) {
  const { data: response } = await api.put(`/admins/${id}`, data)
  return response
}

export async function deleteAdmin(id) {
  const { data } = await api.delete(`/admins/${id}`)
  return data
}

export async function toggleAdminStatus(id) {
  const { data } = await api.patch(`/admins/${id}/toggle-status`)
  return data
}
