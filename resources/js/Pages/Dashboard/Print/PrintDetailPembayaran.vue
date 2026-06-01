<template>
  <div class="print-container bg-white">
    <!-- Header -->
    <div class="print-header mb-4">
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
          <p class="mb-0"><strong>No. Bukti</strong></p>
          <p style="font-size: 14px; font-weight: bold;">{{ invoice.invoice_number }}</p>
        </div>
      </div>
      <hr style="margin: 1rem 0;">
    </div>

    <!-- Title -->
    <h5 class="text-center mb-4" style="text-decoration: underline;">Tanda Bukti Pembayaran</h5>

    <!-- Invoice Details -->
    <div class="invoice-details mb-4">
      <div class="row mb-2">
        <div class="col-md-6">
          <p class="mb-1"><strong>Telah Terima Dari</strong> : <span class="border-bottom" style="width: 60%; display: inline-block;">{{ invoice.nama_penerima || '.........................' }}</span></p>
        </div>
      </div>
      <div v-if="invoice.hewan" class="row mb-2">
        <div class="col-md-6">
          <p class="mb-1"><strong>Nama Hewan</strong> : <span class="border-bottom" style="width: 60%; display: inline-block;">{{ invoice.hewan?.nama_hewan || '.........................' }}</span></p>
        </div>
      </div>
      <div class="row mb-2">
        <div class="col-md-12">
          <p class="mb-1"><strong>Alamat</strong> : <span class="border-bottom" style="width: 60%; display: inline-flex;">{{ invoice.alamat }}</span></p>
        </div>
      </div>
      <div class="row mb-2">
        <div class="col-md-6">
          <p class="mb-1"><strong>Telp.</strong> : <span class="border-bottom" style="width: 60%; display: inline-block;">{{ invoice.nomor_telepon }}</span></p>
        </div>
      </div>
      <div class="row mb-2">
        <div class="col-md-6">
          <p class="mb-1"><strong>Tanggal Pembayaran</strong> : <span class="border-bottom" style="width: 60%; display: inline-block;">{{ formatDate(invoice.tanggal_pembayaran) }}</span></p>
        </div>
      </div>
      <div class="row mb-3">
        <div class="col-md-6">
          <p class="mb-0"><strong>Jenis Pembayaran</strong> : <span style="border-bottom: 1px solid #000; padding: 0 5px;">{{ invoice.metode_pembayaran }}</span></p>
        </div>
      </div>
    </div>

    <!-- Services by Category -->
    <h6 style="font-weight: bold; margin-bottom: 1rem; margin-top: 1.5rem;">Untuk Pembayaran :</h6>

    <!-- Tindakan -->
    <div v-if="itemsByCategory.tindakan.length > 0" class="mb-3">
      <p style="font-weight: bold; margin-bottom: 0.5rem; font-size: 12px;">TINDAKAN / TERAPI:</p>
      <table class="table table-sm" style="margin-bottom: 1rem; border-collapse: collapse;">
        <tbody>
          <tr v-for="(item, index) in itemsByCategory.tindakan" :key="`tindakan-${index}`">
            <td class="w-100" style="border: none; padding: 4px 0;">{{ extractItemName(item.item_name) }} - {{ formatCurrency(item.price_at_that_time) }} X {{ item.qty }}</td>
            <div style="display: flex; justify-content: flex-end; align-items: center;">
              <td style="border: none; padding: 4px 0; text-align: right; padding-right: 2rem;">Rp</td>
              <td style="border: none; padding: 4px 0; text-align: right;">{{ formatCurrency(item.subtotal) }}</td>
            </div>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pemeriksaan Penunjang -->
    <div v-if="itemsByCategory.pemeriksaan.length > 0" class="mb-3">
      <p style="font-weight: bold; margin-bottom: 0.5rem; font-size: 12px;">PEMERIKSAAN PENUNJANG:</p>
      <table class="table table-sm" style="margin-bottom: 1rem; border-collapse: collapse;">
        <tbody>
          <tr v-for="(item, index) in itemsByCategory.pemeriksaan" :key="`pemeriksaan-${index}`">
            <td class="w-100" style="border: none; padding: 4px 0;">{{ extractItemName(item.item_name) }} - {{ formatCurrency(item.price_at_that_time) }} X {{ item.qty }}</td>
            <div style="display: flex; justify-content: flex-end; align-items: center;">
              <td style="border: none; padding: 4px 0; text-align: right; padding-right: 2rem;">Rp</td>
              <td style="border: none; padding: 4px 0; text-align: right;">{{ formatCurrency(item.subtotal) }}</td>
            </div>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Resep -->
    <div v-if="itemsByCategory.resep.length > 0" class="mb-3">
      <p style="font-weight: bold; margin-bottom: 0.5rem; font-size: 12px;">OBAT / RESEP:</p>
      <table class="table table-sm" style="margin-bottom: 1rem; border-collapse: collapse;">
        <tbody>
          <tr v-for="(item, index) in itemsByCategory.resep" :key="`resep-${index}`">
            <td class="w-100" style="border: none; padding: 4px 0;">{{ extractItemName(item.item_name) }} - {{ formatCurrency(item.price_at_that_time) }} X {{ item.qty }}</td>
            <div style="display: flex; justify-content: flex-end; align-items: center;">
              <td style="border: none; padding: 4px 0; text-align: right; padding-right: 2rem;">Rp</td>
              <td style="border: none; padding: 4px 0; text-align: right;">{{ formatCurrency(item.subtotal) }}</td>
            </div>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Penitipan -->
    <div v-if="itemsByCategory.penitipan.length > 0" class="mb-3">
      <p style="font-weight: bold; margin-bottom: 0.5rem; font-size: 12px;">PENITIPAN: ({{ formatDate(itemsByCategory.penitipan[0].item_start_date) }} s/d {{ formatDate(itemsByCategory.penitipan[0].item_end_date) }})</p>
      <table class="table table-sm" style="margin-bottom: 1rem; border-collapse: collapse;">
        <tbody>
          <tr v-for="(item, index) in itemsByCategory.penitipan" :key="`penitipan-${index}`">
            <td class="w-100" style="border: none; padding: 4px 0;">Biaya : {{ formatCurrency(item.price_at_that_time) }} X {{ item.qty }} Hari</td>
            <div style="display: flex; justify-content: flex-end; align-items: center;">
              <td style="border: none; padding: 4px 0; text-align: right; padding-right: 2rem;">Rp</td>
              <td style="border: none; padding: 4px 0; text-align: right;">{{ formatCurrency(item.subtotal) }}</td>
            </div>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Rawat Inap -->
    <div v-if="itemsByCategory.rawat.length > 0" class="mb-3">
      <p style="font-weight: bold; margin-bottom: 0.5rem; font-size: 12px;">RAWAT INAP / INTENSIF: ({{ formatDate(itemsByCategory.rawat[0].item_start_date) }} s/d {{ formatDate(itemsByCategory.rawat[0].item_end_date) }})</p>
      <table class="table table-sm" style="margin-bottom: 1rem; border-collapse: collapse;">
        <tbody>
          <tr v-for="(item, index) in itemsByCategory.rawat" :key="`rawat-${index}`">
            <td class="w-100" style="border: none; padding: 4px 0;">Biaya : {{ formatCurrency(item.price_at_that_time) }} X {{ item.qty }} Hari</td>
            <div style="display: flex; justify-content: flex-end; align-items: center;">
              <td style="border: none; padding: 4px 0; text-align: right; padding-right: 2rem;">Rp</td>
              <td style="border: none; padding: 4px 0; text-align: right;">{{ formatCurrency(item.subtotal) }}</td>
            </div>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Lain-lain -->
    <div v-if="itemsByCategory.lain.length > 0" class="mb-3">
      <p style="font-weight: bold; margin-bottom: 0.5rem; font-size: 12px;">LAIN-LAIN:</p>
      <table class="table table-sm" style="margin-bottom: 1rem; border-collapse: collapse;">
        <tbody>
          <tr v-for="(item, index) in itemsByCategory.lain" :key="`lain-${index}`">
            <td class="w-100" style="border: none; padding: 4px 0;">{{ extractItemName(item.item_name) }}</td>
            <div style="display: flex; justify-content: flex-end; align-items: center;">
              <td style="border: none; padding: 4px 0; text-align: right; padding-right: 2rem;">Rp</td>
              <td style="border: none; padding: 4px 0; text-align: right;">{{ formatCurrency(item.subtotal) }}</td>
            </div>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Jasa Dokter -->
    <div v-if="invoice.harga_jasa_dokter > 0" class="mb-3">
      <table class="table table-sm" style="margin-bottom: 1rem; border-collapse: collapse;">
        <tbody>
          <tr>
            <td class="w-100" style="border: none; padding: 4px 0;">Jasa Dokter</td>
            <div style="display: flex; justify-content: flex-end; align-items: center;">
              <td style="border: none; padding: 4px 0; text-align: right; padding-right: 2rem;">Rp</td>
              <td style="border: none; padding: 4px 0; text-align: right;">{{ formatCurrency(invoice.harga_jasa_dokter) }}</td>
            </div>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Total -->
    <table class="table table-sm" style="margin-bottom: 2rem; border-collapse: collapse;">
      <tbody>
        <tr style="border-top: 2px solid #000;">
          <td colspan="2" style="border: none; padding: 8px 0; text-align: right; padding-right: 2rem; font-weight: bold;">TOTAL BIAYA</td>
          <td style="border: none; padding: 8px 0; text-align: right; font-weight: bold;">Rp {{ formatCurrency(invoice.jumlah_total) }}</td>
        </tr>
      </tbody>
    </table>

    <!-- Footer -->
    <!-- <div class="row mt-5">
      <div class="col-md-8"></div>
      <div class="col-md-4 text-center">
        <p style="margin-bottom: 3rem;">Surabaya, {{ formatDate(payment.created_at) }}</p>
        <p style="margin-bottom: 1rem; font-weight: bold;">Penerima</p>
        <p class="border-bottom" style="height: 2rem;"></p>
        <small>(................................)</small>
      </div>
    </div> -->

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
import { computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { formatDate } from '@/helpers/dateHelper';
import { formatCurrency } from '@/helpers/stringHelper';

const props = defineProps({
  invoice: {
    type: Object,
    required: true
  }
});

const logoPath = '/assets/images/about/K-One Animal Care Logo.png';

const itemsByCategory = computed(() => {
  if (!props.invoice?.items) return {
    tindakan: [],
    pemeriksaan: [],
    resep: [],
    penitipan: [],
    rawat: [],
    lain: []
  };

  return {
    tindakan: props.invoice.items.filter(item => item.item_name?.startsWith('tindakan_')),
    pemeriksaan: props.invoice.items.filter(item => item.item_name?.startsWith('pemeriksaan_')),
    resep: props.invoice.items.filter(item => item.item_name?.startsWith('resep_')),
    penitipan: props.invoice.items.filter(item => item.item_name?.startsWith('penitipan_')),
    rawat: props.invoice.items.filter(item => item.item_name?.startsWith('rawat_')),
    lain: props.invoice.items.filter(item => item.item_name?.startsWith('lain_'))
  };
});

const extractItemName = (itemName) => {
  if (!itemName) return '';
  const parts = itemName.split('_');
  if (parts.length <= 1) return itemName;
  return parts.slice(1).join('_');
};

const printPage = () => {
  window.print();
};

function goBack() {
  if (window.history.length > 1) {
    window.history.back();
  } else {
    router.visit(route('daftar-pembayaran'));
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
