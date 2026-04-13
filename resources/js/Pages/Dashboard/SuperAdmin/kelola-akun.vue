<template>
  <!-- Tabel Akun -->
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header pb-0 d-flex justify-content-between align-items-center">
          <h6>Kelola Akun</h6>
          <button @click="openAddModal" class="btn btn-sm btn-primary">
            <i class="fa fa-plus"></i> Tambah Akun
          </button>
        </div>
        <div class="card-body px-0 pt-0 pb-2">
          <div class="table-responsive p-3">
            <DataTableVue :data="users" :columns="userColumns" :options="tableOptions"
              class="table table-hover align-items-center mb-0"></DataTableVue>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Tambah Akun -->
  <Modal :show="showAddModal" title="Tambah Akun" mode="create" size="lg"
    @close="closeAddModal" @confirm="saveUser"
    :submit-state="isSubmitting"
    :primary-button-text="'Simpan'">
    <form @submit.prevent="saveUser">
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Nama Lengkap</label>
          <input v-model="addForm.nama_lengkap" type="text" class="form-control"
            :class="{ 'is-invalid': addErrors.nama_lengkap }"
            placeholder="Masukkan nama lengkap" :disabled="isSubmitting">
          <small v-if="addErrors.nama_lengkap" class="text-danger d-block mt-1">{{ addErrors.nama_lengkap }}</small>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Email</label>
          <input v-model="addForm.email" type="email" class="form-control"
            :class="{ 'is-invalid': addErrors.email }"
            placeholder="Masukkan email" :disabled="isSubmitting">
          <small v-if="addErrors.email" class="text-danger d-block mt-1">{{ addErrors.email }}</small>
        </div>
      </div>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">No. Telepon</label>
          <input v-model="addForm.nomor_telepon" type="text" class="form-control"
            :class="{ 'is-invalid': addErrors.nomor_telepon }"
            placeholder="Contoh: 08123456789" :disabled="isSubmitting">
          <small v-if="addErrors.nomor_telepon" class="text-danger d-block mt-1">{{ addErrors.nomor_telepon }}</small>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Role</label>
          <select v-model="addForm.role" class="form-control"
            :class="{ 'is-invalid': addErrors.role }" :disabled="isSubmitting">
            <option value="">Pilih Role</option>
            <option value="staff">Staff</option>
            <option value="dokter">Dokter</option>
          </select>
          <small v-if="addErrors.role" class="text-danger d-block mt-1">{{ addErrors.role }}</small>
        </div>
      </div>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Password</label>
          <input v-model="addForm.password" type="password" class="form-control"
            :class="{ 'is-invalid': addErrors.password }"
            placeholder="Masukkan password" :disabled="isSubmitting">
          <small v-if="addErrors.password" class="text-danger d-block mt-1">{{ addErrors.password }}</small>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Konfirmasi Password</label>
          <input v-model="addForm.password_confirmation" type="password" class="form-control"
            :class="{ 'is-invalid': addErrors.password_confirmation }"
            placeholder="Konfirmasi password" :disabled="isSubmitting">
          <small v-if="addErrors.password_confirmation" class="text-danger d-block mt-1">{{ addErrors.password_confirmation }}</small>
        </div>
      </div>
    </form>
  </Modal>

  <!-- Modal Update Email -->
  <Modal :show="showEmailModal" title="Ubah Email" mode="update" size="lg"
    @close="closeEmailModal" @confirm="submitUpdateEmail"
    :submit-state="isSubmitting"
    :primary-button-text="'Simpan & Kirim Verifikasi'">
    <form @submit.prevent="submitUpdateEmail">
      <div class="alert alert-info" role="alert">
        <i class="fa fa-info-circle me-2"></i>
        Email akan diubah dan link verifikasi akan dikirim ke email baru. Status verifikasi akan di-reset.
      </div>
      <div class="mb-3">
        <label class="form-label">Email Saat Ini</label>
        <input :value="selectedUser?.email" type="text" class="form-control" disabled>
      </div>
      <div class="mb-3">
        <label class="form-label">Email Baru</label>
        <input v-model="emailForm.email" type="email" class="form-control"
          :class="{ 'is-invalid': emailErrors.email }"
          placeholder="Masukkan email baru" :disabled="isSubmitting">
        <small v-if="emailErrors.email" class="text-danger d-block mt-1">{{ emailErrors.email }}</small>
      </div>
    </form>
  </Modal>

  <!-- Modal Reset Password -->
  <Modal :show="showResetModal" title="Reset Password" mode="update" size="sm"
    @close="closeResetModal" @confirm="submitResetPassword"
    :submit-state="isSubmitting"
    :primary-button-text="'Kirim Link Reset'">
    <div class="text-center mb-3">
      <i class="fa fa-exclamation-triangle text-warning" style="font-size: 3rem;"></i>
    </div>
    <p class="text-center">
      Link reset password akan dikirim ke email <strong>{{ selectedUser?.email }}</strong>.
      Pastikan email sudah terverifikasi.
    </p>
  </Modal>

  <!-- Modal Toggle Active -->
  <Modal :show="showToggleModal" :title="selectedUser?.is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun'" mode="delete" size="sm"
    @close="closeToggleModal" @confirm="submitToggleActive"
    :submit-state="isSubmitting"
    :primary-button-text="selectedUser?.is_active ? 'Nonaktifkan' : 'Aktifkan'"
    :confirm-message="selectedUser?.is_active
      ? `Apakah Anda yakin ingin menonaktifkan akun ${selectedUser?.nama_lengkap}? Akun yang dinonaktifkan tidak dapat login.`
      : `Apakah Anda yakin ingin mengaktifkan kembali akun ${selectedUser?.nama_lengkap}?`" />
</template>

<script setup>
import { usePage } from '@inertiajs/vue3'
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

const page = usePage()
const { showNotification } = useNotification()

// State
const showAddModal = ref(false)
const showEmailModal = ref(false)
const showResetModal = ref(false)
const showToggleModal = ref(false)
const isSubmitting = ref(false)
const selectedUser = ref(null)

// Data
const users = ref([])

// Forms
const addForm = reactive({
  nama_lengkap: '',
  email: '',
  nomor_telepon: '',
  role: '',
  password: '',
  password_confirmation: ''
})

const addErrors = reactive({
  nama_lengkap: '',
  email: '',
  nomor_telepon: '',
  role: '',
  password: '',
  password_confirmation: ''
})

const emailForm = reactive({ email: '' })
const emailErrors = reactive({ email: '' })

// Table columns
const userColumns = [
  { data: 'nama_lengkap', title: 'Nama' },
  { data: 'email', title: 'Email' },
  { data: 'nomor_telepon', title: 'No. Telepon' },
  {
    data: 'role',
    title: 'Role',
    render: (data) => {
      const map = { staff: ['primary', 'Staff'], dokter: ['info', 'Dokter'], super_admin: ['dark', 'Super Admin'] }
      const [color, label] = map[data] || ['secondary', data]
      return `<span class="badge bg-${color}">${label}</span>`
    }
  },
  {
    data: 'email_verified_at',
    title: 'Email Verified',
    render: (data) => data
      ? `<span class="badge bg-success">Verified</span>`
      : `<span class="badge bg-warning text-dark">Belum</span>`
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
    render: (data, type, row) => {
      const toggleBtn = row.role !== 'super_admin'
        ? `<button class="w-100 btn btn-sm btn-${row.is_active ? 'danger' : 'success'} m-0 toggle-active-btn" data-id="${row.id}" title="${row.is_active ? 'Nonaktifkan' : 'Aktifkan'}"><i class="fa fa-${row.is_active ? 'ban' : 'check'}"></i> <span class="d-none d-md-inline">${row.is_active ? 'Nonaktifkan' : 'Aktifkan'}</span></button>`
        : ''
      return `
        <div class="d-flex flex-wrap gap-1">
          <button class="w-100 btn btn-sm btn-info m-0 edit-email-btn" data-id="${row.id}" title="Ubah Email"><i class="fa fa-envelope"></i> <span class="d-none d-md-inline">Edit</span></button>
          <button class="w-100 btn btn-sm btn-warning m-0 reset-pwd-btn" data-id="${row.id}" title="Reset Password"><i class="fa fa-key"></i> <span class="d-none d-md-inline">Reset</span></button>
          ${toggleBtn}
        </div>
      `
    }
  }
]

const tableOptions = getTableOptions({createdRow: (row, data, dataIndex) => {
    const status = data.is_active;
    if (!status) {
      row.classList.add('table-secondary');
      Array.from(row.children).forEach((td, index) => {
        if (index < 5) {
          td.style.opacity = '0.3';
        }
      });
    }
  }
})

// Lifecycle
onMounted(() => {
  document.title = 'Kelola Akun - K-One Animal Care'
  loadData()
})

// Watch for table re-render
watch(users, () => {
  setTimeout(() => {
    attachTableListeners()
  }, 0)
}, { deep: true })

// Methods
function loadData() {
  fetch(route('akun.getData'))
    .then(res => res.json())
    .then(data => {
      users.value = data
    })
    .catch(err => console.error('Error loading users:', err))
}

function findUserById(id) {
  return users.value.find(u => u.id == id)
}

function attachTableListeners() {
  document.querySelectorAll('.edit-email-btn').forEach((btn) => {
    btn.onclick = () => {
      const user = findUserById(btn.dataset.id)
      if (user) openEmailModal(user)
    }
  })
  document.querySelectorAll('.reset-pwd-btn').forEach((btn) => {
    btn.onclick = () => {
      const user = findUserById(btn.dataset.id)
      if (user) openResetModal(user)
    }
  })
  document.querySelectorAll('.toggle-active-btn').forEach((btn) => {
    btn.onclick = () => {
      const user = findUserById(btn.dataset.id)
      if (user) openToggleModal(user)
    }
  })
}

// Add user modal
function openAddModal() {
  Object.assign(addForm, {
    nama_lengkap: '', email: '', nomor_telepon: '',
    role: '', password: '', password_confirmation: ''
  })
  clearAddErrors()
  showAddModal.value = true
}

function closeAddModal() {
  showAddModal.value = false
  clearAddErrors()
}

function clearAddErrors() {
  clearErrors(addErrors)
}

function saveUser() {
  if (isSubmitting.value) return

  isSubmitting.value = true
  clearAddErrors()

  apiRequest(route('akun.store'), 'POST', addForm)
    .then(data => {
      if (data.success) {
        loadData()
        closeAddModal()
        showNotification('success', data.message)
      } else {
        if (data.errors) {
          assignErrors(addErrors, data.errors)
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

// Email modal
function openEmailModal(user) {
  selectedUser.value = user
  emailForm.email = ''
  emailErrors.email = ''
  showEmailModal.value = true
}

function closeEmailModal() {
  showEmailModal.value = false
  selectedUser.value = null
  emailForm.email = ''
  emailErrors.email = ''
}

function submitUpdateEmail() {
  if (isSubmitting.value) return

  isSubmitting.value = true
  emailErrors.email = ''

  apiRequest(route('akun.updateEmail', selectedUser.value.id), 'PUT', { email: emailForm.email })
    .then(data => {
      if (data.success) {
        loadData()
        closeEmailModal()
        showNotification('success', data.message)
      } else {
        if (data.errors) {
          assignErrors(emailErrors, data.errors)
        } else {
          showNotification('danger', data.message || 'Gagal memperbarui email')
        }
      }
      isSubmitting.value = false
    })
    .catch(err => {
      console.error('Error:', err)
      showNotification('danger', 'Terjadi kesalahan saat memperbarui email')
      isSubmitting.value = false
    })
}

// Reset password modal
function openResetModal(user) {
  selectedUser.value = user
  showResetModal.value = true
}

function closeResetModal() {
  showResetModal.value = false
  selectedUser.value = null
}

function submitResetPassword() {
  if (isSubmitting.value) return

  isSubmitting.value = true

  apiRequest(route('akun.sendResetPassword', selectedUser.value.id), 'POST')
    .then(data => {
      if (data.success) {
        closeResetModal()
        showNotification('success', data.message)
      } else {
        showNotification('danger', data.message || 'Gagal mengirim link reset password')
      }
      isSubmitting.value = false
    })
    .catch(err => {
      console.error('Error:', err)
      showNotification('danger', 'Terjadi kesalahan saat mengirim link reset password')
      isSubmitting.value = false
    })
}

// Toggle active modal
function openToggleModal(user) {
  selectedUser.value = user
  showToggleModal.value = true
}

function closeToggleModal() {
  showToggleModal.value = false
  selectedUser.value = null
}

function submitToggleActive() {
  if (isSubmitting.value) return

  isSubmitting.value = true

  apiRequest(route('akun.toggleActive', selectedUser.value.id), 'PUT')
    .then(data => {
      if (data.success) {
        loadData()
        closeToggleModal()
        showNotification('success', data.message)
      } else {
        showNotification('danger', data.message || 'Gagal mengubah status akun')
      }
      isSubmitting.value = false
    })
    .catch(err => {
      console.error('Error:', err)
      showNotification('danger', 'Terjadi kesalahan saat mengubah status akun')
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

.btn-sm {
  padding: 0.375rem 0.75rem;
  font-size: 0.75rem;
}

.form-control,
.form-select {
  border: 1px solid #d2d6de;
  border-radius: 0.375rem;
  padding: 0.625rem 0.875rem;
  font-size: 0.875rem;
}

.form-control:focus,
.form-select:focus {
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

.badge {
  font-size: 0.75rem;
  padding: 0.35em 0.65em;
}

.gap-1 {
  gap: 0.25rem !important;
}
</style>
