<template>
  <body class="g-sidenav-show bg-gray-100">
    <div class="min-height-300 w-100" style="background: linear-gradient(to bottom, #667eea 0%, #764ba2 100%); position: absolute;"></div>

    <main class="main-content position-relative border-radius-lg" style="margin-left: 0; margin-right: 0;">
      <div class="container-fluid py-4">
        <!-- Header dengan tombol kembali -->
        <div class="row mb-4">
          <div class="col-12">
            <div class="d-flex align-items-center gap-3 mb-4">
              <button class="btn btn-sm btn-outline-dark" @click="goBack">
                <i class="fa fa-arrow-left me-2"></i>Kembali
              </button>
              <h3 class="mb-0">Detail Rekam Medis Pasien</h3>
            </div>
          </div>
        </div>

        <!-- Main Content Card -->
        <div class="row">
          <div class="col-lg-10 mx-auto">
            <!-- Patient Info -->
            <div class="card mb-4 shadow-sm">
              <div class="card-header pb-3 pt-4 px-4">
                <h5 class="mb-0">Informasi Pasien</h5>
              </div>
              <div class="card-body px-4 pb-4">
                <div class="row mb-3">
                  <div class="col-md-6">
                    <p class="text-sm text-secondary mb-1">Nama Pasien</p>
                    <h6 class="mb-3">{{ medicalRecord.petName }}</h6>
                  </div>
                  <div class="col-md-6">
                    <p class="text-sm text-secondary mb-1">Spesies</p>
                    <h6 class="mb-3">{{ medicalRecord.species }}</h6>
                  </div>
                </div>
                <div class="row mb-3">
                  <div class="col-md-6">
                    <p class="text-sm text-secondary mb-1">Pemilik</p>
                    <h6 class="mb-3">{{ medicalRecord.ownerName }}</h6>
                  </div>
                  <div class="col-md-6">
                    <p class="text-sm text-secondary mb-1">Tanggal Pemeriksaan</p>
                    <h6 class="mb-3">{{ formatDate(medicalRecord.date) }}</h6>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <p class="text-sm text-secondary mb-1">Dokter Hewan</p>
                    <h6>{{ medicalRecord.veterinarian }}</h6>
                  </div>
                  <div class="col-md-6">
                    <p class="text-sm text-secondary mb-1">Tujuan Pemeriksaan</p>
                    <h6>{{ medicalRecord.purpose }}</h6>
                  </div>
                </div>
              </div>
            </div>

            <!-- Anamnesa (History) -->
            <div class="card mb-4 shadow-sm">
              <div class="card-header pb-3 pt-4 px-4">
                <h5 class="mb-0">Anamnesa (Riwayat Penyakit)</h5>
              </div>
              <div class="card-body px-4 pb-4">
                <div class="alert alert-light border" role="alert">
                  <p class="mb-0 text-dark">{{ medicalRecord.anamnesa }}</p>
                </div>
              </div>
            </div>

            <!-- Status Praesens (Physical Examination) -->
            <div class="card mb-4 shadow-sm">
              <div class="card-header pb-3 pt-4 px-4">
                <h5 class="mb-0">Status Praesens (Pemeriksaan Fisik)</h5>
              </div>
              <div class="card-body px-4 pb-4">
                <div class="row mb-3">
                  <div class="col-md-6">
                    <div class="examination-item">
                      <p class="text-sm text-secondary mb-1">Suhu Tubuh</p>
                      <div class="d-flex align-items-center gap-2">
                        <h6 class="mb-0">{{ medicalRecord.temperature }}°C</h6>
                        <span v-if="medicalRecord.temperature >= 38.5 && medicalRecord.temperature <= 39.5" class="badge bg-warning">Normal</span>
                        <span v-else-if="medicalRecord.temperature > 39.5" class="badge bg-danger">Tinggi</span>
                        <span v-else class="badge bg-success">Baik</span>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="examination-item">
                      <p class="text-sm text-secondary mb-1">Berat Badan</p>
                      <h6 class="mb-0">{{ medicalRecord.weight }} kg</h6>
                    </div>
                  </div>
                </div>

                <div class="row mb-3">
                  <div class="col-md-6">
                    <div class="examination-item">
                      <p class="text-sm text-secondary mb-1">Status Kesehatan</p>
                      <span :class="getStatusBadgeClass(medicalRecord.healthStatus)">{{ medicalRecord.healthStatus }}</span>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="examination-item">
                      <p class="text-sm text-secondary mb-1">Kondisi Tubuh</p>
                      <h6 class="mb-0">{{ medicalRecord.bodyCondition }}</h6>
                    </div>
                  </div>
                </div>

                <!-- Praesens Details -->
                <div class="mt-4 pt-4 border-top">
                  <p class="text-sm text-secondary mb-3">Detail Pemeriksaan Fisik</p>
                  <div class="list-group list-group-flush">
                    <div v-for="(item, index) in medicalRecord.praesens" :key="index" class="list-group-item px-0 py-3 border-bottom">
                      <div class="row align-items-center">
                        <div class="col-md-4">
                          <p class="text-sm mb-0 font-weight-bold">{{ item.system }}</p>
                        </div>
                        <div class="col-md-8">
                          <p class="text-sm mb-0">{{ item.findings }}</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Diagnosis -->
            <div class="card mb-4 shadow-sm">
              <div class="card-header pb-3 pt-4 px-4">
                <h5 class="mb-0">Diagnosis</h5>
              </div>
              <div class="card-body px-4 pb-4">
                <div class="d-flex flex-wrap gap-2">
                  <span v-for="(diagnosis, index) in medicalRecord.diagnoses" :key="index" class="badge bg-info">
                    {{ diagnosis }}
                  </span>
                </div>
              </div>
            </div>

            <!-- Therapy -->
            <div class="card mb-4 shadow-sm">
              <div class="card-header pb-3 pt-4 px-4">
                <h5 class="mb-0">Tindakan/Terapi</h5>
              </div>
              <div class="card-body px-4 pb-4">
                <div class="table-responsive">
                  <table class="table table-sm table-borderless">
                    <thead>
                      <tr class="border-bottom">
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Terapi</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Keterangan</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Harga</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(therapy, index) in medicalRecord.therapies" :key="index" class="border-bottom">
                        <td class="text-sm">{{ therapy.name }}</td>
                        <td class="text-sm">{{ therapy.description }}</td>
                        <td class="text-sm">Rp {{ formatCurrency(therapy.price) }}</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

            <!-- Medicines -->
            <div class="card mb-4 shadow-sm">
              <div class="card-header pb-3 pt-4 px-4">
                <h5 class="mb-0">Resep Obat</h5>
              </div>
              <div class="card-body px-4 pb-4">
                <div class="table-responsive">
                  <table class="table table-sm table-borderless">
                    <thead>
                      <tr class="border-bottom">
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Nama Obat</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Dosis</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Aturan Pakai</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(medicine, index) in medicalRecord.medicines" :key="index" class="border-bottom">
                        <td class="text-sm">{{ medicine.name }}</td>
                        <td class="text-sm">{{ medicine.dosage }}</td>
                        <td class="text-sm">{{ medicine.instructions }}</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

            <!-- Conclusion -->
            <div class="card mb-4 shadow-sm">
              <div class="card-header pb-3 pt-4 px-4">
                <h5 class="mb-0">Kesimpulan & Catatan</h5>
              </div>
              <div class="card-body px-4 pb-4">
                <div class="alert alert-light border" role="alert">
                  <p class="mb-0 text-dark">{{ medicalRecord.conclusion }}</p>
                </div>
              </div>
            </div>

            <!-- Invoice & Follow-up -->
            <div class="card mb-4 shadow-sm">
              <div class="card-header pb-3 pt-4 px-4">
                <h5 class="mb-0">Informasi Tambahan</h5>
              </div>
              <div class="card-body px-4 pb-4">
                <div class="row mb-3">
                  <div class="col-md-6">
                    <p class="text-sm text-secondary mb-1">Nomor Invoice</p>
                    <h6 class="mb-3">{{ medicalRecord.invoiceNumber }}</h6>
                  </div>
                  <div class="col-md-6">
                    <p class="text-sm text-secondary mb-1">Tanggal Follow-up</p>
                    <h6 class="mb-3">{{ formatDate(medicalRecord.followUpDate) }}</h6>
                  </div>
                </div>
              </div>
            </div>

            <!-- Action Buttons -->
            <div class="row mb-5">
              <div class="col-lg-10 mx-auto">
                <div class="d-flex justify-content-center gap-3">
                  <button class="btn btn-primary" @click="editRecord">
                    <i class="fa fa-edit me-2"></i>Edit Rekam Medis
                  </button>
                  <button class="btn btn-info" @click="printRecord">
                    <i class="fa fa-print me-2"></i>Cetak Rekam Medis
                  </button>
                  <button class="btn btn-danger" @click="deleteRecord">
                    <i class="fa fa-trash me-2"></i>Hapus Rekam Medis
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </body>
</template>

<script>
export default {
  name: 'DetailRekamMedis',
  data() {
    return {
      medicalRecord: {
        id: 1,
        petName: 'Fluffy',
        species: 'Kucing',
        ownerName: 'Budi Santoso',
        date: new Date('2024-12-20'),
        veterinarian: 'Dr. Rina Wijaya',
        purpose: 'Pemeriksaan Rutin',
        anamnesa: 'Pemilik melaporkan bahwa kucing sering kehilangan nafsu makan selama 2 hari terakhir. Kucing masih aktif bermain namun sedikit lebih pendiam dari biasanya. Tidak ada riwayat trauma atau kejadian khusus. Vaksinasi terakhir dilakukan 6 bulan yang lalu.',
        temperature: 38.8,
        weight: 4.5,
        healthStatus: 'Baik',
        bodyCondition: 'Ideal',
        praesens: [
          {
            system: 'Mata',
            findings: 'Jernih, tidak ada sekret, refleks cahaya normal'
          },
          {
            system: 'Hidung & Mulut',
            findings: 'Hidung basah, mulut bersih, gigi putih'
          },
          {
            system: 'Telinga',
            findings: 'Tidak ada sekret, tidak merah, tidak berbau'
          },
          {
            system: 'Jantung & Paru',
            findings: 'Detak jantung regular, paru-paru jernih'
          },
          {
            system: 'Perut',
            findings: 'Lembut, tidak ada pembengkakan, pemeriksaan palpasi normal'
          }
        ],
        diagnoses: ['Gastroenteritis ringan', 'Stomatitis'],
        therapies: [
          {
            name: 'Injeksi Antibiotik',
            description: 'Amoxicillin 250mg',
            price: 75000
          },
          {
            name: 'Infus Cairan',
            description: 'NaCl 0.9% 500ml',
            price: 100000
          }
        ],
        medicines: [
          {
            name: 'Amoxicillin',
            dosage: '250 mg',
            instructions: '2x sehari, sebelum makan'
          },
          {
            name: 'Omeprazole',
            dosage: '10 mg',
            instructions: '1x sehari sebelum tidur'
          },
          {
            name: 'Probiotik',
            dosage: '1 sachet',
            instructions: '1x sehari dicampur dengan makanan'
          }
        ],
        conclusion: 'Diagnosis awal: Gastroenteritis ringan dengan stomatitis. Pasien diberikan terapi antibiotik dan supportive care. Disarankan untuk memberikan makanan lunak selama 3-5 hari ke depan. Owner diminta untuk memberikan minum yang cukup. Follow-up diminta dalam 3 hari untuk evaluasi respons terhadap terapi.',
        invoiceNumber: 'INV-2024-00123',
        followUpDate: new Date('2024-12-23')
      }
    };
  },

  methods: {
    formatDate(date) {
      return new Intl.DateTimeFormat('id-ID', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
      }).format(new Date(date));
    },

    formatCurrency(amount) {
      return new Intl.NumberFormat('id-ID').format(amount);
    },

    getStatusBadgeClass(status) {
      const classes = 'badge ';
      if (status === 'Baik') return classes + 'bg-success';
      if (status === 'Perlu Perhatian') return classes + 'bg-warning';
      if (status === 'Kritis') return classes + 'bg-danger';
      return classes + 'bg-secondary';
    },

    editRecord() {
      // Navigate to edit page or open modal
      console.log('Edit rekam medis:', this.medicalRecord.id);
      this.$router.push(`/edit-rekam-medis/${this.medicalRecord.id}`);
    },

    printRecord() {
      // Print functionality - navigate to print preview
      console.log('Membuka preview cetak rekam medis:', this.medicalRecord.id);
      this.$router.push(`/print-rekam-medis/${this.medicalRecord.id}`);
    },

    deleteRecord() {
      if (confirm('Apakah Anda yakin ingin menghapus rekam medis ini?')) {
        console.log('Menghapus rekam medis:', this.medicalRecord.id);
        // Delete logic here
        this.$router.push('/kelola-rekam-medis');
      }
    },

    goBack() {
      this.$router.go(-1);
    }
  }
};
</script>

<style scoped>
.examination-item {
  padding: 1rem;
  background-color: #f8f9fa;
  border-radius: 0.5rem;
}

@media print {
  .btn,
  .d-flex.gap-3,
  .d-flex.align-items-center.gap-3 {
    display: none !important;
  }

  body {
    background: white !important;
  }

  .main-content {
    margin-left: 0 !important;
  }

  .card {
    box-shadow: none !important;
    border: 1px solid #dee2e6;
  }
}
</style>
