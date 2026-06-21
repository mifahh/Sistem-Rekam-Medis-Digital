<template>
  <div class="print-container bg-white">
    <!-- Header Klinik -->
    <div class="print-header mb-3">
      <div class="row align-items-center">
        <div class="col-md-2 justify-content-center d-flex">
          <img :src="logoPath" class="rounded-circle w-60 h-auto" alt="logo">
        </div>
        <div class="col-md-8 text-center">
          <h6 style="font-weight: bold; margin: 0;">Praktek Dokter Hewan K-One Animal Care</h6>
          <small class="d-block">Jl. Ketintang Baru Selatan I No. 31 (Ruko KJS Park No 31)</small>
          <small class="d-block">Telp: 0813 3366 34580 Surabaya - Indonesia</small>
        </div>
        <div class="col-md-2 text-center">
          <p class="mb-0"><strong>No. Ambulator</strong></p>
          <p style="font-size: 14px; font-weight: bold;">{{ record.nomor_ambulator || '-' }}</p>
        </div>
      </div>
      <hr style="margin: 1rem 0;">
    </div>

    <!-- Title -->
    <h5 class="text-center mb-4" style="text-decoration: underline;">Rekam Medis Pasien</h5>

    <!-- Patient Info -->
    <div class="section mb-3">
      <div class="row mb-2">
        <div class="col-md-6">
          <p class="mb-1"><strong>Nama Hewan</strong> : <span class="border-bottom" style="width: 60%; display: inline-block;">{{ record.hewan?.nama_hewan || '-' }}</span></p>
        </div>
        <div class="col-md-6">
          <p class="mb-1"><strong>Spesies / Jenis</strong> : <span class="border-bottom" style="width: 60%; display: inline-block;">{{ record.hewan?.jenis?.nama_jenis || '-' }}</span></p>
        </div>
      </div>
      <div class="row mb-2">
        <div class="col-md-6">
          <p class="mb-1"><strong>Pemilik</strong> : <span class="border-bottom" style="width: 60%; display: inline-block;">{{ record.hewan?.pemilik?.nama_lengkap || '-' }}</span></p>
        </div>
        <div class="col-md-6">
          <p class="mb-1"><strong>No. Telepon Pemilik</strong> : <span class="border-bottom" style="width: 60%; display: inline-block;">{{ record.hewan?.pemilik?.nomor_telepon || '-' }}</span></p>
        </div>
      </div>
    </div>

    <!-- Pemeriksaan Umum -->
    <h6 style="font-weight: bold; margin-bottom: 0.5rem; margin-top: 1.5rem;">Pemeriksaan Umum</h6>
    <div class="section mb-3">
      <div class="row mb-2">
        <div class="col-md-6">
          <p class="mb-1"><strong>Dokter Hewan</strong> : {{ record.dokter?.nama_lengkap || '-' }}</p>
        </div>
        <div class="col-md-6">
          <p class="mb-1"><strong>Tanggal Pemeriksaan</strong> : {{ formatDate(record.tanggal) || '-' }}</p>
        </div>
      </div>
      <div class="row mb-2">
        <div class="col-md-6">
          <p class="mb-1"><strong>Tujuan</strong> : {{ record.tujuan || '-' }}</p>
        </div>
        <div class="col-md-6">
          <p class="mb-1"><strong>Suhu / Berat Badan</strong> : {{ record.suhu }}°C / {{ record.berat_badan }} kg</p>
        </div>
      </div>
      <div class="row mb-2">
        <div class="col-md-6">
          <p class="mb-1"><strong>Warna Bulu/Kulit (Ciri Fisik)</strong> : {{ record.ciri_fisik || '-' }}</p>
        </div>
        <div class="col-md-6">
          <p class="mb-1"><strong>Usia</strong> : {{ record.usia || '-' }}</p>
        </div>
      </div>
      <div class="mb-2">
        <p class="mb-1"><strong>Anamnesis</strong> :</p>
        <p style="white-space: pre-wrap; border: 1px solid #ccc; padding: 6px; min-height: 30px; font-size: 12px;">{{ record.anamnesis || '-' }}</p>
      </div>
    </div>

    <!-- Pemeriksaan Fisik -->
    <div v-if="record.record_pemeriksaan_fisik?.length">
      <h6 style="font-weight: bold; margin-bottom: 0.5rem; margin-top: 1rem;">Pemeriksaan Fisik</h6>
      <table class="table table-sm" style="margin-bottom: 1rem; border-collapse: collapse;">
        <thead>
          <tr style="border-bottom: 1px solid #000;">
            <th style="padding: 4px 0; font-size: 12px; width: 30%;">Pemeriksaan</th>
            <th style="padding: 4px 0; font-size: 12px; width: 15%; text-align: center;">Hasil</th>
            <th style="padding: 4px 0; font-size: 12px;">Keterangan</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(item, index) in record.record_pemeriksaan_fisik" :key="index" style="border-bottom: 1px solid #eee;">
            <td style="padding: 4px 0; font-size: 12px;">{{ item.pemeriksaan_fisik?.nama_pemeriksaan_fisik || '-' }}</td>
            <td style="padding: 4px 0; font-size: 12px; text-align: center;">
              <span :style="{ color: item.hasil === 'Abnormal' ? 'red' : 'green', fontWeight: 'bold' }">{{ item.hasil }}</span>
            </td>
            <td style="padding: 4px 0; font-size: 12px;">{{ item.keterangan || '-' }}</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pemeriksaan Penunjang -->
    <div v-if="record.record_pemeriksaan_penunjang?.length">
      <h6 style="font-weight: bold; margin-bottom: 0.5rem; margin-top: 1rem;">Pemeriksaan Penunjang</h6>
      <table class="table table-sm" style="margin-bottom: 0.5rem; border-collapse: collapse;">
        <thead>
          <tr style="border-bottom: 1px solid #000;">
            <th style="padding: 4px 0; font-size: 12px;">Pemeriksaan</th>
            <th style="padding: 4px 0; font-size: 12px; text-align: end;">Jumlah</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(item, index) in record.record_pemeriksaan_penunjang" :key="index" style="border-bottom: 1px solid #eee;">
            <td style="padding: 4px 0; font-size: 12px;">{{ item.pemeriksaan_penunjang?.nama_pemeriksaan_penunjang || '-' }}</td>
            <td style="padding: 4px 0; font-size: 12px; text-align: end;">{{ item.jumlah }}</td>
          </tr>
        </tbody>
      </table>
      <!-- Detail & Keterangan Penunjang -->
      <div v-for="(item, index) in record.record_pemeriksaan_penunjang" :key="`detail-pp-${index}`" class="mb-2" style="font-size: 12px; padding-left: 1rem;">
        <p class="mb-0"><strong>{{ item.pemeriksaan_penunjang?.nama_pemeriksaan_penunjang || '-' }}</strong> : {{ item.keterangan || '-' }}</p>
      </div>
    </div>

    <!-- Diagnosa -->
    <div v-if="record.record_diagnosa?.length">
      <h6 style="font-weight: bold; margin-bottom: 0.5rem; margin-top: 1rem;">Diagnosa</h6>
      <div style="margin-bottom: 1rem;">
        <span v-for="(diag, index) in record.record_diagnosa" :key="index"
              style="display: inline-block; background: #17a2b8; color: #fff; padding: 3px 10px; border-radius: 4px; margin-right: 6px; margin-bottom: 4px; font-size: 12px;">
          {{ diag.diagnosa?.nama_diagnosa || '-' }}
        </span>
      </div>
    </div>

    <!-- Tindakan / Terapi -->
    <div v-if="record.record_tindakan?.length">
      <h6 style="font-weight: bold; margin-bottom: 0.5rem; margin-top: 1rem;">Tindakan / Terapi</h6>
      <table class="table table-sm" style="margin-bottom: 1rem; border-collapse: collapse;">
        <thead>
          <tr style="border-bottom: 1px solid #000;">
            <th style="padding: 4px 0; font-size: 12px;">Tindakan</th>
            <th style="padding: 4px 0; font-size: 12px; text-align: end;">Jumlah</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(item, index) in record.record_tindakan" :key="index" style="border-bottom: 1px solid #eee;">
            <td style="padding: 4px 0; font-size: 12px;">{{ item.tindakan?.nama_tindakan || '-' }}</td>
            <td style="padding: 4px 0; font-size: 12px; text-align: end;">{{ item.jumlah }}</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Obat / Resep -->
    <div v-if="record.record_resep?.length">
      <h6 style="font-weight: bold; margin-bottom: 0.5rem; margin-top: 1rem;">Obat / Resep</h6>
      <table class="table table-sm" style="margin-bottom: 1rem; border-collapse: collapse;">
        <thead>
          <tr style="border-bottom: 1px solid #000;">
            <th style="padding: 4px 0; font-size: 12px;">Nama Obat</th>
            <th style="padding: 4px 0; font-size: 12px; text-align: end;">Jumlah</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(item, index) in record.record_resep" :key="index" style="border-bottom: 1px solid #eee;">
            <td style="padding: 4px 0; font-size: 12px;">{{ item.obat?.nama_obat || '-' }} <small>({{ item.obat?.satuan }})</small></td>
            <td style="padding: 4px 0; font-size: 12px; text-align: end;">{{ item.jumlah }}</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Catatan -->
    <div v-if="record.catatan" class="mb-3" style="margin-top: 1rem;">
      <h6 style="font-weight: bold; margin-bottom: 0.5rem;">Catatan / Kesimpulan</h6>
      <p style="white-space: pre-wrap; border: 1px solid #ccc; padding: 6px; min-height: 30px; font-size: 12px;">{{ record.catatan }}</p>
    </div>

    <!-- Print Button -->
    <div class="print-actions text-center mt-4">
      <button class="btn btn-primary me-2" @click="printPage">
        <i class="fa fa-print me-2"></i>Cetak
      </button>
      <button class="btn btn-secondary" @click="goBack">
        <i class="fa fa-arrow-left me-2"></i>Kembali
      </button>
    </div>
  </div>
</template>

<script setup>
import { router } from '@inertiajs/vue3';
import { formatDate } from '@/helpers/dateHelper';
import { formatCurrency } from '@/helpers/stringHelper';

const props = defineProps({
  record: {
    type: Object,
    required: true
  }
});

const logoPath = '/assets/images/about/K-One Animal Care Logo.png';

const printPage = () => {
  window.print();
};

function goBack() {
  if (window.history.length > 1) {
    window.history.back();
  } else {
    router.visit(route('kelola-rekam-medis'));
  }
}
</script>

<style scoped>
.print-container {
  padding: 2rem;
  font-family: Arial, sans-serif;
  color: #000;
  line-height: 1.4;
}

.print-header {
  margin-bottom: 1.5rem;
}

.print-header small {
  font-size: 12px;
}

table {
  width: 100%;
  font-size: 13px;
}

/* Hide print action buttons during actual print */
@media print {
  .print-actions {
    display: none !important;
  }

  .print-container {
    padding: 0;
  }

  body {
    background: white;
  }

  .print-header {
    page-break-after: avoid;
  }

  /* Logo optimization for print */
  .print-header img {
    max-width: 50px;
    height: auto;
    object-fit: contain;
    display: block;
  }

  /* Optimize for A4 paper */
  @page {
    size: A4;
    margin: 0.5cm;
  }
}

/* Show print actions on screen */
@media screen {
  .print-actions {
    display: block;
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 2px solid #ddd;
  }
}
</style>
