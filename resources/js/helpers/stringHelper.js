/**
 * Truncate text
 * @param {string} text - Text to truncate
 * @param {number} length - Length to truncate
 * @returns {string} Truncated text
 */
export function truncateText(text, length) {
  if (!text) return '';
  return text.length > length ? text.substring(0, length) + '...' : text
}

/**
 * Format currency
 * @param {number} value - Value to format
 * @returns {string} Formatted currency
 */
export function formatCurrency(value) {
  return new Intl.NumberFormat('id-ID').format(value)
}
