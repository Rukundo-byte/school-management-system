import axios from 'axios'

const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || 'http://localhost:8000/api',
  timeout: 30000,
  headers: {
    'Content-Type': 'application/json',
    Accept: 'application/json',
  },
})

api.interceptors.request.use((config) => {
  const token = localStorage.getItem('auth_token')
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  return config
})

api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      localStorage.removeItem('auth_token')
      localStorage.removeItem('auth_user')
      window.location.href = '/auth/login'
    }
    if (!error.response) {
      const networkError = new Error('Network Error')
      networkError.isNetworkError = true
      networkError.status = 0
      networkError.data = null
      return Promise.reject(networkError)
    }
    return Promise.reject(error.response?.data || error)
  },
)

export default api
