<template>
  <!-- Tabel Pemilik -->
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header pb-0 d-flex justify-content-between align-items-center">
          <h6>Tabel Pemilik</h6>
          <button @click="openAddOwnerModal" class="btn btn-sm btn-primary">
            <i class="fa fa-plus"></i> Tambah Pemilik
          </button>
        </div>
        <div class="card-body px-0 pt-0 pb-2">
          <div class="table-responsive p-3">
            <DataTableVue :data="owners" :columns="ownerColumns" :options="ownerOptions_table"
              class="table table-hover align-items-center mb-0"></DataTableVue>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Tabel Hewan/Pasien -->
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header pb-0 d-flex justify-content-between align-items-center">
          <h6>Tabel Hewan (Pasien)</h6>
          <button @click="openAddAnimalModal" class="btn btn-sm btn-primary">
            <i class="fa fa-plus"></i> Tambah Hewan
          </button>
        </div>
        <div class="card-body px-0 pt-0 pb-2">
          <div class="table-responsive p-3">
            <DataTableVue :data="animals" :columns="animalColumns" :options="animalOptions_table"
              class="table table-hover align-items-center mb-0"></DataTableVue>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Pemilik -->
  <Modal :show="showOwnerModal" :title="ownerMode === 'create' ? 'Tambah Pemilik' : 'Edit Pemilik'" :mode="ownerMode"
    size="lg" @close="closeOwnerModal" @confirm="saveOwner"
    :submit-state="isSubmittingOwner"
    :primary-button-text="ownerMode === 'create' ? 'Simpan' : 'Perbarui'">
    <form @submit.prevent="saveOwner">
      <div class="mb-3">
        <label class="form-label">Nama Pemilik <span class="text-danger">*</span></label>
        <input v-model="ownerForm.nama_lengkap" type="text" class="form-control"
          :class="{ 'is-invalid': ownerErrors.nama_lengkap }" placeholder="Masukkan nama pemilik"
          :disabled="isSubmittingOwner">
        <small v-if="ownerErrors.nama_lengkap" class="text-danger d-block mt-1">{{ ownerErrors.nama_lengkap }}</small>
      </div>
      <div class="mb-3">
        <label class="form-label">Alamat <span class="text-danger">*</span></label>
        <textarea v-model="ownerForm.alamat" class="form-control" :class="{ 'is-invalid': ownerErrors.alamat }" rows="3"
          placeholder="Masukkan alamat" :disabled="isSubmittingOwner"></textarea>
        <small v-if="ownerErrors.alamat" class="text-danger d-block mt-1">{{ ownerErrors.alamat }}</small>
      </div>
      <div class="mb-3">
        <label class="form-label">No. Telepon/WhatsApp <span class="text-danger">*</span></label>
        <input v-model="ownerForm.nomor_telepon" type="text" class="form-control"
          :class="{ 'is-invalid': ownerErrors.nomor_telepon }" placeholder="Contoh: 08123456789"
          :disabled="isSubmittingOwner">
        <small v-if="ownerErrors.nomor_telepon" class="text-danger d-block mt-1">{{ ownerErrors.nomor_telepon }}</small>
      </div>
    </form>
  </Modal>

  <!-- Modal Hewan -->
  <Modal :show="showAnimalModal" :title="animalMode === 'create' ? 'Tambah Hewan' : 'Edit Hewan'" :mode="animalMode"
    size="lg" @close="closeAnimalModal" @confirm="saveAnimal"
    :submit-state="isSubmittingAnimal"
    :primary-button-text="animalMode === 'create' ? 'Simpan' : 'Perbarui'">
    <form @submit.prevent="saveAnimal">
      <div class="row">
        <div class="col-md-6 mb-3">
          <SearchableSelect id="nama_pemilik" label="Nama Pemilik" v-model="animalForm.pemilik_id" :options="ownerOptions" placeholder="Pilih pemilik"
            :disabled="isSubmittingAnimal" required/>
          <small v-if="animalErrors.pemilik_id" class="text-danger d-block mt-1">{{ animalErrors.pemilik_id }}</small>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Nama Hewan <span class="text-danger">*</span></label>
          <input v-model="animalForm.nama_hewan" type="text" class="form-control"
            :class="{ 'is-invalid': animalErrors.nama_hewan }" placeholder="Masukkan nama hewan"
            :disabled="isSubmittingAnimal">
          <small v-if="animalErrors.nama_hewan" class="text-danger d-block mt-1">{{ animalErrors.nama_hewan }}</small>
        </div>
      </div>
      <div class="row">
        <div class="col-md-6 mb-3">
          <SearchableSelect id="jenis_hewan" label="Jenis Hewan" v-model="animalForm.jenis_id" :options="animalTypeOptions" placeholder="Pilih jenis hewan"
            :disabled="isSubmittingAnimal" required/>
          <small v-if="animalErrors.jenis_id" class="text-danger d-block mt-1">{{ animalErrors.jenis_id }}</small>
        </div>
        <div class="col-md-6 mb-3">
          <SearchableSelect
            id="jenis_kelamin"
            v-model="animalForm.jenis_kelamin"
            :options="['Jantan', 'Betina'].map(g => ({ id: g, label: g }))"
            label="Jenis Kelamin"
            placeholder="Cari atau pilih jenis kelamin"
            :error="animalErrors.jenis_kelamin"
            required></SearchableSelect>
        </div>
      </div>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Warna Bulu/Kulit (Ciri Fisik)</label>
          <input v-model="animalForm.ciri_fisik" type="text" class="form-control" placeholder="Masukkan ciri fisik"
            :disabled="isSubmittingAnimal" required>
          <small v-if="animalErrors.ciri_fisik" class="text-danger d-block mt-1">{{ animalErrors.ciri_fisik }}</small>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Usia (Tahun)</label>
          <input v-model.number="animalForm.usia" type="number" class="form-control" placeholder="Contoh: 2"
            :disabled="isSubmittingAnimal" required>
          <small v-if="animalErrors.usia" class="text-danger d-block mt-1">{{ animalErrors.usia }}</small>
        </div>
      </div>
      <div v-if="animalForm.jenis_id === 'lainnya'">
        <div class="mb-3 p-3 border rounded bg-light">
          <label class="form-label">Nama Jenis Hewan (Baru) <span class="text-danger">*</span></label>
          <input v-model="newSpeciesForm.nama_jenis" type="text" class="form-control"
            :class="{ 'is-invalid': animalErrors.nama_jenis_baru }" placeholder="Masukkan nama jenis hewan baru"
            :disabled="isSubmittingAnimal">
          <small v-if="animalErrors.nama_jenis_baru" class="text-danger d-block mt-1">{{ animalErrors.nama_jenis_baru
            }}</small>
        </div>
      </div>
    </form>
  </Modal>

  <!-- Modal Toggle Active Pemilik -->
  <Modal
    :show="showToggleOwnerModal"
    :title="selectedOwner?.is_active ? 'Nonaktifkan Pemilik' : 'Aktifkan Pemilik'"
    mode="delete"
    size="sm"
    @close="closeToggleOwnerModal"
    @confirm="submitToggleOwner"
    :submit-state="isTogglingOwner"
    :primary-button-text="selectedOwner?.is_active ? 'Nonaktifkan' : 'Aktifkan'"
    :confirm-message="selectedOwner?.is_active
      ? `Apakah Anda yakin ingin menonaktifkan pemilik '${selectedOwner?.nama_lengkap}'?`
      : `Apakah Anda yakin ingin mengaktifkan kembali pemilik '${selectedOwner?.nama_lengkap}'?`"
  />

  <!-- Modal Toggle Active Hewan -->
  <Modal
    :show="showToggleAnimalModal"
    :title="selectedAnimal?.is_active ? 'Nonaktifkan Hewan' : 'Aktifkan Hewan'"
    mode="delete"
    size="sm"
    @close="closeToggleAnimalModal"
    @confirm="submitToggleAnimal"
    :submit-state="isTogglingAnimal"
    :primary-button-text="selectedAnimal?.is_active ? 'Nonaktifkan' : 'Aktifkan'"
    :confirm-message="selectedAnimal?.is_active
      ? `Apakah Anda yakin ingin menonaktifkan hewan '${selectedAnimal?.nama_hewan}'?`
      : `Apakah Anda yakin ingin mengaktifkan kembali hewan '${selectedAnimal?.nama_hewan}'?`"
  />
</template>

<script setup>
import { usePage } from '@inertiajs/vue3';
import DataTablesCore from 'datatables.net-bs5'
import DataTableVue from 'datatables.net-vue3'
import { ref, reactive, onMounted, computed, watch } from 'vue'
import Layout from '@/Layouts/Layout.vue'
import SearchableSelect from '@/Components/SearchableSelect.vue'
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
const showOwnerModal = ref(false)
const showAnimalModal = ref(false)
const showToggleOwnerModal = ref(false)
const showToggleAnimalModal = ref(false)

const ownerMode = ref('create')
const animalMode = ref('create')

const isSubmittingOwner = ref(false)
const isSubmittingAnimal = ref(false)
const isTogglingOwner = ref(false)
const isTogglingAnimal = ref(false)

const selectedOwner = ref(null)
const selectedAnimal = ref(null)

// Data
const owners = ref([])
const animals = ref([])
const animalTypes = ref([])

// Forms
const ownerForm = reactive({
  id: null,
  nama_lengkap: '',
  alamat: '',
  nomor_telepon: ''
})

const ownerErrors = reactive({
  nama_lengkap: '',
  alamat: '',
  nomor_telepon: ''
})

const animalForm = reactive({
  id: null,
  pemilik_id: null,
  nama_hewan: '',
  jenis_id: null,
  jenis_kelamin: '',
  ciri_fisik: '',
  usia: null
})

const animalErrors = reactive({
  pemilik_id: '',
  nama_hewan: '',
  jenis_id: '',
  jenis_kelamin: '',
  nama_jenis_baru: ''
})

const newSpeciesForm = reactive({
  nama_jenis: ''
})

// Computed
const ownerOptions = computed(() => {
  return owners.value.filter(owner => owner.is_active).map(owner => ({
    id: owner.id,
    label: owner.nama_lengkap
  }))
})

const animalTypeOptions = computed(() => {
  return [
    ...animalTypes.value.map(jenis => ({
      id: jenis.id,
      label: jenis.nama_jenis
    })),
    {
      id: 'lainnya',
      label: 'Lainnya'
    }
  ]
})

// Table columns
const ownerColumns = [
  { data: 'nama_lengkap', title: 'Nama Pemilik' },
  { data: 'alamat', title: 'Alamat' },
  { data: 'nomor_telepon', title: 'No. Telepon/WhatsApp' },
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
        <button class="w-100 btn btn-sm btn-info m-0 edit-owner-btn" data-id="${row.id}"><i class="fa fa-edit"></i> <span class="d-none d-md-inline">Edit</span></button>
        <button class="w-100 btn btn-sm btn-${row.is_active ? 'danger' : 'success'} m-0 toggle-owner-btn" data-id="${row.id}" title="${row.is_active ? 'Nonaktifkan' : 'Aktifkan'}">
          <i class="fa fa-${row.is_active ? 'ban' : 'check'}"></i>
          <span class="d-none d-md-inline">${row.is_active ? 'Nonaktifkan' : 'Aktifkan'}</span>
        </button>
      </div>
    `
  }
]

const ownerOptions_table = getTableOptions({createdRow: (row, data, dataIndex) => {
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

const animalColumns = [
  { data: 'pemilik.nama_lengkap', title: 'Nama Pemilik' },
  { data: 'nama_hewan', title: 'Nama Hewan' },
  { data: 'jenis.nama_jenis', title: 'Jenis Hewan' },
  { data: 'jenis_kelamin', title: 'Jenis Kelamin' },
  { data: 'ciri_fisik', title: 'Ciri Fisik' },
  { data: 'usia',
    title: 'Usia',
    render: (data, type, row) => {
      return data ? `${data} tahun` : ''
    }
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
        <button class="w-100 btn btn-sm btn-info m-0 edit-animal-btn" data-id="${row.id}"><i class="fa fa-edit"></i> <span class="d-none d-md-inline">Edit</span></button>
        <button class="w-100 btn btn-sm btn-${row.is_active ? 'danger' : 'success'} m-0 toggle-animal-btn" data-id="${row.id}" title="${row.is_active ? 'Nonaktifkan' : 'Aktifkan'}">
          <i class="fa fa-${row.is_active ? 'ban' : 'check'}"></i>
          <span class="d-none d-md-inline">${row.is_active ? 'Nonaktifkan' : 'Aktifkan'}</span>
        </button>
      </div>
    `
  }
]

const animalOptions_table = getTableOptions({createdRow: (row, data, dataIndex) => {
    const status = data.is_active;
    if (!status) {
      row.classList.add('table-secondary');
      Array.from(row.children).forEach((td, index) => {
        if (index < 7) {
          td.style.opacity = '0.3';
        }
      });
    }
  }
})

// Lifecycle
onMounted(() => {
  document.title = 'Data Pemilik dan Pasien - K-One Animal Care'
  loadData()
})

// Watch untuk table actions
watch([owners, animals], () => {
  setTimeout(() => {
    attachTableListeners()
  }, 0)
}, { deep: true })

// Methods
function loadData() {
  fetch(route('pemilik.getAllData'))
    .then(res => res.json())
    .then(data => {
      owners.value = data
    })
    .catch(err => console.error('Error loading owners:', err))

  fetch(route('hewan.getAllData'))
    .then(res => res.json())
    .then(data => {
      animals.value = data
    })
    .catch(err => console.error('Error loading animals:', err))

  fetch(route('jenis-hewan.getData'))
    .then(res => res.json())
    .then(data => {
      animalTypes.value = data
    })
    .catch(err => console.error('Error loading animal types:', err))
}

function attachTableListeners() {
  // Owner table listeners
  document.querySelectorAll('.edit-owner-btn').forEach((btn) => {
    btn.onclick = () => {
      const owner = owners.value.find(o => o.id == btn.dataset.id)
      if (owner) editOwner(owner)
    }
  })
  document.querySelectorAll('.toggle-owner-btn').forEach((btn) => {
    btn.onclick = () => {
      const owner = owners.value.find(o => o.id == btn.dataset.id)
      if (owner) openToggleOwnerModal(owner)
    }
  })

  // Animal table listeners
  document.querySelectorAll('.edit-animal-btn').forEach((btn) => {
    btn.onclick = () => {
      const animal = animals.value.find(a => a.id == btn.dataset.id)
      if (animal) editAnimal(animal)
    }
  })
  document.querySelectorAll('.toggle-animal-btn').forEach((btn) => {
    btn.onclick = () => {
      const animal = animals.value.find(a => a.id == btn.dataset.id)
      if (animal) openToggleAnimalModal(animal)
    }
  })
}

// Owner modal methods
function openAddOwnerModal() {
  ownerMode.value = 'create'
  Object.assign(ownerForm, { id: null, nama_lengkap: '', alamat: '', nomor_telepon: '' })
  clearErrors(ownerErrors)
  showOwnerModal.value = true
}

function editOwner(owner) {
  ownerMode.value = 'update'
  Object.assign(ownerForm, owner)
  clearErrors(ownerErrors)
  showOwnerModal.value = true
}

function closeOwnerModal() {
  showOwnerModal.value = false
  Object.assign(ownerForm, { id: null, nama_lengkap: '', alamat: '', nomor_telepon: '' })
  clearErrors(ownerErrors)
}

function saveOwner() {
  if (isSubmittingOwner.value) return

  isSubmittingOwner.value = true
  clearErrors(ownerErrors)

  const endpoint = ownerMode.value === 'create'
    ? route('pemilik.store')
    : route('pemilik.update', ownerForm.id)

  const method = ownerMode.value === 'create' ? 'POST' : 'PUT'

  const payload = {
    nama_lengkap: ownerForm.nama_lengkap,
    alamat: ownerForm.alamat,
    nomor_telepon: ownerForm.nomor_telepon
  }

  apiRequest(endpoint, method, payload)
    .then(data => {
      if (data.success) {
        loadData()
        closeOwnerModal()
        showNotification('success', data.message || 'Data pemilik berhasil disimpan')
      } else {
        if (data.errors) {
          assignErrors(ownerErrors, data.errors)
        } else {
          showNotification('danger', data.message || 'Gagal menyimpan data')
        }
      }
      isSubmittingOwner.value = false
    })
    .catch(err => {
      console.error('Error:', err)
      showNotification('danger', 'Terjadi kesalahan saat menyimpan data')
      isSubmittingOwner.value = false
    })
}

// Toggle owner modal
function openToggleOwnerModal(owner) {
  selectedOwner.value = owner
  showToggleOwnerModal.value = true
}

function closeToggleOwnerModal() {
  showToggleOwnerModal.value = false
  selectedOwner.value = null
}

function submitToggleOwner() {
  if (isTogglingOwner.value) return
  isTogglingOwner.value = true

  apiRequest(route('pemilik.toggleActive', selectedOwner.value.id), 'PUT')
    .then(data => {
      if (data.success) {
        loadData()
        closeToggleOwnerModal()
        showNotification('success', data.message)
      } else {
        showNotification('danger', data.message || 'Gagal mengubah status pemilik')
      }
      isTogglingOwner.value = false
    })
    .catch(err => {
      console.error('Error:', err)
      showNotification('danger', 'Terjadi kesalahan saat mengubah status pemilik')
      isTogglingOwner.value = false
    })
}

// Animal modal methods
function openAddAnimalModal() {
  animalMode.value = 'create'
  Object.assign(animalForm, { id: null, pemilik_id: null, nama_hewan: '', jenis_id: null, jenis_kelamin: '', ciri_fisik: '', usia: null })
  Object.assign(newSpeciesForm, { nama_jenis: '' })
  clearErrors(animalErrors)
  showAnimalModal.value = true
}

function editAnimal(animal) {
  animalMode.value = 'update'
  Object.assign(animalForm, {
    id: animal.id,
    pemilik_id: animal.pemilik_id,
    nama_hewan: animal.nama_hewan,
    jenis_id: animal.jenis_id,
    jenis_kelamin: animal.jenis_kelamin,
    ciri_fisik: animal.ciri_fisik,
    usia: animal.usia
  })
  clearErrors(animalErrors)
  showAnimalModal.value = true
}

function closeAnimalModal() {
  showAnimalModal.value = false
  Object.assign(animalForm, { id: null, pemilik_id: null, nama_hewan: '', jenis_id: null, jenis_kelamin: '', ciri_fisik: '', usia: null })
  Object.assign(newSpeciesForm, { nama_jenis: '' })
  clearErrors(animalErrors)
}

function saveAnimal() {
  if (isSubmittingAnimal.value) return

  isSubmittingAnimal.value = true
  clearErrors(animalErrors)

  const endpoint = animalMode.value === 'create'
    ? route('hewan.store')
    : route('hewan.update', animalForm.id)

  const method = animalMode.value === 'create' ? 'POST' : 'PUT'

  const payload = {
    pemilik_id: animalForm.pemilik_id,
    nama_hewan: animalForm.nama_hewan,
    jenis_id: animalForm.jenis_id,
    jenis_kelamin: animalForm.jenis_kelamin,
    ciri_fisik: animalForm.ciri_fisik,
    usia: animalForm.usia,
    nama_jenis_baru: animalForm.jenis_id === 'lainnya' ? newSpeciesForm.nama_jenis : null
  }

  apiRequest(endpoint, method, payload)
    .then(data => {
      if (data.success) {
        loadData()
        closeAnimalModal()
        showNotification('success', data.message || 'Data hewan berhasil disimpan')
      } else {
        if (data.errors) {
          assignErrors(animalErrors, data.errors)
        } else {
          showNotification('danger', data.message || 'Gagal menyimpan data')
        }
      }
      isSubmittingAnimal.value = false
    })
    .catch(err => {
      console.error('Error:', err)
      showNotification('danger', 'Terjadi kesalahan saat menyimpan data')
      isSubmittingAnimal.value = false
    })
}

// Toggle animal modal
function openToggleAnimalModal(animal) {
  selectedAnimal.value = animal
  showToggleAnimalModal.value = true
}

function closeToggleAnimalModal() {
  showToggleAnimalModal.value = false
  selectedAnimal.value = null
}

function submitToggleAnimal() {
  if (isTogglingAnimal.value) return
  isTogglingAnimal.value = true

  apiRequest(route('hewan.toggleActive', selectedAnimal.value.id), 'PUT')
    .then(data => {
      if (data.success) {
        loadData()
        closeToggleAnimalModal()
        showNotification('success', data.message)
      } else {
        showNotification('danger', data.message || 'Gagal mengubah status hewan')
      }
      isTogglingAnimal.value = false
    })
    .catch(err => {
      console.error('Error:', err)
      showNotification('danger', 'Terjadi kesalahan saat mengubah status hewan')
      isTogglingAnimal.value = false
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

.gap-1 {
  gap: 0.25rem !important;
}
</style>
