<template>
  <div class="row mb-4">
    <div class="col-12">
      <div class="d-flex align-items-center gap-3 mb-4">
        <ArrowNav :routeFunction="goBack" color="white" size="fa-2x" direction="left" />
        <h3 class="text-white">Detail Pembayaran - {{ invoice.invoice_number }}</h3>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-lg-10 mx-auto">

      <!-- Invoice Info -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header pb-3 pt-4 px-4">
          <h5 class="mb-0">Informasi Invoice</h5>
        </div>
        <div class="card-body px-4 pb-4">
          <div class="row mb-3">
            <div class="col-md-3">
              <p class="text-sm text-secondary mb-1">Nomor Invoice</p>
              <h6 class="mb-0">{{ invoice.invoice_number }}</h6>
            </div>
            <div class="col-md-3">
              <p class="text-sm text-secondary mb-1">Status</p>
              <span :class="getStatusBadge(invoice.status)">{{ invoice.status }}</span>
            </div>
            <div class="col-md-3">
              <p class="text-sm text-secondary mb-1">Tanggal Pembayaran</p>
              <h6 class="mb-0">{{ formatDate(invoice.tanggal_pembayaran) }}</h6>
            </div>
            <div class="col-md-3">
              <p class="text-sm text-secondary mb-1">Metode Pembayaran</p>
              <h6 class="mb-0">{{ invoice.metode_pembayaran || '-' }}</h6>
            </div>
          </div>
        </div>
      </div>

      <!-- Penerima & Alamat -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header pb-3 pt-4 px-4">
          <h5 class="mb-0">Informasi Penerima</h5>
        </div>
        <div class="card-body px-4 pb-4">
          <div class="row mb-3">
            <div class="col-md-6">
              <p class="text-sm text-secondary mb-1">Nama Penerima</p>
              <h6 class="mb-3">{{ invoice.nama_penerima }}</h6>
            </div>
            <div class="col-md-6">
              <p class="text-sm text-secondary mb-1">Nomor Telepon</p>
              <h6 class="mb-3">{{ invoice.nomor_telepon }}</h6>
            </div>
          </div>
          <div>
            <p class="text-sm text-secondary mb-1">Alamat</p>
            <p class="mb-0" style="white-space: pre-wrap;">{{ invoice.alamat }}</p>
          </div>
        </div>
      </div>

      <!-- Pasien Info (if exists) -->
      <div v-if="invoice.hewan" class="card mb-4 shadow-sm">
        <div class="card-header pb-3 pt-4 px-4">
          <h5 class="mb-0">Informasi Pasien</h5>
        </div>
        <div class="card-body px-4 pb-4">
          <div class="row">
            <div class="col-md-6">
              <p class="text-sm text-secondary mb-1">Nama Pasien</p>
              <h6 class="mb-3">{{ invoice.hewan.nama_hewan }}</h6>
            </div>
            <div class="col-md-6">
              <p class="text-sm text-secondary mb-1">Pemilik</p>
              <h6 class="mb-0">{{ invoice.pemilik?.nama_lengkap || '-' }}</h6>
            </div>
          </div>
        </div>
      </div>

      <!-- Tindakan Section -->
      <div v-if="itemsByCategory.tindakan.length > 0" class="card mb-4 shadow-sm">
        <div class="card-header pb-3 pt-4 px-4">
          <h5 class="mb-0"><i class="fa fa-syringe me-2"></i>Tindakan / Terapi</h5>
        </div>
        <div class="card-body px-4 pb-4">
          <div class="table-responsive">
            <table class="table table-sm table-borderless">
              <thead>
                <tr class="border-bottom">
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Tindakan</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Harga</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Jumlah</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-end">Subtotal</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(item, index) in itemsByCategory.tindakan" :key="`tindakan-${index}`" class="border-bottom">
                  <td class="text-sm font-weight-bold">{{ extractItemName(item.item_name) }}</td>
                  <td class="text-sm">Rp {{ formatCurrency(item.price_at_that_time) }}</td>
                  <td class="text-sm">{{ item.qty }}</td>
                  <td class="text-sm text-end"><strong>Rp {{ formatCurrency(item.subtotal) }}</strong></td>
                </tr>
                <tr class="bg-light">
                  <td colspan="3" class="text-end"><strong>Total Tindakan</strong></td>
                  <td class="text-sm text-end"><strong>Rp {{ formatCurrency(getCategoryTotal('tindakan')) }}</strong></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Pemeriksaan Penunjang Section -->
      <div v-if="itemsByCategory.pemeriksaan.length > 0" class="card mb-4 shadow-sm">
        <div class="card-header pb-3 pt-4 px-4">
          <h5 class="mb-0"><i class="fa fa-stethoscope me-2"></i>Pemeriksaan Penunjang</h5>
        </div>
        <div class="card-body px-4 pb-4">
          <div class="table-responsive">
            <table class="table table-sm table-borderless">
              <thead>
                <tr class="border-bottom">
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Pemeriksaan</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Harga</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Jumlah</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-end">Subtotal</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(item, index) in itemsByCategory.pemeriksaan" :key="`pemeriksaan-${index}`" class="border-bottom">
                  <td class="text-sm font-weight-bold">{{ extractItemName(item.item_name) }}</td>
                  <td class="text-sm">Rp {{ formatCurrency(item.price_at_that_time) }}</td>
                  <td class="text-sm">{{ item.qty }}</td>
                  <td class="text-sm text-end"><strong>Rp {{ formatCurrency(item.subtotal) }}</strong></td>
                </tr>
                <tr class="bg-light">
                  <td colspan="3" class="text-end"><strong>Total Pemeriksaan</strong></td>
                  <td class="text-sm text-end"><strong>Rp {{ formatCurrency(getCategoryTotal('pemeriksaan')) }}</strong></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Resep Section -->
      <div v-if="itemsByCategory.resep.length > 0" class="card mb-4 shadow-sm">
        <div class="card-header pb-3 pt-4 px-4">
          <h5 class="mb-0"><i class="fa fa-pills me-2"></i>Obat / Resep</h5>
        </div>
        <div class="card-body px-4 pb-4">
          <div class="table-responsive">
            <table class="table table-sm table-borderless">
              <thead>
                <tr class="border-bottom">
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Obat</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Harga</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Jumlah</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-end">Subtotal</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(item, index) in itemsByCategory.resep" :key="`resep-${index}`" class="border-bottom">
                  <td class="text-sm font-weight-bold">{{ extractItemName(item.item_name) }}</td>
                  <td class="text-sm">Rp {{ formatCurrency(item.price_at_that_time) }}</td>
                  <td class="text-sm">{{ item.qty }}</td>
                  <td class="text-sm text-end"><strong>Rp {{ formatCurrency(item.subtotal) }}</strong></td>
                </tr>
                <tr class="bg-light">
                  <td colspan="3" class="text-end"><strong>Total Obat</strong></td>
                  <td class="text-sm text-end"><strong>Rp {{ formatCurrency(getCategoryTotal('resep')) }}</strong></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Penitipan Section -->
      <div v-if="itemsByCategory.penitipan.length > 0" class="card mb-4 shadow-sm">
        <div class="card-header pb-3 pt-4 px-4">
          <h5 class="mb-0"><i class="fa fa-box me-2"></i>Penitipan</h5>
        </div>
        <div class="card-body px-4 pb-4">
          <div class="table-responsive">
            <table class="table table-sm table-borderless">
              <thead>
                <tr class="border-bottom">
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Tipe</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Tanggal</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Harga/Hari</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Jumlah Hari</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-end">Subtotal</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(item, index) in itemsByCategory.penitipan" :key="`penitipan-${index}`" class="border-bottom">
                  <td class="text-sm font-weight-bold">{{ extractItemName(item.item_name) }}</td>
                  <td class="text-sm">{{ formatDate(item.item_start_date) }} s/d {{ formatDate(item.item_end_date) }}</td>
                  <td class="text-sm">Rp {{ formatCurrency(item.price_at_that_time) }}</td>
                  <td class="text-sm">{{ item.qty }} hari</td>
                  <td class="text-sm text-end"><strong>Rp {{ formatCurrency(item.subtotal) }}</strong></td>
                </tr>
                <tr class="bg-light">
                  <td colspan="4" class="text-end"><strong>Total Penitipan</strong></td>
                  <td class="text-sm text-end"><strong>Rp {{ formatCurrency(getCategoryTotal('penitipan')) }}</strong></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Rawat Inap Section -->
      <div v-if="itemsByCategory.rawat.length > 0" class="card mb-4 shadow-sm">
        <div class="card-header pb-3 pt-4 px-4">
          <h5 class="mb-0"><i class="fa fa-hospital me-2"></i>Rawat Inap / Intensif</h5>
        </div>
        <div class="card-body px-4 pb-4">
          <div class="table-responsive">
            <table class="table table-sm table-borderless">
              <thead>
                <tr class="border-bottom">
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Tipe</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Tanggal</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Harga/Hari</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Jumlah Hari</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-end">Subtotal</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(item, index) in itemsByCategory.rawat" :key="`rawat-${index}`" class="border-bottom">
                  <td class="text-sm font-weight-bold">{{ extractItemName(item.item_name) }}</td>
                  <td class="text-sm">{{ formatDate(item.item_start_date) }} s/d {{ formatDate(item.item_end_date) }}</td>
                  <td class="text-sm">Rp {{ formatCurrency(item.price_at_that_time) }}</td>
                  <td class="text-sm">{{ item.qty }} hari</td>
                  <td class="text-sm text-end"><strong>Rp {{ formatCurrency(item.subtotal) }}</strong></td>
                </tr>
                <tr class="bg-light">
                  <td colspan="4" class="text-end"><strong>Total Rawat Inap</strong></td>
                  <td class="text-sm text-end"><strong>Rp {{ formatCurrency(getCategoryTotal('rawat')) }}</strong></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Lain-lain Section -->
      <div v-if="itemsByCategory.lain.length > 0" class="card mb-4 shadow-sm">
        <div class="card-header pb-3 pt-4 px-4">
          <h5 class="mb-0"><i class="fa fa-list me-2"></i>Lain-lain</h5>
        </div>
        <div class="card-body px-4 pb-4">
          <div class="table-responsive">
            <table class="table table-sm table-borderless">
              <thead>
                <tr class="border-bottom">
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Deskripsi</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-end">Subtotal</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(item, index) in itemsByCategory.lain" :key="`lain-${index}`" class="border-bottom">
                  <td class="text-sm font-weight-bold">{{ extractItemName(item.item_name) }}</td>
                  <td class="text-sm text-end"><strong>Rp {{ formatCurrency(item.subtotal) }}</strong></td>
                </tr>
                <tr class="bg-light">
                  <td class="text-end"><strong>Total Lain-lain</strong></td>
                  <td class="text-sm text-end"><strong>Rp {{ formatCurrency(getCategoryTotal('lain')) }}</strong></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Total Summary -->
      <div class="card mb-4 shadow-sm bg-light">
        <div class="card-body px-4 py-3">
          <div class="row mb-3" v-if="invoice.harga_jasa_dokter > 0">
            <div class="col-md-6">
              <p class="text-sm text-secondary mb-1">Harga Jasa Dokter</p>
              <h6 class="mb-0">Rp{{ formatCurrency(invoice.harga_jasa_dokter) }}</h6>
            </div>
          </div>
          <hr class="my-3">
          <div class="row">
            <div class="col-12">
              <p class="text-sm text-secondary mb-1">TOTAL PEMBAYARAN</p>
              <h4 class="mb-0 text-primary">Rp{{ formatCurrency(invoice.jumlah_total) }}</h4>
            </div>
          </div>
        </div>
      </div>

      <!-- Payment Confirmation (if not paid) -->
      <div v-if="invoice.status === 'Belum Bayar'" class="card mb-4 shadow-sm border-warning">
        <div class="card-header pb-3 pt-4 px-4 bg-light">
          <h5 class="mb-0 text-dark"><i class="fa fa-credit-card me-2"></i>Konfirmasi Pembayaran</h5>
        </div>
        <div class="card-body px-4 pb-4">
          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
              <select
                v-model="paymentForm.metode_pembayaran"
                class="form-select"
                :class="{ 'is-invalid': paymentErrors.metode_pembayaran }"
              >
                <option value="">Pilih Metode Pembayaran</option>
                <option value="Tunai">Tunai</option>
                <option value="Transfer">Transfer</option>
                <option value="EDC">EDC</option>
                <option value="QRIS">QRIS</option>
              </select>
              <small v-if="paymentErrors.metode_pembayaran" class="text-danger d-block mt-1">{{ paymentErrors.metode_pembayaran }}</small>
            </div>
            <div class="col-md-6">
              <label class="form-label">Tanggal Pembayaran <span class="text-danger">*</span></label>
              <input
                v-model="paymentForm.tanggal_pembayaran"
                type="date"
                class="form-control"
                :class="{ 'is-invalid': paymentErrors.tanggal_pembayaran }"
              >
              <small v-if="paymentErrors.tanggal_pembayaran" class="text-danger d-block mt-1">{{ paymentErrors.tanggal_pembayaran }}</small>
            </div>
          </div>

          <div class="d-flex gap-2">
            <button
              class="btn btn-success flex-grow-1"
              @click="confirmPayment"
              :disabled="isSubmitting"
            >
              <i class="fa fa-check me-2"></i> {{ isSubmitting ? 'Memproses...' : 'Konfirmasi Pembayaran' }}
            </button>
            <button class="btn btn-secondary" @click="goBack" :disabled="isSubmitting">
              <i class="fa fa-times me-2"></i> Batal
            </button>
          </div>
        </div>
      </div>

      <!-- Print Button -->
      <div v-if="invoice.status === 'Sudah Bayar'" class="card mb-4 shadow-sm">
        <div class="card-body px-4 pb-4">
          <button
            class="btn btn-info w-100"
            @click="printInvoice"
          >
            <i class="fa fa-print me-2"></i> Cetak Invoice
          </button>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup>
import Layout from '@/Layouts/Layout.vue';
import { ref, reactive, computed, onMounted, inject } from 'vue';
import { router } from '@inertiajs/vue3';
import { clearErrors } from '@/helpers/formHelper';
import { apiRequest } from '@/helpers/fetchHelper';
import { formatCurrency } from '@/helpers/stringHelper';
import ArrowNav from '@/Components/ArrowNav.vue';
import { formatDate } from '@/helpers/dateHelper';

defineOptions({ layout: Layout })

const props = defineProps({
  invoice: {
    type: Object,
    required: true
  }
})

const addNotification = inject('addNotification');

const isSubmitting = ref(false);
const paymentErrors = reactive({});

const paymentForm = reactive({
  metode_pembayaran: '',
  tanggal_pembayaran: new Date().toISOString().split('T')[0]
});

const itemsByCategory = computed(() => {
  const categories = {
    tindakan: [],
    pemeriksaan: [],
    resep: [],
    penitipan: [],
    rawat: [],
    lain: []
  };

  if (!props.invoice.items) return categories;

  props.invoice.items.forEach(item => {
    if (item.item_name.startsWith('tindakan_')) {
      categories.tindakan.push(item);
    } else if (item.item_name.startsWith('pemeriksaan_')) {
      categories.pemeriksaan.push(item);
    } else if (item.item_name.startsWith('resep_')) {
      categories.resep.push(item);
    } else if (item.item_name.startsWith('penitipan_')) {
      categories.penitipan.push(item);
    } else if (item.item_name.startsWith('rawat_')) {
      categories.rawat.push(item);
    } else if (item.item_name.startsWith('lain_')) {
      categories.lain.push(item);
    }
  });

  return categories;
});

onMounted(() => {
  document.title = 'Detail Pembayaran - K-One Animal Care';
});

function extractItemName(itemName) {
  const parts = itemName.split('_');
  if (parts.length > 1) {
    return parts.slice(1).join('_');
  }
  return itemName;
}

function getStatusBadge(status) {
  return status === 'Sudah Bayar'
    ? 'badge bg-success p-2'
    : 'badge bg-warning p-2';
}

function getCategoryTotal(category) {
  return itemsByCategory.value[category].reduce((sum, item) => sum + item.subtotal, 0);
}

function confirmPayment() {
  if (isSubmitting.value) return;

  isSubmitting.value = true;
  clearErrors(paymentErrors);

  const payload = {
    metode_pembayaran: paymentForm.metode_pembayaran,
    tanggal_pembayaran: paymentForm.tanggal_pembayaran
  };

  apiRequest(route('invoice.confirmPayment', props.invoice.id), 'POST', payload)
    .then(data => {
      if (data.success) {
        addNotification('success', data.message || 'Pembayaran berhasil dikonfirmasi');
        router.reload({ only: ['invoice'], preserveScroll: true });
      } else if (data.errors) {
        Object.assign(paymentErrors, data.errors);
        addNotification('danger', 'Periksa kembali data yang disubmit');
      } else {
        addNotification('danger', data.message || 'Gagal mengkonfirmasi pembayaran');
      }
      isSubmitting.value = false;
    })
    .catch(err => {
      addNotification('danger', err?.message || 'Terjadi kesalahan sistem');
      isSubmitting.value = false;
    });
}

function printInvoice() {
  router.get(route('invoice.print', props.invoice.id));
}

function goBack() {
  if (window.history.length > 1) {
    window.history.back();
  } else {
    router.visit(route('daftar-pembayaran'));
  }
}
</script>

<style scoped>
.card {
  border: 0;
  box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

.badge {
  font-weight: 500;
}

@media print {
  body { background: white !important; }
  .btn, .d-flex, header, .navbar, .sidebar { display: none !important; }
  .card { box-shadow: none !important; border: 1px solid #dee2e6 !important; }
  main { margin-left: 0 !important; padding: 0 !important; }
}
</style>
