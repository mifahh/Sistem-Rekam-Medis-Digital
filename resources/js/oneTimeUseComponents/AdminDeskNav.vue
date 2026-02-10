<template>
  <aside
    class="sidenavbar bg-white sidestbar sidestbar-vertical sidestbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4">
    <!-- <div style="margin: 10px;">
            <router-link class="sidestbar-brand m-0" to="/">
                <span class="ms-1 font-weight-bold"> <i class="fa fa-home"></i> Home</span>
            </router-link>
            <span class="sidestbar-brand ms-1 font-weight-bold">K-One Animal Care</span>
        </div> -->
    <div class="collapse sidestbar-collapse  w-auto mt-1" id="sidenavbar-collapse-main">
      <ul class="sidestbar-nav">
        <!-- Ganti Role -->
        <li class="nav-item has-treeview">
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
              <a href="#" @click.prevent="switchRole('staff')" class="nav-link" :class="{ active: currentRole === 'staff' }" style="cursor: pointer;">
                <div
                  class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                  <i class="fa fa-circle-o text-primary text-sm opacity-10"></i>
                </div>
                <span class="nav-link-text ms-1">Staff</span>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" @click.prevent="switchRole('dokter')" class="nav-link" :class="{ active: currentRole === 'dokter' }" style="cursor: pointer;">
                <div
                  class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                  <i class="fa fa-circle-o text-primary text-sm opacity-10"></i>
                </div>
                <span class="nav-link-text ms-1">Dokter</span>
              </a>
            </li>
          </ul>
        </li>

        <!-- Dashboard -->
        <hr class="horizontal dark mb-0">


        <li class="nav-item">
          <router-link class="nav-link" to="/dashboard" :class="{ active: $route.path === '/dashboard' }">
            <div
              class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="fa fa-th-large text-primary text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Dashboard</span>
          </router-link>
        </li>

        <!-- Search -->
        <li class="nav-item">
          <router-link class="nav-link" to="/search" :class="{ active: $route.path === '/search' }">
            <div
              class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="fa fa-search text-info text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Search</span>
          </router-link>
        </li>

        <hr class="horizontal dark mt-0">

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
            <ul class="nav nav-treeview" v-show="expandedMenus.dataManagement">
              <li class="nav-item">
                <router-link class="nav-link" to="/data-pemilik-pasien" :class="{ active: $route.path === '/data-pemilik-pasien' }">
                  <div
                    class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                    <i class="fa fa-circle-o text-warning text-sm opacity-10"></i>
                  </div>
                  <span class="nav-link-text ms-1">Data Pemilik dan Pasien</span>
                </router-link>
              </li>
              <li class="nav-item">
                <router-link class="nav-link" to="/manajemen-obat-terapi" :class="{ active: $route.path === '/manajemen-obat-terapi' }">
                  <div
                    class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                    <i class="fa fa-circle-o text-warning text-sm opacity-10"></i>
                  </div>
                  <span class="nav-link-text ms-1">Data Tindakan dan Obat</span>
                </router-link>
              </li>
            </ul>
          </li>

          <!-- Registrasi (Staff) -->
          <li class="nav-item">
            <router-link class="nav-link" to="/registrasi" :class="{ active: $route.path === '/registrasi' }">
              <div
                class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                <i class="fa fa-clipboard text-success text-sm opacity-10"></i>
              </div>
              <span class="nav-link-text ms-1">Registrasi</span>
            </router-link>
          </li>

          <!-- Invoice / Pembayaran (Staff) -->
          <li class="nav-item">
            <router-link class="nav-link" to="/daftar-pembayaran" :class="{ active: $route.path === '/daftar-pembayaran' || $route.path === '/billing' }">
              <div
                class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                <i class="ni ni-credit-card text-success text-sm opacity-10"></i>
              </div>
              <span class="nav-link-text ms-1">Invoice</span>
            </router-link>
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
            <ul class="nav nav-treeview" v-show="expandedMenus.medicalRecord">
              <li class="nav-item">
                <router-link class="nav-link" to="/buat-rekam-medis" :class="{ active: $route.path === '/buat-rekam-medis' }">
                  <div
                    class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                    <i class="fa fa-circle-o text-danger text-sm opacity-10"></i>
                  </div>
                  <span class="nav-link-text ms-1">Buat Rekam Medis</span>
                </router-link>
              </li>
              <li class="nav-item">
                <router-link class="nav-link" to="/kelola-rekam-medis" :class="{ active: $route.path === '/kelola-rekam-medis' }">
                  <div
                    class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                    <i class="fa fa-circle-o text-danger text-sm opacity-10"></i>
                  </div>
                  <span class="nav-link-text ms-1">Kelola Rekam Medis</span>
                </router-link>
              </li>
            </ul>
          </li>
        </template>
      </ul>
    </div>

    <div class="sidenavbar-footer mx-3">
      <div class="card card-plain shadow-none" id="sidenavbarCard">
        <img src="assets/images/about/K-One Animal Care Logo.png" class="rounded-circle w-50 h-auto mx-auto mb-3" alt="logo">
        <!-- <div class="card-body text-center p-3 w-100 pt-0">
          <div class="docs-info">
            <h6 class="mb-0">K-One Animal Care</h6>
          </div>
        </div> -->
      </div>
      <router-link class="btn btn-danger btn-sm mb-0 w-100" to="/" type="button">LOGOUT
      </router-link>
    </div>
  </aside>
</template>

<script>
import axios from 'axios';

export default {
  data() {
    return {
      currentRole: null, // 'staff' atau 'doctor'
      expandedMenus: {
        changeRole: false,
        dataManagement: false,
        medicalRecord: false
      }
    };
  },

  mounted() {
    console.log('Component mounted.')
    // Set default role to staff
    this.currentRole = 'staff';
  },

  methods: {
    toggleMenu(menuName) {
      this.expandedMenus[menuName] = !this.expandedMenus[menuName];
    },

    switchRole(role) {
      this.currentRole = role;
      console.log('Role changed to:', role);
      // Reset expanded menus ketika ganti role
      this.expandedMenus.dataManagement = false;
      this.expandedMenus.medicalRecord = false;
    }
  },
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
