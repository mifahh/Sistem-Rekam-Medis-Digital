<template>
  <body class="g-sidenavbar-show bg-gray-100">
    <div class="min-height-300 bg-primary position-absolute w-100"></div>
    <AdminDesktopNav></AdminDesktopNav>
    <AdminMobileNav v-if="showAside == true"></AdminMobileNav>
    <div class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
      <!-- Navbar -->
      <AdminTopNav @toggle-aside="showAside = $event"></AdminTopNav>
      <!-- End Navbar -->
      <div class="container-fluid py-4">
        <!-- Pet Selection -->
        <div class="row mb-4" v-if="!selectedPet">
          <div class="col-lg-10 mx-auto">
            <div class="card">
              <div class="card-header pb-0">
                <h6>Pilih Pasien (Hewan)</h6>
                <p class="text-sm text-secondary">Pilih hewan untuk melihat riwayat rekam medisnya</p>
              </div>
              <div class="card-body">
                <div class="row">
                  <div v-for="pet in pets" :key="pet.id" class="col-md-6 col-lg-4 mb-3">
                    <div
                      class="pet-card card h-100 cursor-pointer"
                      @click="selectPet(pet)">
                      <div class="card-body text-center">
                        <div class="pet-icon mb-3">
                          <i :class="getSpeciesIcon(pet.species)" style="font-size: 3rem;"></i>
                        </div>
                        <h6 class="card-title">{{ pet.name }}</h6>
                        <p class="text-xs text-secondary mb-2">
                          <strong>{{ pet.species }}</strong> - {{ pet.gender }}
                        </p>
                        <p class="text-xs text-secondary mb-0">
                          Pemilik: <strong>{{ pet.ownerName }}</strong>
                        </p>
                        <span class="badge bg-success mt-2">{{ getRecordCount(pet.id) }} Rekam Medis</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Medical Records History -->
        <div class="row" v-if="selectedPet">
          <div class="col-lg-10 mx-auto">
            <!-- Patient Info Card -->
            <div class="card mb-4">
              <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                <div>
                  <h6>Riwayat Rekam Medis: {{ selectedPet.name }}</h6>
                  <p class="text-xs text-secondary">{{ selectedPet.species }} - {{ selectedPet.gender }} ({{ selectedPet.age }})</p>
                </div>
                <button class="btn btn-sm btn-secondary" @click="selectedPet = null">
                  <i class="fa fa-times"></i> Ubah Pasien
                </button>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-4">
                    <small class="text-secondary"><strong>Pemilik:</strong> {{ selectedPet.ownerName }}</small>
                  </div>
                  <div class="col-md-4">
                    <small class="text-secondary"><strong>Total Kunjungan:</strong> {{ getRecordCount(selectedPet.id) }}</small>
                  </div>
                  <div class="col-md-4">
                    <small class="text-secondary"><strong>Kunjungan Terakhir:</strong> {{ getLastVisitDate(selectedPet.id) }}</small>
                  </div>
                </div>
              </div>
            </div>

            <!-- Timeline of Medical Records -->
            <div v-if="getPatientRecords(selectedPet.id).length > 0" class="timeline">
              <div v-for="(record, index) in getPatientRecords(selectedPet.id)" :key="index" class="timeline-item mb-4">
                <div class="timeline-marker">
                  <i class="fa fa-clipboard text-primary"></i>
                </div>
                <div class="timeline-content card">
                  <div class="card-header pb-2">
                    <div class="d-flex justify-content-between align-items-start">
                      <div>
                        <h6 class="mb-1">{{ record.date }}</h6>
                        <p class="text-xs text-secondary mb-1">
                          <strong>Dokter:</strong> {{ record.veterinarian }}
                        </p>
                        <p class="text-xs text-secondary mb-0">
                          <strong>Tujuan:</strong> {{ record.purpose }}
                        </p>
                      </div>
                      <button class="btn btn-sm btn-info" @click="viewRecordDetails(record)">
                        <i class="fa fa-eye"></i> Lihat Detail
                      </button>
                    </div>
                  </div>
                  <div class="card-body pt-2">
                    <div class="row">
                      <div class="col-md-6 mb-2">
                        <small class="text-secondary">
                          <strong>Suhu:</strong> {{ record.temperature || '-' }}°C
                        </small>
                      </div>
                      <div class="col-md-6 mb-2">
                        <small class="text-secondary">
                          <strong>Berat Badan:</strong> {{ record.weight || '-' }} kg
                        </small>
                      </div>
                      <div class="col-md-6 mb-2">
                        <small class="text-secondary">
                          <strong>Status:</strong>
                          <span class="badge ms-1" :class="getStatusBadge(record.status)">
                            {{ record.status }}
                          </span>
                        </small>
                      </div>
                      <div class="col-md-6 mb-2">
                        <small class="text-secondary">
                          <strong>Invoice:</strong> {{ record.invoiceNumber }}
                        </small>
                      </div>
                    </div>

                    <!-- Diagnoses -->
                    <div v-if="record.diagnoses && record.diagnoses.length > 0" class="mt-2">
                      <small class="text-secondary"><strong>Diagnosa:</strong></small>
                      <div class="mt-1">
                        <span v-for="(diag, i) in record.diagnoses" :key="i" class="badge bg-warning me-1 mb-1">
                          {{ diag }}
                        </span>
                      </div>
                    </div>

                    <!-- Therapies -->
                    <div v-if="record.therapies && record.therapies.length > 0" class="mt-2">
                      <small class="text-secondary"><strong>Terapi/Tindakan:</strong></small>
                      <div class="mt-1">
                        <span v-for="(therapy, i) in record.therapies" :key="i" class="badge bg-success me-1 mb-1">
                          {{ therapy }}
                        </span>
                      </div>
                    </div>

                    <!-- Medicines -->
                    <div v-if="record.medicines && record.medicines.length > 0" class="mt-2">
                      <small class="text-secondary"><strong>Obat:</strong></small>
                      <div class="mt-1">
                        <span v-for="(med, i) in record.medicines" :key="i" class="badge bg-danger me-1 mb-1">
                          {{ med }}
                        </span>
                      </div>
                    </div>

                    <!-- Conclusion Preview -->
                    <div v-if="record.conclusion" class="mt-3 p-2 bg-light rounded">
                      <small class="text-secondary"><strong>Kesimpulan:</strong></small>
                      <p class="text-xs mt-1 mb-0">{{ truncateText(record.conclusion, 100) }}</p>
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
                <router-link to="/buat-rekam-medis" class="btn btn-sm btn-primary mt-3">
                  <i class="fa fa-plus me-1"></i>Buat Rekam Medis
                </router-link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Detail Modal -->
    <div class="modal fade" :class="{ show: showDetailModal }" :style="{ display: showDetailModal ? 'block' : 'none' }" tabindex="-1">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Detail Rekam Medis</h5>
            <button type="button" class="btn-close" @click="closeDetailModal"></button>
          </div>
          <div v-if="selectedRecord" class="modal-body">
            <!-- Header Info -->
            <div class="alert alert-info mb-3">
              <div class="row">
                <div class="col-md-6">
                  <small><strong>Tanggal:</strong> {{ selectedRecord.date }}</small><br>
                  <small><strong>Dokter:</strong> {{ selectedRecord.veterinarian }}</small>
                </div>
                <div class="col-md-6">
                  <small><strong>Tujuan:</strong> {{ selectedRecord.purpose }}</small><br>
                  <small><strong>Invoice:</strong> {{ selectedRecord.invoiceNumber }}</small>
                </div>
              </div>
            </div>

            <!-- Pemeriksaan Umum -->
            <div class="mb-3">
              <h6>Pemeriksaan Umum</h6>
              <div class="row">
                <div class="col-md-4">
                  <small class="text-secondary"><strong>Suhu:</strong> {{ selectedRecord.temperature }}°C</small>
                </div>
                <div class="col-md-4">
                  <small class="text-secondary"><strong>Berat Badan:</strong> {{ selectedRecord.weight }} kg</small>
                </div>
                <div class="col-md-4">
                  <small class="text-secondary"><strong>Status:</strong> {{ selectedRecord.status }}</small>
                </div>
              </div>

              <!-- Praesens -->
              <div v-if="selectedRecord.praesens && selectedRecord.praesens.length > 0" class="mt-2">
                <small class="text-secondary"><strong>Status Praesens:</strong></small>
                <div class="mt-1">
                  <span v-for="(item, i) in selectedRecord.praesens" :key="i" class="badge bg-info me-1 mb-1">
                    {{ item }}
                  </span>
                </div>
              </div>
            </div>

            <hr>

            <!-- Diagnoses -->
            <div v-if="selectedRecord.diagnoses && selectedRecord.diagnoses.length > 0" class="mb-3">
              <h6>Diagnosa</h6>
              <div>
                <span v-for="(diag, i) in selectedRecord.diagnoses" :key="i" class="badge bg-warning me-1 mb-1">
                  {{ diag }}
                </span>
              </div>
            </div>

            <!-- Therapies -->
            <div v-if="selectedRecord.therapies && selectedRecord.therapies.length > 0" class="mb-3">
              <h6>Terapi/Tindakan</h6>
              <div>
                <span v-for="(therapy, i) in selectedRecord.therapies" :key="i" class="badge bg-success me-1 mb-1">
                  {{ therapy }}
                </span>
              </div>
            </div>

            <!-- Medicines -->
            <div v-if="selectedRecord.medicines && selectedRecord.medicines.length > 0" class="mb-3">
              <h6>Obat</h6>
              <div>
                <span v-for="(med, i) in selectedRecord.medicines" :key="i" class="badge bg-danger me-1 mb-1">
                  {{ med }}
                </span>
              </div>
            </div>

            <hr>

            <!-- Conclusion -->
            <div v-if="selectedRecord.conclusion" class="mb-3">
              <h6>Kesimpulan</h6>
              <p class="text-xs">{{ selectedRecord.conclusion }}</p>
            </div>

            <!-- Notes -->
            <div v-if="selectedRecord.notes">
              <h6>Catatan untuk Pasien</h6>
              <p class="text-xs">{{ selectedRecord.notes }}</p>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="closeDetailModal">Tutup</button>
            <button type="button" class="btn btn-primary">
              <i class="fa fa-print me-1"></i>Cetak Rekam Medis
            </button>
          </div>
        </div>
      </div>
    </div>
    <div v-if="showDetailModal" class="modal-backdrop fade show"></div>
  </body>
</template>

<script>
import axios from 'axios';
import AdminDesktopNav from '@/views/oneTimeUseComponents/AdminDeskNav.vue';
import AdminMobileNav from '@/views/oneTimeUseComponents/AdminMobileNav.vue';
import AdminTopNav from '@/views/oneTimeUseComponents/AdminTopNav.vue';

export default {
  components: {
    AdminDesktopNav,
    AdminMobileNav,
    AdminTopNav,
  },

  data() {
    return {
      showAside: false,
      selectedPet: null,
      showDetailModal: false,
      selectedRecord: null,

      pets: [
        { id: 1, name: 'Fluffy', ownerName: 'Budi Santoso', species: 'Kucing', gender: 'Betina', color: 'Putih', age: '2 tahun' },
        { id: 2, name: 'Max', ownerName: 'Siti Rahayu', species: 'Anjing', gender: 'Jantan', color: 'Coklat', age: '3 tahun' },
        { id: 3, name: 'Tweety', ownerName: 'Ahmad Wijaya', species: 'Burung', gender: 'Betina', color: 'Kuning', age: '1 tahun' },
      ],

      medicalRecords: [
        {
          petId: 1,
          date: '20 Desember 2025',
          veterinarian: 'Dr. Ahmad',
          purpose: 'Pemeriksaan Rutin',
          temperature: 38.5,
          weight: 3.2,
          status: 'Normal',
          praesens: ['Kulit normal', 'Tidak ada pembengkakan'],
          diagnoses: ['Sehat'],
          therapies: ['Vaksin Rabies'],
          medicines: ['Vitamin B (1x1 hari)'],
          conclusion: 'Kondisi kesehatan baik, vaksinasi dilakukan. Tidak ada kelainan signifikan yang ditemukan. Lanjutkan pemeliharaan yang baik.',
          notes: 'Berikan makan berkualitas tinggi dan pastikan minum air yang cukup.',
          invoiceNumber: 'INV-2025-001'
        },
        {
          petId: 1,
          date: '10 Desember 2025',
          veterinarian: 'Dr. Siska',
          purpose: 'Follow-up Vaksinasi',
          temperature: 38.2,
          weight: 3.1,
          status: 'Normal',
          praesens: ['Reaksi vaksinasi normal', 'Nafsu makan baik'],
          diagnoses: [],
          therapies: [],
          medicines: ['Vitamin C (2x1 hari)'],
          conclusion: 'Follow-up vaksinasi normal. Tidak ada efek samping yang mengkhawatirkan.',
          notes: 'Lanjutkan vaksin booster sesuai jadwal.',
          invoiceNumber: 'INV-2025-002'
        },
        {
          petId: 2,
          date: '19 Desember 2025',
          veterinarian: 'Dr. Siska',
          purpose: 'Perawatan Luka',
          temperature: 39.1,
          weight: 18.5,
          status: 'Memerlukan Perhatian',
          praesens: ['Luka di kaki kanan', 'Pembengkakan ringan'],
          diagnoses: ['Luka terinfeksi'],
          therapies: ['Pembersihan dan penjahitan luka'],
          medicines: ['Amoxicillin (2x1 hari)', 'Salep antibiotik (2x sehari)'],
          conclusion: 'Luka sudah dibersihkan dan dijahit. Perlu perawatan lanjutan untuk mencegah infeksi lebih lanjut.',
          notes: 'Ganti perban setiap hari. Hindari area luka terkena air.',
          invoiceNumber: 'INV-2025-003'
        },
      ]
    };
  },

  mounted() {
    document.title = 'Kelola Rekam Medis - Intelligent System';
  },

  methods: {
    selectPet(pet) {
      this.selectedPet = pet;
    },

    getSpeciesIcon(species) {
      // const icons = {
      //   'Anjing': 'fa fa-dog text-success',
      //   'Kucing': 'fa fa-cat text-info',
      //   'Burung': 'fa fa-twitter text-warning',
      //   'Kelinci': 'fa fa-leaf text-danger',
      // };
      return 'fa fa-paw';
    },

    getRecordCount(petId) {
      return this.medicalRecords.filter(r => r.petId === petId).length;
    },

    getPatientRecords(petId) {
      return this.medicalRecords
        .filter(r => r.petId === petId)
        .sort((a, b) => new Date(b.date) - new Date(a.date));
    },

    getLastVisitDate(petId) {
      const records = this.getPatientRecords(petId);
      return records.length > 0 ? records[0].date : 'Belum ada';
    },

    getStatusBadge(status) {
      const badges = {
        'Normal': 'bg-success',
        'Tidak Normal': 'bg-warning',
        'Memerlukan Perhatian': 'bg-danger'
      };
      return badges[status] || 'bg-info';
    },

    viewRecordDetails(record) {
      // Navigate to detail page
      this.$router.push(`/detail-rekam-medis/${record.id}`);
    },

    closeDetailModal() {
      this.showDetailModal = false;
      this.selectedRecord = null;
    },

    truncateText(text, length) {
      return text.length > length ? text.substring(0, length) + '...' : text;
    }
  }
};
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

.pet-icon {
  font-size: 3rem;
}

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
</style>
