import api from './api'

export async function getAssignments(params = {}) {
  const { data } = await api.get('/assignments', { params })
  return data
}

export async function getAssignment(id) {
  const { data } = await api.get(`/assignments/${id}`)
  return data
}

export async function createAssignment(data) {
  const { data: response } = await api.post('/assignments', data)
  return response
}

export async function updateAssignment(id, data) {
  const { data: response } = await api.put(`/assignments/${id}`, data)
  return response
}

export async function deleteAssignment(id) {
  const { data } = await api.delete(`/assignments/${id}`)
  return data
}
