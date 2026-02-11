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
        <!-- Global Search Bar -->
        <div class="row mb-4">
          <div class="col-12">
            <div class="card">
              <div class="card-header pb-0">
                <h6>Global Search</h6>
                <p class="text-sm text-secondary">Cari Nama Hewan, Spesies, Pemilik, Tanggal, atau Dokter Hewan</p>
              </div>
              <div class="card-body">
                <div class="input-group input-group-lg">
                  <span class="input-group-text bg-white border-end-0">
                    <i class="fa fa-search"></i>
                  </span>
                  <input
                    v-model="searchQuery"
                    type="text"
                    class="form-control border-start-0"
                    placeholder="Cari data..."
                    @keyup="performSearch">
                  <button class="btn btn-outline-secondary mb-0" type="button" @click="clearSearch">
                    <i class="fa fa-times"></i> Clear
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Search Results -->
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header pb-0">
                <h6>
                  Hasil Pencarian
                  <span v-if="searchQuery" class="badge bg-primary ms-2">{{ filteredResults.length }} hasil</span>
                </h6>
              </div>
              <div class="card-body pb-0">
                <!-- Empty State -->
                <div v-if="searchQuery && filteredResults.length === 0" class="text-center py-5">
                  <i class="fa fa-search text-secondary" style="font-size: 3rem;"></i>
                  <p class="text-secondary mt-3">Tidak ada hasil pencarian untuk "<strong>{{ searchQuery }}</strong>"</p>
                </div>

                <!-- No Search Yet -->
                <div v-if="!searchQuery" class="text-center py-5">
                  <i class="fa fa-info-circle text-secondary" style="font-size: 3rem;"></i>
                  <p class="text-secondary mt-3">Mulai ketik untuk mencari data</p>
                </div>

                <!-- Timeline Results -->
                <div v-if="filteredResults.length > 0" class="timeline">
                  <div v-for="(result, index) in filteredResults" :key="index" class="timeline-item mb-4">
                    <div class="timeline-marker" :class="getTypeColor(result.type)">
                      <i :class="getTypeIcon(result.type)"></i>
                    </div>
                    <div class="timeline-content card">
                      <div class="card-header pb-2 d-flex justify-content-between align-items-start">
                        <div>
                          <h6 class="mb-1">{{ result.petName }}</h6>
                          <p class="text-xs text-secondary mb-1">
                            <strong>Pemilik:</strong> {{ result.ownerName }}
                          </p>
                          <p class="text-xs text-secondary mb-1">
                            <strong>Spesies:</strong> {{ result.species }}
                          </p>
                          <p class="text-xs text-secondary mb-0">
                            <strong>Dokter:</strong> {{ result.veterinarian }}
                          </p>
                        </div>
                        <!-- <span class="badge" :class="getStatusBadge(result.status)">
                          {{ result.status }}
                        </span> -->
                      </div>
                      <div class="card-body pt-2">
                        <p class="text-sm mb-2">{{ result.description }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                          <small class="text-secondary">
                            <i class="fa fa-calendar me-1"></i>
                            {{ formatDate(result.date) }}
                          </small>
                          <button class="btn btn-sm btn-info">
                            <i class="fa fa-eye"></i> Detail
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Search Filters (Optional) -->
        <div class="row mt-4" v-if="searchQuery && filteredResults.length > 0">
          <div class="col-12">
            <div class="card">
              <div class="card-header pb-0">
                <h6>Filter Hasil</h6>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Tipe</label>
                    <select v-model="filterType" class="form-control">
                      <option value="">Semua Tipe</option>
                      <option value="medical-record">Rekam Medis</option>
                      <option value="treatment">Perawatan</option>
                      <option value="consultation">Konsultasi</option>
                    </select>
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Status</label>
                    <select v-model="filterStatus" class="form-control">
                      <option value="">Semua Status</option>
                      <option value="Selesai">Selesai</option>
                      <option value="Proses">Proses</option>
                      <option value="Menunggu">Menunggu</option>
                    </select>
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Urutkan</label>
                    <select v-model="sortBy" class="form-control">
                      <option value="newest">Terbaru Dulu</option>
                      <option value="oldest">Terlama Dulu</option>
                      <option value="name">Nama A-Z</option>
                    </select>
                  </div>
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
      searchQuery: '',
      filterType: '',
      filterStatus: '',
      sortBy: 'newest',

      // Sample data - Replace with API calls
      medicalRecords: [
        {
          id: 1,
          petName: 'Fluffy',
          ownerName: 'Budi Santoso',
          species: 'Kucing',
          veterinarian: 'Dr. Ahmad',
          date: new Date('2025-12-20'),
          status: 'Selesai',
          type: 'medical-record',
          description: 'Pemeriksaan rutin dan vaksinasi. Kondisi kesehatan baik, tidak ada kelainan yang signifikan.'
        },
        {
          id: 2,
          petName: 'Max',
          ownerName: 'Siti Rahayu',
          species: 'Anjing',
          veterinarian: 'Dr. Siska',
          date: new Date('2025-12-19'),
          status: 'Selesai',
          type: 'treatment',
          description: 'Perawatan luka di kaki akibat tergores. Luka sudah dibersihkan dan diberi obat antiseptik.'
        },
        {
          id: 3,
          petName: 'Tweety',
          ownerName: 'Ahmad Wijaya',
          species: 'Burung',
          veterinarian: 'Dr. Rudi',
          date: new Date('2025-12-18'),
          status: 'Proses',
          type: 'consultation',
          description: 'Konsultasi mengenai penurunan nafsu makan. Sedang dalam pengamatan.'
        },
        {
          id: 4,
          petName: 'Fluffy',
          ownerName: 'Budi Santoso',
          species: 'Kucing',
          veterinarian: 'Dr. Ahmad',
          date: new Date('2025-12-15'),
          status: 'Selesai',
          type: 'medical-record',
          description: 'Pemeriksaan follow-up setelah vaksinasi. Tidak ada efek samping negatif.'
        },
        {
          id: 5,
          petName: 'Max',
          ownerName: 'Siti Rahayu',
          species: 'Anjing',
          veterinarian: 'Dr. Siska',
          date: new Date('2025-12-10'),
          status: 'Menunggu',
          type: 'treatment',
          description: 'Jadwal operasi minor untuk pengangkatan tumor jinak. Menunggu konfirmasi pemilik.'
        },
      ],
    };
  },

  computed: {
    filteredResults() {
      let results = this.medicalRecords;

      // Search filter
      if (this.searchQuery) {
        const query = this.searchQuery.toLowerCase();
        results = results.filter(item =>
          item.petName.toLowerCase().includes(query) ||
          item.species.toLowerCase().includes(query) ||
          item.ownerName.toLowerCase().includes(query) ||
          item.veterinarian.toLowerCase().includes(query) ||
          item.description.toLowerCase().includes(query) ||
          this.formatDate(item.date).includes(query)
        );
      }

      // Type filter
      if (this.filterType) {
        results = results.filter(item => item.type === this.filterType);
      }

      // Status filter
      if (this.filterStatus) {
        results = results.filter(item => item.status === this.filterStatus);
      }

      // Sorting
      if (this.sortBy === 'newest') {
        results.sort((a, b) => new Date(b.date) - new Date(a.date));
      } else if (this.sortBy === 'oldest') {
        results.sort((a, b) => new Date(a.date) - new Date(b.date));
      } else if (this.sortBy === 'name') {
        results.sort((a, b) => a.petName.localeCompare(b.petName));
      }

      return results;
    }
  },

  methods: {
    performSearch() {
      // This will trigger computed property reactivity
      // Can add API call here if needed
    },

    clearSearch() {
      this.searchQuery = '';
      this.filterType = '';
      this.filterStatus = '';
      this.sortBy = 'newest';
    },

    formatDate(date) {
      return new Intl.DateTimeFormat('id-ID', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      }).format(date);
    },

    getTypeIcon(type) {
      const icons = {
        'medical-record': 'fa fa-file-text text-info',
        'treatment': 'fa fa-heartbeat text-success',
        'consultation': 'fa fa-stethoscope text-warning'
      };
      return icons[type] || 'fa fa-circle';
    },

    getTypeColor(type) {
      const colors = {
        'medical-record': 'bg-info',
        'treatment': 'bg-success',
        'consultation': 'bg-warning'
      };
      return colors[type] || 'bg-secondary';
    },

    getStatusBadge(status) {
      const badges = {
        'Selesai': 'bg-success',
        'Proses': 'bg-warning',
        'Menunggu': 'bg-secondary'
      };
      return badges[status] || 'bg-info';
    }
  },

  mounted() {
    document.title = 'Global Search - Intelligent System';
  }
};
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
  background-color: #e9ecef;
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

.timeline-marker.bg-info {
  background: linear-gradient(135deg, #0066ff, #0099ff);
}

.timeline-marker.bg-success {
  background: linear-gradient(135deg, #28a745, #5cb85c);
}

.timeline-marker.bg-warning {
  background: linear-gradient(135deg, #ffc107, #ff9800);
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

.timeline-content h6 {
  color: #333;
  font-weight: 600;
}

.input-group-lg .form-control {
  height: calc(1.5em + 1.5rem + 2px);
  font-size: 1.1rem;
}

.input-group-lg .input-group-text {
  padding: 0.75rem 1.5rem;
  font-size: 1.1rem;
}
</style>
