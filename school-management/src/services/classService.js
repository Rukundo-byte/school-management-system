import api from './api'

export async function getClasses(params = {}) {
  const { data } = await api.get('/classes', { params })
  return data
}

export async function getClass(id) {
  const { data } = await api.get(`/classes/${id}`)
  return data
}

export async function createClass(data) {
  const { data: response } = await api.post('/classes', data)
  return response
}

export async function updateClass(id, data) {
  const { data: response } = await api.put(`/classes/${id}`, data)
  return response
}

export async function deleteClass(id) {
  const { data } = await api.delete(`/classes/${id}`)
  return data
}
