<template>
  <body class="g-sidenav-show bg-gray-100">
    <div class="min-height-300" style="background: linear-gradient(to bottom, #667eea 0%, #764ba2 100%); position: absolute; width: 100%;"></div>

    <main class="main-content position-relative border-radius-lg" style="margin-left: 0; margin-right: 0;">
      <div class="container-fluid py-4">
        <!-- Header dengan tombol kembali -->
        <div class="row mb-4">
          <div class="col-12">
            <div class="d-flex align-items-center gap-3 mb-4">
              <button class="btn btn-sm btn-outline-dark" @click="goBack">
                <i class="fa fa-arrow-left me-2"></i>Kembali
              </button>
              <h3 class="mb-0">Detail Pembayaran</h3>
            </div>
          </div>
        </div>

        <!-- Main Content Card -->
        <div class="row">
          <div class="col-lg-8 mx-auto">
            <!-- Invoice Header -->
            <div class="card mb-4 shadow-sm">
              <div class="card-header pb-3 pt-4 px-4">
                <div class="d-flex justify-content-between align-items-start">
                  <div>
                    <h5 class="mb-2">Tagihan Pembayaran</h5>
                    <p class="text-sm text-secondary mb-0">Nomor: {{ payment.invoice_number }}</p>
                  </div>
                  <span :class="getStatusBadgeClass(payment.status)" class="badge">
                    {{ payment.status }}
                  </span>
                </div>
              </div>
              <div class="card-body px-4 pb-4 border-bottom">
                <div class="row mb-3">
                  <div class="col-md-6">
                    <p class="text-xs text-secondary text-uppercase mb-1 font-weight-bold">Tanggal Invoice</p>
                    <h6 class="mb-0">{{ formatDate(payment.created_at) }}</h6>
                  </div>
                  <div class="col-md-6">
                    <p class="text-xs text-secondary text-uppercase mb-1 font-weight-bold">Status Pembayaran</p>
                    <h6 class="mb-0">{{ payment.status }}</h6>
                  </div>
                </div>
              </div>
            </div>

            <!-- Bill To -->
            <div class="card mb-4 shadow-sm">
              <div class="card-header pb-3 pt-4 px-4">
                <h5 class="mb-0">Informasi Pasien</h5>
              </div>
              <div class="card-body px-4 pb-4">
                <div class="row">
                  <div class="col-md-6">
                    <p class="text-xs text-secondary text-uppercase mb-1 font-weight-bold">Nama Pemilik</p>
                    <h6 class="mb-3">{{ payment.nama_penerima || '-' }}</h6>
                    <p class="text-xs text-secondary text-uppercase mb-1 font-weight-bold">Alamat</p>
                    <p class="text-sm mb-3">{{ payment.alamat }}</p>
                  </div>
                  <div class="col-md-6">
                    <p class="text-xs text-secondary text-uppercase mb-1 font-weight-bold">Nama Pasien</p>
                    <h6 class="mb-3">{{ payment.nama_hewan }}</h6>
                    <p class="text-xs text-secondary text-uppercase mb-1 font-weight-bold">Nomor Telepon</p>
                    <p class="text-sm mb-0">{{ payment.nomor_telepon }}</p>
                  </div>
                </div>
              </div>
            </div>

            <!-- Invoice Items -->
            <div class="card mb-4 shadow-sm">
              <div class="card-header pb-3 pt-4 px-4">
                <h5 class="mb-0">Rincian Layanan</h5>
              </div>
              <div class="card-body px-0 pb-0">
                <div class="table-responsive">
                  <table class="table table-flush mb-0">
                    <thead class="bg-gray-100">
                      <tr class="border-bottom">
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder px-4 py-3">Deskripsi</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder px-4 py-3 text-end">Harga</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(item, index) in payment.items" :key="index" class="border-bottom">
                        <td class="px-4 py-3">
                          <p class="text-sm font-weight-bold mb-1">{{ item.description }}</p>
                          <p class="text-xs text-secondary mb-0">{{ item.details }}</p>
                        </td>
                        <td class="px-4 py-3 text-end">
                          <p class="text-sm font-weight-bold mb-0">Rp {{ formatCurrency(item.amount) }}</p>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>

                <!-- Summary -->
                <div class="px-4 py-3 border-top bg-gray-50">
                  <div class="row">
                    <div class="col-md-8"></div>
                    <div class="col-md-4">
                      <div class="mb-2">
                        <div class="d-flex justify-content-between mb-2">
                          <p class="text-sm text-secondary mb-0">Subtotal</p>
                          <p class="text-sm font-weight-bold mb-0">Rp {{ formatCurrency(payment.subtotal) }}</p>
                        </div>
                      </div>
                      <div class="mb-3">
                        <div class="d-flex justify-content-between">
                          <p class="text-sm text-secondary mb-0">Pajak (10%)</p>
                          <p class="text-sm font-weight-bold mb-0">Rp {{ formatCurrency(payment.tax) }}</p>
                        </div>
                      </div>
                      <div class="border-top pt-3">
                        <div class="d-flex justify-content-between">
                          <p class="text-uppercase text-secondary text-xxs font-weight-bolder mb-0">Total Pembayaran</p>
                        <h5 class="mb-0 text-primary">Rp {{ formatCurrency(payment.jumlah_total) }}</h5>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Payment Confirmation Form -->
            <div v-if="payment.status === 'Belum Bayar'" class="card mb-4 shadow-sm">
              <div class="card-header pb-3 pt-4 px-4">
                <h5 class="mb-0">Konfirmasi Pembayaran</h5>
              </div>
              <div class="card-body px-4 pb-4">
                <form @submit.prevent="confirmPayment">
                  <div class="mb-3">
                    <label class="form-label">Nama Penerima Pembayaran <span class="text-danger">*</span></label>
                    <input
                      v-model="confirmationForm.nama_penerima"
                      type="text"
                      class="form-control"
                      placeholder="Nama penerima pembayaran"
                      required>
                    <small class="text-secondary">Siapa yang menerima pembayaran dari pemilik hewan</small>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                    <select v-model="confirmationForm.metode_pembayaran" class="form-select" required>
                      <option value="">-- Pilih Metode Pembayaran --</option>
                      <option value="tunai">Tunai</option>
                      <option value="non-tunai">Non-Tunai (Transfer, Kartu Kredit, E-Wallet)</option>
                    </select>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Catatan Tambahan</label>
                    <textarea
                      v-model="confirmationForm.catatan"
                      class="form-control"
                      rows="3"
                      placeholder="Catatan tambahan untuk pembayaran ini"></textarea>
                  </div>

                  <div class="alert alert-info alert-with-icon" role="alert">
                    <span class="alert-text"><strong>Perhatian!</strong> Setelah mengklik tombol konfirmasi, status pembayaran akan berubah menjadi <strong>Sudah Bayar</strong>.</span>
                  </div>

                  <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                      <i class="fa fa-check me-2"></i>Konfirmasi Pembayaran
                    </button>
                    <button type="button" class="btn btn-secondary" @click="resetForm">
                      <i class="fa fa-redo me-2"></i>Reset Form
                    </button>
                  </div>
                </form>
              </div>
            </div>

            <!-- Payment History (if already paid) -->
            <div v-else class="card mb-4 shadow-sm">
              <div class="card-header pb-3 pt-4 px-4">
                <h5 class="mb-0">Informasi Pembayaran</h5>
              </div>
              <div class="card-body px-4 pb-4">
                <div class="row mb-3">
                  <div class="col-md-6">
                    <p class="text-xs text-secondary text-uppercase mb-1 font-weight-bold">Nama Penerima</p>
                    <h6 class="mb-3">{{ payment.nama_penerima || '-' }}</h6>
                  </div>
                  <div class="col-md-6">
                    <p class="text-xs text-secondary text-uppercase mb-1 font-weight-bold">Metode Pembayaran</p>
                    <h6 class="mb-3">{{ payment.metode_pembayaran || '-' }}</h6>
                  </div>
                </div>
                <div class="row mb-3">
                  <div class="col-md-6">
                    <p class="text-xs text-secondary text-uppercase mb-1 font-weight-bold">Tanggal Pembayaran</p>
                    <h6 class="mb-3">{{ payment.tanggal_pembayaran ? formatDate(payment.tanggal_pembayaran) : '-' }}</h6>
                  </div>
                  <div class="col-md-6">
                    <p class="text-xs text-secondary text-uppercase mb-1 font-weight-bold">Jumlah Dibayar</p>
                    <h6 class="mb-0 text-success">Rp {{ formatCurrency(payment.jumlah_total) }}</h6>
                  </div>
                </div>
              </div>
            </div>

            <!-- Action Buttons -->
            <div class="row mb-5">
              <div class="col-lg-8 mx-auto">
                <div class="d-flex justify-content-center gap-3">
                  <button class="btn btn-info" @click="printPayment">
                    <i class="fa fa-print me-2"></i>Cetak Pembayaran
                  </button>
                  <!-- <button v-if="payment.status === 'Belum Lunas'" class="btn btn-warning" @click="sendReminder">
                    <i class="fa fa-bell me-2"></i>Kirim Pengingat
                  </button> -->
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </body>
</template>

<script>
export default {
  name: 'DetailPembayaran',
  data() {
    return {
      payment: {
        id: 1,
        invoice_number: 'INV-2024-00122',
        rekam_medis_id: 1,
        nama_penerima: '',
        nama_hewan: 'Fluffy',
        alamat: 'Jl. Merdeka No. 123, Jakarta Selatan',
        nomor_telepon: '08123456789',
        jumlah_total: 495000,
        status: 'Belum Bayar', // 'Belum Bayar' atau 'Sudah Bayar'
        metode_pembayaran: null, // 'tunai' atau 'non-tunai'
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
      },
      confirmationForm: {
        nama_penerima: '',
        metode_pembayaran: '',
        catatan: ''
      }
    };
  },

  methods: {
    formatDate(date) {
      return new Intl.DateTimeFormat('id-ID', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
      }).format(new Date(date));
    },

    formatCurrency(amount) {
      return new Intl.NumberFormat('id-ID').format(amount);
    },

    getStatusBadgeClass(status) {
      if (status === 'Belum Bayar') return 'bg-warning';
      if (status === 'Sudah Bayar') return 'bg-success';
      return 'bg-secondary';
    },

    confirmPayment() {
      if (!this.confirmationForm.nama_penerima || !this.confirmationForm.metode_pembayaran) {
        alert('Mohon isi semua field yang diperlukan');
        return;
      }

      // Update payment status
      this.payment.status = 'Sudah Bayar';
      this.payment.nama_penerima = this.confirmationForm.nama_penerima;
      this.payment.metode_pembayaran = this.confirmationForm.metode_pembayaran;
      this.payment.tanggal_pembayaran = new Date();

      alert('Pembayaran telah dikonfirmasi');
      console.log('Payment confirmed:', this.confirmationForm);
    },

    resetForm() {
      this.confirmationForm = {
        nama_penerima: '',
        metode_pembayaran: '',
        catatan: ''
      };
    },

    printPayment() {
      console.log('Membuka preview cetak pembayaran:', this.payment.invoice_number);
      this.$router.push(`/print-pembayaran/${this.payment.id}`);
    },

    sendReminder() {
      alert('Pengingat pembayaran telah dikirim kepada pemilik hewan');
      console.log('Reminder sent for invoice:', this.payment.invoice_number);
    },

    goBack() {
      this.$router.go(-1);
    }
  }
};
</script>

<style scoped>
@media print {
  .btn,
  .d-flex.gap-3,
  .d-flex.gap-2,
  .d-flex.align-items-center.gap-3,
  form {
    display: none !important;
  }

  body {
    background: white !important;
  }

  .main-content {
    margin-left: 0 !important;
  }

  .card {
    box-shadow: none !important;
    border: 1px solid #dee2e6;
    page-break-inside: avoid;
  }
}

.alert-with-icon {
  display: flex;
  align-items: flex-start;
  padding: 1rem;
}

.alert-with-icon .alert-text {
  margin: 0;
}
</style>
