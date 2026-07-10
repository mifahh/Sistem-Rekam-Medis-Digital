<template>
  <!-- Draft Resume Modal -->
  <Modal
    :show="showDraftModal"
    title="Draft Rekam Medis Ditemukan"
    mode="update"
    size="sm"
    primaryButtonText="Lanjutkan Draft"
    cancelButtonText="Buat Baru"
    @confirm="resumeDraft"
    @close="closeDraftModal"
  >
    <div class="text-center mb-3">
      <i class="fa fa-file-medical text-warning" style="font-size: 3rem;"></i>
    </div>
    <p class="text-center mb-3">
      Anda memiliki draft rekam medis yang belum selesai.
    </p>

    <div v-if="draftOptions.length > 1" class="list-group mb-3">
      <button
        v-for="draft in draftOptions"
        :key="draft.id"
        type="button"
        class="list-group-item list-group-item-action text-start"
        :class="{ active: selectedDraftId === draft.id }"
        @click="selectDraft(draft.id)"
      >
        <div class="d-flex justify-content-between align-items-start gap-2">
          <div>
            <div class="fw-bold">{{ draft.hewan?.nama_hewan }}</div>
            <div class="small text-secondary">{{ draft.hewan?.pemilik?.nama_lengkap }}</div>
          </div>
          <span class="badge bg-light text-dark">{{ getStepLabel(draft.current_step || 1) }}</span>
        </div>
      </button>
    </div>

    <div v-if="draftPagination.last_page > 1" class="d-flex justify-content-between align-items-center mt-2">
      <small class="text-secondary">
        Menampilkan {{ draftPagination.from || 0 }}-{{ draftPagination.to || 0 }} dari {{ draftPagination.total || 0 }} draft
      </small>
      <div class="btn-group btn-group-sm">
        <button class="btn btn-outline-secondary" :disabled="draftPagination.current_page <= 1 || isLoadingDrafts" @click="loadDrafts(draftPagination.current_page - 1)">
          <
        </button>
        <button
          v-for="page in visiblePages"
          :key="page"
          class="btn"
          :class="page === draftPagination.current_page ? 'btn-primary' : 'btn-outline-secondary'"
          :disabled="isLoadingDrafts"
          @click="loadDrafts(page)"
        >
          {{ page }}
        </button>
        <button class="btn btn-outline-secondary" :disabled="draftPagination.current_page >= draftPagination.last_page || isLoadingDrafts" @click="loadDrafts(draftPagination.current_page + 1)">
          >
        </button>
      </div>
    </div>

    <p v-else-if="draftData" class="text-center">
      <strong>{{ draftData.hewan?.nama_hewan }} — {{ draftData.hewan?.pemilik?.nama_lengkap }}</strong>
      <br>
      <span class="text-secondary text-sm">Langkah terakhir: <strong>{{ getStepLabel(draftData?.current_step || 1) }}</strong></span>
    </p>
  </Modal>

  <!-- Pet Selection -->
  <div class="row mb-4" v-if="!selectedPet && currentStep === 0">
    <div class="col-lg-10 mx-auto">
      <PetSelection :pets="pets" :isLoadingPeriod="isLoadingPeriod" @select="selectPet" @periodChange="handlePeriodChange" />
    </div>
  </div>

  <!-- Wizard Form -->
  <div class="row" v-if="currentStep >= 1">
    <div class="col-lg-10 mx-auto">
      <!-- Progress Bar -->
      <div class="card mb-4">
        <div class="card-body p-3">
          <div class="mb-2 d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Progress</h6>
            <span class="badge bg-primary">{{ getProgressPercentage() }}%</span>
          </div>
          <div class="progress" style="height: 8px;">
            <div
              class="progress-bar bg-success"
              role="progressbar"
              :style="{ width: getProgressPercentage() + '%' }"
              :aria-valuenow="getProgressPercentage()"
              aria-valuemin="0"
              aria-valuemax="100"
            ></div>
          </div>
        </div>
      </div>

      <!-- Pasien Info -->
      <div class="card mb-4" v-if="selectedPet && currentStep < 7">
        <div class="card-header pb-0 d-flex justify-content-between align-items-center">
          <div>
            <h6>Informasi Pasien</h6>
            <p class="lead text-secondary fw-bold mb-0">{{ selectedPet.nama_hewan }} ({{ selectedPet.jenis.nama_jenis }})</p>
          </div>
          <button class="btn btn-sm btn-secondary mb-0" @click="resetAndStartNew">
            <i class="fa fa-times"></i> <span class="d-none d-md-inline">Ubah Pasien</span>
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
          <PemeriksaanUmum
            v-model="formStep1"
            :errors="errors"
            :dokter="dokter"
          />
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

      <!-- Step 3: Pemeriksaan Penunjang (Optional) -->
      <div class="card mb-4" v-if="currentStep === 3">
        <div class="card-header pb-0">
          <h6>
            <span class="badge bg-warning me-2">3</span>
            Pemeriksaan Penunjang
            <span class="badge bg-secondary ms-2">Opsional</span>
          </h6>
          <p class="text-sm text-secondary mb-0 mt-2">
            <i class="fa fa-info-circle me-1"></i>
            Hasil pemeriksaan fisik menunjukkan abnormalitas. Silakan tambahkan pemeriksaan penunjang jika diperlukan.
          </p>
        </div>
        <div class="card-body">
          <PemeriksaanPenunjang
            v-model="formStep3.pemeriksaan_penunjang"
            :masterData="masterPemeriksaanPenunjang"
            :errors="errors"
            @refreshMaster="refreshMasterPemeriksaanPenunjang"
          />
        </div>
      </div>

      <!-- Step 4: Diagnosa -->
      <div class="card mb-4" v-if="currentStep === 4">
        <div class="card-header pb-0">
          <h6>
            <span class="badge bg-primary me-2">4</span>
            Diagnosa
          </h6>
        </div>
        <div class="card-body">
          <Diagnosa
            v-model="formStep4.diagnosa"
            :masterData="masterDiagnosa"
            :errors="errors"
            @refreshMaster="refreshMasterDiagnosa"
          />
        </div>
      </div>

      <!-- Step 5: Terapi/Tindakan -->
      <div class="card mb-4" v-if="currentStep === 5">
        <div class="card-header pb-0">
          <h6>
            <span class="badge bg-primary me-2">5</span>
            Terapi / Tindakan
          </h6>
        </div>
        <div class="card-body">
          <Tindakan
            v-model="formStep5.tindakan"
            :masterData="masterTindakan"
            :errors="errors"
            @refreshMaster="refreshMasterTindakan"
          />
        </div>
      </div>

      <!-- Step 6: Obat/Resep -->
      <div class="card mb-4" v-if="currentStep === 6">
        <div class="card-header pb-0">
          <h6>
            <span class="badge bg-primary me-2">6</span>
            Obat / Resep
          </h6>
        </div>
        <div class="card-body">
          <Resep
            v-model="formStep6.resep"
            :masterData="masterObat"
            :errors="errors"
            @refreshMaster="refreshMasterObat"
          />
        </div>
      </div>

      <!-- Step 7: Selesai -->
      <div v-if="currentStep === 7">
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
                <li><strong>Dokter:</strong> {{ findDokter(formStep1.user_id)?.nama_lengkap }}</li>
                <li><strong>Pemeriksaan Fisik:</strong> {{ formStep2.pemeriksaan_fisik.length }} item</li>
                <li v-if="formStep3.pemeriksaan_penunjang && formStep3.pemeriksaan_penunjang.length > 0"><strong>Pemeriksaan Penunjang:</strong> {{ formStep3.pemeriksaan_penunjang.length }} item</li>
                <li><strong>Diagnosa:</strong> {{ formStep4.diagnosa.length }} item</li>
                <li><strong>Tindakan:</strong> {{ formStep5.tindakan.length }} item</li>
                <li><strong>Obat:</strong> {{ formStep6.resep.length }} item</li>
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
      <div class="card" v-if="currentStep >= 1 && currentStep <= 6">
        <div class="card-body d-flex justify-content-between">
          <button class="btn btn-secondary mb-0" @click="previousStep" :disabled="currentStep === 1 || isSubmitting">
            <span v-if="!isSubmitting">
              <i class="fa fa-arrow-left"></i><span class="d-none d-md-inline ms-1">Sebelumnya</span>
            </span>
            <span v-else>
              <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
              <span class="d-none d-md-inline ms-2">Menyimpan...</span>
            </span>
          </button>
          <div class="current-step align-self-center">
            <small class="text-secondary">Langkah {{ currentStep }} dari 6</small>
          </div>
          <button class="btn btn-primary mb-0" @click="nextStep" :disabled="isSubmitting">
            <span v-if="!isSubmitting">
              <span class="d-none d-md-inline me-1">Selanjutnya</span> <i class="fa fa-arrow-right"></i>
            </span>
            <span v-else>
              <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
              <span class="d-none d-md-inline ml-2">Menyimpan...</span>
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
import axios from 'axios';
import Layout from '@/Layouts/Layout.vue';
import Modal from '@/Components/Modal.vue';
import PetSelection from '@/Components/PetSelection.vue';
import Diagnosa from '@/Components/Rekam Medis/Diagnosa.vue';
import PemeriksaanFisik from '@/Components/Rekam Medis/PemeriksaanFisik.vue';
import PemeriksaanPenunjang from '@/Components/Rekam Medis/PemeriksaanPenunjang.vue';
import Tindakan from '@/Components/Rekam Medis/Tindakan.vue';
import Resep from '@/Components/Rekam Medis/Resep.vue';
import { apiRequest } from '@/helpers/fetchHelper';
import { clearErrors, assignErrors, flattenErrors } from '@/helpers/formHelper';
import { getLocalDate } from '@/helpers/dateHelper';
import PemeriksaanUmum from '@/Components/Rekam Medis/PemeriksaanUmum.vue';

defineOptions({ layout: Layout })

const addNotification = inject('addNotification');
const page = usePage();

// ─── State ───
const currentStep = ref(0) // 0 = pet selection
const rekamMedisId = ref(null)
const selectedPet = ref(null)
const isSubmitting = ref(false)
const isLoadingPeriod = ref(false)

const showDraftModal = ref(false)
const draftOptions = ref([])
const selectedDraftId = ref(null)
const isSubmitError = ref(false)
const isLoadingDrafts = ref(false)
const draftPagination = ref({
  current_page: 1,
  last_page: 1,
  per_page: 5,
  total: 0,
  from: 0,
  to: 0,
})

const visiblePages = computed(() => {
  const pages = [];
  const startPage = Math.max(1, draftPagination.value.current_page);
  const endPage = Math.min(draftPagination.value.last_page, startPage);

  // Adjust startPage if we are near the end
  const adjustedStart = Math.max(1, endPage);

  for (let i = adjustedStart; i <= endPage; i++) {
    pages.push(i);
  }
  return pages;
});


const draftData = computed(() => {
  if (!draftOptions.value.length) return null
  return draftOptions.value.find(draft => draft.id === selectedDraftId.value) || draftOptions.value[0]
})

// Dokter Data
const dokter = ref([])

// Master data from server
const pets = ref([])
const masterPemeriksaanFisik = ref([])
const masterPemeriksaanPenunjang = ref([])
const masterDiagnosa = ref([])
const masterTindakan = ref([])
const masterObat = ref([])

// Errors
const errors = reactive({})

// ─── Form Data per Step ───
const formStep1 = reactive({
  user_id: page.props.auth.user.id,
  tanggal: getLocalDate(),
  tujuan: '',
  anamnesis: '',
  suhu: '',
  berat_badan: '',
  usia: selectedPet.value?.usia || null,
  ciri_fisik: selectedPet.value?.ciri_fisik || ''
})

const formStep2 = reactive({
  pemeriksaan_fisik: [], // [{ pemeriksaan_fisik_id, hasil, keterangan }]
})

const formStep3 = reactive({
  pemeriksaan_penunjang: [], // [{ pemeriksaan_penunjang_id, jumlah, keterangan, files }]
})

const formStep4 = reactive({
  diagnosa: [], // [{ diagnosa_id, keterangan }]
})

const formStep5 = reactive({
  tindakan: [], // [{ tindakan_id, jumlah }]
})

const formStep6 = reactive({
  resep: [], // [{ obat_id, jumlah }]
})



// ─── Lifecycle ───
onMounted(() => {
  document.title = 'Buat Rekam Medis - K-One Animal Care'
  loadPets()
  loadMasterData()
  loadDokterData()
  checkDraft()
})

// ─── Data Loading ───
function findDokter(id) {
  return dokter.value.find(d => d.id === id)
}

function loadPets(period = 'all') {
  fetch(route('hewan.getByPeriod', { period, scope: 'active' }))
    .then(res => res.json())
    .then(data => { pets.value = data })
    .catch(err => addNotification('danger', 'Gagal memuat data hewan'))
}

function handlePeriodChange(period) {
  isLoadingPeriod.value = true
  fetch(route('hewan.getByPeriod', { period, scope: 'active' }))
    .then(res => res.json())
    .then(data => { pets.value = data })
    .catch(err => addNotification('danger', 'Gagal memuat data hewan'))
    .finally(() => { isLoadingPeriod.value = false })
}

function loadMasterData() {
  fetch(route('pemeriksaan-fisik.getData')).then(r => r.json()).then(d => { masterPemeriksaanFisik.value = d })
  fetch(route('pemeriksaan-penunjang.getData')).then(r => r.json()).then(d => { masterPemeriksaanPenunjang.value = d })
  fetch(route('diagnosa.getData')).then(r => r.json()).then(d => { masterDiagnosa.value = d })
  fetch(route('tindakan.getData')).then(r => r.json()).then(d => { masterTindakan.value = d })
  fetch(route('obat.getData')).then(r => r.json()).then(d => { masterObat.value = d })
}

function loadDokterData() {
  fetch(route('user.getDokterData')).then(r => r.json()).then(d => { dokter.value = d })
}

function refreshSelectedPet(id) {
  fetch(route('hewan.getById', id)).then(r => r.json()).then(d => { selectedPet.value = d })
}

// // ─── Computed Properties ───
// const hasAbnormalResults = computed(() => {
//   return formStep2.pemeriksaan_fisik.some(item => item.hasil === 'Abnormal')
// })

function refreshMasterPemeriksaanFisik() {
  fetch(route('pemeriksaan-fisik.getData')).then(r => r.json()).then(d => { masterPemeriksaanFisik.value = d })
}
function refreshMasterPemeriksaanPenunjang() {
  fetch(route('pemeriksaan-penunjang.getData')).then(r => r.json()).then(d => { masterPemeriksaanPenunjang.value = d })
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
function loadDrafts(page = 1) {
  isLoadingDrafts.value = true
  const url = `${route('rekam-medis.draft')}?page=${page}&per_page=${draftPagination.value.per_page}`

  apiRequest(url, 'GET')
    .then(data => {
      const draftList = Array.isArray(data.drafts?.data) ? data.drafts.data : (data.draft ? [data.draft] : [])
      const activeDrafts = draftList.filter(draft => draft && draft.current_step < 6)

      if (data.success && activeDrafts.length) {
        draftOptions.value = activeDrafts
        selectedDraftId.value = activeDrafts[0]?.id || null
        draftPagination.value = {
          current_page: data.drafts?.current_page || 1,
          last_page: data.drafts?.last_page || 1,
          per_page: data.drafts?.per_page || draftPagination.value.per_page,
          total: data.drafts?.total || 0,
          from: data.drafts?.from || 0,
          to: data.drafts?.to || 0,
        }
        showDraftModal.value = true
      } else {
        showDraftModal.value = false
        draftOptions.value = []
        selectedDraftId.value = null
      }
    })
    .catch(() => {
      showDraftModal.value = false
      draftOptions.value = []
      selectedDraftId.value = null
    })
    .finally(() => {
      isLoadingDrafts.value = false
    })
}

function checkDraft() {
  loadDrafts(1)
}

function resumeDraft() {
  showDraftModal.value = false
  const draft = draftData.value
  if (!draft) return

  rekamMedisId.value = draft.id
  selectedPet.value = draft.hewan

  // Restore step 1
  formStep1.user_id = draft.user_id || ''
  formStep1.tanggal = draft.tanggal ? getLocalDate() : ''
  formStep1.tujuan = draft.tujuan || ''
  formStep1.anamnesis = draft.anamnesis || ''
  formStep1.suhu = draft.suhu || ''
  formStep1.berat_badan = draft.berat_badan || ''
  formStep1.usia = draft.usia || null
  formStep1.ciri_fisik = draft.ciri_fisik || ''

  // Restore step 2
  if (draft.record_pemeriksaan_fisik?.length) {
    formStep2.pemeriksaan_fisik = draft.record_pemeriksaan_fisik.map(r => ({
      pemeriksaan_fisik_id: r.pemeriksaan_fisik_id,
      hasil: r.hasil || 'Normal',
      keterangan: r.keterangan || '',
    }))
  }

  // Restore step 3
  if (draft.record_pemeriksaan_penunjang?.length) {
    formStep3.pemeriksaan_penunjang = draft.record_pemeriksaan_penunjang.map(r => ({
      pemeriksaan_penunjang_id: r.pemeriksaan_penunjang_id,
      jumlah: r.jumlah || 1,
      keterangan: r.keterangan || '',
      files: r.files_penunjang || []
    }))
  }

  // Restore step 4
  if (draft.record_diagnosa?.length) {
    formStep4.diagnosa = draft.record_diagnosa.map(r => ({
      diagnosa_id: r.diagnosa_id,
      keterangan: r.keterangan || '',
    }))
  }

  // Restore step 5
  if (draft.record_tindakan?.length) {
    formStep5.tindakan = draft.record_tindakan.map(r => ({
      tindakan_id: r.tindakan_id,
      jumlah: r.jumlah,
    }))
  }

  // Restore step 6
  if (draft.record_resep?.length) {
    formStep6.resep = draft.record_resep.map(r => ({
      obat_id: r.obat_id,
      jumlah: r.jumlah,
    }))
  }

  currentStep.value = Math.min(draft.current_step || 1, 6)
}

function selectDraft(id) {
  selectedDraftId.value = id
}

function closeDraftModal() {
  showDraftModal.value = false
  draftOptions.value = []
  selectedDraftId.value = null
  draftPagination.value = {
    current_page: 1,
    last_page: 1,
    per_page: 5,
    total: 0,
    from: 0,
    to: 0,
  }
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
    let prevStep = currentStep.value - 1
    // // Skip step 3 (Pemeriksaan Penunjang) if there are no abnormal results
    // if (prevStep === 3 && !hasAbnormalResults.value) {
    //   prevStep = 2
    // }
    currentStep.value = prevStep
  }
}

async function nextStep() {
  await submitCurrentStep()
  if (!isSubmitError.value) {
    let nextStep = currentStep.value + 1
    // Determine actual next step: if at step 2 and has abnormal results, go to 3
    if (currentStep.value === 2) {
      nextStep = 3
    }
    // // Skip step 3 if there are no abnormal results
    // if (nextStep === 3 && !hasAbnormalResults.value) {
    //   nextStep = 4
    // }
    // Cap at step 7 (Selesai)
    if (nextStep <= 7) {
      currentStep.value = nextStep
    }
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
    6: submitStep6,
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
    user_id: formStep1.user_id,
    tanggal: formStep1.tanggal,
    tujuan: formStep1.tujuan,
    anamnesis: formStep1.anamnesis,
    suhu: formStep1.suhu || null,
    berat_badan: formStep1.berat_badan || null,
    usia: formStep1.usia || null,
    ciri_fisik: formStep1.ciri_fisik || ''
  }

  return apiRequest(route('rekam-medis.storeStep', 1), 'POST', payload)
    .then(data => {
      if (data.success) {
        refreshSelectedPet(selectedPet.value.id)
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
  const formData = new FormData()
  formData.append('rekam_medis_id', rekamMedisId.value)

  // Append pemeriksaan penunjang data dengan files
  formStep3.pemeriksaan_penunjang.forEach((item, index) => {
    formData.append(`pemeriksaan_penunjang[${index}][pemeriksaan_penunjang_id]`, item.pemeriksaan_penunjang_id)
    formData.append(`pemeriksaan_penunjang[${index}][jumlah]`, item.jumlah)
    formData.append(`pemeriksaan_penunjang[${index}][keterangan]`, item.keterangan || '')

    if (item.files && item.files.length > 0) {
      item.files.forEach((fileObj, fileIndex) => {
        if (fileObj.file instanceof File) {
          formData.append(`pemeriksaan_penunjang[${index}][files][${fileIndex}]`, fileObj.file)
        }
      })
    }
  })

  // POST dengan FormData (axios otomatis set Content-Type multipart/form-data)
  return axios.post(route('rekam-medis.storeStep', 3), formData)
    .then(response => {
      const data = response.data
      if (data.success) {
        refreshMasterPemeriksaanPenunjang()
        addNotification('success', data.message)
      } else if (data.errors) {
        Object.assign(errors, flattenErrors(data.errors))
        addNotification('danger', 'Periksa kembali data pemeriksaan penunjang')
        isSubmitError.value = true
      } else {
        addNotification('danger', data.message || 'Gagal menyimpan')
        isSubmitError.value = true
      }
    })
    .catch(error => {
      if (error.response?.data?.errors) {
        Object.assign(errors, flattenErrors(error.response.data.errors))
        addNotification('danger', 'Periksa kembali data pemeriksaan penunjang')
      } else {
        addNotification('danger', error.response?.data?.message || 'Gagal menyimpan')
      }
      isSubmitError.value = true
    })
}

function submitStep4() {
  const payload = {
    rekam_medis_id: rekamMedisId.value,
    diagnosa: formStep4.diagnosa,
  }

  return apiRequest(route('rekam-medis.storeStep', 4), 'POST', payload)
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

function submitStep5() {
  const payload = {
    rekam_medis_id: rekamMedisId.value,
    tindakan: formStep5.tindakan,
  }

  return apiRequest(route('rekam-medis.storeStep', 5), 'POST', payload)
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

function submitStep6() {
  const payload = {
    rekam_medis_id: rekamMedisId.value,
    resep: formStep6.resep,
  }

  return apiRequest(route('rekam-medis.storeStep', 6), 'POST', payload)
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

// ─── Helpers ───
function getStepLabel(step) {
  const labels = {
    1: 'Pemeriksaan Umum',
    2: 'Pemeriksaan Fisik',
    3: 'Pemeriksaan Penunjang',
    4: 'Diagnosa',
    5: 'Terapi',
    6: 'Obat',
    7: 'Selesai'
  }
  return labels[step] || ''
}

function getProgressPercentage() {
  // Calculate based on whether step 3 is skippable
  const totalVisibleSteps = 6
  const stepsToCount = {
    1: 1,
    2: 2,
    3: 3,
    4: 4,
    5: 5,
    6: 6,
    7: 7,
    8: 7,
  }

  const currentStepCount = stepsToCount[currentStep.value] || 1
  const adjustedStep = currentStepCount === 1 ? 0 : currentStepCount - 1
  const percentage = Math.round((adjustedStep / totalVisibleSteps) * 100)
  return Math.min(100, percentage)
}

function resetAndStartNew() {
  rekamMedisId.value = null
  selectedPet.value = null
  currentStep.value = 0

  Object.assign(formStep1, {
    user_id: page.props.auth.user.id,
    tanggal: getLocalDate(),
    tujuan: '',
    suhu: '',
    berat_badan: '',
    usia: '',
    ciri_fisik: '',
    anamnesis: '',
  })
  formStep2.pemeriksaan_fisik = []
  formStep3.pemeriksaan_penunjang = []
  formStep4.diagnosa = []
  formStep5.tindakan = []
  formStep6.resep = []

  draftOptions.value = []
  selectedDraftId.value = null
  draftPagination.value = {
    current_page: 1,
    last_page: 1,
    per_page: 5,
    total: 0,
    from: 0,
    to: 0,
  }

  Object.keys(errors).forEach(key => delete errors[key])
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

@media screen and (max-width: 768px) {
  .step-indicator {
    flex-direction: row;
    align-items: center;
  }

  .step-number {
    margin-bottom: 0;
    margin-right: 4px;
  }

  .step-label {
    display: none;
  }

  .step-connector {
    margin: 0 4px 0 4px;
  }
}
</style>
