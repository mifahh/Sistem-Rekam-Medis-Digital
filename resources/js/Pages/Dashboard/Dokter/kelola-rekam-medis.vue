<template>
  <!-- Pet Selection -->
  <div class="row mb-4" v-if="!selectedPet">
    <div class="col-lg-10 mx-auto">
      <PetSelection :pets="pets" :isLoadingPeriod="isLoadingPeriod" @select="selectPet" @periodChange="handlePeriodChange" />
    </div>
  </div>

  <!-- Medical Records History -->
  <div class="row" v-if="selectedPet">
    <div class="col-lg-10 mx-auto">
      <!-- Patient Info Card -->
      <div class="card mb-4">
        <div class="card-header pb-0 d-flex justify-content-between align-items-center">
          <div>
            <h3>{{ selectedPet?.nama_hewan }}</h3>
            <p class="text-s text-secondary">{{ selectedPet?.jenis?.nama_jenis || 'Hewan' }} - {{ selectedPet?.jenis_kelamin }} {{ selectedPet?.usia ? `(${selectedPet?.usia} tahun)` : '' }}</p>
          </div>
          <button class="btn btn-sm btn-secondary" @click="selectedPet = null">
            <i class="fa fa-times"></i> <span class="d-none d-md-inline">Ganti Pasien</span>
          </button>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-4">
              <small class="text-secondary"><strong>Pemilik:</strong> {{ selectedPet?.pemilik?.nama_lengkap }}</small>
            </div>
            <div class="col-md-3">
              <small class="text-secondary"><strong>Total Kunjungan:</strong> {{ medicalRecords?.length || 0 }}</small>
            </div>
            <div class="col-md-5 kunjungan-terakhir">
              <small class="text-secondary"><strong>Kunjungan Terakhir:</strong> {{ medicalRecords && medicalRecords.length > 0 ? formatDate(medicalRecords[0].tanggal) : '-' }}</small>
            </div>
          </div>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="isLoadingRecords" class="text-center py-5">
        <div class="spinner-border text-primary" role="status">
          <span class="visually-hidden">Loading...</span>
        </div>
        <p class="text-secondary mt-2">Memuat riwayat rekam medis...</p>
      </div>

      <!-- Timeline of Medical Records -->
      <div v-else-if="medicalRecords && medicalRecords.length > 0" class="timeline">
        <div v-for="(record, index) in medicalRecords" :key="index" class="timeline-item mb-4">
          <div class="timeline-marker">
            <i class="fa fa-file-text"></i>
          </div>
          <div class="timeline-content card">
            <div class="card-header pb-2">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <h6 class="mb-1">{{ formatDate(record.tanggal) }}</h6>
                  <p class="text-xs text-secondary mb-1">
                    <strong>Dokter:</strong> {{ record.dokter?.nama_lengkap || '-' }}
                  </p>
                  <p class="text-xs text-secondary mb-0">
                    <strong>Tujuan:</strong> {{ record.tujuan || '-' }}
                  </p>
                </div>
                <button class="btn btn-sm btn-info" @click="viewRecordDetails(record)">
                  <i class="fa fa-eye"></i> <span class="d-none d-md-inline">Lihat Detail</span>
                </button>
              </div>
            </div>
            <div class="card-body pt-2">
              <div class="row">
                <div class="col-md-6 mb-2">
                  <small class="text-secondary">
                    <strong>Suhu:</strong> {{ record.suhu || '-' }}°C
                  </small>
                </div>
                <div class="col-md-6 mb-2">
                  <small class="text-secondary">
                    <strong>Berat Badan:</strong> {{ record.berat_badan || '-' }} kg
                  </small>
                </div>
                <div class="col-md-6 mb-2">
                  <small class="text-secondary">
                    <strong>Status:</strong>
                    <span class="badge ms-1" :class="getStatusBadge(record.status)">
                      {{ record.status === 'draft' ? 'Draft' : 'Final' }}
                    </span>
                  </small>
                </div>
                <div class="col-md-6 mb-2">
                  <small class="text-secondary">
                    <strong>Nomor Ambulator:</strong> {{ record.nomor_ambulator || '-' }}
                  </small>
                </div>
              </div>

              <!-- Pemeriksaan -->
              <div v-if="record.record_pemeriksaan_fisik && record.record_pemeriksaan_fisik.length > 0" class="mt-2">
                <small class="text-secondary"><strong>Pemeriksaan:</strong></small>
                <div class="mt-1">
                  <span v-for="(pemeriksaan, i) in record.record_pemeriksaan_fisik" :key="i" class="badge bg-info me-1 mb-1">
                    {{ pemeriksaan.pemeriksaan_fisik?.nama_pemeriksaan_fisik || 'Pemeriksaan' }}
                  </span>
                </div>
              </div>

              <!-- Pemeriksaan Penunjang -->
              <div v-if="record.record_pemeriksaan_penunjang && record.record_pemeriksaan_penunjang.length > 0" class="mt-2">
                <small class="text-secondary"><strong>Pemeriksaan Penunjang:</strong></small>
                <div class="mt-1">
                  <span v-for="(pemeriksaan, i) in record.record_pemeriksaan_penunjang" :key="i" class="badge bg-secondary me-1 mb-1">
                    {{ pemeriksaan.pemeriksaan_penunjang?.nama_pemeriksaan_penunjang || 'Pemeriksaan' }}
                  </span>
                </div>
              </div>

              <!-- Diagnoses -->
              <div v-if="record.record_diagnosa && record.record_diagnosa.length > 0" class="mt-2">
                <small class="text-secondary"><strong>Diagnosa:</strong></small>
                <div class="mt-1">
                  <span v-for="(diag, i) in record.record_diagnosa" :key="i" class="badge bg-warning me-1 mb-1">
                    {{ diag.diagnosa?.nama_diagnosa || 'Diagnosa' }}
                  </span>
                </div>
              </div>

              <!-- Therapies -->
              <div v-if="record.record_tindakan && record.record_tindakan.length > 0" class="mt-2">
                <small class="text-secondary"><strong>Terapi/Tindakan:</strong></small>
                <div class="mt-1">
                  <span v-for="(therapy, i) in record.record_tindakan" :key="i" class="badge bg-success me-1 mb-1">
                    {{ therapy.tindakan?.nama_tindakan || 'Tindakan' }}
                  </span>
                </div>
              </div>

              <!-- Medicines -->
              <div v-if="record.record_resep && record.record_resep.length > 0" class="mt-2">
                <small class="text-secondary"><strong>Obat:</strong></small>
                <div class="mt-1">
                  <span v-for="(med, i) in record.record_resep" :key="i" class="badge bg-danger me-1 mb-1">
                    {{ med.obat?.nama_obat || 'Obat' }}
                  </span>
                </div>
              </div>

              <!-- Conclusion Preview -->
              <div v-if="record.catatan" class="mt-3 p-2 bg-light rounded">
                <small class="text-secondary"><strong>Catatan:</strong></small>
                <p class="text-xs mt-1 mb-0">{{ truncateText(record.catatan, 100) }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else class="card text-center py-5">
        <div class="card-body">
          <i class="fa fa-inbox text-secondary" style="font-size: 3rem;"></i>
          <p class="text-secondary mt-3">Belum ada riwayat rekam medis untuk pasien ini</p>
          <Link v-if="selectedPet?.is_active" :href="route('buat-rekam-medis')" class="btn btn-sm btn-primary mt-3">
            <i class="fa fa-plus me-1"></i>Buat Rekam Medis
          </Link>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { ref, onMounted, inject } from 'vue';
import Layout from '@/Layouts/Layout.vue';
import PetSelection from '@/Components/PetSelection.vue';
import { formatDate } from '@/helpers/dateHelper';
import { truncateText } from '@/helpers/stringHelper';

defineOptions({ layout: Layout })

const addNotification = inject('addNotification');
const page = usePage();

// State
const selectedPet = ref(null)
const pets = ref([])
const medicalRecords = ref([])
const isLoadingRecords = ref(false)
const isLoadingPeriod = ref(false)

// Lifecycle
onMounted(() => {
  document.title = 'Kelola Rekam Medis - K-One Animal Care'
  if (!pets.value || pets.value.length === 0) {
    loadPets()
  }
})

// Methods
function loadPets(period = 'all') {
  fetch(route('hewan.getByPeriod', { period, scope: 'all' }))
    .then(res => res.json())
    .then(data => { pets.value = data })
    .catch(err => addNotification('danger', err.message))
}

function handlePeriodChange(period) {
  isLoadingPeriod.value = true
  fetch(route('hewan.getByPeriod', { period, scope: 'all' }))
    .then(res => res.json())
    .then(data => { pets.value = data })
    .catch(err => addNotification('danger', err.message))
    .finally(() => { isLoadingPeriod.value = false })
}

function selectPet(pet) {
  selectedPet.value = pet
  loadRecords(pet.id)
}

function loadRecords(hewanId) {
  isLoadingRecords.value = true
  fetch(route('rekam-medis.hewan', { id: hewanId }))
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        medicalRecords.value = data.data
      }
    })
    .catch(err => addNotification('danger', err.message))
    .finally(() => { isLoadingRecords.value = false })
}

function getStatusBadge(status) {
  if (status === 'draft') return 'bg-warning text-dark'
  if (status === 'final') return 'bg-success'
  return 'bg-info'
}

function viewRecordDetails(record) {
  router.get(route('rekam-medis.show', record.id))
}

</script>

<style scoped>
.timeline {
  position: relative;
  padding: 20px 0;
}

.timeline-item {
  display: flex;
  position: relative;
  margin-bottom: 30px;
}

.timeline-marker {
  width: 50px;
  height: 50px;
  background: linear-gradient(135deg, #0066ff, #0099ff);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  color: white;
  font-size: 1.2rem;
  margin-right: 20px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.timeline-content {
  flex: 1;
  border-radius: 8px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  transition: all 0.3s ease;
}

.timeline-content:hover {
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  transform: translateY(-2px);
}

.timeline-content .card-header {
  background-color: #f8f9fa;
  border-bottom: 1px solid #e9ecef;
  border-radius: 8px 8px 0 0;
}

.badge {
  font-size: 0.75rem;
  padding: 0.35rem 0.65rem;
}

.kunjungan-terakhir {
  text-align: right;
}

@media screen and (max-width: 768px) {
  .kunjungan-terakhir {
    text-align: left;
  }
}
</style>
