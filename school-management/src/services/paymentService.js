import api from './api'

export async function getPayments(params = {}) {
  const { data } = await api.get('/payments', { params })
  return data
}

export async function getPayment(id) {
  const { data } = await api.get(`/payments/${id}`)
  return data
}

export async function createPayment(data) {
  const { data: response } = await api.post('/payments', data)
  return response
}

export async function updatePayment(id, data) {
  const { data: response } = await api.put(`/payments/${id}`, data)
  return response
}

export async function deletePayment(id) {
  const { data } = await api.delete(`/payments/${id}`)
  return data
}
