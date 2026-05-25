import api from './api'

export async function getGrades(params = {}) {
  const { data } = await api.get('/grades', { params })
  return data
}

export async function getGrade(id) {
  const { data } = await api.get(`/grades/${id}`)
  return data
}

export async function createGrade(data) {
  const { data: response } = await api.post('/grades', data)
  return response
}

export async function updateGrade(id, data) {
  const { data: response } = await api.put(`/grades/${id}`, data)
  return response
}

export async function deleteGrade(id) {
  const { data } = await api.delete(`/grades/${id}`)
  return data
}

export async function getStudentReport(studentId) {
  const { data } = await api.get(`/grades/student-report/${studentId}`)
  return data
}
