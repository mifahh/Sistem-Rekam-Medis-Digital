<template>
  <!-- Progress Indicator -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="card">
        <div class="card-body p-4">
          <div class="d-flex justify-content-between align-items-center">
            <div class="step-indicator" :class="{ active: currentStep === 1, completed: currentStep > 1 }">
              <div class="step-number">1</div>
              <div class="step-label">Data Pemilik</div>
            </div>
            <div class="step-connector" :class="{ completed: currentStep > 1 }"></div>
            <div class="step-indicator" :class="{ active: currentStep === 2, completed: currentStep > 2 }">
              <div class="step-number">2</div>
              <div class="step-label">Data Hewan</div>
            </div>
            <div class="step-connector" :class="{ completed: currentStep > 2 }"></div>
            <div class="step-indicator" :class="{ active: currentStep === 3 }">
              <div class="step-number">✓</div>
              <div class="step-label">Selesai</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Step 1: Data Pemilik -->
  <div class="row" v-if="currentStep === 1">
    <div class="col-lg-8 mx-auto">
      <div class="card">
        <div class="card-header pb-0">
          <h6>Form Data Pemilik</h6>
          <p class="text-sm text-secondary">Isi data pemilik atau lewati jika hanya ingin tambah data hewan</p>
        </div>
        <div class="card-body">
          <form @submit.prevent="submitOwner">
            <div class="mb-3">
              <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
              <input
                id="nama_lengkap"
                v-model="ownerForm.nama_lengkap"
                type="text"
                class="form-control"
                placeholder="Masukkan nama lengkap"
                autocomplete="name"
                :class="{ 'is-invalid': ownerErrors.nama_lengkap }">
              <small v-if="ownerErrors.nama_lengkap" class="text-danger">{{ ownerErrors.nama_lengkap }}</small>
            </div>
            <div class="mb-3">
              <label for="alamat" class="form-label">Alamat <span class="text-danger">*</span></label>
              <textarea
                id="alamat"
                v-model="ownerForm.alamat"
                class="form-control"
                rows="3"
                placeholder="Masukkan alamat lengkap"
                autocomplete="street-address address-line1 address-line2 address-level2 address-level1 postal-code"
                :class="{ 'is-invalid': ownerErrors.alamat }"></textarea>
              <small v-if="ownerErrors.alamat" class="text-danger">{{ ownerErrors.alamat }}</small>
            </div>
            <div class="mb-3">
              <label for="nomor_telepon" class="form-label">No. Telepon/WhatsApp <span class="text-danger">*</span></label>
              <input
                id="nomor_telepon"
                v-model="ownerForm.nomor_telepon"
                type="tel"
                class="form-control"
                placeholder="Contoh: 08123456789"
                autocomplete="tel-national"
                :class="{ 'is-invalid': ownerErrors.nomor_telepon }">
              <small v-if="ownerErrors.nomor_telepon" class="text-danger">{{ ownerErrors.nomor_telepon }}</small>
            </div>

            <div class="d-flex gap-2">
              <button type="button" class="btn btn-secondary" @click="skipOwnerForm">
                <i class="fa fa-arrow-right me-1"></i>Lewati
              </button>
              <button type="submit" class="btn btn-primary" :disabled="isSubmittingOwner">
                <span v-if="!isSubmittingOwner"><i class="fa fa-arrow-right me-1"></i>Lanjut ke Data Hewan</span>
                <span v-else>
                  <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                  Memproses...
                </span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Step 2: Data Hewan -->
  <div class="row" v-if="currentStep === 2">
    <div class="col-lg-8 mx-auto">
      <div class="card">
        <div class="card-header pb-0">
          <h6>Form Data Hewan</h6>
          <p class="text-sm text-secondary">Isi data hewan yang akan didaftarkan</p>
        </div>
        <div class="card-body">
          <form @submit.prevent="submitPet">
            <div class="row">
              <div class="col-md-6 mb-3">
                <SearchableSelect
                  id="pemilik"
                  v-model="petForm.pemilik_id"
                  :options="ownerOptions"
                  label="Nama Pemilik"
                  placeholder="Cari atau pilih pemilik"
                  :error="petErrors.pemilik_id"
                  required></SearchableSelect>
              </div>
              <div class="col-md-6 mb-3">
                <label for="nama_hewan" class="form-label">Nama Hewan <span class="text-danger">*</span></label>
                <input
                  id="nama_hewan"
                  v-model="petForm.nama_hewan"
                  type="text"
                  class="form-control"
                  placeholder="Masukkan nama hewan"
                  :class="{ 'is-invalid': petErrors.nama_hewan }">
                <small v-if="petErrors.nama_hewan" class="text-danger">{{ petErrors.nama_hewan }}</small>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <SearchableSelect
                  id="jenis_hewan"
                  v-model="petForm.jenis_id"
                  :options="animalTypeOptions"
                  label="Jenis Hewan"
                  placeholder="Cari atau pilih jenis hewan"
                  :error="petErrors.jenis_id"
                  required></SearchableSelect>
              </div>
              <div class="col-md-6 mb-3">
                <SearchableSelect
                  id="jenis_kelamin"
                  v-model="petForm.jenis_kelamin"
                  :options="['Jantan', 'Betina'].map(g => ({ id: g, label: g }))"
                  label="Jenis Kelamin"
                  placeholder="Cari atau pilih jenis kelamin"
                  :error="petErrors.jenis_kelamin"
                  required></SearchableSelect>
              </div>
              <div class="mb-3 p-3 border rounded bg-light" v-if="petForm.jenis_id === 'lainnya'">
                <label for="nama_jenis_baru" class="form-label">Nama Jenis Hewan Baru <span class="text-danger">*</span></label>
                <input
                  id="nama_jenis_baru"
                  v-model="newSpeciesForm.nama_jenis"
                  type="text"
                  class="form-control"
                  placeholder="Masukkan nama jenis hewan baru"
                  :class="{ 'is-invalid': petErrors.nama_jenis_baru }">
                <small v-if="petErrors.nama_jenis_baru" class="text-danger">{{ petErrors.nama_jenis_baru }}</small>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="ciri_fisik" class="form-label">Warna Bulu/Kulit (Ciri Fisik)</label>
                <input
                  id="ciri_fisik"
                  v-model="petForm.ciri_fisik"
                  type="text"
                  class="form-control"
                  placeholder="Masukkan ciri fisik atau warna">
              </div>
              <div class="col-md-6 mb-3">
                <label for="usia" class="form-label">Usia (Tahun)</label>
                <input
                  id="usia"
                  v-model.number="petForm.usia"
                  type="number"
                  class="form-control"
                  placeholder="Masukkan usia dalam tahun"
                  :class="{ 'is-invalid': petErrors.usia }">
                <small v-if="petErrors.usia" class="text-danger">{{ petErrors.usia }}</small>
              </div>
            </div>

            <div class="d-flex gap-2">
              <button type="button" class="btn btn-secondary" @click="currentStep = 1" :disabled="isSubmittingPet">
                <i class="fa fa-arrow-left me-1"></i>Kembali
              </button>
              <button type="submit" class="btn btn-primary" :disabled="isSubmittingPet">
                <span v-if="!isSubmittingPet"><i class="fa fa-check me-1"></i>Selesai Registrasi</span>
                <span v-else>
                  <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                  Memproses...
                </span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Step 3: Success -->
  <div class="row" v-if="currentStep === 3">
    <div class="col-lg-6 mx-auto">
      <div class="card text-center">
        <div class="card-body p-5">
          <div class="mb-4">
            <i class="fa fa-check-circle text-success" style="font-size: 5rem;"></i>
          </div>
          <h5 class="card-title mb-3">Registrasi Berhasil!</h5>
          <p class="text-secondary mb-4">
            Data pemilik dan hewan berhasil terdaftar dalam sistem.
          </p>

          <div class="alert alert-info" role="alert">
            <strong>Ringkasan:</strong>
            <ul class="text-start mt-2">
              <li><strong>Pemilik:</strong> {{ successData.ownerName }}</li>
              <li><strong>Hewan:</strong> {{ successData.petName }}</li>
              <li><strong>Spesies:</strong> {{ successData.species }}</li>
            </ul>
          </div>

          <div class="d-flex gap-2 justify-content-center">
            <button class="btn btn-primary" @click="resetForm">
              <i class="fa fa-plus me-1"></i>Daftar Hewan Lagi
            </button>
            <Link :href="route('dashboard')" class="btn btn-secondary">
              <i class="fa fa-home me-1"></i>Kembali ke Dashboard
            </Link>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { ref, reactive, onMounted, inject, computed } from 'vue';
import Layout from '@/Layouts/Layout.vue';
import SearchableSelect from '@/Components/SearchableSelect.vue';
import { apiRequest } from '@/helpers/fetchHelper'
import { clearErrors, assignErrors } from '@/helpers/formHelper'

defineOptions({ layout: Layout })

const addNotification = inject('addNotification');

const page = usePage();

const currentStep = ref(1);

const animalTypes = ref([]);
const owners = ref([]);

const ownerOptions = computed(() => {
  return owners.value.map(owner => ({
    id: owner.id,
    label: owner.nama_lengkap
  }));
});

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
  ];
});

const ownerForm = reactive({
  id: null,
  nama_lengkap: '',
  nomor_telepon: '',
  alamat: '',
});

const ownerErrors = reactive({
  nama_lengkap: '',
  alamat: '',
  nomor_telepon: ''
});

const petForm = reactive({
  id: null,
  pemilik_id: null,
  jenis_id: null,
  nama_hewan: '',
  jenis_kelamin: '',
  usia: null,
  ciri_fisik: '',
});

const petErrors = reactive({
  pemilik_id: '',
  nama_hewan: '',
  jenis_id: '',
  jenis_kelamin: '',
  usia: '',
  nama_jenis_baru: ''
});

const newSpeciesForm = reactive({
  nama_jenis: ''
});

const isSubmittingOwner = ref(false);
const isSubmittingPet = ref(false);

const successData = reactive({
  ownerName: '',
  petName: '',
  species: ''
});

// Lifecycle
onMounted(() => {
  document.title = 'Registrasi - K-One Animal Care'
  loadData()
})

// Methods
function loadData() {
  fetch(route('pemilik.getData'))
    .then(res => res.json())
    .then(data => {
      owners.value = data
    })
    .catch(err => console.error('Error loading owners:', err))
  fetch(route('jenis-hewan.getData'))
    .then(res => res.json())
    .then(data => {
      animalTypes.value = data
    })
    .catch(err => console.error('Error loading animal types:', err))
}

function submitOwner() {
  isSubmittingOwner.value = true;
  clearErrors(ownerErrors);

  const payload = {
    nama_lengkap: ownerForm.nama_lengkap,
    nomor_telepon: ownerForm.nomor_telepon,
    alamat: ownerForm.alamat
  };

  apiRequest(route('pemilik.register'), 'POST', payload)
  .then(data => {
    if (data.success) {
      loadData();
      petForm.pemilik_id = data.owner.id;
      console.log(data.owner)
      addNotification('success', data.message || 'Data pemilik berhasil disimpan');
      resetOwnerForm();
      currentStep.value = 2;
    } else {
      if (data.errors) {
        assignErrors(ownerErrors, data.errors);
      } else {
        addNotification('danger', data.message || 'Gagal menyimpan data pemilik');
      }
    }
    isSubmittingOwner.value = false;
  })
  .catch(error => {
    console.error('Error:', error);
    addNotification('danger', 'Terjadi kesalahan saat menyimpan data');
    isSubmittingOwner.value = false;
  });
}

function skipOwnerForm() {
  currentStep.value = 2;
}

// function calculateAge() {
//   if (!petForm.birthDate) return;

//   const birthDate = new Date(petForm.birthDate);
//   const today = new Date();
//   let age = today.getFullYear() - birthDate.getFullYear();
//   const monthDiff = today.getMonth() - birthDate.getMonth();

//   if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
//     age--;
//   }

//   petForm.usia = age > 0 ? age : 0;
// }

function submitPet() {
  isSubmittingPet.value = true;
  clearErrors(petErrors);
  const payload = {
    pemilik_id: petForm.pemilik_id,
    nama_hewan: petForm.nama_hewan,
    jenis_id: petForm.jenis_id,
    jenis_kelamin: petForm.jenis_kelamin,
    usia: petForm.usia,
    ciri_fisik: petForm.ciri_fisik,
    nama_jenis_baru: petForm.jenis_id === 'lainnya' ? newSpeciesForm.nama_jenis : null
  };

  apiRequest(route('hewan.register'), 'POST', payload)
  .then(data => {
    if (data.success) {
      const species = data.hewan?.jenis;

      // Cek apakah jenis_id sudah ada di list
      if (species) {
        const speciesExists = animalTypes.value.some(jenis => jenis.id === species.id);
        // Hanya tambah ke list jika belum ada
        if (!speciesExists) {
          animalTypes.value.push(species);
        }
      }

      const selectedOwner = owners.value.find(o => o.id === petForm.pemilik_id);
      successData.ownerName = selectedOwner?.nama_lengkap || 'Pemilik';
      successData.petName = petForm.nama_hewan;
      successData.species = species?.nama_jenis || getSpeciesName(petForm.jenis_id);
      addNotification('success', data.message || 'Data hewan berhasil didaftarkan');
      currentStep.value = 3;
    } else {
      if (data.errors) {
        assignErrors(petErrors, data.errors);
      } else {
        addNotification('danger', data.message || 'Gagal menyimpan data hewan');
      }
    }
    isSubmittingPet.value = false;
  })
  .catch(error => {
    console.error('Error:', error);
    addNotification('danger', 'Terjadi kesalahan saat menyimpan data');
    isSubmittingPet.value = false;
  });
}

function getSpeciesName(speciesId) {
  if (speciesId === 'lainnya') {
    return 'Lainnya';
  }
  const species = page.props.jenisHewan.find(j => j.id === speciesId);
  return species ? species.nama_jenis : 'Lainnya';
}

function resetOwnerForm() {
  Object.assign(ownerForm, { id: null, nama_lengkap: '', nomor_telepon: '', alamat: '' });
  clearErrors(ownerErrors);
}

function resetForm() {
  currentStep.value = 1;
  Object.assign(ownerForm, { id: null, nama_lengkap: '', nomor_telepon: '', alamat: '' });
  Object.assign(petForm, { id: null, pemilik_id: null, jenis_id: null, nama_hewan: '', jenis_kelamin: '', usia: null, ciri_fisik: ''});
  clearErrors(ownerErrors);
  clearErrors(petErrors);
  Object.assign(newSpeciesForm, { nama_jenis: '' });
}
</script>


<style scoped>
.step-indicator {
  display: flex;
  flex-direction: column;
  align-items: center;
  flex: 1;
  position: relative;
}

.step-number {
  width: 50px;
  height: 50px;
  border-radius: 50%;
  background-color: #e9ecef;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: bold;
  color: #6c757d;
  margin-bottom: 8px;
  font-size: 1.2rem;
}

.step-indicator.active .step-number {
  background-color: #0066ff;
  color: white;
}

.step-indicator.completed .step-number {
  background-color: #28a745;
  color: white;
}

.step-label {
  font-size: 0.875rem;
  color: #6c757d;
  text-align: center;
}

.step-indicator.active .step-label {
  color: #0066ff;
  font-weight: 600;
}

.step-indicator.completed .step-label {
  color: #28a745;
  font-weight: 600;
}

.step-connector {
  flex: 1;
  height: 3px;
  background-color: #e9ecef;
  margin: 0 15px 30px 15px;
}

.step-connector.completed {
  background-color: #28a745;
}

.form-control.is-invalid,
.form-select.is-invalid {
  border-color: #dc3545;
}

.form-control:focus,
.form-select:focus {
  border-color: #80bdff;
  box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.gap-2 {
  gap: 10px;
}
</style>
