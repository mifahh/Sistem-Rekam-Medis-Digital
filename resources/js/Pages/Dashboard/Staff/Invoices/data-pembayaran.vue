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
        </div>
        <div class="card-body px-0 pt-0 pb-2">
          <div class="table-responsive p-3">
            <DataTableVue :data="filteredPayments" :columns="paymentColumns" :options="paymentOptions" class="display table table-striped align-items-center mb-0"></DataTableVue>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { ref, computed, onMounted, watch, nextTick, inject } from 'vue'
import DataTablesCore from 'datatables.net-bs5'
import DataTableVue from 'datatables.net-vue3'
import Layout from '@/Layouts/Layout.vue';
import SearchableSelect from '@/Components/SearchableSelect.vue';
import { apiRequest } from '@/helpers/fetchHelper'
import { clearErrors, assignErrors } from '@/helpers/formHelper'

defineOptions({ layout: Layout })

const addNotification = inject('addNotification');

const page = usePage();
DataTableVue.use(DataTablesCore)

// State
const filterStatus = ref('')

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

const payments = ref([
  {
    id: 1,
    invoiceNumber: 'INV-2024-00123',
    ownerName: 'Budi Santoso',
    petName: 'Fluffy',
    totalAmount: 495000,
    status: 'Belum Bayar'
  },
  {
    id: 2,
    invoiceNumber: 'INV-2024-00122',
    ownerName: 'Siti Rahayu',
    petName: 'Max',
    totalAmount: 350000,
    status: 'Sudah Bayar'
  },
  {
    id: 3,
    invoiceNumber: 'INV-2024-00121',
    ownerName: 'Ahmad Wijaya',
    petName: 'Tweety',
    totalAmount: 150000,
    status: 'Sudah Bayar'
  },
  {
    id: 4,
    invoiceNumber: 'INV-2024-00120',
    ownerName: 'Budi Santoso',
    petName: 'Fluffy',
    totalAmount: 200000,
    status: 'Belum Bayar'
  },
  {
    id: 5,
    invoiceNumber: 'INV-2024-00119',
    ownerName: 'Siti Rahayu',
    petName: 'Max',
    totalAmount: 400000,
    status: 'Sudah Bayar'
  }
])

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
  attachViewButtonListeners()
})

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
