<template>
		<!-- Statistics Cards -->
    <div v-if="currentRole === 'dokter'" class="row">
			<div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
				<div @click="navigateTo('kelola-rekam-medis')" class="card card-clickable">
					<div class="card-body p-3">
						<div class="row">
							<div class="col-8">
								<div class="numbers">
									<p class="text-sm mb-0 text-uppercase font-weight-bold">Total Pasien</p>
									<h5 class="font-weight-bolder">
										{{ stats.totalDoctorPets ?? 0 }}
									</h5>
									<p class="mb-0">
										<span class="text-success text-sm font-weight-bolder">{{ stats.totalDoctorActivePets ?? 0 }}</span>
										jumlah pasien aktif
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
				<div @click="navigateTo('kelola-rekam-medis')" class="card card-clickable">
					<div class="card-body p-3">
						<div class="row">
							<div class="col-8">
								<div class="numbers">
									<p class="text-sm mb-0 text-uppercase font-weight-bold">Pasien Pending</p>
									<h5 class="font-weight-bolder">
										{{ stats.pendingPets ?? 0 }}
									</h5>
									<p class="mb-0">
										<span class="text-success text-sm font-weight-bolder">{{ stats.pendingActivePets ?? 0 }}</span>
										jumlah pasien pending aktif
									</p>
								</div>
							</div>
							<div class="col-4 text-end">
								<div class="icon icon-shape bg-gradient-warning shadow-warning text-center rounded-circle">
									<i class="fa fa-paw text-lg opacity-10" aria-hidden="true"></i>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
				<div @click="navigateTo('buat-rekam-medis')" class="card card-clickable">
					<div class="card-body p-3">
						<div class="row">
							<div class="col-8">
								<div class="numbers">
									<p class="text-sm mb-0 text-uppercase font-weight-bolder">Rekam Medis Draft</p>
									<h5 class="font-weight-bolder">
										{{ stats.totalDoctorDraftMedicalRecords ?? 0 }}
									</h5>
									<p class="mb-0">
										perlu follow-up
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
				<div @click="navigateTo('kelola-rekam-medis')" class="card card-clickable">
					<div class="card-body p-3">
						<div class="row">
							<div class="col-8">
								<div class="numbers">
									<p class="text-sm mb-0 text-uppercase font-weight-bolder">Rekam Medis Final</p>
									<h5 class="font-weight-bolder">
										{{ stats.totalDoctorFinalMedicalRecords ?? 0 }}
									</h5>
									<p class="mb-0">
                    <span class="text-warning text-sm font-weight-bolder">{{ stats.totalDoctorMedicalRecords ?? 0 }}</span>
										total rekam medis
									</p>
								</div>
							</div>
							<div class="col-4 text-end">
								<div class="icon icon-shape bg-gradient-success shadow-success text-center rounded-circle">
									<i class="fa fa-file-text text-lg opacity-10" aria-hidden="true"></i>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

		</div>
		<div v-if="currentRole === 'staff'" class="row">
			<div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
				<div @click="navigateTo('data-pemilik-pasien')" class="card card-clickable">
					<div class="card-body p-3">
						<div class="row">
							<div class="col-8">
								<div class="numbers">
									<p class="text-sm mb-0 text-uppercase font-weight-bold">Total Pasien</p>
									<h5 class="font-weight-bolder">
										{{ stats.totalPets ?? 0 }}
									</h5>
									<p class="mb-0">
										<span class="text-success text-sm font-weight-bolder">{{ stats.activePets ?? 0 }}</span>
										jumlah pasien aktif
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
				<div @click="navigateTo('kelola-rekam-medis')" class="card card-clickable">
					<div class="card-body p-3">
						<div class="row">
							<div class="col-8">
								<div class="numbers">
									<p class="text-sm mb-0 text-uppercase font-weight-bolder">Rekam Medis Aktif</p>
									<h5 class="font-weight-bolder">
										{{ stats.activeMedicalRecords ?? 0 }}
									</h5>
									<p class="mb-0">
										<span class="text-warning text-sm font-weight-bolder">{{ stats.draftMedicalRecords ?? 0 }}</span>
										rekam medis draft aktif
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
				<div @click="navigateTo('daftar-pembayaran')" class="card card-clickable">
					<div class="card-body p-3">
						<div class="row">
							<div class="col-8">
								<div class="numbers">
									<p class="text-sm mb-0 text-uppercase font-weight-bolder">Total Pendapatan</p>
									<h5 class="font-weight-bolder">
										Rp {{ formatCurrency(stats.totalRevenue) }}
									</h5>
									<p class="mb-0">
										Total pendapatan sudah dibayar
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
				<div @click="navigateTo('daftar-pembayaran')" class="card card-clickable">
					<div class="card-body p-3">
						<div class="row">
							<div class="col-8">
								<div class="numbers">
									<p class="text-sm mb-0 text-uppercase font-weight-bolder">Invoices Pending</p>
									<h5 class="font-weight-bolder">
										{{ stats.pendingInvoices ?? 0 }}
									</h5>
									<p class="mb-0">
										Total: <span class="font-weight-bold">Rp {{ formatCurrency(stats.pendingAmount) }}</span>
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

		<!-- Invoice Statistics Row -->
		<div v-if="currentRole === 'staff'" class="row mt-4">
			<div class="col-lg-12">
				<div class="card">
					<div class="card-header pb-0 p-3">
						<h6 class="mb-0">📊 Statistik Invoice</h6>
					</div>
					<div class="card-body p-3">
						<div class="row">
							<div class="col-md-4">
								<div class="d-flex align-items-center p-3 bg-light rounded">
									<div class="flex-grow-1">
										<p class="text-sm text-secondary mb-1">Hari Ini</p>
										<h6 class="mb-0">{{ stats.invoicesToday ?? 0 }} Invoice</h6>
										<small class="text-success">Rp {{ formatCurrency(stats.invoicesTodayAmount ?? 0) }}</small>
									</div>
									<i class="fa fa-calendar-day fa-2x opacity-10"></i>
								</div>
							</div>
							<div class="col-md-4">
								<div class="d-flex align-items-center p-3 bg-light rounded">
									<div class="flex-grow-1">
										<p class="text-sm text-secondary mb-1">Minggu Ini</p>
										<h6 class="mb-0">{{ stats.invoicesThisWeek ?? 0 }} Invoice</h6>
										<small class="text-info">Rp {{ formatCurrency(stats.invoicesThisWeekAmount ?? 0) }}</small>
									</div>
									<i class="fa fa-calendar-week fa-2x opacity-10"></i>
								</div>
							</div>
							<div class="col-md-4">
								<div class="d-flex align-items-center p-3 bg-light rounded">
									<div class="flex-grow-1">
										<p class="text-sm text-secondary mb-1">Bulan Ini</p>
										<h6 class="mb-0">{{ stats.invoicesThisMonth ?? 0 }} Invoice</h6>
										<small class="text-warning">Rp {{ formatCurrency(stats.invoicesThisMonthAmount ?? 0) }}</small>
									</div>
									<i class="fa fa-calendar-alt fa-2x opacity-10"></i>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Additional Stats Row -->

		<div class="row mt-4">
      <div v-if="currentRole === 'dokter'" class="col-lg-8 mb-lg-0 mb-4">
        <div class="card">
          <div
            class="position-relative bg-gradient-primary h-100 m-3 px-7 border-radius-lg d-flex flex-column justify-content-center overflow-hidden"
            style="background-image: url('assets/images/about/K-One_Animal_Care_Profile.jpg');
                                background-size: cover; background-position: center;">
            <span class="mask bg-gradient-primary opacity-6"></span>
            <img src="assets/images/about/K-One Animal Care Logo.png"
              class="rounded-circle position-relative mx-auto my-5 w-50 h-auto" alt="logo">
          </div>
        </div>
      </div>

			<div v-if="currentRole === 'staff'" class="col-lg-8 mb-lg-0 mb-4">
				<div class="card">
					<div class="card-header pb-0 p-3">
            <div class="d-flex justify-content-between">
              <h6 class="mb-2">Aktivitas Terbaru</h6>
              <button @click="navigateTo('daftar-pembayaran')" class="btn btn-sm btn-primary">
                <i class="fa fa-search me-1"></i>Lihat Semua
              </button>
            </div>
          </div>
          <div class="card-body p-3">
            <div class="timeline-simple mt-3 mb-3">
              <div v-for="(invoice, index) in stats.recentInvoices" :key="invoice.id || index" class="timeline-block mb-3 cursor-pointer" @click="navigateTo('invoice.show', invoice.id)">
                <span :class="['timeline-step', getInvoiceStatusBadge(invoice.status)]">
                  <i :class="getInvoiceStatusIcon(invoice.status)"></i>
                </span>
                <div class="timeline-content">
                  <h6 class="text-dark text-sm font-weight-bold mb-0">Invoice Terkirim</h6>
                  <p class="text-secondary text-xs mt-1 mb-0">{{ invoice.recipient_name }} - {{ invoice.pet_name }} - Rp {{ formatCurrency(invoice.amount) }} - Invoice #{{ invoice.invoice_number }}</p>
                  <p class="text-secondary text-xs mt-1 mb-0">{{ invoice.tanggal_pembayaran }}</p>
                </div>
              </div>
              <div v-if="!stats.recentInvoices || stats.recentInvoices.length === 0" class="text-center text-secondary py-4">
                <p class="text-xs">Tidak ada invoice terbaru</p>
              </div>
            </div>
          </div>
				</div>
			</div>

			<div class="col-lg-4">
				<div class="card">
					<div class="card-header pb-0 p-3">
						<h6 class="mb-0">Statistik Spesies</h6>
					</div>
					<div class="card-body p-3">
						<ul class="list-group">
							<li v-for="(item, index) in stats.speciesStats" :key="index" class="list-group-item border-0 d-flex justify-content-between ps-0 mb-3 border-radius-lg">
								<div class="d-flex align-items-center">
									<div :class="['icon icon-shape icon-sm me-3 shadow text-center rounded-circle', speciesBgClass(index)]">
										<i class="fa fa-paw text-white opacity-10"></i>
									</div>
									<div class="d-flex flex-column">
										<h6 class="mb-1 text-dark text-sm">{{ item.nama_jenis }}</h6>
										<span class="text-xs text-secondary">{{ item.count }} pasien</span>
									</div>
								</div>
								<div>
									<span class="text-sm font-weight-bold">{{ item.percent }}%</span>
								</div>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
</template>

<script setup>
import Layout from '@/Layouts/Layout.vue'
import { usePage, router } from '@inertiajs/vue3'
defineOptions({ layout: Layout })
import { ref, computed, onMounted } from 'vue';
import { formatCurrency } from '@/helpers/stringHelper';

const page = usePage()
const stats = computed(() => page.props.stats || {})
const currentRole = computed(() => page.props.auth?.user?.role || 'staff')
const bgClasses = ['bg-gradient-info', 'bg-gradient-success', 'bg-gradient-warning', 'bg-gradient-danger', 'bg-gradient-primary', 'bg-gradient-dark']
const speciesBgClass = (index) => bgClasses[index % bgClasses.length]

const routeRoleMap = {
  'buat-rekam-medis': ['dokter'],
  'kelola-rekam-medis': ['dokter', 'staff'],
  'data-pemilik-pasien': ['staff'],
  'daftar-pembayaran': ['staff'],
  'invoice.show': ['staff'],
};

const switchRoleAndNavigate = (routeName, targetRole, params = null) => {
  router.put(`/dashboard/switch-role/${targetRole}`, {}, {
    onSuccess: () => {
      if (params !== null) {
        router.get(route(routeName, params))
      } else {
        router.get(route(routeName))
      }
    }
  })
}

const navigateTo = (routeName, params = null) => {
  const requiredRoles = routeRoleMap[routeName];

  // Jika ada role yang dibutuhkan dan role user tidak termasuk di dalamnya, ganti role dulu
  if (requiredRoles && !requiredRoles.includes(currentRole.value)) {
    switchRoleAndNavigate(routeName, requiredRoles[0], params);
    return;
  }

  if (params !== null) {
    router.get(route(routeName, params));
  } else {
    router.get(route(routeName));
  }
};


// Get invoice status badge class
const getInvoiceStatusBadge = (status) => {
	const badges = {
		'Sudah Bayar': 'badge-success',
		'Belum Bayar': 'badge-warning',
		'Pembatalan': 'badge-danger',
	}
	return `timeline-step ${badges[status] || 'badge-info'}`
}

// Get invoice status icon
const getInvoiceStatusIcon = (status) => {
	const icons = {
		'Sudah Bayar': 'ni ni-check-bold',
		'Belum Bayar': 'ni ni-bullet-list-67',
		'Pembatalan': 'ni ni-fat-remove',
	}
	return icons[status] || 'ni ni-credit-card'
}

// ─── Lifecycle ───
onMounted(() => {
	document.title = 'Dashboard - K-One Animal Care'
})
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
	top: 15px;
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

.card-clickable {
	cursor: pointer;
}

.card-clickable:hover {
  background-color: #f0f2f5;
  box-shadow: 0 4px 12px rgba(0, 102, 255, 0.15);
  transform: translateY(-2px);
}

.timeline-content h6 {
	margin-bottom: 5px;
	font-size: 0.9rem;
}

.timeline-content p {
	margin-bottom: 3px;
}

@media screen and (max-width: 768px) {
  .timeline-step{
    left: 25px;
  }
}
</style>
