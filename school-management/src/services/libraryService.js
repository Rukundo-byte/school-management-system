import api from './api'

export async function getBooks(params = {}) {
  const { data } = await api.get('/books', { params })
  return data
}

export async function getBook(id) {
  const { data } = await api.get(`/books/${id}`)
  return data
}

export async function createBook(data) {
  const { data: response } = await api.post('/books', data)
  return response
}

export async function updateBook(id, data) {
  const { data: response } = await api.put(`/books/${id}`, data)
  return response
}

export async function deleteBook(id) {
  const { data } = await api.delete(`/books/${id}`)
  return data
}

export async function borrowBook(bookId, studentId) {
  const { data } = await api.post(`/books/${bookId}/borrow`, { studentId })
  return data
}

export async function returnBook(bookId) {
  const { data } = await api.post(`/books/${bookId}/return`)
  return data
}
