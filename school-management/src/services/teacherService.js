import api from './api'

export async function getTeachers(params = {}) {
  const { data } = await api.get('/teachers', { params })
  return data
}

export async function getTeacher(id) {
  const { data } = await api.get(`/teachers/${id}`)
  return data
}

export async function createTeacher(data) {
  const { data: response } = await api.post('/teachers', data)
  return response
}

export async function updateTeacher(id, data) {
  const { data: response } = await api.put(`/teachers/${id}`, data)
  return response
}

export async function deleteTeacher(id) {
  const { data } = await api.delete(`/teachers/${id}`)
  return data
}
