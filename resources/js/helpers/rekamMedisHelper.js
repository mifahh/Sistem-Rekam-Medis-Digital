import { apiRequest } from '@/helpers/fetchHelper';
import { findMasterItem } from '@/helpers/idHelper';

export async function createNewPemeriksaanFisikApi(name, deskripsi) {
    return apiRequest(route('pemeriksaan-fisik.store'), 'POST', {
        nama_pemeriksaan_fisik: name,
        deskripsi: deskripsi || '',
    });
}

export async function createNewPemeriksaanPenunjangApi(name, harga_dasar, deskripsi) {
    return apiRequest(route('pemeriksaan-penunjang.store'), 'POST', {
        nama_pemeriksaan_penunjang: name,
        harga_dasar: harga_dasar || 0,
        deskripsi: deskripsi || '',
    });
}

export async function createNewDiagnosaApi(name, deskripsi) {
    return apiRequest(route('diagnosa.store'), 'POST', {
        nama_diagnosa: name,
        deskripsi: deskripsi || '',
    });
}

export async function createNewTindakanApi(name, harga_dasar, deskripsi) {
    return apiRequest(route('tindakan.store'), 'POST', {
        nama_tindakan: name,
        harga_dasar: harga_dasar || 0,
        deskripsi: deskripsi || '',
    });
}

export async function createNewObatApi(name, satuan, harga_satuan, stok, tanggal_expired) {
    const oneYearFromNow = new Date(new Date().setFullYear(new Date().getFullYear() + 1)).toISOString().split('T')[0];
    return apiRequest(route('obat.store'), 'POST', {
        nama_obat: name,
        satuan: satuan,
        harga_satuan: harga_satuan || 0,
        stok: stok || 0,
        tanggal_expired: tanggal_expired || oneYearFromNow,
    });
}

export function calculateHargaItem(item, masterData, idField, priceField) {
  if (item.harga_saat_ini !== undefined && item.harga_saat_ini !== null && !isNaN(parseFloat(item.harga_saat_ini))) {
    return parseFloat(item.harga_saat_ini);
  }
  const master = findMasterItem(masterData, item?.[idField], 'id');
  return master ? parseFloat(master[priceField] || 0) : 0;
}

export function calculateSubtotalItem(item, masterData, idField, priceField) {
  if (item.subtotal !== undefined && item.subtotal !== null && !isNaN(parseFloat(item.subtotal))) {
    return parseFloat(item.subtotal);
  }
  return calculateHargaItem(item, masterData, idField, priceField) * (item.jumlah || 1);
}

export function calculateTotalItems(items, masterData, idField, priceField) {
  return items.reduce((acc, item) => acc + calculateSubtotalItem(item, masterData, idField, priceField), 0);
}
