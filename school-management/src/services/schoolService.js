import api from './api'

export async function getSchools(params = {}) {
  const { data } = await api.get('/schools', { params })
  return data
}

export async function getSchool(id) {
  const { data } = await api.get(`/schools/${id}`)
  return data
}

export async function createSchool(data) {
  const { data: response } = await api.post('/schools', data)
  return response
}

export async function updateSchool(id, data) {
  const { data: response } = await api.put(`/schools/${id}`, data)
  return response
}

export async function deleteSchool(id) {
  const { data } = await api.delete(`/schools/${id}`)
  return data
}
