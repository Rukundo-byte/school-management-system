import api from './api'

export async function getSubjects(params = {}) {
  const { data } = await api.get('/subjects', { params })
  return data
}

export async function getSubject(id) {
  const { data } = await api.get(`/subjects/${id}`)
  return data
}

export async function createSubject(data) {
  const { data: response } = await api.post('/subjects', data)
  return response
}

export async function updateSubject(id, data) {
  const { data: response } = await api.put(`/subjects/${id}`, data)
  return response
}

export async function deleteSubject(id) {
  const { data } = await api.delete(`/subjects/${id}`)
  return data
}
