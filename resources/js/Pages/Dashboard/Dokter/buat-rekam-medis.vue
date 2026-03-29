<template>
  <!-- Draft Resume Modal -->
  <Modal
    :show="showDraftModal"
    title="Draft Rekam Medis Ditemukan"
    mode="update"
    primaryButtonText="Lanjutkan Draft"
    cancelButtonText="Buat Baru"
    @confirm="resumeDraft"
    @close="closeDraftModal"
  >
    <div class="text-center mb-3">
      <i class="fa fa-file-medical text-warning" style="font-size: 3rem;"></i>
    </div>
    <p class="text-center">
      Anda memiliki draft rekam medis yang belum selesai.
      <br>
      <strong v-if="draftData">{{ draftData.hewan?.nama_hewan }} — {{ draftData.hewan?.pemilik?.nama_lengkap }}</strong>
    </p>
    <p class="text-center text-secondary text-sm">
      Langkah terakhir: <strong>{{ getStepLabel(draftData?.current_step || 1) }}</strong>
    </p>
  </Modal>

  <!-- Pet Selection -->
  <div class="row mb-4" v-if="!selectedPet && currentStep === 0">
    <div class="col-lg-10 mx-auto">
      <PetSelection :pets="pets" @select="selectPet" />
    </div>
  </div>

  <!-- Wizard Form -->
  <div class="row" v-if="currentStep >= 1">
    <div class="col-lg-10 mx-auto">
      <!-- Progress Steps -->
      <div class="card mb-4">
        <div class="card-body p-3">
          <div class="d-flex justify-content-between align-items-center">
            <template v-for="step in 6" :key="step">
              <div class="step-indicator" :class="{ active: currentStep === step, completed: currentStep > step }">
                <div class="step-number">{{ currentStep > step ? '✓' : step }}</div>
                <div class="step-label">{{ getStepLabel(step) }}</div>
              </div>
              <div v-if="step < 6" class="step-connector" :class="{ completed: currentStep > step }"></div>
            </template>
          </div>
        </div>
      </div>

      <!-- Pasien Info -->
      <div class="card mb-4" v-if="selectedPet && currentStep < 6">
        <div class="card-header pb-0 d-flex justify-content-between align-items-center">
          <div>
            <h6>Informasi Pasien</h6>
            <p class="lead text-secondary fw-bold mb-0">{{ selectedPet.nama_hewan }} ({{ selectedPet.jenis.nama_jenis }})</p>
          </div>
          <button class="btn btn-sm btn-secondary" @click="resetAndStartNew">
            <i class="fa fa-times"></i> Ubah Pasien
          </button>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6 mb-2">
              <small class="text-secondary"><strong>Pemilik:</strong> {{ selectedPet.pemilik.nama_lengkap }}</small>
            </div>
            <div class="col-md-6 mb-2">
              <small class="text-secondary"><strong>Jenis Kelamin:</strong> {{ selectedPet.jenis_kelamin }}</small>
            </div>
            <div class="col-md-6 mb-2">
              <small class="text-secondary"><strong>Warna:</strong> {{ selectedPet.ciri_fisik }}</small>
            </div>
            <div class="col-md-6 mb-2">
              <small class="text-secondary"><strong>Usia:</strong>  {{ selectedPet.usia ? `${selectedPet.usia} tahun` : '' }}</small>
            </div>
          </div>
        </div>
      </div>

      <!-- Step 1: Pemeriksaan Umum -->
      <div class="card mb-4" v-if="currentStep === 1">
        <div class="card-header pb-0">
          <h6>
            <span class="badge bg-primary me-2">1</span>
            Pemeriksaan Umum
          </h6>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">Dokter Hewan <span class="text-danger">*</span></label>
              <input v-model="formStep1.nama_dokter_hewan" type="text" class="form-control"
                placeholder="Nama dokter hewan" :class="{ 'is-invalid': errors.nama_dokter_hewan }">
              <small v-if="errors.nama_dokter_hewan" class="text-danger">{{ errors.nama_dokter_hewan }}</small>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Tanggal <span class="text-danger">*</span></label>
              <input v-model="formStep1.tanggal" type="date" class="form-control"
                :class="{ 'is-invalid': errors.tanggal }">
              <small v-if="errors.tanggal" class="text-danger">{{ errors.tanggal }}</small>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Tujuan</label>
              <input v-model="formStep1.tujuan" type="text" class="form-control"
                placeholder="Tujuan pemeriksaan" :class="{ 'is-invalid': errors.tujuan }">
              <small v-if="errors.tujuan" class="text-danger">{{ errors.tujuan }}</small>
            </div>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">Suhu Tubuh (°C) <span class="text-danger">*</span></label>
              <input v-model="formStep1.suhu" type="number" step="0.1" class="form-control"
                placeholder="Contoh: 38" :class="{ 'is-invalid': errors.suhu }">
              <small v-if="errors.suhu" class="text-danger">{{ errors.suhu }}</small>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Berat Badan (kg) <span class="text-danger">*</span></label>
              <input v-model="formStep1.berat_badan" type="number" step="0.1" class="form-control"
                placeholder="Contoh: 5.5" :class="{ 'is-invalid': errors.berat_badan }">
              <small v-if="errors.berat_badan" class="text-danger">{{ errors.berat_badan }}</small>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12 mb-3">
              <label class="form-label">Anamnesis <span class="text-danger">*</span></label>
              <textarea v-model="formStep1.anamnesis" class="form-control" rows="3"
                placeholder="Masukkan hasil wawancara / anamnesis" :class="{ 'is-invalid': errors.anamnesis }"></textarea>
              <small v-if="errors.anamnesis" class="text-danger">{{ errors.anamnesis }}</small>
            </div>
          </div>
        </div>
      </div>

      <!-- Step 2: Pemeriksaan Fisik -->
      <div class="card mb-4" v-if="currentStep === 2">
        <div class="card-header pb-0">
          <h6>
            <span class="badge bg-primary me-2">2</span>
            Pemeriksaan Fisik
          </h6>
        </div>
        <div class="card-body">
          <PemeriksaanFisik
            v-model="formStep2.pemeriksaan_fisik"
            :masterData="masterPemeriksaanFisik"
            :errors="errors"
            @refreshMaster="refreshMasterPemeriksaanFisik"
          />
        </div>
      </div>

      <!-- Step 3: Diagnosa -->
      <div class="card mb-4" v-if="currentStep === 3">
        <div class="card-header pb-0">
          <h6>
            <span class="badge bg-primary me-2">3</span>
            Diagnosa
          </h6>
        </div>
        <div class="card-body">
          <Diagnosa
            v-model="formStep3.diagnosa"
            :masterData="masterDiagnosa"
            :errors="errors"
            @refreshMaster="refreshMasterDiagnosa"
          />
        </div>
      </div>

      <!-- Step 4: Terapi/Tindakan -->
      <div class="card mb-4" v-if="currentStep === 4">
        <div class="card-header pb-0">
          <h6>
            <span class="badge bg-primary me-2">4</span>
            Terapi / Tindakan
          </h6>
        </div>
        <div class="card-body">
          <Tindakan
            v-model="formStep4.tindakan"
            :masterData="masterTindakan"
            :errors="errors"
            @refreshMaster="refreshMasterTindakan"
          />
        </div>
      </div>

      <!-- Step 5: Obat/Resep -->
      <div class="card mb-4" v-if="currentStep === 5">
        <div class="card-header pb-0">
          <h6>
            <span class="badge bg-primary me-2">5</span>
            Obat / Resep
          </h6>
        </div>
        <div class="card-body">
          <Resep
            v-model="formStep5.resep"
            :masterData="masterObat"
            :errors="errors"
            @refreshMaster="refreshMasterObat"
          />
        </div>
      </div>

      <!-- Step 6: Selesai -->
      <div v-if="currentStep === 6">
        <div class="card text-center">
          <div class="card-body p-5">
            <div class="mb-4">
              <i class="fa fa-check-circle text-success" style="font-size: 5rem;"></i>
            </div>
            <h5 class="card-title mb-3">Rekam Medis Berhasil Disimpan!</h5>
            <p class="text-secondary mb-4">
              Data rekam medis telah tersimpan sebagai <strong>Draft</strong>.<br>
              Silakan lanjutkan ke halaman detail untuk finalisasi dan menambahkan catatan untuk Pasien.
            </p>

            <!-- Summary -->
            <div class="alert alert-info text-start" style="z-index: 0;">
              <h6 class="alert-heading">Ringkasan Rekam Medis</h6>
              <ul class="mb-0 small">
                <li><strong>Pasien:</strong> {{ selectedPet?.nama_hewan }} ({{ selectedPet?.jenis?.nama_jenis }})</li>
                <li><strong>Pemilik:</strong> {{ selectedPet?.pemilik?.nama_lengkap }}</li>
                <li><strong>Dokter:</strong> {{ formStep1.nama_dokter_hewan }}</li>
                <li><strong>Pemeriksaan Fisik:</strong> {{ formStep2.pemeriksaan_fisik.length }} item</li>
                <li><strong>Diagnosa:</strong> {{ formStep3.diagnosa.length }} item</li>
                <li><strong>Tindakan:</strong> {{ formStep4.tindakan.length }} item</li>
                <li><strong>Obat:</strong> {{ formStep5.resep.length }} item</li>
              </ul>
            </div>

            <div class="d-flex gap-2 justify-content-center mt-4">
              <button class="btn btn-primary" @click="resetAndStartNew">
                <i class="fa fa-plus me-1"></i>Buat Rekam Medis Lagi
              </button>
              <Link v-if="rekamMedisId" :href="route('rekam-medis.show', rekamMedisId)" class="btn btn-info">
                <i class="fa fa-eye me-1"></i>Lihat Detail Rekam Medis
              </Link>
            </div>
          </div>
        </div>
      </div>

      <!-- Navigation Buttons -->
      <div class="card" v-if="currentStep >= 1 && currentStep <= 5">
        <div class="card-body d-flex justify-content-between">
          <button class="btn btn-secondary mb-0" @click="previousStep" :disabled="currentStep === 1 || isSubmitting">
            <span v-if="!isSubmitting">
              <i class="fa fa-arrow-left me-1"></i>Sebelumnya
            </span>
            <span v-else>
              <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
              Menyimpan...
            </span>
          </button>
          <div class="align-self-center">
            <small class="text-secondary">Langkah {{ currentStep }} dari 6</small>
          </div>
          <button class="btn btn-primary mb-0" @click="nextStep" :disabled="isSubmitting">
            <span v-if="!isSubmitting">
              Selanjutnya <i class="fa fa-arrow-right ms-1"></i>
            </span>
            <span v-else>
              <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
              Menyimpan...
            </span>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { ref, reactive, onMounted, inject, computed } from 'vue';
import Layout from '@/Layouts/Layout.vue';
import Modal from '@/Components/Modal.vue';
import PetSelection from '@/Components/PetSelection.vue';
import Diagnosa from '@/Components/Rekam Medis/Diagnosa.vue';
import PemeriksaanFisik from '@/Components/Rekam Medis/PemeriksaanFisik.vue';
import Tindakan from '@/Components/Rekam Medis/Tindakan.vue';
import Resep from '@/Components/Rekam Medis/Resep.vue';
import { apiRequest } from '@/helpers/fetchHelper';
import { clearErrors, assignErrors, flattenErrors } from '@/helpers/formHelper';
import { getLocalDate } from '@/helpers/dateHelper';

defineOptions({ layout: Layout })

const addNotification = inject('addNotification');
const page = usePage();

// ─── State ───
const currentStep = ref(0) // 0 = pet selection
const rekamMedisId = ref(null)
const selectedPet = ref(null)
const isSubmitting = ref(false)

const showDraftModal = ref(false)
const draftData = ref(null)
const isSubmitError = ref(false)


// Master data from server
const pets = ref([])
const masterPemeriksaanFisik = ref([])
const masterDiagnosa = ref([])
const masterTindakan = ref([])
const masterObat = ref([])

// Errors
const errors = reactive({})

// ─── Form Data per Step ───
const formStep1 = reactive({
  nama_dokter_hewan: page.props.auth.user.nama_lengkap,
  tanggal: getLocalDate(),
  tujuan: '',
  anamnesis: '',
  suhu: '',
  berat_badan: '',
})

const formStep2 = reactive({
  pemeriksaan_fisik: [], // [{ pemeriksaan_fisik_id, hasil, keterangan }]
})

const formStep3 = reactive({
  diagnosa: [], // [{ diagnosa_id, keterangan }]
})

const formStep4 = reactive({
  tindakan: [], // [{ tindakan_id, harga_saat_ini, jumlah, subtotal }]
})

const formStep5 = reactive({
  resep: [], // [{ obat_id, jumlah, harga_saat_ini, subtotal }]
})



// ─── Lifecycle ───
onMounted(() => {
  document.title = 'Buat Rekam Medis - K-One Animal Care'
  loadPets()
  loadMasterData()
  checkDraft()
})

// ─── Data Loading ───
function loadPets() {
  fetch(route('hewan.getData'))
    .then(res => res.json())
    .then(data => { pets.value = data })
    .catch(err => console.error('Error loading animals:', err))
}

function loadMasterData() {
  fetch(route('pemeriksaan-fisik.getData')).then(r => r.json()).then(d => { masterPemeriksaanFisik.value = d })
  fetch(route('diagnosa.getData')).then(r => r.json()).then(d => { masterDiagnosa.value = d })
  fetch(route('tindakan.getData')).then(r => r.json()).then(d => { masterTindakan.value = d })
  fetch(route('obat.getData')).then(r => r.json()).then(d => { masterObat.value = d })
}

function refreshMasterPemeriksaanFisik() {
  fetch(route('pemeriksaan-fisik.getData')).then(r => r.json()).then(d => { masterPemeriksaanFisik.value = d })
}
function refreshMasterDiagnosa() {
  fetch(route('diagnosa.getData')).then(r => r.json()).then(d => { masterDiagnosa.value = d })
}
function refreshMasterTindakan() {
  fetch(route('tindakan.getData')).then(r => r.json()).then(d => { masterTindakan.value = d })
}
function refreshMasterObat() {
  fetch(route('obat.getData')).then(r => r.json()).then(d => { masterObat.value = d })
}

// ─── Draft Management ───
function checkDraft() {
  apiRequest(route('rekam-medis.draft'), 'GET')
    .then(data => {
      if (data.success && data.draft && data.draft.current_step < 6) {
        draftData.value = data.draft
        showDraftModal.value = true
      }
    })
    .catch(() => {})
}

function resumeDraft() {
  showDraftModal.value = false
  const draft = draftData.value
  if (!draft) return

  rekamMedisId.value = draft.id
  selectedPet.value = draft.hewan

  // Restore step 1
  formStep1.nama_dokter_hewan = draft.nama_dokter_hewan || ''
  formStep1.tanggal = draft.tanggal ? getLocalDate() : ''
  formStep1.tujuan = draft.tujuan || ''
  formStep1.anamnesis = draft.anamnesis || ''
  formStep1.suhu = draft.suhu || ''
  formStep1.berat_badan = draft.berat_badan || ''

  // Restore step 2
  if (draft.record_pemeriksaan_fisik?.length) {
    formStep2.pemeriksaan_fisik = draft.record_pemeriksaan_fisik.map(r => ({
      pemeriksaan_fisik_id: r.pemeriksaan_fisik_id,
      hasil: r.hasil || 'Normal',
      keterangan: r.keterangan || '',
    }))
  }

  // Restore step 3
  if (draft.record_diagnosa?.length) {
    formStep3.diagnosa = draft.record_diagnosa.map(r => ({
      diagnosa_id: r.diagnosa_id,
      keterangan: r.keterangan || '',
    }))
  }

  // Restore step 4
  if (draft.record_tindakan?.length) {
    formStep4.tindakan = draft.record_tindakan.map(r => ({
      tindakan_id: r.tindakan_id,
      harga_saat_ini: parseFloat(r.harga_saat_ini),
      jumlah: r.jumlah,
      subtotal: parseFloat(r.subtotal),
    }))
  }

  // Restore step 5
  if (draft.record_resep?.length) {
    formStep5.resep = draft.record_resep.map(r => ({
      obat_id: r.obat_id,
      jumlah: r.jumlah,
      harga_saat_ini: parseFloat(r.harga_saat_ini),
      subtotal: parseFloat(r.subtotal),
    }))
  }

  currentStep.value = Math.min(draft.current_step || 1, 5)
}

function closeDraftModal() {
  showDraftModal.value = false
  draftData.value = null
}

// ─── Pet Selection ───
function selectPet(pet) {
  selectedPet.value = pet
  currentStep.value = 1
}

// ─── Step Navigation ───
async function previousStep() {
  await submitCurrentStep()
  if (currentStep.value > 1) {
    currentStep.value--
  }
}

async function nextStep() {
  await submitCurrentStep()
  if (!isSubmitError.value && currentStep.value < 6) {
    currentStep.value++
  }
}

function submitCurrentStep() {
  Object.keys(errors).forEach(key => delete errors[key])
  isSubmitting.value = true
  isSubmitError.value = false

  const stepHandlers = {
    1: submitStep1,
    2: submitStep2,
    3: submitStep3,
    4: submitStep4,
    5: submitStep5,
  }

  const handler = stepHandlers[currentStep.value]
  if (handler) {
    return handler().catch((error) => {
      isSubmitError.value = true
    }).finally(() => {
      isSubmitting.value = false
    })
  }
}

function submitStep1() {
  const payload = {
    rekam_medis_id: rekamMedisId.value,
    hewan_id: selectedPet.value.id,
    nama_dokter_hewan: formStep1.nama_dokter_hewan,
    tanggal: formStep1.tanggal,
    tujuan: formStep1.tujuan,
    anamnesis: formStep1.anamnesis,
    suhu: formStep1.suhu || null,
    berat_badan: formStep1.berat_badan || null,
  }

  return apiRequest(route('rekam-medis.storeStep', 1), 'POST', payload)
    .then(data => {
      if (data.success) {
        rekamMedisId.value = data.rekam_medis.id
        addNotification('success', data.message)
      } else if (data.errors) {
        Object.assign(errors, flattenErrors(data.errors))
        addNotification('danger', 'Periksa kembali data yang disubmit')
        isSubmitError.value = true
      } else {
        addNotification('danger', data.message || 'Gagal menyimpan')
        isSubmitError.value = true
      }
    })
}

function submitStep2() {
  const payload = {
    rekam_medis_id: rekamMedisId.value,
    pemeriksaan_fisik: formStep2.pemeriksaan_fisik,
  }

  return apiRequest(route('rekam-medis.storeStep', 2), 'POST', payload)
    .then(data => {
      if (data.success) {
        refreshMasterPemeriksaanFisik()
        addNotification('success', data.message)
      } else if (data.errors) {
        Object.assign(errors, flattenErrors(data.errors))
        addNotification('danger', 'Periksa kembali data pemeriksaan fisik')
        isSubmitError.value = true
      } else {
        addNotification('danger', data.message || 'Gagal menyimpan')
        isSubmitError.value = true
      }
    })
}

function submitStep3() {
  const payload = {
    rekam_medis_id: rekamMedisId.value,
    diagnosa: formStep3.diagnosa,
  }

  return apiRequest(route('rekam-medis.storeStep', 3), 'POST', payload)
    .then(data => {
      if (data.success) {
        refreshMasterDiagnosa()
        addNotification('success', data.message)
      } else if (data.errors) {
        Object.assign(errors, flattenErrors(data.errors))
        addNotification('danger', 'Periksa kembali data diagnosa')
        isSubmitError.value = true
      } else {
        addNotification('danger', data.message || 'Gagal menyimpan')
        isSubmitError.value = true
      }
    })
}

function submitStep4() {
  const payload = {
    rekam_medis_id: rekamMedisId.value,
    tindakan: formStep4.tindakan,
  }

  return apiRequest(route('rekam-medis.storeStep', 4), 'POST', payload)
    .then(data => {
      if (data.success) {
        refreshMasterTindakan()
        addNotification('success', data.message)
      } else if (data.errors) {
        Object.assign(errors, flattenErrors(data.errors))
        addNotification('danger', 'Periksa kembali data tindakan')
        isSubmitError.value = true
      } else {
        addNotification('danger', data.message || 'Gagal menyimpan')
        isSubmitError.value = true
      }
    })
}

function submitStep5() {
  const payload = {
    rekam_medis_id: rekamMedisId.value,
    resep: formStep5.resep,
  }

  return apiRequest(route('rekam-medis.storeStep', 5), 'POST', payload)
    .then(data => {
      if (data.success) {
        refreshMasterObat()
        addNotification('success', data.message)
      } else if (data.errors) {
        Object.assign(errors, flattenErrors(data.errors))
        addNotification('danger', 'Periksa kembali data obat')
        isSubmitError.value = true
      } else {
        addNotification('danger', data.message || 'Gagal menyimpan')
        isSubmitError.value = true
      }
    })
}

// ─── Add/Remove Items ───

// Step 2: Pemeriksaan Fisik
function addPemeriksaanFisik() {
  if (!selectedPemFis.value || selectedPemFis.value === 'lainnya') return
  const id = Number(selectedPemFis.value)
  if (formStep2.pemeriksaan_fisik.some(i => i.pemeriksaan_fisik_id === id)) return
  formStep2.pemeriksaan_fisik.push({
    pemeriksaan_fisik_id: id,
    hasil: 'Normal',
    keterangan: '',
  })
  selectedPemFis.value = ''
}

function removePemeriksaanFisik(index) {
  formStep2.pemeriksaan_fisik.splice(index, 1)
}

function createNewPemeriksaanFisik() {
  if (!newPemFisName.value.trim() || isSubmittingInline.value) return

  isSubmittingInline.value = true
  createNewPemeriksaanFisikApi(newPemFisName.value).then(data => {
    isSubmittingInline.value = false
    if (data.success) {
      refreshMasterPemeriksaanFisik()
      if (data.pemeriksaan_fisik) {
        formStep2.pemeriksaan_fisik.push({
          pemeriksaan_fisik_id: data.pemeriksaan_fisik.id,
          hasil: 'Normal',
          keterangan: '',
        })
      }
      addNotification('success', 'Pemeriksaan fisik baru berhasil ditambahkan')
      newPemFisName.value = ''
      selectedPemFis.value = ''
    } else {
      addNotification('danger', data.message || 'Gagal menambahkan')
    }
  }).catch(() => { isSubmittingInline.value = false })
}

// Step 3: Diagnosa
function addDiagnosa() {
  if (!selectedDiagnosa.value || selectedDiagnosa.value === 'lainnya') return
  const id = Number(selectedDiagnosa.value)
  if (formStep3.diagnosa.some(i => i.diagnosa_id === id)) return
  formStep3.diagnosa.push({
    diagnosa_id: id,
    keterangan: '',
  })
  selectedDiagnosa.value = ''
}

function removeDiagnosa(index) {
  formStep3.diagnosa.splice(index, 1)
}

function createNewDiagnosa() {
  if (!newDiagnosaName.value.trim() || isSubmittingInline.value) return

  isSubmittingInline.value = true
  createNewDiagnosaApi(newDiagnosaName.value).then(data => {
    isSubmittingInline.value = false
    if (data.success) {
      refreshMasterDiagnosa()
      if (data.diagnosa) {
        formStep3.diagnosa.push({
          diagnosa_id: data.diagnosa.id,
          keterangan: '',
        })
      }
      addNotification('success', 'Diagnosa baru berhasil ditambahkan')
      newDiagnosaName.value = ''
      selectedDiagnosa.value = ''
    } else {
      addNotification('danger', data.message || 'Gagal menambahkan')
    }
  }).catch(() => { isSubmittingInline.value = false })
}

// Step 4: Tindakan
function addTindakan() {
  if (!selectedTindakan.value || selectedTindakan.value === 'lainnya') return
  const id = Number(selectedTindakan.value)
  const master = masterTindakan.value.find(t => t.id === id)
  if (!master) return
  formStep4.tindakan.push({
    tindakan_id: id,
    harga_saat_ini: parseFloat(master.harga_dasar),
    jumlah: 1,
    subtotal: parseFloat(master.harga_dasar),
  })
  selectedTindakan.value = ''
}

function removeTindakan(index) {
  formStep4.tindakan.splice(index, 1)
}

function createNewTindakan() {
  if (!newTindakanNama.value.trim() || isSubmittingInline.value) return

  isSubmittingInline.value = true
  createNewTindakanApi(newTindakanNama.value, newTindakanHarga.value).then(data => {
    isSubmittingInline.value = false
    if (data.success) {
      refreshMasterTindakan()
      if (data.treatment || data.tindakan) {
        const item = data.treatment || data.tindakan
        formStep4.tindakan.push({
          tindakan_id: item.id,
          harga_saat_ini: parseFloat(item.harga_dasar),
          jumlah: 1,
          subtotal: parseFloat(item.harga_dasar),
        })
      }
      addNotification('success', 'Tindakan baru berhasil ditambahkan')
      newTindakanNama.value = ''
      newTindakanHarga.value = 0
      selectedTindakan.value = ''
    } else {
      addNotification('danger', data.message || 'Gagal menambahkan')
    }
  }).catch(() => { isSubmittingInline.value = false })
}

// Step 5: Obat
function addObat() {
  if (!selectedObat.value || selectedObat.value === 'lainnya') return
  const id = Number(selectedObat.value)
  const master = masterObat.value.find(o => o.id === id)
  if (!master) return
  formStep5.resep.push({
    obat_id: id,
    jumlah: 1,
    harga_saat_ini: parseFloat(master.harga_satuan),
    subtotal: parseFloat(master.harga_satuan),
  })
  selectedObat.value = ''
}

function removeObat(index) {
  formStep5.resep.splice(index, 1)
}

function createNewObat() {
  if (!newObatNama.value.trim() || !newObatSatuan.value.trim() || isSubmittingInline.value) return

  isSubmittingInline.value = true
  createNewObatApi(newObatNama.value, newObatSatuan.value, newObatHarga.value).then(data => {
    isSubmittingInline.value = false
    if (data.success) {
      refreshMasterObat()
      if (data.drug || data.obat) {
        const item = data.drug || data.obat
        formStep5.resep.push({
          obat_id: item.id,
          jumlah: 1,
          harga_saat_ini: parseFloat(item.harga_satuan),
          subtotal: parseFloat(item.harga_satuan),
        })
      }
      addNotification('success', 'Obat baru berhasil ditambahkan')
      newObatNama.value = ''
      newObatSatuan.value = ''
      newObatHarga.value = 0
      selectedObat.value = ''
    } else {
      addNotification('danger', data.message || 'Gagal menambahkan')
    }
  }).catch(() => { isSubmittingInline.value = false })
}

// ─── Helpers ───
function getStepLabel(step) {
  const labels = ['', 'Pemeriksaan Umum', 'Pemeriksaan Fisik', 'Diagnosa', 'Terapi', 'Obat', 'Selesai']
  return labels[step] || ''
}

function getPemFisName(id) {
  const item = masterPemeriksaanFisik.value.find(pf => pf.id === id)
  return item ? item.nama_pemeriksaan_fisik : 'Unknown'
}

function getDiagnosaName(id) {
  const item = masterDiagnosa.value.find(d => d.id === id)
  return item ? item.nama_diagnosa : 'Unknown'
}

function getTindakanName(id) {
  const item = masterTindakan.value.find(t => t.id === id)
  return item ? item.nama_tindakan : 'Unknown'
}

function getObatName(id) {
  const item = masterObat.value.find(o => o.id === id)
  return item ? `${item.nama_obat} (${item.satuan})` : 'Unknown'
}

function resetAndStartNew() {
  rekamMedisId.value = null
  selectedPet.value = null
  currentStep.value = 0

  Object.assign(formStep1, {
    nama_dokter_hewan: page.props.auth.user.nama_lengkap,
    tanggal: getLocalDate(),
    tujuan: '',
    suhu: '',
    berat_badan: '',
  })
  formStep2.pemeriksaan_fisik = []
  formStep3.diagnosa = []
  formStep4.tindakan = []
  formStep5.resep = []

  Object.keys(errors).forEach(key => delete errors[key])
  clearLocalStorage()
}
</script>

<style scoped>
.pet-card {
  border: 2px solid #e9ecef;
  transition: all 0.3s ease;
}

.pet-card:hover {
  border-color: #0066ff;
  box-shadow: 0 4px 12px rgba(0, 102, 255, 0.15);
  transform: translateY(-2px);
  cursor: pointer;
}

.step-indicator {
  display: flex;
  flex-direction: column;
  align-items: center;
  flex-shrink: 0;
}

.step-number {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background-color: #e9ecef;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-weight: bold;
  color: #6c757d;
  font-size: 0.85rem;
  margin-bottom: 4px;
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
  font-size: 0.7rem;
  color: #6c757d;
  text-align: center;
  max-width: 80px;
}

.step-indicator.active .step-label {
  color: #0066ff;
  font-weight: 600;
}

.step-indicator.completed .step-label {
  color: #28a745;
}

.step-connector {
  flex: 1;
  height: 3px;
  background-color: #e9ecef;
  margin: 0 8px 20px 8px;
}

.step-connector.completed {
  background-color: #28a745;
}

.gap-2 {
  gap: 10px;
}
</style>
