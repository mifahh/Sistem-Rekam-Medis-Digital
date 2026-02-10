<template>

  <body class="g-sidenavbar-show bg-gray-100">
    <div class="min-height-300 bg-primary position-absolute w-100"></div>
    <AdminDesktopNav></AdminDesktopNav>
    <AdminMobileNav v-if="showAside == true"></AdminMobileNav>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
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
              </div>
              <div class="card-body">
                <div class="row">
                  <div v-for="pet in pets" :key="pet.id" class="col-md-6 col-lg-4 mb-3">
                    <div class="pet-card card h-100 cursor-pointer" @click="selectPet(pet)"
                      :class="{ selected: selectedPet && selectedPet.id === pet.id }">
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
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Medical Record Form -->
        <div class="row" v-if="selectedPet">
          <div class="col-lg-10 mx-auto">
            <!-- Progress Steps -->
            <div class="card mb-4">
              <div class="card-body p-3">
                <div class="d-flex justify-content-between">
                  <div v-for="step in 5" :key="step" class="text-center flex-grow-1">
                    <div class="step-badge mb-2"
                      :class="{ active: currentStep === step, completed: currentStep > step }">
                      {{ currentStep > step ? '✓' : step }}
                    </div>
                    <small class="text-xs" :class="{ 'text-primary': currentStep === step }">
                      {{ getStepLabel(step) }}
                    </small>
                  </div>
                </div>
              </div>
            </div>

            <!-- Pasien Info -->
            <div class="card mb-4">
              <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                <div>
                  <h6>Informasi Pasien</h6>
                  <p class="text-xs text-secondary">{{ selectedPet.name }} ({{ selectedPet.species }})</p>
                </div>
                <button class="btn btn-sm btn-secondary" @click="selectedPet = null">
                  <i class="fa fa-times"></i> Ubah Pasien
                </button>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6 mb-2">
                    <small class="text-secondary"><strong>Pemilik:</strong> {{ selectedPet.ownerName }}</small>
                  </div>
                  <div class="col-md-6 mb-2">
                    <small class="text-secondary"><strong>Jenis Kelamin:</strong> {{ selectedPet.gender }}</small>
                  </div>
                  <div class="col-md-6 mb-2">
                    <small class="text-secondary"><strong>Warna:</strong> {{ selectedPet.color }}</small>
                  </div>
                  <div class="col-md-6 mb-2">
                    <small class="text-secondary"><strong>Usia:</strong> {{ selectedPet.age }}</small>
                  </div>
                </div>
              </div>
            </div>

            <!-- Step 1: Pemeriksaan Umum -->
            <div class="card mb-4" v-if="currentStep >= 1">
              <div class="card-header pb-0">
                <h6>
                  <span class="badge bg-primary me-2">1</span>
                  Pemeriksaan Umum
                </h6>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-3 mb-3">
                    <label class="form-label">Nomor Ambulator <span class="text-danger">*</span></label>
                    <input v-model="medicalRecord.nomor_ambulator" type="text" class="form-control"
                      placeholder="Nomor ambulator">
                  </div>
                  <div class="col-md-3 mb-3">
                    <label class="form-label">Dokter Hewan <span class="text-danger">*</span></label>
                    <input v-model="medicalRecord.nama_dokter_hewan" type="text" class="form-control"
                      placeholder="Nama dokter hewan">
                  </div>
                  <div class="col-md-3 mb-3">
                    <label class="form-label">Tanggal & Waktu <span class="text-danger">*</span></label>
                    <input v-model="medicalRecord.tanggal_waktu" type="datetime-local" class="form-control">
                  </div>
                  <div class="col-md-3 mb-3">
                    <label class="form-label">Tujuan <span class="text-danger">*</span></label>
                    <input v-model="medicalRecord.tujuan" type="text" class="form-control"
                      placeholder="Tujuan pemeriksaan">
                  </div>


                </div>
                <div class="row">
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Suhu Tubuh (°C)</label>
                    <input v-model="medicalRecord.temperature" type="number" step="0.1" class="form-control"
                      placeholder="Contoh: 38.5">
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Berat Badan (kg)</label>
                    <input v-model="medicalRecord.weight" type="number" step="0.1" class="form-control"
                      placeholder="Contoh: 5.5">
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Status</label>
                    <select v-model="medicalRecord.status" class="form-control">
                      <option value="Normal">Normal</option>
                      <option value="Tidak Normal">Tidak Normal</option>
                      <option value="Memerlukan Perhatian">Memerlukan Perhatian</option>
                    </select>
                  </div>
                </div>

                <!-- Praesens (Physical Examination) -->
                <div class="mt-3">
                  <h6 class="mb-3">Status Praesens (Pemeriksaan Fisik)</h6>
                  <div class="mb-2">
                    <input v-model="praesensInput" type="text" class="form-control"
                      placeholder="Contoh: Kulit normal, tidak ada pembengkakan" @keyup.enter="addPraesens">
                    <button class="btn btn-sm btn-primary mt-2" @click="addPraesens">
                      <i class="fa fa-plus"></i> Tambah Praesens
                    </button>
                  </div>
                  <div v-if="medicalRecord.praesens.length > 0" class="mt-3">
                    <div v-for="(item, index) in medicalRecord.praesens" :key="index" class="badge bg-info me-2 mb-2">
                      {{ item }}
                      <button class="btn-close btn-close-white ms-2" @click="removePraesens(index)"></button>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Step 2: Diagnosa -->
            <div class="card mb-4" v-if="currentStep >= 2">
              <div class="card-header pb-0">
                <h6>
                  <span class="badge bg-primary me-2">2</span>
                  Diagnosa
                </h6>
              </div>
              <div class="card-body">
                <div class="mb-3">
                  <label class="form-label">Pilih Diagnosa</label>
                  <select v-model="diagnosisInput" class="form-control" @change="addDiagnosis">
                    <option value="">Pilih diagnosa...</option>
                    <option v-for="diag in diagnoses" :key="diag.id" :value="diag.name">
                      {{ diag.name }}
                    </option>
                  </select>
                </div>
                <div v-if="medicalRecord.diagnoses.length > 0">
                  <div v-for="(item, index) in medicalRecord.diagnoses" :key="index" class="badge bg-warning me-2 mb-2">
                    {{ item }}
                    <button class="btn-close btn-close-white ms-2" @click="removeDiagnosis(index)"></button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Step 3: Terapi/Tindakan -->
            <div class="card mb-4" v-if="currentStep >= 3">
              <div class="card-header pb-0">
                <h6>
                  <span class="badge bg-primary me-2">3</span>
                  Terapi/Tindakan
                </h6>
              </div>
              <div class="card-body">
                <div class="mb-3">
                  <label class="form-label">Pilih Terapi/Tindakan</label>
                  <select v-model="therapyInput" class="form-control" @change="addTherapy">
                    <option value="">Pilih terapi...</option>
                    <option v-for="therapy in therapies" :key="therapy.id" :value="therapy.name">
                      {{ therapy.name }} - Rp{{ formatCurrency(therapy.price) }}
                    </option>
                  </select>
                </div>
                <div v-if="medicalRecord.therapies.length > 0">
                  <div v-for="(item, index) in medicalRecord.therapies" :key="index" class="badge bg-success me-2 mb-2">
                    {{ item }}
                    <button class="btn-close btn-close-white ms-2" @click="removeTherapy(index)"></button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Step 4: Obat -->
            <div class="card mb-4" v-if="currentStep >= 4">
              <div class="card-header pb-0">
                <h6>
                  <span class="badge bg-primary me-2">4</span>
                  Obat
                </h6>
              </div>
              <div class="card-body">
                <div class="row mb-3">
                  <div class="col-md-6">
                    <label class="form-label">Pilih Obat</label>
                    <select v-model="medicineInput" class="form-control" @change="addMedicine">
                      <option value="">Pilih obat...</option>
                      <option v-for="med in medicines" :key="med.id" :value="med.name">
                        {{ med.name }} ({{ med.unit }}) - Rp{{ formatCurrency(med.price) }}
                      </option>
                    </select>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Dosis</label>
                    <input v-model="dosisInput" type="text" class="form-control" placeholder="Contoh: 2x1 hari">
                  </div>
                </div>
                <div v-if="medicalRecord.medicines.length > 0">
                  <div v-for="(item, index) in medicalRecord.medicines" :key="index" class="badge bg-danger me-2 mb-2">
                    {{ item }}
                    <button class="btn-close btn-close-white ms-2" @click="removeMedicine(index)"></button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Step 5: Kesimpulan -->
            <div class="card mb-4" v-if="currentStep >= 5">
              <div class="card-header pb-0">
                <h6>
                  <span class="badge bg-primary me-2">5</span>
                  Kesimpulan & Catatan
                </h6>
              </div>
              <div class="card-body">
                <div class="mb-3">
                  <label class="form-label">Kesimpulan <span class="text-danger">*</span></label>
                  <textarea v-model="medicalRecord.conclusion" class="form-control" rows="4"
                    placeholder="Masukkan kesimpulan pemeriksaan"></textarea>
                </div>
                <div class="mb-3">
                  <label class="form-label">Catatan untuk Pasien</label>
                  <textarea v-model="medicalRecord.notes" class="form-control" rows="3"
                    placeholder="Catatan tambahan untuk pemilik hewan"></textarea>
                </div>

                <!-- Summary -->
                <div class="alert alert-info" role="alert">
                  <h6 class="alert-heading">Ringkasan Rekam Medis</h6>
                  <ul class="mb-0 small">
                    <li><strong>Diagnosa:</strong> {{ medicalRecord.diagnoses.join(', ') || '-' }}</li>
                    <li><strong>Terapi:</strong> {{ medicalRecord.therapies.join(', ') || '-' }}</li>
                    <li><strong>Obat:</strong> {{ medicalRecord.medicines.join(', ') || '-' }}</li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- Navigation Buttons -->
            <div class="card">
              <div class="card-body d-flex justify-content-between">
                <button class="btn btn-secondary" @click="previousStep" :disabled="currentStep === 1">
                  <i class="fa fa-arrow-left me-1"></i>Sebelumnya
                </button>
                <div class="text-center">
                  <small class="text-secondary">Langkah {{ currentStep }} dari 5</small>
                </div>
                <button v-if="currentStep < 5" class="btn btn-primary" @click="nextStep">
                  Selanjutnya <i class="fa fa-arrow-right ms-1"></i>
                </button>
                <button v-else class="btn btn-success" @click="submitMedicalRecord">
                  <i class="fa fa-save me-1"></i>Simpan Rekam Medis & Buat Invoice
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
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
      currentStep: 1,
      selectedPet: null,

      medicalRecord: {
        nomor_ambulator: '',
        pemilik_id: null,
        hewan_id: null,
        nama_dokter_hewan: '',
        tanggal_waktu: new Date().toISOString().slice(0, 16),
        tujuan: '',
        suhu: '',
        berat_badan: '',
        catatan: '',
        praesens: [],
        diagnoses: [],
        therapies: [],
        medicines: []
      },

      praesensInput: '',
      diagnosisInput: '',
      therapyInput: '',
      medicineInput: '',
      dosisInput: '',

      // Sample data
      pets: [
        { id: 1, name: 'Fluffy', ownerName: 'Budi Santoso', species: 'Kucing', gender: 'Betina', color: 'Putih', age: '2 tahun' },
        { id: 2, name: 'Max', ownerName: 'Siti Rahayu', species: 'Anjing', gender: 'Jantan', color: 'Coklat', age: '3 tahun' },
        { id: 3, name: 'Tweety', ownerName: 'Ahmad Wijaya', species: 'Burung', gender: 'Betina', color: 'Kuning', age: '1 tahun' },
      ],

      diagnoses: [
        { id: 1, name: 'Otitis Media' },
        { id: 2, name: 'Dermatitis' },
        { id: 3, name: 'Gastritis' },
        { id: 4, name: 'Pioderma' },
      ],

      therapies: [
        { id: 1, name: 'Vaksin Rabies', price: 150000 },
        { id: 2, name: 'Operasi Minor', price: 300000 },
        { id: 3, name: 'Pembersihan Telinga', price: 75000 },
      ],

      medicines: [
        { id: 1, name: 'Amoxicillin', unit: 'Tablet', price: 5000 },
        { id: 2, name: 'Vitamin B', unit: 'Botol', price: 35000 },
        { id: 3, name: 'Antiparasit', unit: 'Tablet', price: 25000 },
      ]
    };
  },

  mounted() {
    document.title = 'Buat Rekam Medis - Intelligent System';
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

    getStepLabel(step) {
      const labels = [
        'Pemeriksaan Umum',
        'Diagnosa',
        'Terapi',
        'Obat',
        'Kesimpulan'
      ];
      return labels[step - 1];
    },

    addPraesens() {
      if (this.praesensInput.trim()) {
        this.medicalRecord.praesens.push(this.praesensInput);
        this.praesensInput = '';
      }
    },

    removePraesens(index) {
      this.medicalRecord.praesens.splice(index, 1);
    },

    addDiagnosis() {
      if (this.diagnosisInput && !this.medicalRecord.diagnoses.includes(this.diagnosisInput)) {
        this.medicalRecord.diagnoses.push(this.diagnosisInput);
        this.diagnosisInput = '';
      }
    },

    removeDiagnosis(index) {
      this.medicalRecord.diagnoses.splice(index, 1);
    },

    addTherapy() {
      if (this.therapyInput && !this.medicalRecord.therapies.includes(this.therapyInput)) {
        this.medicalRecord.therapies.push(this.therapyInput);
        this.therapyInput = '';
      }
    },

    removeTherapy(index) {
      this.medicalRecord.therapies.splice(index, 1);
    },

    addMedicine() {
      if (this.medicineInput && this.dosisInput.trim()) {
        this.medicalRecord.medicines.push(`${this.medicineInput} (${this.dosisInput})`);
        this.medicineInput = '';
        this.dosisInput = '';
      }
    },

    removeMedicine(index) {
      this.medicalRecord.medicines.splice(index, 1);
    },

    formatCurrency(value) {
      return new Intl.NumberFormat('id-ID').format(value);
    },

    nextStep() {
      if (this.currentStep < 5) {
        this.currentStep++;
      }
    },

    previousStep() {
      if (this.currentStep > 1) {
        this.currentStep--;
      }
    },

    submitMedicalRecord() {
      if (!this.medicalRecord.conclusion.trim()) {
        alert('Kesimpulan wajib diisi');
        return;
      }

      alert('Rekam Medis berhasil disimpan dan Invoice telah dibuat!');
      console.log('Medical Record:', this.medicalRecord);
      console.log('Selected Pet:', this.selectedPet);

      // Reset form
      this.selectedPet = null;
      this.currentStep = 1;
      this.medicalRecord = {
        veterinarian: '',
        date: new Date().toISOString().split('T')[0],
        purpose: '',
        temperature: '',
        weight: '',
        status: 'Normal',
        praesens: [],
        diagnoses: [],
        therapies: [],
        medicines: [],
        conclusion: '',
        notes: ''
      };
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

.pet-card.selected {
  border-color: #0066ff;
  background-color: #f0f6ff;
}

.pet-icon {
  font-size: 3rem;
}

.step-badge {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background-color: #e9ecef;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-weight: bold;
  color: #6c757d;
}

.step-badge.active {
  background-color: #0066ff;
  color: white;
}

.step-badge.completed {
  background-color: #28a745;
  color: white;
}

.btn-close-white {
  background: rgba(255, 255, 255, 0.5);
  cursor: pointer;
}

.btn-close-white:hover {
  background: rgba(255, 255, 255, 0.8);
}
</style>
