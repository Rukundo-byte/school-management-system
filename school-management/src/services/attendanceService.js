import api from './api'

export async function getAttendanceRecords(params = {}) {
  const { data } = await api.get('/attendance', { params })
  return data
}

export async function getAttendance(id) {
  const { data } = await api.get(`/attendance/${id}`)
  return data
}

export async function createAttendance(data) {
  const { data: response } = await api.post('/attendance', data)
  return response
}

export async function updateAttendance(id, data) {
  const { data: response } = await api.put(`/attendance/${id}`, data)
  return response
}

export async function deleteAttendance(id) {
  const { data } = await api.delete(`/attendance/${id}`)
  return data
}

export async function markBulkAttendance(records) {
  const { data } = await api.post('/attendance/bulk', { records })
  return data
}
