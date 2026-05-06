<template>
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header pb-0 d-flex justify-content-between align-items-center">
          <h6>Daftar Pembayaran</h6>
          <div>
            <label class="form-label me-2 d-inline">Filter Status:</label>
            <select v-model="filterStatus" class="form-select d-inline py-0" style="width: auto;">
              <option value="">Semua</option>
              <option value="Belum Bayar">Belum Bayar</option>
              <option value="Sudah Bayar">Sudah Bayar</option>
            </select>
          </div>
          <button @click="openAddInvoiceModal" class="btn btn-sm btn-primary">
            <i class="fa fa-plus"></i> Buat Invoice Baru
          </button>
        </div>
        <div class="card-body px-0 pt-0 pb-2">
          <div class="table-responsive p-3">
            <DataTableVue :data="filteredPayments" :columns="paymentColumns" :options="paymentOptions" class="display table table-striped align-items-center mb-0"></DataTableVue>
          </div>
        </div>
      </div>
    </div>
  </div>

    <!-- Modal Invoice -->
  <Modal
    :show="showModal"
    title="Buat Invoice"
    size="lg"
    @close="closeModal"
    @confirm="save"
    :submit-state="isSubmittingInvoice"
    :primary-button-text="InvoiceMode === 'create' ? 'Simpan' : 'Perbarui'"
  >
    <form @submit.prevent="saveInvoice">
      <div class="mb-3">
        <label class="form-label">Nama Tindakan <span class="text-danger">*</span></label>
        <input
          v-model="therapyForm.nama_tindakan"
          type="text"
          class="form-control"
          :class="{ 'is-invalid': therapyErrors.nama_tindakan }"
          placeholder="Contoh: Vaksin Rabies"
          :disabled="isSubmittingTherapy"
        >
        <small v-if="therapyErrors.nama_tindakan" class="text-danger d-block mt-1">{{ therapyErrors.nama_tindakan }}</small>
      </div>
      <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea
          v-model="therapyForm.deskripsi"
          class="form-control"
          rows="3"
          placeholder="Masukkan deskripsi tindakan(Opsional)"
          :disabled="isSubmittingTherapy"
        ></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Harga <span class="text-danger">*</span></label>
        <input
          v-model.number="therapyForm.harga_dasar"
          type="number"
          class="form-control"
          :class="{ 'is-invalid': therapyErrors.harga_dasar }"
          placeholder="Contoh: 150000"
          min="0"
          :disabled="isSubmittingTherapy"
        >
        <small v-if="therapyErrors.harga_dasar" class="text-danger d-block mt-1">{{ therapyErrors.harga_dasar }}</small>
      </div>
    </form>
  </Modal>
</template>

<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { ref, computed, onMounted, watch, nextTick, inject } from 'vue'
import DataTablesCore from 'datatables.net-bs5'
import DataTableVue from 'datatables.net-vue3'
import Layout from '@/Layouts/Layout.vue';
import SearchableSelect from '@/Components/SearchableSelect.vue';
import Modal from '@/Components/Modal.vue';
import { apiRequest } from '@/helpers/fetchHelper'
import { clearErrors, assignErrors } from '@/helpers/formHelper'
import { reactive } from 'vue';

defineOptions({ layout: Layout })

const addNotification = inject('addNotification');

const page = usePage();
DataTableVue.use(DataTablesCore)

// State
const filterStatus = ref('')
const showModal = ref(false)
const isSubmitting = ref(false)

const paymentColumns = [
  { data: 'invoiceNumber', title: 'Nomor Invoice' },
  { data: 'ownerName', title: 'Nama Pemilik' },
  { data: 'petName', title: 'Nama Hewan' },
  {
    data: 'totalAmount',
    title: 'Total',
    render: (data) => `Rp ${new Intl.NumberFormat('id-ID').format(data)}`
  },
  {
    data: 'status',
    title: 'Status',
    render: (data) => {
      const badgeClass = data === 'Belum Bayar' ? 'bg-warning' : 'bg-success'
      return `<span class="badge ${badgeClass}">${data}</span>`
    }
  },
  {
    data: null,
    title: 'Aksi',
    orderable: false,
    render: (data, type, row) =>
      `<button class="btn btn-sm btn-info view-payment-btn m-0" data-payment-id="${row.id}"><i class="fa fa-eye"></i> Lihat</button>`
  }
]

const paymentOptions = {
  columnDefs: [{ targets: -1, orderable: false }],
  language: {
    search: 'Cari:',
    lengthMenu: 'Tampilkan _MENU_ data',
    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
    infoEmpty: 'Tidak ada data'
  }
}

const payments = ref([])

const form = reactive({

})

// Computed
const filteredPayments = computed(() => {
  if (!filterStatus.value) {
    return payments.value
  }
  return payments.value.filter(payment => payment.status === filterStatus.value)
})

// Lifecycle
onMounted(() => {
  document.title = 'Daftar Pembayaran - Intelligent system'
  loadData()
  attachViewButtonListeners()
})

function loadData() {
  apiRequest(route(invoice.show)).then(data => {
    if (data.success) {
      payments.value = data.invoices.map(inv => ({
        id: inv.id,
        invoiceNumber: `INV-${String(inv.id).padStart(6, '0')}`,
        ownerName: inv.pemilik ? inv.pemilik.nama_pemilik : 'N/A',
        petName: inv.hewan ? inv.hewan.nama_hewan : 'N/A',
        totalAmount: inv.jumlah_total,
        status: inv.status
      }))
    } else {
      showNotification('danger', data.message || 'Gagal memuat data pembayaran')
    }
  }).catch(err => {
    console.error('Error:', err)
    showNotification('danger', 'Terjadi kesalahan saat memuat data pembayaran')
  })
}

// Watcher
watch(filteredPayments, () => {
  nextTick(() => {
    attachViewButtonListeners()
  })
})

// Methods
function formatCurrency(value) {
  return new Intl.NumberFormat('id-ID').format(value)
}

function getStatusBadgeClass(status) {
  if (status === 'Belum Bayar') return 'bg-warning'
  if (status === 'Sudah Bayar') return 'bg-success'
  return 'bg-secondary'
}

function viewPaymentDetails(paymentId) {
  router.push(`/detail-pembayaran/${paymentId}`)
}

function attachViewButtonListeners() {
  const buttons = document.querySelectorAll('.view-payment-btn')
  buttons.forEach(button => {
    button.addEventListener('click', (e) => {
      e.preventDefault()
      const paymentId = button.getAttribute('data-payment-id')
      viewPaymentDetails(paymentId)
    })
  })
}

// Modal methods
function openAddInvoiceModal() {
  Object.assign(form, { id: null, nama_pemeriksaan: '', harga_dasar: 0, deskripsi: '' })
  clearErrors(errors)
  showModal.value = true
}

function closeModal() {
  showModal.value = false
  Object.assign(form, { id: null, nama_pemeriksaan: '', harga_dasar: 0, deskripsi: '' })
  clearErrors(errors)
}

function save() {
  if (isSubmitting.value) return

  isSubmitting.value = true
  clearErrors(errors)

  const endpoint = mode.value === 'create'
    ? route('pemeriksaan-penunjang.store')
    : route('pemeriksaan-penunjang.update', form.id)

  const method = mode.value === 'create' ? 'POST' : 'PUT'

  const payload = {
    nama_pemeriksaan: form.nama_pemeriksaan,
    harga_dasar: form.harga_dasar,
    deskripsi: form.deskripsi
  }

  apiRequest(endpoint, method, payload)
    .then(data => {
      if (data.success) {
        loadData()
        closeModal()
        showNotification('success', data.message || 'Data berhasil disimpan')
      } else {
        if (data.errors) {
          assignErrors(errors, data.errors)
        } else {
          showNotification('danger', data.message || 'Gagal menyimpan data')
        }
      }
      isSubmitting.value = false
    })
    .catch(err => {
      console.error('Error:', err)
      showNotification('danger', 'Terjadi kesalahan saat menyimpan data')
      isSubmitting.value = false
    })
}
</script>

<style scoped>
.card {
  border: 0;
  box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

.table {
  font-size: 0.875rem;
}

.badge {
  padding: 0.5rem 0.75rem;
  font-size: 0.75rem;
  font-weight: 600;
}

.form-select {
  border: 1px solid #d2d6de;
  border-radius: 0.375rem;
  padding: 0.625rem 0.875rem;
  font-size: 0.875rem;
}

.form-control:focus {
  border-color: #80bdff;
  box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}
</style>
