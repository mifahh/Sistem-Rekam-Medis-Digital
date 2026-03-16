/**
 * Fetch helper dengan CSRF token otomatis.
 * Menggantikan pola fetch + headers yang berulang di setiap halaman.
 */

import axios from 'axios'

/**
 * Melakukan API request menggunakan Axios (otomatis handle CSRF dari cookie).
 * @param {string} url - URL endpoint
 * @param {string} method - HTTP method (POST, PUT, PATCH, dll)
 * @param {object|null} body - Request body (opsional)
 * @returns {Promise<object>} Response JSON
 */
export async function apiRequest(url, method = 'POST', body = null) {
  try {
    const response = await axios({
      url,
      method,
      data: body,
      headers: {
        'Content-Type': 'application/json'
      }
    })
    return response.data
  } catch (error) {
    if (error.response) {
      // Jika server mengembalikan response error (misal 422)
      return error.response.data
    }
    throw error
  }
}

/**
 * Shortcut untuk DELETE request.
 * @param {string} url - URL endpoint
 * @returns {Promise<object>} Response JSON
 */
export function deleteRequest(url) {
  return apiRequest(url, 'DELETE')
}
