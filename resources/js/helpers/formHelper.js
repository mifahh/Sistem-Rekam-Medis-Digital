/**
 * Helper untuk mengelola form errors pada reactive objects.
 */

/**
 * Reset semua key di reactive error object ke string kosong.
 * @param {object} errorsObj - Reactive object berisi error messages
 */
export function clearErrors(errorsObj) {
  Object.keys(errorsObj).forEach(key => errorsObj[key] = '')
}

/**
 * Assign error dari response API ke reactive error object.
 * Mendukung format Laravel validation errors (array per field).
 * @param {object} errorsObj - Reactive object target
 * @param {object} responseErrors - Errors dari response API
 */
export function assignErrors(errorsObj, responseErrors) {
  Object.keys(responseErrors).forEach(key => {
    if (errorsObj.hasOwnProperty(key)) {
      errorsObj[key] = Array.isArray(responseErrors[key])
        ? responseErrors[key][0]
        : responseErrors[key]
    }
  })
}

/**
 * Flatten error object
 * @param {object} errs - Error object
 * @returns {object} Flatten error new object
 */
export function flattenErrors(errs) {
  const flat = {}
  Object.keys(errs).forEach(key => {
    flat[key] = Array.isArray(errs[key]) ? errs[key][0] : errs[key]
  })
  return flat
}
