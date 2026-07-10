<template>
  <!-- Global Search Bar -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="card">
        <div class="card-header pb-0">
          <h6>Global Search</h6>
          <p class="text-sm text-secondary">Cari Nama Hewan, Spesies, Pemilik, Alamat, Nomor Telepon, Tanggal, Dokter Hewan, atau Nomor Ambulator</p>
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
              placeholder="Ketik untuk mencari rekam medis..."
              @input="onSearchInput">
            <button class="btn btn-outline-secondary mb-0" type="button" @click="clearSearch">
              <i class="fa fa-times"></i>
              <span class="d-none d-md-inline">Clear</span>
            </button>
          </div>

          <!-- Filters (Optional) -->
          <div class="row mt-3">
            <div class="col-md-5 mb-2">
              <label class="form-label text-xs">Status</label>
              <select v-model="filterStatus" class="form-control form-select">
                <option value="">Semua Status</option>
                <option value="draft">Draft</option>
                <option value="final">Final</option>
              </select>
            </div>
            <div class="col-md-6 mb-2">
              <label class="form-label text-xs">Urutkan</label>
              <select v-model="sortBy" class="form-control form-select">
                <option value="tanggal" selected>Tanggal</option>
                <option value="nama_hewan">Nama Pasien</option>
                <option value="nama_pemilik">Nama Pemilik</option>
              </select>
            </div>
            <div class="col-md-1 mb-2 align-self-end">
              <button class="btn btn-outline-secondary mb-0" @click="sort = sort == 'asc' ? 'desc' : 'asc'">{{ sort == 'asc' ? '▲' : '▼' }}</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Loading State -->
  <div class="row" v-if="isLoading">
    <div class="col-12 text-center py-5">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
      <p class="text-secondary mt-2">Mencari data...</p>
    </div>
  </div>

  <!-- Search Results -->
  <div class="row" v-else>
    <div class="col-12">
      <div class="card">
        <div class="card-header pb-0">
          <h6>
            Menampilkan hasil pencarian
            <strong>{{ fromResult }} - {{ toResult }}</strong> dari
            <span v-if="searchQuery" class="badge bg-primary ms-2">{{ totalResults }} hasil</span>
          </h6>
        </div>
        <div class="card-body pb-0">
          <!-- Empty State -->
          <div v-if="searchQuery && searchResults.length === 0" class="text-center py-5">
            <i class="fa fa-search text-secondary" style="font-size: 3rem;"></i>
            <p class="text-secondary mt-3">Tidak ada hasil pencarian untuk "<strong>{{ searchQuery }}</strong>"</p>
          </div>

          <!-- No Search Yet -->
          <div v-if="!searchQuery" class="text-center py-5">
            <i class="fa fa-info-circle text-secondary" style="font-size: 3rem;"></i>
            <p class="text-secondary mt-3">Mulai ketik untuk mencari data</p>
          </div>

          <!-- Timeline Results -->
          <div v-if="searchResults.length > 0" class="timeline">
            <div v-for="(result, index) in searchResults" :key="index" class="timeline-item mb-4">
              <div class="timeline-marker bg-info">
                <i class="fa fa-file-text"></i>
              </div>
              <div class="timeline-content card">
                <div class="card-header pb-2 d-flex justify-content-between align-items-start">
                  <div>
                    <h6 class="mb-1">{{ result.hewan?.nama_hewan || 'Tanpa Nama' }}</h6>
                    <p class="text-xs text-secondary mb-1">
                      <strong>Pemilik:</strong> {{ result.hewan?.pemilik?.nama_lengkap || 'Unknown' }}
                    </p>
                    <p class="text-xs text-secondary mb-1">
                      <strong>Spesies:</strong> {{ result.hewan?.jenis?.nama_jenis || 'Unknown' }}
                    </p>
                    <p class="text-xs text-secondary mb-1">
                      <strong>Dokter:</strong> {{ result.dokter?.nama_lengkap || 'Unknown' }}
                    </p>
                    <p class="text-xs text-secondary mb-0">
                      <strong>Nomor Ambulator:</strong> {{ result.nomor_ambulator || '-' }}
                    </p>
                  </div>
                  <span class="badge" :class="result.status === 'draft' ? 'bg-warning text-dark' : 'bg-success'">
                    {{ result.status === 'draft' ? 'Draft' : 'Final' }}
                  </span>
                </div>
                <div class="card-body pt-2">
                  <p class="text-sm mb-2 text-secondary">
                    <em>"{{ truncateText(result.catatan || result.tujuan || 'Tidak ada catatan khusus') }}"</em>
                  </p>
                  <div class="d-flex justify-content-between align-items-center">
                    <small class="text-secondary">
                      <i class="fa fa-calendar me-1"></i>
                      {{ formatDate(result.tanggal) }}
                    </small>
                    <Link :href="route('rekam-medis.show', result.id)" class="btn btn-sm btn-info mb-0">
                      <i class="fa fa-eye"></i>
                      <span class="d-none d-md-inline m-1">Detail</span>
                    </Link>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Pagination Controls -->
          <nav aria-label="Page navigation" v-if="lastPage > 1" class="mt-5 mb-4 justify-content-center d-flex">
            <ul class="pagination pagination-primary">
              <li class="page-item" :class="{ disabled: currentPage === 1 }">
                <button class="page-link" @click="performSearch(currentPage - 1)" :disabled="currentPage === 1">
                  <i class="fa fa-angle-left"></i>
                </button>
              </li>

              <li class="page-item" v-for="p in visiblePages" :key="p" :class="{ active: currentPage === p }">
                <button class="page-link" @click="performSearch(p)">{{ p }}</button>
              </li>

              <li class="page-item" :class="{ disabled: currentPage === lastPage }">
                <button class="page-link" @click="performSearch(currentPage + 1)" :disabled="currentPage === lastPage">
                  <i class="fa fa-angle-right"></i>
                </button>
              </li>
            </ul>
          </nav>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Link, router, usePage, useRemember } from '@inertiajs/vue3';
import { ref, onMounted, inject, watch, computed } from 'vue';
import Layout from '@/Layouts/Layout.vue';
import { formatDate } from '@/helpers/dateHelper';
import { truncateText } from '@/helpers/stringHelper';

defineOptions({ layout: Layout })

const addNotification = inject('addNotification');
const page = usePage();

// State
const searchQuery = useRemember('', 'search-SearchQuery');
const filterStatus = useRemember('', 'search-FilterStatus');
const sortBy = useRemember('tanggal', 'search-SortBy');
const sort = useRemember('desc', 'search-Sort');
const searchResults = useRemember([], 'search-SearchResults');
const isLoading = ref(false);
const currentPage = useRemember(1, 'search-CurrentPage');
const lastPage = useRemember(1, 'search-LastPage');
const totalResults = useRemember(0, 'search-TotalResults');
const fromResult = useRemember(0, 'search-FromResult');
const toResult = useRemember(0, 'search-ToResult');

let searchTimeout = null;

// Computed: Pages to show in pagination (max 5 buttons)
const visiblePages = computed(() => {
  const pages = [];
  const startPage = Math.max(1, currentPage.value - 2);
  const endPage = Math.min(lastPage.value, startPage + 4);

  // Adjust startPage if we are near the end
  const adjustedStart = Math.max(1, endPage - 4);

  for (let i = adjustedStart; i <= endPage; i++) {
    pages.push(i);
  }
  return pages;
});

// Watchers: Call performSearch(1) on sorting/filter updates
watch([filterStatus, sortBy, sort], () => {
  if (searchQuery.value.trim()) {
    performSearch(1);
  }
});

// Methods
function onSearchInput() {
  if (searchTimeout) {
    clearTimeout(searchTimeout);
  }

  if (!searchQuery.value.trim()) {
    searchResults.value = [];
    return;
  }

  // Debounce API call for 300ms
  searchTimeout = setTimeout(() => {
    performSearch(1);
  }, 300);
}

function performSearch(page = 1) {
  isLoading.value = true;
  searchResults.value = [];
  currentPage.value = page;

  fetch(route('rekam-medis.search') + `?q=${searchQuery.value}&status=${filterStatus.value}&sortBy=${sortBy.value}&sort=${sort.value}&page=${page}`)
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        searchResults.value = data.data;
        currentPage.value = data.pagination.current_page;
        lastPage.value = data.pagination.last_page;
        totalResults.value = data.pagination.total;
        fromResult.value = data.pagination.from;
        toResult.value = data.pagination.to;
      } else {
        addNotification('danger', data.message);
      }
    })
    .catch(err => {
      addNotification('danger', 'Gagal melakukan pencarian');
    })
    .finally(() => {
      isLoading.value = false;
    });
}

function clearSearch() {
  searchQuery.value = '';
  searchResults.value = [];
}

// Lifecycle
onMounted(() => {
  document.title = 'Global Search - K-One Animal Care';
});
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
