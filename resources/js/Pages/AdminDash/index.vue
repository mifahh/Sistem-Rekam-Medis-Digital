<template>

  <body class="g-sidenavbar-show   bg-gray-100">
    <div class="min-height-300 bg-primary position-absolute w-100"></div>

    <AdminDesktopNav></AdminDesktopNav>
    <AdminMobileNav v-if="showAside == true"></AdminMobileNav>

    <main class="main-content position-relative border-radius-lg">
      <!-- sidestbar -->
      <AdminTopNav @toggle-aside="showAside = $event"></AdminTopNav>
      <!-- End sidestbar -->
      <div class="container-fluid py-4">
        <!-- Statistics Cards -->
        <div class="row">
          <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
            <div class="card">
              <div class="card-body p-3">
                <div class="row">
                  <div class="col-8">
                    <div class="numbers">
                      <p class="text-sm mb-0 text-uppercase font-weight-bold">Total Pasien</p>
                      <h5 class="font-weight-bolder">
                        156
                      </h5>
                      <p class="mb-0">
                        <span class="text-success text-sm font-weight-bolder">+12</span>
                        pasien baru bulan ini
                      </p>
                    </div>
                  </div>
                  <div class="col-4 text-end">
                    <div class="icon icon-shape bg-gradient-primary shadow-primary text-center rounded-circle">
                      <i class="fa fa-paw text-lg opacity-10" aria-hidden="true"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
            <div class="card">
              <div class="card-body p-3">
                <div class="row">
                  <div class="col-8">
                    <div class="numbers">
                      <p class="text-sm mb-0 text-uppercase font-weight-bolder">Rekam Medis Aktif</p>
                      <h5 class="font-weight-bolder">
                        38
                      </h5>
                      <p class="mb-0">
                        <span class="text-warning text-sm font-weight-bolder">5</span>
                        menunggu follow-up
                      </p>
                    </div>
                  </div>
                  <div class="col-4 text-end">
                    <div class="icon icon-shape bg-gradient-danger shadow-danger text-center rounded-circle">
                      <i class="fa fa-file-text text-lg opacity-10" aria-hidden="true"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
            <div class="card">
              <div class="card-body p-3">
                <div class="row">
                  <div class="col-8">
                    <div class="numbers">
                      <p class="text-sm mb-0 text-uppercase font-weight-bolder">Total Pendapatan</p>
                      <h5 class="font-weight-bolder">
                        Rp 45.3M
                      </h5>
                      <p class="mb-0">
                        <span class="text-success text-sm font-weight-bolder">+8%</span> dari bulan lalu
                      </p>
                    </div>
                  </div>
                  <div class="col-4 text-end">
                    <div class="icon icon-shape bg-gradient-success shadow-success text-center rounded-circle">
                      <i class="ni ni-money-coins text-lg opacity-10" aria-hidden="true"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
            <div class="card">
              <div class="card-body p-3">
                <div class="row">
                  <div class="col-8">
                    <div class="numbers">
                      <p class="text-sm mb-0 text-uppercase font-weight-bolder">Invoices Pending</p>
                      <h5 class="font-weight-bolder">
                        23
                      </h5>
                      <p class="mb-0">
                        Total: <span class="font-weight-bold">Rp 18.5M</span>
                      </p>
                    </div>
                  </div>
                  <div class="col-4 text-end">
                    <div class="icon icon-shape bg-gradient-warning shadow-warning text-center rounded-circle">
                      <i class="ni ni-credit-card text-lg opacity-10" aria-hidden="true"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Additional Stats Row -->

        <div class="row mt-4">
          <div class="col-lg-8 mb-lg-0 mb-4">
            <div class="card">
              <div
                class="position-relative bg-gradient-primary h-100 m-3 px-7 border-radius-lg d-flex flex-column justify-content-center overflow-hidden"
                style="background-image: url('assets/images/about/K-one Animal Care Profile.jpg');
                background-size: cover; background-position: center;">
                <span class="mask bg-gradient-primary opacity-6"></span>
                <img src="assets/images/about/K-One Animal Care Logo.png" class="rounded-circle position-relative mx-auto my-5 w-50 h-auto" alt="logo">
              </div>
              <!-- <div class="card-header pb-0 p-3">
                <div class="d-flex justify-content-between">
                  <h6 class="mb-2">Aktivitas Terbaru</h6>
                  <router-link to="/search" class="btn btn-sm btn-primary">
                    <i class="fa fa-search me-1"></i>Lihat Semua
                  </router-link>
                </div>
              </div>
              <div class="card-body p-3">
                <div class="timeline-simple mt-3 mb-3">
                  <div class="timeline-block mb-3">
                    <span class="timeline-step badge-success">
                      <i class="ni ni-check-bold"></i>
                    </span>
                    <div class="timeline-content">
                      <h6 class="text-dark text-sm font-weight-bold mb-0">Rekam Medis Selesai</h6>
                      <p class="text-secondary text-xs mt-1 mb-0">Max (Anjing) - Perawatan luka - <strong>Dr.
                          Siska</strong></p>
                      <p class="text-secondary text-xs mt-1 mb-0">Hari ini, 14:30</p>
                    </div>
                  </div>
                  <div class="timeline-block mb-3">
                    <span class="timeline-step badge-warning">
                      <i class="ni ni-bullet-list-67"></i>
                    </span>
                    <div class="timeline-content">
                      <h6 class="text-dark text-sm font-weight-bold mb-0">Invoice Terkirim</h6>
                      <p class="text-secondary text-xs mt-1 mb-0">Budi Santoso - Rp 450.000 - Invoice #2024-127</p>
                      <p class="text-secondary text-xs mt-1 mb-0">Hari ini, 12:15</p>
                    </div>
                  </div>
                  <div class="timeline-block mb-3">
                    <span class="timeline-step badge-info">
                      <i class="ni ni-cloud-upload-96"></i>
                    </span>
                    <div class="timeline-content">
                      <h6 class="text-dark text-sm font-weight-bold mb-0">Appointment Baru</h6>
                      <p class="text-secondary text-xs mt-1 mb-0">Siti Rahayu - Tweety (Burung) - Konsultasi</p>
                      <p class="text-secondary text-xs mt-1 mb-0">Besok, 10:00</p>
                    </div>
                  </div>
                  <div class="timeline-block">
                    <span class="timeline-step badge-danger">
                      <i class="ni ni-fat-remove"></i>
                    </span>
                    <div class="timeline-content">
                      <h6 class="text-dark text-sm font-weight-bold mb-0">Item Low Stock</h6>
                      <p class="text-secondary text-xs mt-1 mb-0">Vitamin B - Stok: 2 botol (Minimum: 10)</p>
                      <p class="text-secondary text-xs mt-1 mb-0">Kemarin, 16:45</p>
                    </div>
                  </div>
                </div>
              </div> -->
            </div>
          </div>

          <div class="col-lg-4">
            <div class="card">
              <div class="card-header pb-0 p-3">
                <h6 class="mb-0">Statistik Spesies</h6>
              </div>
              <div class="card-body p-3">
                <ul class="list-group">
                  <li class="list-group-item border-0 d-flex justify-content-between ps-0 mb-3 border-radius-lg">
                    <div class="d-flex align-items-center">
                      <div class="icon icon-shape icon-sm me-3 bg-gradient-info shadow text-center rounded-circle">
                        <i class="fa fa-paw text-white opacity-10"></i>
                      </div>
                      <div class="d-flex flex-column">
                        <h6 class="mb-1 text-dark text-sm">Kucing</h6>
                        <span class="text-xs text-secondary">45 pasien</span>
                      </div>
                    </div>
                    <div>
                      <span class="text-sm font-weight-bold">28.8%</span>
                    </div>
                  </li>
                  <li class="list-group-item border-0 d-flex justify-content-between ps-0 mb-3 border-radius-lg">
                    <div class="d-flex align-items-center">
                      <div class="icon icon-shape icon-sm me-3 bg-gradient-success shadow text-center rounded-circle">
                        <i class="fa fa-paw text-white opacity-10"></i>
                      </div>
                      <div class="d-flex flex-column">
                        <h6 class="mb-1 text-dark text-sm">Anjing</h6>
                        <span class="text-xs text-secondary">67 pasien</span>
                      </div>
                    </div>
                    <div>
                      <span class="text-sm font-weight-bold">42.9%</span>
                    </div>
                  </li>
                  <li class="list-group-item border-0 d-flex justify-content-between ps-0 mb-3 border-radius-lg">
                    <div class="d-flex align-items-center">
                      <div class="icon icon-shape icon-sm me-3 bg-gradient-warning shadow text-center rounded-circle">
                        <i class="fa fa-paw text-white opacity-10"></i>
                      </div>
                      <div class="d-flex flex-column">
                        <h6 class="mb-1 text-dark text-sm">Burung</h6>
                        <span class="text-xs text-secondary">32 pasien</span>
                      </div>
                    </div>
                    <div>
                      <span class="text-sm font-weight-bold">20.5%</span>
                    </div>
                  </li>
                  <li class="list-group-item border-0 d-flex justify-content-between ps-0 mb-3 border-radius-lg">
                    <div class="d-flex align-items-center">
                      <div class="icon icon-shape icon-sm me-3 bg-gradient-danger shadow text-center rounded-circle">
                        <i class="fa fa-paw text-white opacity-10"></i>
                      </div>
                      <div class="d-flex flex-column">
                        <h6 class="mb-1 text-dark text-sm">Reptil</h6>
                        <span class="text-xs text-secondary">12 pasien</span>
                      </div>
                    </div>
                    <div>
                      <span class="text-sm font-weight-bold">7.7%</span>
                    </div>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
      <hr />
    </main>
  </body>
</template>

<script>
import Footer from '@/oneTimeUseComponents/AdminFooter.vue';
import AdminDesktopNav from '@/oneTimeUseComponents/AdminDeskNav.vue';
import AdminMobileNav from '@/oneTimeUseComponents/AdminMobileNav.vue';
import AdminTopNav from '@/oneTimeUseComponents/AdminTopNav.vue';

export default {
  components: {
    Footer,
    AdminDesktopNav,
    AdminMobileNav,
    AdminTopNav
  },

  data() {
    return {
      showAside: false
    };
  },

  mounted() {
    document.title = 'Admin dashboard :- Medic';
  },
};
</script>

<style scoped>
.timeline-simple {
  position: relative;
  padding-left: 0;
}

.timeline-block {
  position: relative;
  padding-left: 60px;
  margin-bottom: 20px;
}

.timeline-step {
  position: absolute;
  left: 0;
  top: 5px;
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  font-size: 1rem;
  color: white;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
}

.badge-success {
  background: linear-gradient(135deg, #28a745, #5cb85c);
}

.badge-warning {
  background: linear-gradient(135deg, #ffc107, #ff9800);
}

.badge-info {
  background: linear-gradient(135deg, #0066ff, #0099ff);
}

.badge-danger {
  background: linear-gradient(135deg, #dc3545, #ff6b6b);
}

.timeline-content {
  padding: 12px 15px;
  background-color: #f8f9fa;
  border-radius: 8px;
  border-left: 3px solid transparent;
}

.timeline-block:hover .timeline-content {
  background-color: #f0f2f5;
  border-left-color: #0066ff;
}

.timeline-content h6 {
  margin-bottom: 5px;
  font-size: 0.9rem;
}

.timeline-content p {
  margin-bottom: 3px;
}
</style>
