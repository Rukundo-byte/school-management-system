import api from './api'

export async function getParents(params = {}) {
  const { data } = await api.get('/parents', { params })
  return data
}

export async function getParent(id) {
  const { data } = await api.get(`/parents/${id}`)
  return data
}

export async function createParent(data) {
  const { data: response } = await api.post('/parents', data)
  return response
}

export async function updateParent(id, data) {
  const { data: response } = await api.put(`/parents/${id}`, data)
  return response
}

export async function deleteParent(id) {
  const { data } = await api.delete(`/parents/${id}`)
  return data
}
