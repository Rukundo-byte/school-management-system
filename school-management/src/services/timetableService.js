import api from './api'

export async function getTimetableEntries(params = {}) {
  const { data } = await api.get('/timetable', { params })
  return data
}

export async function getTimetableEntry(id) {
  const { data } = await api.get(`/timetable/${id}`)
  return data
}

export async function createTimetableEntry(data) {
  const { data: response } = await api.post('/timetable', data)
  return response
}

export async function updateTimetableEntry(id, data) {
  const { data: response } = await api.put(`/timetable/${id}`, data)
  return response
}

export async function deleteTimetableEntry(id) {
  const { data } = await api.delete(`/timetable/${id}`)
  return data
}
