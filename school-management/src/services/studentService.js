import api from './api'

function toFormData(data) {
  const fd = new FormData()
  Object.entries(data).forEach(([key, value]) => {
    if (value !== null && value !== undefined) {
      if (key === 'profileImage' && value instanceof File) {
        fd.append('profileImage', value)
      } else {
        fd.append(key, value)
      }
    }
  })
  return fd
}

export async function getStudents(params = {}) {
  const { data } = await api.get('/students', { params })
  return data
}

export async function getStudent(id) {
  const { data } = await api.get(`/students/${id}`)
  return data
}

export async function createStudent(data) {
  const hasFile = data.profileImage instanceof File
  const { data: response } = await api.post('/students', hasFile ? toFormData(data) : data, {
    headers: hasFile ? { 'Content-Type': 'multipart/form-data' } : {},
  })
  return response
}

export async function updateStudent(id, data) {
  const hasFile = data.profileImage instanceof File
  const payload = hasFile ? toFormData(data) : data
  if (hasFile) {
    payload.append('_method', 'PUT')
    const { data: response } = await api.post(`/students/${id}`, payload, {
      headers: { 'Content-Type': 'multipart/form-data' },
    })
    return response
  }
  const { data: response } = await api.put(`/students/${id}`, data)
  return response
}

export async function deleteStudent(id) {
  const { data } = await api.delete(`/students/${id}`)
  return data
}
