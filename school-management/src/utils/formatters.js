export function formatCurrency(amount, currency = 'RWF') {
  if (currency === 'RWF') {
    return `FRW ${Number(amount).toLocaleString('en-US')}`
  }
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency,
  }).format(amount)
}

export function formatDate(date, format = 'medium') {
  const options = {
    short: { month: 'numeric', day: 'numeric', year: '2-digit' },
    medium: { month: 'short', day: 'numeric', year: 'numeric' },
    long: { month: 'long', day: 'numeric', year: 'numeric' },
    full: { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' },
  }
  return new Date(date).toLocaleDateString('en-US', options[format] || options.medium)
}

export function formatTime(date) {
  return new Date(date).toLocaleTimeString('en-US', {
    hour: '2-digit',
    minute: '2-digit',
  })
}

export function formatDateTime(date) {
  return `${formatDate(date)} ${formatTime(date)}`
}

export function formatPercentage(value) {
  return `${Math.round(value)}%`
}

export function formatNumber(value) {
  return new Intl.NumberFormat('en-US').format(value)
}

export function timeAgo(date) {
  const seconds = Math.floor((new Date() - new Date(date)) / 1000)
  const intervals = {
    year: 31536000,
    month: 2592000,
    week: 604800,
    day: 86400,
    hour: 3600,
    minute: 60,
  }
  for (const [unit, secondsInUnit] of Object.entries(intervals)) {
    const interval = Math.floor(seconds / secondsInUnit)
    if (interval >= 1) {
      return `${interval} ${unit}${interval > 1 ? 's' : ''} ago`
    }
  }
  return 'just now'
}

export function truncate(str, length = 50) {
  if (!str) return ''
  return str.length > length ? `${str.substring(0, length)}...` : str
}

export function getInitials(name) {
  return (
    name
      ?.split(' ')
      .map((w) => w[0])
      .join('')
      .toUpperCase()
      .slice(0, 2) || '??'
  )
}

export function fullName(firstName, lastName) {
  return `${firstName} ${lastName}`
}
