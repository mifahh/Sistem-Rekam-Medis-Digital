<template>
  <aside
    class="sidenavbar bg-white sidestbar sidestbar-vertical sidestbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4"
    :style="asideStyle"
    style="touch-action: none;"
    @touchstart="handleTouchStart"
    @touchmove="handleTouchMove"
    @touchend="handleTouchEnd"
    @touchcancel="resetTouch">
    <!-- <div style="margin: 10px;">
            <router-link class="sidestbar-brand m-0" to="/">
                <span class="ms-1 font-weight-bold"> <i class="fa fa-home"></i> Home</span>
            </router-link>
            <span class="sidestbar-brand ms-1 font-weight-bold">K-One Animal Care</span>
        </div> -->
    <div class="collapse sidestbar-collapse  w-auto mt-1" id="sidenavbar-collapse-main">
      <ul class="sidestbar-nav">
        <!-- Dashboard -->
        <hr class="horizontal dark mb-0">


        <li v-if="currentRole !== 'super_admin'" class="nav-item">
          <Link class="nav-link" :href="route('dashboard')" :class="{ active: page.url === '/dashboard' }">
            <div
              class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="fa fa-th-large text-primary text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Dashboard</span>
          </Link>
        </li>

        <!-- Search -->
        <li v-if="currentRole !== 'super_admin'" class="nav-item">
          <Link class="nav-link" :href="route('search')" :class="{ active: page.url === '/search' }">
            <div
              class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="fa fa-search text-info text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Search</span>
          </Link>
        </li>

        <!-- Ganti Role (hidden for super_admin) -->
        <li v-if="currentRole !== 'super_admin'" class="nav-item has-treeview">
          <a class="nav-link" href="#" @click.prevent="toggleMenu('changeRole')" style="cursor: pointer;">
            <div
              class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="fa fa-exchange text-primary text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Ganti Role</span>
            <i class="fa" :class="expandedMenus.changeRole ? 'fa-chevron-down' : 'fa-chevron-right'" style="margin-left: auto;"></i>
          </a>
          <ul class="nav nav-treeview" v-show="expandedMenus.changeRole">
            <li class="nav-item">
              <a href="#" @click="switchRole('staff')" class="nav-link" :class="{ active: currentRole === 'staff' }" style="cursor: pointer;">
                <div
                  class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                  <i class="fa fa-circle-o text-primary text-sm opacity-10"></i>
                </div>
                <span class="nav-link-text ms-1">Staff</span>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" @click="switchRole('dokter')" class="nav-link" :class="{ active: currentRole === 'dokter' }" style="cursor: pointer;">
                <div
                  class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                  <i class="fa fa-circle-o text-primary text-sm opacity-10"></i>
                </div>
                <span class="nav-link-text ms-1">Dokter</span>
              </a>
            </li>
          </ul>
        </li>

        <hr v-if="currentRole !== 'super_admin'" class="horizontal dark mt-0">

        <!-- Menu untuk STAFF -->
        <template v-if="currentRole === 'staff' || currentRole === null">
          <!-- Data Management (Staff) -->
          <li class="nav-item has-treeview">
            <a class="nav-link" href="#" @click.prevent="toggleMenu('dataManagement')" style="cursor: pointer;">
              <div
                class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                <i class="fa fa-folder text-warning text-sm opacity-10"></i>
              </div>
              <span class="nav-link-text ms-1">Data Management</span>
              <i class="fa" :class="expandedMenus.dataManagement ? 'fa-chevron-down' : 'fa-chevron-right'" style="margin-left: auto;"></i>
            </a>
            <ul class="nav nav-treeview" v-show="expandedMenus.dataManagement || page.url === '/data-pemilik-pasien' || page.url === '/data-obat-terapi' || page.url === '/data-pemeriksaan-penunjang' || page.url === '/data-jenis-hewan'">
              <li class="nav-item">
                <Link class="nav-link" :href="route('data-pemilik-pasien')" :class="{ active: page.url === '/data-pemilik-pasien' }">
                  <div
                    class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                    <i class="fa fa-circle-o text-warning text-sm opacity-10"></i>
                  </div>
                  <span class="nav-link-text ms-1">Data Pemilik dan Pasien</span>
                </Link>
              </li>
              <li class="nav-item">
                <Link class="nav-link" :href="route('data-obat-terapi')" :class="{ active: page.url === '/data-obat-terapi' }">
                  <div
                    class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                    <i class="fa fa-circle-o text-warning text-sm opacity-10"></i>
                  </div>
                  <span class="nav-link-text ms-1">Data Tindakan dan Obat</span>
                </Link>
              </li>
              <li class="nav-item">
                <Link class="nav-link" :href="route('data-pemeriksaan-penunjang')" :class="{ active: page.url === '/data-pemeriksaan-penunjang' }">
                  <div
                    class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                    <i class="fa fa-circle-o text-warning text-sm opacity-10"></i>
                  </div>
                  <span class="nav-link-text ms-1">Data Pemeriksaan Penunjang</span>
                </Link>
              </li>
              <li class="nav-item">
                <Link class="nav-link" :href="route('data-jenis-hewan')" :class="{ active: page.url === '/data-jenis-hewan' }">
                  <div
                    class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                    <i class="fa fa-circle-o text-warning text-sm opacity-10"></i>
                  </div>
                  <span class="nav-link-text ms-1">Data Jenis Hewan</span>
                </Link>
              </li>
            </ul>
          </li>

          <!-- Registrasi (Staff) -->
          <li class="nav-item">
            <Link class="nav-link" :href="route('register-pasien')" :class="{ active: page.url === '/register-pasien' }">
              <div
                class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                <i class="fa fa-clipboard text-success text-sm opacity-10"></i>
              </div>
              <span class="nav-link-text ms-1">Registrasi</span>
            </Link>
          </li>

          <!-- Rekam Medis (Doctor) -->
          <li class="nav-item has-treeview">
            <a class="nav-link" href="#" @click.prevent="toggleMenu('medicalRecord')" style="cursor: pointer;">
              <div
                class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                <i class="fa fa-file-text text-danger text-sm opacity-10"></i>
              </div>
              <span class="nav-link-text ms-1">Rekam Medis</span>
              <i class="fa" :class="expandedMenus.medicalRecord ? 'fa-chevron-down' : 'fa-chevron-right'" style="margin-left: auto;"></i>
            </a>
            <ul class="nav nav-treeview" v-show="expandedMenus.medicalRecord || page.url === '/buat-rekam-medis' || page.url === '/kelola-rekam-medis'">
              <li class="nav-item">
                <Link class="nav-link" :href="route('kelola-rekam-medis')" :class="{ active: page.url === '/kelola-rekam-medis' }">
                  <div
                    class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                    <i class="fa fa-circle-o text-danger text-sm opacity-10"></i>
                  </div>
                  <span class="nav-link-text ms-1">Kelola Rekam Medis</span>
                </Link>
              </li>
            </ul>
          </li>

          <!-- Invoice / Pembayaran (Staff) -->
          <li class="nav-item">
            <Link class="nav-link" :href="route('daftar-pembayaran')" :class="{ active: page.url === '/daftar-pembayaran' || page.url === '/billing' }">
              <div
                class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                <i class="ni ni-credit-card text-success text-sm opacity-10"></i>
              </div>
              <span class="nav-link-text ms-1">Invoice</span>
            </Link>
          </li>
        </template>

        <!-- Menu untuk DOKTER -->
        <template v-if="currentRole === 'dokter'">
          <!-- Rekam Medis (Doctor) -->
          <li class="nav-item has-treeview">
            <a class="nav-link" href="#" @click.prevent="toggleMenu('medicalRecord')" style="cursor: pointer;">
              <div
                class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                <i class="fa fa-file-text text-danger text-sm opacity-10"></i>
              </div>
              <span class="nav-link-text ms-1">Rekam Medis</span>
              <i class="fa" :class="expandedMenus.medicalRecord ? 'fa-chevron-down' : 'fa-chevron-right'" style="margin-left: auto;"></i>
            </a>
            <ul class="nav nav-treeview" v-show="expandedMenus.medicalRecord || page.url === '/buat-rekam-medis' || page.url === '/kelola-rekam-medis'">
              <li class="nav-item">
                <Link class="nav-link" :href="route('buat-rekam-medis')" :class="{ active: page.url === '/buat-rekam-medis' }">
                  <div
                    class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                    <i class="fa fa-circle-o text-danger text-sm opacity-10"></i>
                  </div>
                  <span class="nav-link-text ms-1">Buat Rekam Medis</span>
                </Link>
              </li>
              <li class="nav-item">
                <Link class="nav-link" :href="route('kelola-rekam-medis')" :class="{ active: page.url === '/kelola-rekam-medis' }">
                  <div
                    class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                    <i class="fa fa-circle-o text-danger text-sm opacity-10"></i>
                  </div>
                  <span class="nav-link-text ms-1">Kelola Rekam Medis</span>
                </Link>
              </li>
            </ul>
          </li>
        </template>

        <!-- Menu untuk SUPER ADMIN -->
        <template v-if="currentRole === 'super_admin'">
          <li class="nav-item">
            <Link class="nav-link" :href="route('kelola-akun')" :class="{ active: page.url === '/kelola-akun' }">
              <div
                class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                <i class="fa fa-users text-danger text-sm opacity-10"></i>
              </div>
              <span class="nav-link-text ms-1">Kelola Akun</span>
            </Link>
          </li>

          <!-- Data Management (Staff) -->
          <li class="nav-item has-treeview">
            <a class="nav-link" href="#" @click.prevent="toggleMenu('dataManagement')" style="cursor: pointer;">
              <div
                class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                <i class="fa fa-folder text-warning text-sm opacity-10"></i>
              </div>
              <span class="nav-link-text ms-1">Data Management</span>
              <i class="fa" :class="expandedMenus.dataManagement ? 'fa-chevron-down' : 'fa-chevron-right'" style="margin-left: auto;"></i>
            </a>
            <ul class="nav nav-treeview" v-show="expandedMenus.dataManagement || page.url === '/data-pemilik-pasien' || page.url === '/data-obat-terapi' || page.url === '/data-pemeriksaan-penunjang' || page.url === '/data-jenis-hewan'">
              <li class="nav-item">
                <Link class="nav-link" :href="route('data-obat-terapi')" :class="{ active: page.url === '/data-obat-terapi' }">
                  <div
                    class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                    <i class="fa fa-circle-o text-warning text-sm opacity-10"></i>
                  </div>
                  <span class="nav-link-text ms-1">Data Tindakan dan Obat</span>
                </Link>
              </li>
              <li class="nav-item">
                <Link class="nav-link" :href="route('data-pemeriksaan-penunjang')" :class="{ active: page.url === '/data-pemeriksaan-penunjang' }">
                  <div
                    class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                    <i class="fa fa-circle-o text-warning text-sm opacity-10"></i>
                  </div>
                  <span class="nav-link-text ms-1">Data Pemeriksaan Penunjang</span>
                </Link>
              </li>
              <li class="nav-item">
                <Link class="nav-link" :href="route('data-jenis-hewan')" :class="{ active: page.url === '/data-jenis-hewan' }">
                  <div
                    class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                    <i class="fa fa-circle-o text-warning text-sm opacity-10"></i>
                  </div>
                  <span class="nav-link-text ms-1">Data Jenis Hewan</span>
                </Link>
              </li>
            </ul>
          </li>
        </template>
      </ul>
    </div>

    <div class="sidenavbar-footer mx-3">
      <div class="card card-plain shadow-none" id="sidenavbarCard">
        <img src="/assets/images/about/K-One Animal Care Logo.png" class="rounded-circle w-50 h-auto mx-auto mb-3" alt="logo">
        <!-- <div class="card-body text-center p-3 w-100 pt-0">
          <div class="docs-info">
            <h6 class="mb-0">K-One Animal Care</h6>
          </div>
        </div> -->
      </div>
      <Link class="btn btn-danger btn-sm mb-0 w-100" :disabled="isLoading" method="post" :href="route('logout')" type="button" @click="handleLogout">
        <span v-if="!isLoading">Logout</span>
        <span v-else>
          <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
          Loading...
        </span>
      </Link>
    </div>
  </aside>
</template>

<script setup>
import { Link, usePage, router } from '@inertiajs/vue3';
import { ref, computed, watch } from 'vue';

const isLoading = ref(false);
const handleLogout = () => {
  isLoading.value = true;

  onError: (error) => {
    isLoading.value = false;
  };
  onSuccess: () => {
    isLoading.value = false;
  };
  onFinish: () => {
    isLoading.value = false;
  };
};

const props = defineProps({
  showAside: Boolean,
});
const emit = defineEmits(['close-aside']);

const page = usePage();
const expandedMenus = ref({
  changeRole: false,
  dataManagement: false,
  medicalRecord: false
});
const touchStartX = ref(null);
const touchStartY = ref(null);
const dragOffset = ref(0);
const isDragging = ref(false);

const asideStyle = computed(() => ({
  transform: `translateX(${dragOffset.value}px)`,
  transition: isDragging.value ? 'none' : 'transform 0.25s ease, opacity 0.25s ease',
  willChange: 'transform'
}));

// Gunakan computed property untuk selalu sync dengan server-side data
const currentRole = computed(() => page.props.auth.user.role);

watch(() => props.showAside, (isOpen) => {
  if (isOpen) {
    dragOffset.value = 0;
    isDragging.value = false;
  }
  resetTouch();
});

function toggleMenu(menuName) {
  expandedMenus.value[menuName] = !expandedMenus.value[menuName];
}

function switchRole(role) {
    router.put(`/dashboard/switch-role/${role}`, {}, {
        onSuccess: () => {
            // Reset menu setelah role berhasil diganti
            expandedMenus.value.dataManagement = false;
            expandedMenus.value.medicalRecord = false;
            expandedMenus.value.changeRole = false;
        }
    });
}

// Optional: close aside when needed, e.g. on menu click
function handleTouchStart(event) {
  if (!props.showAside) return;

  const touch = event.touches[0];
  touchStartX.value = touch.clientX;
  touchStartY.value = touch.clientY;
  dragOffset.value = 0;
  isDragging.value = true;
}

function handleTouchMove(event) {
  if (touchStartX.value === null || touchStartY.value === null) return;

  const touch = event.touches[0];
  const deltaX = touch.clientX - touchStartX.value;
  const deltaY = touch.clientY - touchStartY.value;

  if (Math.abs(deltaX) > Math.abs(deltaY) && Math.abs(deltaX) > 5) {
    event.preventDefault();
    dragOffset.value = Math.max(Math.min(deltaX, 0), -320);
  }
}

function handleTouchEnd(event) {
  if (touchStartX.value === null || touchStartY.value === null) return;

  const touch = event.changedTouches[0];
  const deltaX = touch.clientX - touchStartX.value;
  const deltaY = touch.clientY - touchStartY.value;
  const isHorizontalSwipe = Math.abs(deltaX) > Math.abs(deltaY) && Math.abs(deltaX) > 70;

  if (isHorizontalSwipe && deltaX < 0) {
    closeAside();
  } else {
    dragOffset.value = 0;
  }

  resetTouch();
}

function resetTouch() {
  touchStartX.value = null;
  touchStartY.value = null;
  isDragging.value = false;
}

function closeAside() {
  dragOffset.value = 0;
  isDragging.value = false;
  resetTouch();
  emit('close-aside');
}
</script>

<style scoped>
.sidebar-container {
  display: flex;
  flex-direction: column;
  height: 100vh;
  position: relative;
}

/* .sidebar-content {
  flex: 1;
  overflow-y: auto;
  padding-bottom: 2rem;
}

.sidebar-footer {
  position: absolute;
  bottom: 0;
  width: 100%;
  left: 0;
  right: 0;
  padding: 1rem 0.75rem;
  background-color: white;
  border-top: 1px solid #e0e0e0;
} */

.nav-treeview {
  padding-left: 0;
  list-style: none;
}

.nav-treeview .nav-item {
  margin-left: 1rem;
}

.nav-treeview .nav-link {
  padding-left: 1rem !important;
  font-size: 0.875rem;
  color: #6c757d;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
}

.nav-treeview .nav-link:hover {
  color: #0d6efd;
  background-color: #f8f9fa;
  border-radius: 5px;
}

.nav-treeview .nav-link.active {
  color: #0d6efd;
  background-color: #e7f1ff;
  border-left: 3px solid #0d6efd;
  padding-left: calc(1rem - 3px) !important;
}

.has-treeview > .nav-link {
  display: flex;
  align-items: center;
  padding-right: 1rem;
}

.ml-3 {
  margin-left: 1.5rem;
}

/* Main nav item styling */
.sidestbar-nav > .nav-item > .nav-link {
  display: flex;
  align-items: center;
  padding: 0.75rem 0.5rem;
}

.sidestbar-nav > .nav-item > .nav-link .icon {
  flex-shrink: 0;
}
</style>
