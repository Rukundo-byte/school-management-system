import api from './api'

export async function getFees(params = {}) {
  const { data } = await api.get('/fees', { params })
  return data
}

export async function getFee(id) {
  const { data } = await api.get(`/fees/${id}`)
  return data
}

export async function createFee(data) {
  const { data: response } = await api.post('/fees', data)
  return response
}

export async function updateFee(id, data) {
  const { data: response } = await api.put(`/fees/${id}`, data)
  return response
}

export async function deleteFee(id) {
  const { data } = await api.delete(`/fees/${id}`)
  return data
}
