<template>
  <div class="card">
    <div class="card-header pb-0 border-bottom-0">
      <h6>Pilih Pasien (Hewan)</h6>
      <p class="text-sm text-secondary mb-3">Pilih hewan untuk melanjutkan</p>

      <!-- Search & Filter Controls -->
      <div class="row mb-3">
        <div class="col-md-7 mb-2">
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0">
              <i class="fa fa-search text-secondary"></i>
            </span>
            <input
              v-model="searchQuery"
              type="text"
              class="form-control border-start-0 ps-0"
              placeholder="Cari nama hewan atau pemilik..."
            >
          </div>
        </div>
        <div class="col-md-5 mb-2">
          <select v-model="filterJenis" class="form-control form-select">
            <option value="">Semua Jenis Hewan</option>
            <option v-for="jenis in jenisOptions" :key="jenis" :value="jenis">
              {{ jenis }}
            </option>
          </select>
        </div>
      </div>

      <!-- Period Filter -->
      <div class="d-flex flex-wrap gap-2 mb-3">
        <button
          v-for="option in periodOptions"
          :key="option.value"
          class="btn btn-sm mb-0"
          :class="activePeriod === option.value ? 'btn-primary' : 'btn-outline-primary'"
          :disabled="isLoadingPeriod"
          @click="changePeriod(option.value)"
        >
          <i :class="option.icon" class="me-1"></i>{{ option.label }}
        </button>
        <span v-if="isLoadingPeriod" class="align-self-center ms-2">
          <span class="spinner-border spinner-border-sm text-primary" role="status"></span>
        </span>
      </div>
    </div>
    <div class="card-body pt-3">
      <div class="row">
        <!-- Loop Pet Cards -->
        <div v-for="pet in paginatedPets" :key="pet.id" class="col-md-6 col-lg-4 mb-3">
          <div class="pet-card card h-100 cursor-pointer" @click="$emit('select', pet)">
            <div class="card-body text-center">
              <div class="pet-icon mb-3">
                <i class="fa fa-paw" style="font-size: 3rem; color: #6c757d;"></i>
              </div>
              <h6 class="card-title">{{ pet.nama_hewan }}</h6>
              <p class="text-xs text-secondary mb-2">
                <strong>{{ pet.jenis?.nama_jenis || 'Hewan' }}</strong> - {{ pet.jenis_kelamin }}
              </p>
              <p class="text-xs text-secondary mb-0">
                Pemilik: <strong>{{ pet.pemilik?.nama_lengkap }}</strong>
              </p>
            </div>
          </div>
        </div>

        <!-- Empty State -->
        <div v-if="filteredPets.length === 0" class="col-12 text-center text-secondary py-4">
          <i class="fa fa-search mb-2" style="font-size: 2rem;"></i>
          <p v-if="pets.length > 0">Tidak ada pasien yang cocok dengan pencarian / filter.</p>
          <p v-else-if="activePeriod !== 'all'">Tidak ada pasien yang dilayani pada periode ini.</p>
          <p v-else>Belum ada data hewan yang tersedia.</p>
        </div>
      </div>

      <!-- Pagination -->
      <div v-if="totalPages > 1" class="d-flex justify-content-between align-items-center mt-3">
        <p class="text-xs text-secondary mb-0">
          Menampilkan {{ (currentPage - 1) * perPage + 1 }}–{{ Math.min(currentPage * perPage, filteredPets.length) }} dari {{ filteredPets.length }} hewan
        </p>
        <nav>
          <ul class="pagination pagination-sm mb-0">
            <li class="page-item" :class="{ disabled: currentPage === 1 }">
              <a class="page-link" href="#" @click.prevent="currentPage = currentPage - 1">&laquo;</a>
            </li>
            <li
              v-for="page in totalPages"
              :key="page"
              class="page-item"
              :class="{ active: page === currentPage }"
            >
              <a class="page-link" href="#" @click.prevent="currentPage = page">{{ page }}</a>
            </li>
            <li class="page-item" :class="{ disabled: currentPage === totalPages }">
              <a class="page-link" href="#" @click.prevent="currentPage = currentPage + 1">&raquo;</a>
            </li>
          </ul>
        </nav>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';

const props = defineProps({
  pets: {
    type: Array,
    required: true,
    default: () => []
  },
  isLoadingPeriod: {
    type: Boolean,
    default: false
  }
});

const emit = defineEmits(['select', 'periodChange']);

const searchQuery = ref('');
const filterJenis = ref('');
const activePeriod = ref('all');

// Period filter options
const periodOptions = [
  { value: 'all', label: 'Semua', icon: 'fa fa-list' },
  { value: 'today', label: 'Hari Ini', icon: 'fa fa-calendar-check-o' },
  { value: 'yesterday', label: 'Kemarin', icon: 'fa fa-calendar-minus-o' },
  { value: 'this_week', label: 'Minggu Ini', icon: 'fa fa-calendar' },
  { value: 'this_month', label: 'Bulan Ini', icon: 'fa fa-calendar-o' },
];

function changePeriod(period) {
  activePeriod.value = period;
  currentPage.value = 1;
  emit('periodChange', period);
}

// Extract unique species categories for filter dropdown
const jenisOptions = computed(() => {
  const options = new Set();
  props.pets.forEach(pet => {
    if (pet.jenis?.nama_jenis) {
      options.add(pet.jenis.nama_jenis);
    }
  });
  return Array.from(options).sort();
});

// Dynamic filtering logic
const filteredPets = computed(() => {
  let result = props.pets;

  if (filterJenis.value) {
    result = result.filter(pet => pet.jenis?.nama_jenis === filterJenis.value);
  }

  if (searchQuery.value.trim()) {
    const q = searchQuery.value.toLowerCase().trim();
    result = result.filter(pet => {
      const matchName = pet.nama_hewan?.toLowerCase().includes(q) || false;
      const matchOwner = pet.pemilik?.nama_lengkap?.toLowerCase().includes(q) || false;
      return matchName || matchOwner;
    });
  }

  return result;
});

// Pagination
const perPage = 12;
const currentPage = ref(1);

const totalPages = computed(() => Math.ceil(filteredPets.value.length / perPage));

const paginatedPets = computed(() => {
  const start = (currentPage.value - 1) * perPage;
  return filteredPets.value.slice(start, start + perPage);
});

// Reset page when filters change
watch([searchQuery, filterJenis], () => {
  currentPage.value = 1;
});
</script>

<style scoped>
.pet-card {
  border: 2px solid #e9ecef;
  transition: all 0.3s ease;
  box-shadow: 0 2px 4px rgba(0,0,0,0.05) !important;
}

.pet-card:hover {
  border-color: #0066ff;
  box-shadow: 0 4px 12px rgba(0, 102, 255, 0.15) !important;
  transform: translateY(-2px);
  cursor: pointer;
}

.pet-card:hover .pet-icon i {
  color: #0066ff !important;
}

.pet-icon i {
  transition: color 0.3s ease;
}

.input-group-text {
  border-top-left-radius: 0.375rem;
  border-bottom-left-radius: 0.375rem;
}

.form-control.border-start-0 {
  border-top-right-radius: 0.375rem;
  border-bottom-right-radius: 0.375rem;
}
.form-control.border-start-0:focus {
  border-color: #d2d6de;
  box-shadow: none;
}
</style>
