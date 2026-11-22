<template>
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header pb-0 d-flex justify-content-between align-items-center">
          <h6>Tabel Jenis Hewan</h6>
          <button @click="openAddModal" class="btn btn-sm btn-primary">
            <i class="fa fa-plus"></i> Tambah Jenis Hewan
          </button>
        </div>
        <div class="card-body px-0 pt-0 pb-2">
          <div class="table-responsive p-3">
            <DataTableVue :data="items" :columns="columns" :options="tableOptions" class="table table-hover align-items-center mb-0"></DataTableVue>
          </div>
        </div>
      </div>
    </div>
  </div>

  <Modal
    :show="showModal"
    :title="mode === 'create' ? 'Tambah Jenis Hewan' : 'Edit Jenis Hewan'"
    :mode="mode"
    size="lg"
    @close="closeModal"
    @confirm="save"
    :submit-state="isSubmitting"
    :primary-button-text="mode === 'create' ? 'Simpan' : 'Perbarui'"
  >
    <form @submit.prevent="save">
      <div class="mb-3">
        <label class="form-label">Nama Jenis Hewan <span class="text-danger">*</span></label>
        <input
          v-model="form.nama_jenis"
          type="text"
          class="form-control"
          :class="{ 'is-invalid': errors.nama_jenis }"
          placeholder="Contoh: Kucing, Anjing"
          :disabled="isSubmitting"
        >
        <small v-if="errors.nama_jenis" class="text-danger d-block mt-1">{{ errors.nama_jenis }}</small>
      </div>
    </form>
  </Modal>

  <Modal
    :show="showToggleModal"
    :title="selectedItem?.is_active ? 'Nonaktifkan Jenis Hewan' : 'Aktifkan Jenis Hewan'"
    mode="delete"
    size="sm"
    @close="closeToggleModal"
    @confirm="submitToggle"
    :submit-state="isToggling"
    :primary-button-text="selectedItem?.is_active ? 'Nonaktifkan' : 'Aktifkan'"
    :confirm-message="selectedItem?.is_active
      ? `Apakah Anda yakin ingin menonaktifkan jenis hewan '${selectedItem?.nama_jenis}'?`
      : `Apakah Anda yakin ingin mengaktifkan kembali jenis hewan '${selectedItem?.nama_jenis}'?`"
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

const showModal = ref(false)
const showToggleModal = ref(false)
const mode = ref('create')
const isSubmitting = ref(false)
const isToggling = ref(false)
const selectedItem = ref(null)
const items = ref([])

const form = reactive({
  id: null,
  nama_jenis: ''
})

const errors = reactive({
  nama_jenis: ''
})

const columns = [
  { data: 'nama_jenis', title: 'Nama Jenis' },
  {
    data: 'is_active',
    title: 'Status',
    render: (data) => data
      ? '<span class="badge bg-success">Aktif</span>'
      : '<span class="badge bg-danger">Non-aktif</span>'
  },
  {
    data: null,
    title: 'Tindakan',
    orderable: false,
    render: (data, type, row) => `
      <div class="d-flex flex-wrap gap-1">
        <button class="w-100 btn btn-sm btn-info m-0 edit-btn" data-id="${row.id}"><i class="fa fa-edit"></i> <span class="d-none d-md-inline">Edit</span></button>
        <button class="w-100 btn btn-sm btn-${row.is_active ? 'danger' : 'success'} m-0 toggle-btn" data-id="${row.id}" title="${row.is_active ? 'Nonaktifkan' : 'Aktifkan'}">
          <i class="fa ${row.is_active ? 'fa-ban' : 'fa-check'}"></i> <span class="d-none d-md-inline">${row.is_active ? 'Nonaktifkan' : 'Aktifkan'}</span>
        </button>
      </div>
    `
  }
]

const tableOptions = getTableOptions({
  createdRow: (row, data) => {
    if (!data.is_active) {
      row.classList.add('table-secondary')
      Array.from(row.children).forEach((td, index) => {
        if (index < 2) td.style.opacity = '0.3'
      })
    }
  }
})

onMounted(() => {
  document.title = 'Data Jenis Hewan - K-One Animal Care'
  loadData()
})

watch(items, () => {
  setTimeout(() => {
    attachTableListeners()
  }, 0)
}, { deep: true })

function loadData() {
  fetch(route('jenis-hewan.getAllData'))
    .then((res) => res.json())
    .then((data) => {
      items.value = Array.isArray(data) ? data : []
    })
    .catch((err) => console.error('Error loading data:', err))
}

function attachTableListeners() {
  document.querySelectorAll('.edit-btn').forEach((btn) => {
    btn.onclick = () => {
      const item = items.value.find((i) => i.id == btn.dataset.id)
      if (item) editItem(item)
    }
  })

  document.querySelectorAll('.toggle-btn').forEach((btn) => {
    btn.onclick = () => {
      const item = items.value.find((i) => i.id == btn.dataset.id)
      if (item) openToggleModal(item)
    }
  })
}

function openAddModal() {
  mode.value = 'create'
  Object.assign(form, { id: null, nama_jenis: '' })
  clearErrors(errors)
  showModal.value = true
}

function editItem(item) {
  mode.value = 'update'
  Object.assign(form, item)
  clearErrors(errors)
  showModal.value = true
}

function closeModal() {
  showModal.value = false
  Object.assign(form, { id: null, nama_jenis: '' })
  clearErrors(errors)
}

function save() {
  if (isSubmitting.value) return

  isSubmitting.value = true
  clearErrors(errors)

  const endpoint = mode.value === 'create'
    ? route('jenis-hewan.store')
    : route('jenis-hewan.update', form.id)

  const method = mode.value === 'create' ? 'POST' : 'PUT'

  const payload = {
    nama_jenis: form.nama_jenis
  }

  apiRequest(endpoint, method, payload)
    .then((data) => {
      if (data.success) {
        loadData()
        closeModal()
        showNotification('success', data.message || 'Data berhasil disimpan')
      } else {
        if (data.errors) {
          assignErrors(errors, data.errors)
        } else {
          showNotification('danger', data.message || 'Terjadi kesalahan saat menyimpan data')
        }
      }
      isSubmitting.value = false
    })
    .catch((err) => {
      console.error('Error:', err)
      showNotification('danger', 'Terjadi kesalahan saat menyimpan data')
      isSubmitting.value = false
    })
}

function openToggleModal(item) {
  selectedItem.value = item
  showToggleModal.value = true
}

function closeToggleModal() {
  showToggleModal.value = false
  selectedItem.value = null
}

function submitToggle() {
  if (isToggling.value) return
  isToggling.value = true

  apiRequest(route('jenis-hewan.toggleActive', selectedItem.value.id), 'PUT')
    .then((data) => {
      if (data.success) {
        loadData()
        closeToggleModal()
        showNotification('success', data.message)
      } else {
        showNotification('danger', data.message || 'Gagal mengubah status')
      }
      isToggling.value = false
    })
    .catch((err) => {
      console.error('Error:', err)
      showNotification('danger', 'Terjadi kesalahan saat mengubah status')
      isToggling.value = false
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

.form-control,
.input-group-text {
  border: 1px solid #d2d6de;
  border-radius: 0.375rem;
  font-size: 0.875rem;
}

.form-control {
  padding: 0.625rem 0.875rem;
}

.form-control:focus {
  border-color: #80bdff;
  box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.form-control.is-invalid {
  border-color: #dc3545;
}

.gap-1 {
  gap: 0.25rem !important;
}
</style>
