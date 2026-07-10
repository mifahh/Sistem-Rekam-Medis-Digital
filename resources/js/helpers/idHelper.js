export function normalizeId(value) {
  if (value === null || value === undefined || value === '') {
    return null;
  }

  if (typeof value === 'number') {
    return Number.isNaN(value) ? null : value;
  }

  if (typeof value === 'string') {
    const trimmed = value.trim();
    if (trimmed === '') {
      return null;
    }

    const parsed = Number(trimmed);
    return Number.isNaN(parsed) ? trimmed : parsed;
  }

  return value;
}

export function findMasterItem(masterData = [], id, idField = 'id') {
  const normalizedId = normalizeId(id);
  return masterData.find(item => normalizeId(item?.[idField]) === normalizedId) || null;
}

export function hasUsedId(usedIds = [], id) {
  const normalizedId = normalizeId(id);
  return usedIds.some(usedId => normalizeId(usedId) === normalizedId);
}
