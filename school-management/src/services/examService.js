import api from './api'

export async function getExams(params = {}) {
  const { data } = await api.get('/exams', { params })
  return data
}

export async function getExam(id) {
  const { data } = await api.get(`/exams/${id}`)
  return data
}

export async function createExam(data) {
  const { data: response } = await api.post('/exams', data)
  return response
}

export async function updateExam(id, data) {
  const { data: response } = await api.put(`/exams/${id}`, data)
  return response
}

export async function deleteExam(id) {
  const { data } = await api.delete(`/exams/${id}`)
  return data
}
