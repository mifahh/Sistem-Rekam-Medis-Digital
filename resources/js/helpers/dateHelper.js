export function getLocalDateTime() {
  const now = new Date()
  const year = now.getFullYear()
  const month = String(now.getMonth() + 1).padStart(2, '0')
  const day = String(now.getDate()).padStart(2, '0')
  const hours = String(now.getHours()).padStart(2, '0')
  const minutes = String(now.getMinutes()).padStart(2, '0')
  return `${year}-${month}-${day}T${hours}:${minutes}`
}

export function getLocalDate() {
  const now = new Date()
  const year = now.getFullYear()
  const month = String(now.getMonth() + 1).padStart(2, '0')
  const day = String(now.getDate()).padStart(2, '0')
  return `${year}-${month}-${day}`
}

/**
 * Memformat string tanggal (misal dari database) menjadi format Hari, Tanggal Bulan Tahun
 * (contoh: Jumat, 27 Maret 2026) tanpa jam.
 * @param {string|Date} dateString
 * @returns {string} Tanggal terformat
 */
export function formatDate(dateString) {
  if (!dateString) return '';
  const date = new Date(dateString);
  return new Intl.DateTimeFormat('id-ID', {
    weekday: 'long',
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  }).format(date);
}

/**
 * Memformat string tanggal menjadi format Hari, Tanggal Bulan Tahun jam:menit
 * (contoh: Jumat, 27 Maret 2026 14:30).
 * @param {string|Date} dateString
 * @returns {string} Tanggal terformat dengan jam
 */
export function formatDateTime(dateString) {
  if (!dateString) return '';
  const date = new Date(dateString);
  return new Intl.DateTimeFormat('id-ID', {
    weekday: 'long',
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  }).format(date);
}

// Format date helper
export function formatDateWithWord (dateString) {
	if (!dateString) return 'Unknown'

	const date = new Date(dateString)
	const today = new Date()
	const yesterday = new Date(today)
	yesterday.setDate(yesterday.getDate() - 1)

	const isToday = date.toDateString() === today.toDateString()
	const isYesterday = date.toDateString() === yesterday.toDateString()

	const time = date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })

	if (isToday) return `Hari ini, ${time}`
	if (isYesterday) return `Kemarin, ${time}`

	return date.toLocaleDateString('id-ID', {
		day: 'numeric',
		month: 'short',
		year: 'numeric',
		hour: '2-digit',
		minute: '2-digit'
	})
}
