<template>
  <div class="print-container bg-white">
    <!-- Header -->
    <div class="print-header mb-4">
      <div class="row align-items-center">
        <div class="col-md-2">
          <img :src="logoPath" class="rounded-circle w-60 h-auto" alt="logo">
        </div>
        <div class="col-md-8 text-center">
          <h6 style="font-weight: bold; margin: 0;">Praktek Dokter Hewan K-One Animal Care</h6>
          <small class="d-block">Jl. Ketintang Baru Selatan I No. 31 (Ruko KJS Park No 31)</small>
          <small class="d-block">Telp: 0813 3366 34580 Surabaya - Indonesia</small>
        </div>
        <div class="col-md-2 text-end">
          <p class="mb-0"><strong>No. Bukti</strong></p>
          <p style="font-size: 14px; font-weight: bold;">{{ payment.invoice_number }}</p>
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
          <p class="mb-1"><strong>Telah Terima Dari</strong> : <span class="border-bottom" style="width: 60%; display: inline-block;">{{ payment.nama_penerima || '.........................' }}</span></p>
        </div>
      </div>
      <div class="row mb-2">
        <div class="col-md-6">
          <p class="mb-1"><strong>Nama Hewan</strong> : <span class="border-bottom" style="width: 60%; display: inline-block;">{{ payment.nama_hewan }}</span></p>
        </div>
      </div>
      <div class="row mb-2">
        <div class="col-md-6">
          <p class="mb-1"><strong>Alamat</strong> : <span class="border-bottom" style="width: 60%; display: inline-block;">{{ payment.alamat }}</span></p>
        </div>
      </div>
      <div class="row mb-2">
        <div class="col-md-6">
          <p class="mb-1"><strong>Telp.</strong> : <span class="border-bottom" style="width: 60%; display: inline-block;">{{ payment.nomor_telepon }}</span></p>
        </div>
      </div>
      <div class="row mb-2">
        <div class="col-md-6">
          <p class="mb-1"><strong>Tanggal Pembayaran</strong> : <span class="border-bottom" style="width: 60%; display: inline-block;">{{ formatDate(payment.tanggal_pembayaran) }}</span></p>
        </div>
      </div>
      <div class="row mb-3">
        <div class="col-md-6">
          <p class="mb-0"><strong>Jenis Pembayaran</strong> : <span style="border-bottom: 1px solid #000; padding: 0 5px;">{{ formatPaymentMethod(payment.metode_pembayaran) }}</span></p>
        </div>
      </div>
    </div>

    <!-- Services -->
    <h6 style="font-weight: bold; margin-bottom: 1rem;">Untuk Pembayaran :</h6>
    <table class="table table-sm" style="margin-bottom: 2rem; border-collapse: collapse;">
      <tbody>
        <tr v-for="(item, index) in payment.items" :key="index">
          <td style="border: none; padding: 4px 0;">{{ item.description }}</td>
          <td style="border: none; padding: 4px 0; text-align: right; padding-right: 2rem;">Rp</td>
          <td style="border: none; padding: 4px 0; text-align: right;">{{ formatCurrency(item.amount) }}</td>
        </tr>
        <tr style="border-top: 1px solid #000;">
          <td colspan="2" style="border: none; padding: 8px 0; text-align: right; padding-right: 2rem; font-weight: bold;">Total Biaya</td>
          <td style="border: none; padding: 8px 0; text-align: right; font-weight: bold;">Rp {{ formatCurrency(payment.jumlah_total) }}</td>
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
    <div class="print-actions text-center mt-4" style="no-print: no-print;">
      <button class="btn btn-primary me-2" @click="printPage">
        <i class="fa fa-print me-2"></i>Cetak
      </button>
      <button class="btn btn-secondary" @click="goBack">
        <i class="fa fa-arrow-left me-2"></i>Kembali
      </button>
    </div>
  </div>
</template>

<script>
export default {
  name: 'PrintDetailPembayaran',
  data() {
    return {
      logoPath: '/assets/images/about/K-One Animal Care Logo.png',
      payment: {
        id: 1,
        invoice_number: '2024000122',
        rekam_medis_id: 1,
        nama_penerima: 'Budi Santoso',
        nama_hewan: 'Fluffy',
        alamat: 'Jl. Merdeka No. 123, Jakarta Selatan',
        nomor_telepon: '08123456789',
        jumlah_total: 495000,
        status: 'Belum Bayar',
        metode_pembayaran: null,
        tanggal_pembayaran: null,
        created_at: new Date('2024-12-20'),
        items: [
          {
            description: 'Pemeriksaan Rutin',
            details: 'Konsultasi dan pemeriksaan fisik lengkap',
            amount: 150000
          },
          {
            description: 'Injeksi Antibiotik',
            details: 'Amoxicillin 250mg',
            amount: 75000
          },
          {
            description: 'Infus Cairan',
            details: 'NaCl 0.9% 500ml',
            amount: 100000
          },
          {
            description: 'Resep Obat',
            details: 'Amoxicillin, Omeprazole, Probiotik',
            amount: 125000
          }
        ],
        subtotal: 450000,
        tax: 45000
      }
    };
  },

  mounted() {
    // Ambil data dari route params jika ada
    if (this.$route.params.id) {
      this.loadPaymentData(this.$route.params.id);
    }
  },

  methods: {
    formatDate(date) {
      return new Intl.DateTimeFormat('id-ID', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
      }).format(new Date(date));
    },

    formatCurrency(amount) {
      return new Intl.NumberFormat('id-ID').format(amount);
    },

    formatPaymentMethod(method) {
      if (!method) return 'Tunai';
      if (method === 'tunai') return 'Tunai';
      if (method === 'non-tunai') return 'Non-Tunai';
      return method;
    },

    loadPaymentData(id) {
      // Load payment data from API or parent state
      // For now using mock data
      console.log('Loading payment data for ID:', id);
    },

    printPage() {
      window.print();
    },

    goBack() {
      this.$router.go(-1);
    }
  }
};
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
