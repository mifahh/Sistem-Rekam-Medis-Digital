/**
 * Helper untuk konfigurasi DataTable dalam Bahasa Indonesia.
 */

/**
 * Konfigurasi bahasa DataTable (Bahasa Indonesia).
 */
export const dtLanguageID = {
  search: 'Cari:',
  lengthMenu: 'Tampilkan _MENU_ data',
  info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
  infoEmpty: 'Tidak ada data',
}

/**
 * Mendapatkan table options dengan language default (ID) dan kolom terakhir non-orderable.
 * @param {object} extraOptions - Opsi tambahan untuk di-merge
 * @returns {object} DataTable options
 */
export function getTableOptions(extraOptions = {}) {
  return {
    stateSave: true,
    columnDefs: [{ targets: -1, orderable: false }],
    language: { ...dtLanguageID },
    ...extraOptions,
  }
}
