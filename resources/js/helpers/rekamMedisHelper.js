import { apiRequest } from '@/helpers/fetchHelper';

export async function createNewPemeriksaanFisikApi(name, deskripsi) {
    return apiRequest(route('pemeriksaan-fisik.store'), 'POST', {
        nama_pemeriksaan_fisik: name,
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

export function getPemFisName(id) {
  const item = masterPemeriksaanFisik.value.find(pf => pf.id === id)
  return item ? item.nama_pemeriksaan_fisik : 'Unknown'
}

export function getDiagnosaName(id) {
  const item = masterDiagnosa.value.find(d => d.id === id)
  return item ? item.nama_diagnosa : 'Unknown'
}

export function getTindakanName(id) {
  const item = masterTindakan.value.find(t => t.id === id)
  return item ? item.nama_tindakan : 'Unknown'
}

export function getObatName(id) {
  const item = masterObat.value.find(o => o.id === id)
  return item ? `${item.nama_obat} (${item.satuan})` : 'Unknown'
}
