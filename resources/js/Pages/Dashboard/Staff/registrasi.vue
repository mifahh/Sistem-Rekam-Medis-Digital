<template>
  <body class="g-sidenavbar-show bg-gray-100">
    <div class="min-height-300 bg-primary position-absolute w-100"></div>
    <AdminDesktopNav></AdminDesktopNav>
    <AdminMobileNav v-if="showAside == true"></AdminMobileNav>
    <div class="main-content position-relative border-radius-lg">
      <!-- Navbar -->
      <AdminTopNav @toggle-aside="showAside = $event"></AdminTopNav>
      <!-- End Navbar -->
      <div class="container-fluid py-4">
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
                    <label class="form-label">Nama Lengkap</label>
                    <input
                      v-model="ownerForm.nama_lengkap"
                      type="text"
                      class="form-control"
                      placeholder="Masukkan nama lengkap"
                      :class="{ 'is-invalid': ownerErrors.nama_lengkap }">
                    <small v-if="ownerErrors.nama_lengkap" class="text-danger">{{ ownerErrors.nama_lengkap }}</small>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea
                      v-model="ownerForm.alamat"
                      class="form-control"
                      rows="3"
                      placeholder="Masukkan alamat lengkap"
                      :class="{ 'is-invalid': ownerErrors.alamat }"></textarea>
                    <small v-if="ownerErrors.alamat" class="text-danger">{{ ownerErrors.alamat }}</small>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">No. Telepon/WhatsApp <span class="text-danger">*</span></label>
                    <input
                      v-model="ownerForm.nomor_telepon"
                      type="text"
                      class="form-control"
                      placeholder="Contoh: 08123456789"
                      :class="{ 'is-invalid': ownerErrors.nomor_telepon }">
                    <small v-if="ownerErrors.nomor_telepon" class="text-danger">{{ ownerErrors.nomor_telepon }}</small>
                  </div>

                  <div class="d-flex gap-2">
                    <button type="button" class="btn btn-secondary" @click="skipOwnerForm">
                      <i class="fa fa-arrow-right me-1"></i>Lewati
                    </button>
                    <button type="submit" class="btn btn-primary">
                      <i class="fa fa-arrow-right me-1"></i>Lanjut ke Data Hewan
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
                      <label class="form-label">Nama Pemilik <span class="text-danger">*</span></label>
                      <select
                        v-model="ownerForm.nama_lengkap"
                        class="form-control"
                        :class="{ 'is-invalid': petErrors.pemilik_id }">
                        <option value="">Pilih Pemilik</option>
                        <option v-for="owner in owners" :key="owner.id" :value="owner.nama_lengkap">
                          {{ owner.nama_lengkap }}
                        </option>
                      </select>
                      <small v-if="petErrors.pemilik_id" class="text-danger">{{ petErrors.pemilik_id }}</small>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label class="form-label">Nama Hewan <span class="text-danger">*</span></label>
                      <input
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
                      <label class="form-label">Jenis Hewan <span class="text-danger">*</span></label>
                      <select
                        v-model="petForm.jenis_id"
                        class="form-control"
                        :class="{ 'is-invalid': petErrors.jenis_id }">
                        <option value="">Pilih Jenis</option>
                        <option value="1">Anjing</option>
                        <option value="2">Kucing</option>
                        <option value="3">Burung</option>
                        <option value="4">Kelinci</option>
                        <option value="5">Lainnya</option>
                      </select>
                      <small v-if="petErrors.jenis_id" class="text-danger">{{ petErrors.jenis_id }}</small>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                      <select
                        v-model="petForm.jenis_kelamin"
                        class="form-control"
                        :class="{ 'is-invalid': petErrors.jenis_kelamin }">
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="Jantan">Jantan</option>
                        <option value="Betina">Betina</option>
                      </select>
                      <small v-if="petErrors.jenis_kelamin" class="text-danger">{{ petErrors.jenis_kelamin }}</small>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <label class="form-label">Ciri Fisik / Warna</label>
                      <input
                        v-model="petForm.ciri_fisik"
                        type="text"
                        class="form-control"
                        placeholder="Masukkan ciri fisik atau warna">
                    </div>
                    <div class="col-md-6 mb-3">
                      <label class="form-label">Usia (Tahun)</label>
                      <input
                        v-model.number="petForm.usia"
                        type="number"
                        class="form-control"
                        placeholder="Masukkan usia dalam tahun"
                        :class="{ 'is-invalid': petErrors.usia }">
                      <small v-if="petErrors.usia" class="text-danger">{{ petErrors.usia }}</small>
                    </div>
                  </div>

                  <div class="d-flex gap-2">
                    <button type="button" class="btn btn-secondary" @click="currentStep = 1">
                      <i class="fa fa-arrow-left me-1"></i>Kembali
                    </button>
                    <button type="submit" class="btn btn-primary">
                      <i class="fa fa-check me-1"></i>Selesai Registrasi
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
                  <router-link to="/dashboard" class="btn btn-secondary">
                    <i class="fa fa-home me-1"></i>Kembali ke Dashboard
                  </router-link>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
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

      ownerForm: {
        id: null,
        nama_lengkap: '',
        nomor_telepon: '',
        alamat: '',
      },
      ownerErrors: {
        nama_lengkap: '',
        alamat: '',
        nomor_telepon: ''
      },

      petForm: {
        id: null,
        pemilik_id: null,
        jenis_id: 1,
        nama_hewan: '',
        jenis_kelamin: '',
        usia: null,
        ciri_fisik: '',
        birthDate: ''
      },
      petErrors: {
        pemilik_id: '',
        nama_hewan: '',
        jenis_id: '',
        jenis_kelamin: '',
        usia: ''
      },

      successData: {
        ownerName: '',
        petName: '',
        species: ''
      },

      // Sample data - replace with API calls
      owners: [
        { id: 1, nama_lengkap: 'Budi Santoso', alamat: 'Jl. Merdeka No. 123', nomor_telepon: '08123456789' },
        { id: 2, nama_lengkap: 'Siti Rahayu', alamat: 'Jl. Ahmad Yani No. 456', nomor_telepon: '08987654321' },
        { id: 3, nama_lengkap: 'Ahmad Wijaya', alamat: 'Jl. Sudirman No. 789', nomor_telepon: '08765432109' },
      ]
    };
  },

  mounted() {
    document.title = 'Registrasi - Intelligent System';
  },

  methods: {
    validateOwnerForm() {
      this.ownerErrors = {};

      if (!this.ownerForm.nomor_telepon.trim()) {
        this.ownerErrors.nomor_telepon = 'No. Telepon/WhatsApp wajib diisi';
      }

      if (this.ownerForm.nama_lengkap.trim() && !this.ownerForm.alamat.trim()) {
        this.ownerErrors.alamat = 'Alamat tidak boleh kosong jika mengisi nama';
      }

      return Object.keys(this.ownerErrors).length === 0;
    },

    submitOwner() {
      if (!this.validateOwnerForm()) return;

      // Check if owner already exists by phone
      const existingOwner = this.owners.find(o =>
        o.nomor_telepon === this.ownerForm.nomor_telepon
      );

      if (!existingOwner && this.ownerForm.nama_lengkap.trim()) {
        // Create new owner
        const newOwner = {
          id: Math.max(...this.owners.map(o => o.id), 0) + 1,
          nama_lengkap: this.ownerForm.nama_lengkap,
          alamat: this.ownerForm.alamat,
          nomor_telepon: this.ownerForm.nomor_telepon
        };
        this.owners.push(newOwner);
        this.ownerForm.id = newOwner.id;
      } else if (existingOwner) {
        this.ownerForm.id = existingOwner.id;
      }

      // Store owner ID for pet form
      this.petForm.pemilik_id = this.ownerForm.id;

      // Move to step 2
      this.currentStep = 2;
    },

    skipOwnerForm() {
      this.currentStep = 2;
    },

    validatePetForm() {
      this.petErrors = {};

      if (!this.petForm.nama_hewan.trim()) {
        this.petErrors.nama_hewan = 'Nama hewan wajib diisi';
      }

      if (!this.petForm.jenis_id) {
        this.petErrors.jenis_id = 'Jenis hewan wajib dipilih';
      }

      if (!this.petForm.jenis_kelamin) {
        this.petErrors.jenis_kelamin = 'Jenis kelamin wajib dipilih';
      }

      return Object.keys(this.petErrors).length === 0;
    },

    calculateAge() {
      if (!this.petForm.birthDate) return;

      const birthDate = new Date(this.petForm.birthDate);
      const today = new Date();
      let age = today.getFullYear() - birthDate.getFullYear();
      const monthDiff = today.getMonth() - birthDate.getMonth();

      if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
        age--;
      }

      this.petForm.usia = age > 0 ? age : 0;
    },

    submitPet() {
      if (!this.validatePetForm()) return;

      // Get owner name from selected owner in form
      const owner = this.owners.find(o => o.nama_lengkap === this.ownerForm.nama_lengkap);

      if (!owner) {
        this.petErrors.pemilik_id = 'Nama pemilik tidak ditemukan';
        return;
      }

      // Save success data
      this.successData = {
        ownerName: owner.nama_lengkap,
        petName: this.petForm.nama_hewan,
        species: this.getSpeciesName(this.petForm.jenis_id)
      };

      // Move to success step
      this.currentStep = 3;

      // In real app, save to database here
      console.log('Owner registered:', this.ownerForm);
      console.log('Pet registered:', this.petForm);
    },

    getSpeciesName(speciesId) {
      const speciesMap = {
        '1': 'Anjing',
        '2': 'Kucing',
        '3': 'Burung',
        '4': 'Kelinci',
        '5': 'Lainnya'
      };
      return speciesMap[speciesId] || 'Lainnya';
    },

    resetForm() {
      this.currentStep = 1;
      this.ownerForm = {
        id: null,
        nama_lengkap: '',
        nomor_telepon: '',
        alamat: ''
      };
      this.petForm = {
        id: null,
        pemilik_id: null,
        jenis_id: 1,
        nama_hewan: '',
        jenis_kelamin: '',
        usia: null,
        ciri_fisik: '',
        birthDate: ''
      };
      this.ownerErrors = {};
      this.petErrors = {};
    }
  }
};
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
