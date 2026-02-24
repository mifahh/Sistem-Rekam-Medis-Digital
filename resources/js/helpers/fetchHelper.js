/**
 * Fetch helper dengan CSRF token otomatis.
 * Menggantikan pola fetch + headers yang berulang di setiap halaman.
 */

function getCsrfToken() {
  return document.querySelector('meta[name="csrf-token"]')?.content || ''
}

/**
 * Melakukan API request dengan JSON body dan CSRF token.
 * @param {string} url - URL endpoint
 * @param {string} method - HTTP method (POST, PUT, PATCH, dll)
 * @param {object|null} body - Request body (opsional)
 * @returns {Promise<object>} Response JSON
 */
export function apiRequest(url, method = 'POST', body = null) {
  const options = {
    method,
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': getCsrfToken(),
    },
  }

  if (body) {
    options.body = JSON.stringify(body)
  }

  return fetch(url, options).then(res => res.json())
}

/**
 * Shortcut untuk DELETE request.
 * @param {string} url - URL endpoint
 * @returns {Promise<object>} Response JSON
 */
export function deleteRequest(url) {
  return apiRequest(url, 'DELETE')
}
