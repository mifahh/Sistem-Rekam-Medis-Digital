<template>
  <!-- Tabel Terapi/Tindakan -->
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header pb-0 d-flex justify-content-between align-items-center">
          <h6>Tabel Tindakan/Terapi</h6>
          <button @click="openAddTherapyModal" class="btn btn-sm btn-primary">
            <i class="fa fa-plus"></i> Tambah Tindakan
          </button>
        </div>
        <div class="card-body px-0 pt-0 pb-2">
          <div class="table-responsive p-3">
            <DataTableVue :data="therapies" :columns="therapyColumns" :options="therapyOptions_table" class="table table-hover align-items-center mb-0"></DataTableVue>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Tabel Obat -->
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header pb-0 d-flex justify-content-between align-items-center">
          <h6>Tabel Obat</h6>
          <button @click="openAddDrugModal" class="btn btn-sm btn-primary">
            <i class="fa fa-plus"></i> Tambah Obat
          </button>
        </div>
        <div class="card-body px-0 pt-0 pb-2">
          <div class="table-responsive p-3">
            <DataTableVue :data="drugs" :columns="drugColumns" :options="drugOptions_table" class="table table-hover align-items-center mb-0"></DataTableVue>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Tindakan -->
  <Modal
    :show="showTherapyModal"
    :title="therapyMode === 'create' ? 'Tambah Tindakan' : 'Edit Tindakan'"
    :mode="therapyMode"
    size="lg"
    @close="closeTherapyModal"
    @confirm="saveTherapy"
    :submit-state="isSubmittingTherapy"
    :primary-button-text="therapyMode === 'create' ? 'Simpan' : 'Perbarui'"
  >
    <form @submit.prevent="saveTherapy">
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

  <!-- Modal Obat -->
  <Modal
    :show="showDrugModal"
    :title="drugMode === 'create' ? 'Tambah Obat' : 'Edit Obat'"
    :mode="drugMode"
    size="lg"
    @close="closeDrugModal"
    @confirm="saveDrug"
    :submit-state="isSubmittingDrug"
    :primary-button-text="drugMode === 'create' ? 'Simpan' : 'Perbarui'"
  >
    <form @submit.prevent="saveDrug">
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Nama Obat <span class="text-danger">*</span></label>
          <input
            v-model="drugForm.nama_obat"
            type="text"
            class="form-control"
            :class="{ 'is-invalid': drugErrors.nama_obat }"
            placeholder="Contoh: Amoxicillin"
            :disabled="isSubmittingDrug"
          >
          <small v-if="drugErrors.nama_obat" class="text-danger d-block mt-1">{{ drugErrors.nama_obat }}</small>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Satuan <span class="text-danger">*</span></label>
          <input
            v-model="drugForm.satuan"
            type="text"
            class="form-control"
            :class="{ 'is-invalid': drugErrors.satuan }"
            placeholder="Contoh: Tablet, Botol, Tube"
            :disabled="isSubmittingDrug"
          >
          <small v-if="drugErrors.satuan" class="text-danger d-block mt-1">{{ drugErrors.satuan }}</small>
        </div>
      </div>
      <div class="row">
        <div class="col-md-4 mb-3">
          <label class="form-label">Harga per Satuan <span class="text-danger">*</span></label>
          <input
            v-model.number="drugForm.harga_satuan"
            type="number"
            class="form-control"
            :class="{ 'is-invalid': drugErrors.harga_satuan }"
            placeholder="Contoh: 5000"
            min="0"
            :disabled="isSubmittingDrug"
          >
          <small v-if="drugErrors.harga_satuan" class="text-danger d-block mt-1">{{ drugErrors.harga_satuan }}</small>
        </div>
      </div>
    </form>
  </Modal>

  <!-- Modal Toggle Active Tindakan -->
  <Modal
    :show="showToggleTherapyModal"
    :title="selectedTherapy?.is_active ? 'Nonaktifkan Tindakan' : 'Aktifkan Tindakan'"
    mode="delete"
    size="sm"
    @close="closeToggleTherapyModal"
    @confirm="submitToggleTherapy"
    :submit-state="isTogglingTherapy"
    :primary-button-text="selectedTherapy?.is_active ? 'Nonaktifkan' : 'Aktifkan'"
    :confirm-message="selectedTherapy?.is_active
      ? `Apakah Anda yakin ingin menonaktifkan tindakan '${selectedTherapy?.nama_tindakan}'? Data yang dinonaktifkan tidak akan muncul pada pilihan rekam medis.`
      : `Apakah Anda yakin ingin mengaktifkan kembali tindakan '${selectedTherapy?.nama_tindakan}'?`"
  />

  <!-- Modal Toggle Active Obat -->
  <Modal
    :show="showToggleDrugModal"
    :title="selectedDrug?.is_active ? 'Nonaktifkan Obat' : 'Aktifkan Obat'"
    mode="delete"
    size="sm"
    @close="closeToggleDrugModal"
    @confirm="submitToggleDrug"
    :submit-state="isTogglingDrug"
    :primary-button-text="selectedDrug?.is_active ? 'Nonaktifkan' : 'Aktifkan'"
    :confirm-message="selectedDrug?.is_active
      ? `Apakah Anda yakin ingin menonaktifkan obat '${selectedDrug?.nama_obat}'? Data yang dinonaktifkan tidak akan muncul pada pilihan rekam medis.`
      : `Apakah Anda yakin ingin mengaktifkan kembali obat '${selectedDrug?.nama_obat}'?`"
  />
</template>

<script setup>
import DataTablesCore from 'datatables.net-bs5'
import DataTableVue from 'datatables.net-vue3'
import { ref, reactive, onMounted, watch } from 'vue'
import Layout from '@/Layouts/Layout.vue'
import Modal from '@/Components/Modal.vue'
import { apiRequest } from '@/helpers/fetchHelper'
import { clearErrors, assignErrors } from '@/helpers/formHelper'
import { useNotification } from '@/helpers/notificationHelper'
import { getTableOptions } from '@/helpers/datatableHelper'

defineOptions({ layout: Layout })

DataTableVue.use(DataTablesCore)

const { showNotification } = useNotification()

// State
const showTherapyModal = ref(false)
const showDrugModal = ref(false)
const showToggleTherapyModal = ref(false)
const showToggleDrugModal = ref(false)

const therapyMode = ref('create')
const drugMode = ref('create')

const isSubmittingTherapy = ref(false)
const isSubmittingDrug = ref(false)
const isTogglingTherapy = ref(false)
const isTogglingDrug = ref(false)

const selectedTherapy = ref(null)
const selectedDrug = ref(null)

// Data
const therapies = ref([])
const drugs = ref([])

// Forms
const therapyForm = reactive({
  id: null,
  nama_tindakan: '',
  deskripsi: '',
  harga_dasar: 0
})

const therapyErrors = reactive({
  nama_tindakan: '',
  harga_dasar: ''
})

const drugForm = reactive({
  id: null,
  nama_obat: '',
  satuan: '',
  harga_satuan: 0,
})

const drugErrors = reactive({
  nama_obat: '',
  satuan: '',
  harga_satuan: '',
})

// Table columns
const therapyColumns = [
  { data: 'nama_tindakan', title: 'Nama Tindakan' },
  { data: 'deskripsi', title: 'Deskripsi' },
  {
    data: 'harga_dasar',
    title: 'Harga',
    render: (data) => `Rp. ${new Intl.NumberFormat('id-ID').format(data)}`
  },
  {
    data: 'is_active',
    title: 'Status',
    render: (data) => data
      ? `<span class="badge bg-success">Aktif</span>`
      : `<span class="badge bg-danger">Non-aktif</span>`
  },
  {
    data: null,
    title: 'Tindakan',
    orderable: false,
    render: (data, type, row) => `
      <div class="d-flex flex-wrap gap-1">
        <button class="w-75 btn btn-sm btn-info m-0 edit-therapy-btn" data-id="${row.id}"><i class="fa fa-edit"></i> <span class="d-none d-md-inline">Edit</span></button>
        <button class="w-75 btn btn-sm btn-${row.is_active ? 'danger' : 'success'} m-0 toggle-therapy-btn" data-id="${row.id}" title="${row.is_active ? 'Nonaktifkan' : 'Aktifkan'}">
          <i class="fa fa-${row.is_active ? 'ban' : 'check'}"></i>
          <span class="d-none d-md-inline">${row.is_active ? 'Nonaktifkan' : 'Aktifkan'}</span>
        </button>
      </div>
    `
  }
]

const therapyOptions_table = getTableOptions({createdRow: (row, data, dataIndex) => {
    const status = data.is_active;
    if (!status) {
      row.classList.add('table-secondary');
      Array.from(row.children).forEach((td, index) => {
        if (index < 3) {
          td.style.opacity = '0.3';
        }
      });
    }
  }
})

const drugColumns = [
  { data: 'nama_obat', title: 'Nama Obat' },
  {
    data: 'harga_satuan',
    title: 'Harga',
    render: (data) => `Rp. ${new Intl.NumberFormat('id-ID').format(data)}`
  },
  { data: 'satuan', title: 'Satuan' },
  {
    data: 'is_active',
    title: 'Status',
    render: (data) => data
      ? `<span class="badge bg-success">Aktif</span>`
      : `<span class="badge bg-danger">Non-aktif</span>`
  },
  {
    data: null,
    title: 'Tindakan',
    orderable: false,
    render: (data, type, row) => `
      <div class="d-flex flex-wrap gap-1">
        <button class="w-75 btn btn-sm btn-info m-0 edit-drug-btn" data-id="${row.id}"><i class="fa fa-edit"></i> <span class="d-none d-md-inline">Edit</span></button>
        <button class="w-75 btn btn-sm btn-${row.is_active ? 'danger' : 'success'} m-0 toggle-drug-btn" data-id="${row.id}" title="${row.is_active ? 'Nonaktifkan' : 'Aktifkan'}">
          <i class="fa fa-${row.is_active ? 'ban' : 'check'}"></i>
          <span class="d-none d-md-inline">
            ${row.is_active ? 'Nonaktifkan' : 'Aktifkan'}
          </span>
        </button>
      </div>
    `
  }
]

const drugOptions_table = getTableOptions({createdRow: (row, data, dataIndex) => {
    const status = data.is_active;
    if (!status) {
      row.classList.add('table-secondary');
      Array.from(row.children).forEach((td, index) => {
        if (index < 3) {
          td.style.opacity = '0.3';
        }
      });
    }
  }
})

// Lifecycle
onMounted(() => {
  document.title = 'Manajemen Obat dan Terapi - K-One Animal Care'
  loadData()
})

// Watch untuk table actions
watch([therapies, drugs], () => {
  setTimeout(() => {
    attachTableListeners()
  }, 0)
}, { deep: true })

// Methods
function loadData() {
  fetch(route('tindakan.getAllData'))
    .then(res => res.json())
    .then(data => {
      therapies.value = data
    })
    .catch(err => console.error('Error loading therapies:', err))

  fetch(route('obat.getAllData'))
    .then(res => res.json())
    .then(data => {
      drugs.value = data
    })
    .catch(err => console.error('Error loading drugs:', err))
}

function attachTableListeners() {
  // Therapy table listeners
  document.querySelectorAll('.edit-therapy-btn').forEach((btn) => {
    btn.onclick = () => {
      const therapy = therapies.value.find(t => t.id == btn.dataset.id)
      if (therapy) editTherapy(therapy)
    }
  })
  document.querySelectorAll('.toggle-therapy-btn').forEach((btn) => {
    btn.onclick = () => {
      const therapy = therapies.value.find(t => t.id == btn.dataset.id)
      if (therapy) openToggleTherapyModal(therapy)
    }
  })

  // Drug table listeners
  document.querySelectorAll('.edit-drug-btn').forEach((btn) => {
    btn.onclick = () => {
      const drug = drugs.value.find(d => d.id == btn.dataset.id)
      if (drug) editDrug(drug)
    }
  })
  document.querySelectorAll('.toggle-drug-btn').forEach((btn) => {
    btn.onclick = () => {
      const drug = drugs.value.find(d => d.id == btn.dataset.id)
      if (drug) openToggleDrugModal(drug)
    }
  })
}

// Therapy modal methods
function openAddTherapyModal() {
  therapyMode.value = 'create'
  Object.assign(therapyForm, { id: null, nama_tindakan: '', deskripsi: '', harga_dasar: 0 })
  clearErrors(therapyErrors)
  showTherapyModal.value = true
}

function editTherapy(therapy) {
  therapyMode.value = 'update'
  Object.assign(therapyForm, therapy)
  clearErrors(therapyErrors)
  showTherapyModal.value = true
}

function closeTherapyModal() {
  showTherapyModal.value = false
  Object.assign(therapyForm, { id: null, nama_tindakan: '', deskripsi: '', harga_dasar: 0 })
  clearErrors(therapyErrors)
}

function saveTherapy() {
  if (isSubmittingTherapy.value) return

  isSubmittingTherapy.value = true
  clearErrors(therapyErrors)

  const endpoint = therapyMode.value === 'create'
    ? route('tindakan.store')
    : route('tindakan.update', therapyForm.id)

  const method = therapyMode.value === 'create' ? 'POST' : 'PUT'

  const payload = {
    nama_tindakan: therapyForm.nama_tindakan,
    deskripsi: therapyForm.deskripsi,
    harga_dasar: therapyForm.harga_dasar
  }

  apiRequest(endpoint, method, payload)
  .then(data => {
    if (data.success) {
      loadData()
      closeTherapyModal()
      showNotification('success', data.message || 'Data tindakan berhasil disimpan')
    } else {
      if (data.errors) {
        assignErrors(therapyErrors, data.errors)
      } else {
        showNotification('danger', data.message || 'Gagal menyimpan data')
      }
    }
    isSubmittingTherapy.value = false
  })
  .catch(err => {
    console.error('Error:', err)
    showNotification('danger', 'Terjadi kesalahan saat menyimpan data')
    isSubmittingTherapy.value = false
  })
}

// Toggle therapy modal
function openToggleTherapyModal(therapy) {
  selectedTherapy.value = therapy
  showToggleTherapyModal.value = true
}

function closeToggleTherapyModal() {
  showToggleTherapyModal.value = false
  selectedTherapy.value = null
}

function submitToggleTherapy() {
  if (isTogglingTherapy.value) return
  isTogglingTherapy.value = true

  apiRequest(route('tindakan.toggleActive', selectedTherapy.value.id), 'PUT')
    .then(data => {
      if (data.success) {
        loadData()
        closeToggleTherapyModal()
        showNotification('success', data.message)
      } else {
        showNotification('danger', data.message || 'Gagal mengubah status tindakan')
      }
      isTogglingTherapy.value = false
    })
    .catch(err => {
      console.error('Error:', err)
      showNotification('danger', 'Terjadi kesalahan saat mengubah status tindakan')
      isTogglingTherapy.value = false
    })
}

// Drug modal methods
function openAddDrugModal() {
  drugMode.value = 'create'
  Object.assign(drugForm, { id: null, nama_obat: '', satuan: '', harga_satuan: 0})
  clearErrors(drugErrors)
  showDrugModal.value = true
}

function editDrug(drug) {
  drugMode.value = 'update'
  Object.assign(drugForm, drug)
  clearErrors(drugErrors)
  showDrugModal.value = true
}

function closeDrugModal() {
  showDrugModal.value = false
  Object.assign(drugForm, { id: null, nama_obat: '', satuan: '', harga_satuan: 0})
  clearErrors(drugErrors)
}

function saveDrug() {
  if (isSubmittingDrug.value) return

  isSubmittingDrug.value = true
  clearErrors(drugErrors)

  const endpoint = drugMode.value === 'create'
    ? route('obat.store')
    : route('obat.update', drugForm.id)

  const method = drugMode.value === 'create' ? 'POST' : 'PUT'

  const payload = {
    nama_obat: drugForm.nama_obat,
    satuan: drugForm.satuan,
    harga_satuan: drugForm.harga_satuan,
  }

  apiRequest(endpoint, method, payload)
  .then(data => {
    if (data.success) {
      loadData()
      closeDrugModal()
      showNotification('success', data.message || 'Data obat berhasil disimpan')
    } else {
      if (data.errors) {
        assignErrors(drugErrors, data.errors)
      } else {
        showNotification('danger', data.message || 'Gagal menyimpan data')
      }
    }
    isSubmittingDrug.value = false
  })
  .catch(err => {
    console.error('Error:', err)
    showNotification('danger', 'Terjadi kesalahan saat menyimpan data')
    isSubmittingDrug.value = false
  })
}

// Toggle drug modal
function openToggleDrugModal(drug) {
  selectedDrug.value = drug
  showToggleDrugModal.value = true
}

function closeToggleDrugModal() {
  showToggleDrugModal.value = false
  selectedDrug.value = null
}

function submitToggleDrug() {
  if (isTogglingDrug.value) return
  isTogglingDrug.value = true

  apiRequest(route('obat.toggleActive', selectedDrug.value.id), 'PUT')
    .then(data => {
      if (data.success) {
        loadData()
        closeToggleDrugModal()
        showNotification('success', data.message)
      } else {
        showNotification('danger', data.message || 'Gagal mengubah status obat')
      }
      isTogglingDrug.value = false
    })
    .catch(err => {
      console.error('Error:', err)
      showNotification('danger', 'Terjadi kesalahan saat mengubah status obat')
      isTogglingDrug.value = false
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

.btn-sm {
  padding: 0.375rem 0.75rem;
  font-size: 0.75rem;
}

.form-control, .form-select {
  border: 1px solid #d2d6de;
  border-radius: 0.375rem;
  padding: 0.625rem 0.875rem;
  font-size: 0.875rem;
}

.form-control:focus, .form-select:focus {
  border-color: #80bdff;
  box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.form-control.is-invalid {
  border-color: #dc3545;
}

.is-invalid:focus {
  border-color: #dc3545;
  box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}

.gap-1 {
  gap: 0.25rem !important;
}
</style>
