/**
 * Helper untuk menampilkan notifikasi.
 * Menggunakan inject('addNotification') jika tersedia, fallback ke console.log.
 */
import { inject } from 'vue'

/**
 * Composable untuk mendapatkan fungsi showNotification.
 * Harus dipanggil di dalam setup() component.
 * @returns {{ showNotification: (type: string, message: string) => void }}
 */
export function useNotification() {
  const addNotification = inject('addNotification', null)

  function showNotification(type, message) {
    if (addNotification) {
      addNotification(type, message)
    } else {
      console.log(`[${type}] ${message}`)
    }
  }

  return { showNotification }
}
