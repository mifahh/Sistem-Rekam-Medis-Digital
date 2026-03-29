import { apiRequest } from '@/helpers/fetchHelper';

export async function createNewPemeriksaanFisikApi(name) {
    return apiRequest(route('pemeriksaan-fisik.store'), 'POST', {
        nama_pemeriksaan_fisik: name,
    });
}

export async function createNewDiagnosaApi(name) {
    return apiRequest(route('diagnosa.store'), 'POST', {
        nama_diagnosa: name,
    });
}

export async function createNewTindakanApi(name, harga_dasar) {
    return apiRequest(route('tindakan.store'), 'POST', {
        nama_tindakan: name,
        harga_dasar: harga_dasar || 0,
    });
}

export async function createNewObatApi(name, satuan, harga_satuan) {
    const tanggal_expired = new Date(new Date().setFullYear(new Date().getFullYear() + 1)).toISOString().split('T')[0];
    return apiRequest(route('obat.store'), 'POST', {
        nama_obat: name,
        satuan: satuan,
        harga_satuan: harga_satuan || 0,
        stok: 0,
        tanggal_expired: tanggal_expired,
    });
}
