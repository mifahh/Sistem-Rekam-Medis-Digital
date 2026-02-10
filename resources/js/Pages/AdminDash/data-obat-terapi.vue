<template>
  <body class="g-sidenavbar-show bg-gray-100">
    <div class="min-height-300 bg-primary position-absolute w-100"></div>
    <AdminDesktopNav></AdminDesktopNav>
    <AdminMobileNav v-if="showAside == true"></AdminMobileNav>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
      <!-- Navbar -->
      <AdminTopNav @toggle-aside="showAside = $event"></AdminTopNav>
      <!-- End Navbar -->
      <div class="container-fluid py-4">
        <!-- Tabel Terapi/Tindakan -->
        <div class="row">
          <div class="col-12">
            <div class="card mb-4">
              <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                <h6>Tabel Terapi / Tindakan</h6>
                <!-- <button @click="openAddTherapyModal" class="btn btn-sm btn-primary">
                  <i class="fa fa-plus"></i> Tambah Terapi
                </button> -->
              </div>
              <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-3">
                  <DataTableVue :data="therapies" :columns="therapyColumns" :options="therapyOptions" class="table table-striped align-items-center mb-0"></DataTableVue>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Tabel Obat -->
        <div class="row">
          <div class="col-12">
            <div class="card mb-4">
              <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                <h6>Tabel Obat</h6>
                <!-- <button @click="openAddDrugModal" class="btn btn-sm btn-primary">
                  <i class="fa fa-plus"></i> Tambah Obat
                </button> -->
              </div>
              <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-3">
                  <DataTableVue :data="drugs" :columns="drugColumns" :options="drugOptions" class="table table-striped align-items-center mb-0"></DataTableVue>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>

    <!-- Modal Terapi -->
    <div class="modal fade" :class="{ show: showTherapyModal }" :style="{ display: showTherapyModal ? 'block' : 'none' }" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">{{ therapyMode === 'add' ? 'Tambah Terapi' : 'Edit Terapi' }}</h5>
            <button type="button" class="btn-close" @click="closeTherapyModal"></button>
          </div>
          <div class="modal-body">
            <form>
              <div class="mb-3">
                <label class="form-label">Nama Tindakan</label>
                <input v-model="therapyForm.name" type="text" class="form-control" placeholder="Masukkan nama tindakan">
              </div>
              <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea v-model="therapyForm.description" class="form-control" rows="3" placeholder="Masukkan deskripsi"></textarea>
              </div>
              <div class="mb-3">
                <label class="form-label">Harga</label>
                <input v-model.number="therapyForm.price" type="number" class="form-control" placeholder="Masukkan harga">
              </div>
            </form>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="closeTherapyModal">Batal</button>
            <button type="button" class="btn btn-primary" @click="saveTherapy">Simpan</button>
          </div>
        </div>
      </div>
    </div>
    <div v-if="showTherapyModal" class="modal-backdrop fade show"></div>

    <!-- Modal Obat -->
    <div class="modal fade" :class="{ show: showDrugModal }" :style="{ display: showDrugModal ? 'block' : 'none' }" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">{{ drugMode === 'add' ? 'Tambah Obat' : 'Edit Obat' }}</h5>
            <button type="button" class="btn-close" @click="closeDrugModal"></button>
          </div>
          <div class="modal-body">
            <form>
              <div class="mb-3">
                <label class="form-label">Nama Obat</label>
                <input v-model="drugForm.name" type="text" class="form-control" placeholder="Masukkan nama obat">
              </div>
              <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea v-model="drugForm.description" class="form-control" rows="3" placeholder="Masukkan deskripsi"></textarea>
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Satuan</label>
                  <input v-model="drugForm.unit" type="text" class="form-control" placeholder="Contoh: Tablet, ml">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Harga</label>
                  <input v-model.number="drugForm.price" type="number" class="form-control" placeholder="Masukkan harga">
                </div>
              </div>
            </form>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="closeDrugModal">Batal</button>
            <button type="button" class="btn btn-primary" @click="saveDrug">Simpan</button>
          </div>
        </div>
      </div>
    </div>
    <div v-if="showDrugModal" class="modal-backdrop fade show"></div>

    <!-- Modal Delete Confirmation -->
    <div class="modal fade" :class="{ show: showDeleteModal }" :style="{ display: showDeleteModal ? 'block' : 'none' }" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Konfirmasi Hapus</h5>
            <button type="button" class="btn-close" @click="closeDeleteModal"></button>
          </div>
          <div class="modal-body">
            <p>Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="closeDeleteModal">Batal</button>
            <button type="button" class="btn btn-danger" @click="confirmDelete">Hapus</button>
          </div>
        </div>
      </div>
    </div>
    <div v-if="showDeleteModal" class="modal-backdrop fade show"></div>
  </body>
</template>

<script>
import axios from 'axios';
import DataTablesCore from 'datatables.net-bs5';
import DataTableVue from 'datatables.net-vue3';
// import 'datatables.net-bs5/css/dataTables.bootstrap5.css';
import AdminDesktopNav from '@/views/oneTimeUseComponents/AdminDeskNav.vue';
import AdminMobileNav from '@/views/oneTimeUseComponents/AdminMobileNav.vue';
import AdminTopNav from '@/views/oneTimeUseComponents/AdminTopNav.vue';

DataTableVue.use(DataTablesCore);

export default {
  components: {
    AdminDesktopNav,
    AdminMobileNav,
    AdminTopNav,
    DataTableVue,
  },

  data() {
    return {
      showAside: false,
      showTherapyModal: false,
      showDrugModal: false,
      showDeleteModal: false,
      therapyMode: 'add',
      drugMode: 'add',
      deleteType: null, // 'therapy' atau 'drug'
      deleteId: null,
      therapyColumns: [
        { data: 'name', title: 'Nama Tindakan' },
        { data: 'description', title: 'Deskripsi' },
        {
          data: 'price',
          title: 'Harga',
          render: (data) => `Rp. ${new Intl.NumberFormat('id-ID').format(data)}`
        },
        {
          data: null,
          title: 'Tindakan',
          orderable: false,
          render: (data, type, row) => `
            <button class="btn btn-sm btn-info m-0 me-2"><i class="fa fa-edit"></i> Edit</button>
            <button class="btn btn-sm btn-danger m-0"><i class="fa fa-trash"></i> Hapus</button>
          `
        }
      ],
      therapyOptions: {
        columnDefs: [{ targets: -1, orderable: false }],
        language: {
          search: 'Cari:',
          lengthMenu: 'Tampilkan _MENU_ data',
          info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
          infoEmpty: 'Tidak ada data',
        }
      },
      drugColumns: [
        { data: 'name', title: 'Nama Obat' },
        { data: 'description', title: 'Deskripsi' },
        { data: 'unit', title: 'Satuan' },
        {
          data: 'price',
          title: 'Harga',
          render: (data) => `Rp. ${new Intl.NumberFormat('id-ID').format(data)}`
        },
        {
          data: null,
          title: 'Tindakan',
          orderable: false,
          render: (data, type, row) => `
            <button class="btn btn-sm btn-info m-0 me-2"><i class="fa fa-edit"></i> Edit</button>
            <button class="btn btn-sm btn-danger m-0"><i class="fa fa-trash"></i> Hapus</button>
          `
        }
      ],
      drugOptions: {
        columnDefs: [{ targets: -1, orderable: false }],
        language: {
          search: 'Cari:',
          lengthMenu: 'Tampilkan _MENU_ data',
          info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
          infoEmpty: 'Tidak ada data',
        }
      },

      therapies: [
        { id: 1, name: 'Vaksin Rabies', description: 'Vaksinasi rabies untuk hewan peliharaan', price: 150000 },
        { id: 2, name: 'Operasi Minor', description: 'Operasi kecil seperti penjahitan luka', price: 300000 },
        { id: 3, name: 'Konsultasi', description: 'Konsultasi dengan dokter hewan', price: 75000 },
        { id: 4, name: 'Grooming', description: 'Perawatan dan pembersihan hewan', price: 200000 },
      ],

      drugs: [
        { id: 1, name: 'Amoxicillin', description: 'Antibiotik untuk infeksi', unit: 'Tablet', price: 5000 },
        { id: 2, name: 'Vitamin B', description: 'Vitamin untuk kesehatan umum', unit: 'Botol', price: 35000 },
        { id: 3, name: 'Antiparasit', description: 'Obat untuk parasit internal', unit: 'Tablet', price: 25000 },
        { id: 4, name: 'Salep Antibiotik', description: 'Salep untuk luka eksternal', unit: 'Tube', price: 15000 },
      ],

      therapyForm: {
        id: null,
        name: '',
        description: '',
        price: 0,
      },

      drugForm: {
        id: null,
        name: '',
        description: '',
        unit: '',
        price: 0,
      },
    };
  },

  mounted() {
    document.title = 'Manajemen Obat dan Terapi - Intelligent system';
  },

  methods: {
    formatCurrency(value) {
      return new Intl.NumberFormat('id-ID').format(value);
    },

    // Therapy Methods
    openAddTherapyModal() {
      this.therapyMode = 'add';
      this.therapyForm = { id: null, name: '', description: '', price: 0 };
      this.showTherapyModal = true;
    },

    editTherapy(therapy) {
      this.therapyMode = 'edit';
      this.therapyForm = { ...therapy };
      this.showTherapyModal = true;
    },

    closeTherapyModal() {
      this.showTherapyModal = false;
      this.therapyForm = { id: null, name: '', description: '', price: 0 };
    },

    saveTherapy() {
      if (!this.therapyForm.name.trim()) {
        alert('Nama tindakan tidak boleh kosong');
        return;
      }

      if (this.therapyMode === 'add') {
        this.therapyForm.id = Math.max(...this.therapies.map(t => t.id), 0) + 1;
        this.therapies.push({ ...this.therapyForm });
      } else {
        const index = this.therapies.findIndex(t => t.id === this.therapyForm.id);
        if (index !== -1) {
          this.therapies[index] = { ...this.therapyForm };
        }
      }

      this.closeTherapyModal();
      alert('Data terapi berhasil disimpan');
    },

    deleteTherapy(therapy) {
      this.deleteType = 'therapy';
      this.deleteId = therapy.id;
      this.showDeleteModal = true;
    },

    // Drug Methods
    openAddDrugModal() {
      this.drugMode = 'add';
      this.drugForm = { id: null, name: '', description: '', unit: '', price: 0 };
      this.showDrugModal = true;
    },

    editDrug(drug) {
      this.drugMode = 'edit';
      this.drugForm = { ...drug };
      this.showDrugModal = true;
    },

    closeDrugModal() {
      this.showDrugModal = false;
      this.drugForm = { id: null, name: '', description: '', unit: '', price: 0 };
    },

    saveDrug() {
      if (!this.drugForm.name.trim()) {
        alert('Nama obat tidak boleh kosong');
        return;
      }

      if (this.drugMode === 'add') {
        this.drugForm.id = Math.max(...this.drugs.map(d => d.id), 0) + 1;
        this.drugs.push({ ...this.drugForm });
      } else {
        const index = this.drugs.findIndex(d => d.id === this.drugForm.id);
        if (index !== -1) {
          this.drugs[index] = { ...this.drugForm };
        }
      }

      this.closeDrugModal();
      alert('Data obat berhasil disimpan');
    },

    deleteDrug(drug) {
      this.deleteType = 'drug';
      this.deleteId = drug.id;
      this.showDeleteModal = true;
    },

    // Delete Confirmation
    confirmDelete() {
      if (this.deleteType === 'therapy') {
        this.therapies = this.therapies.filter(t => t.id !== this.deleteId);
      } else if (this.deleteType === 'drug') {
        this.drugs = this.drugs.filter(d => d.id !== this.deleteId);
      }

      this.closeDeleteModal();
      alert('Data berhasil dihapus');
    },

    closeDeleteModal() {
      this.showDeleteModal = false;
      this.deleteType = null;
      this.deleteId = null;
    },
  },
};
</script>

<style scoped>
.card {
  border: 0;
  box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

.table {
  font-size: 0.875rem;
}

.btn-sm {
  padding: 0.375rem 0.75rem;
  font-size: 0.75rem;
}

.modal {
  backdrop-filter: blur(5px);
}

.modal-content {
  border: 0;
  border-radius: 0.5rem;
  box-shadow: 0 5rem 15rem rgba(0, 0, 0, 0.3);
}

.form-control, .form-select {
  border: 1px solid #d2d6de;
  border-radius: 0.375rem;
  padding: 0.625rem 0.875rem;
  font-size: 0.875rem;
}

.form-control:focus, .form-select:focus {
  border-color: #80bdff;
  box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

/* DataTable DOM Styling */
.dt-length {
  margin-bottom: 1rem;
  padding: 0.75rem 0;
}

.dt-length label {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 0.875rem;
  font-weight: 500;
  color: #525f7f;
}

.dt-length select {
  padding: 0.375rem 0.5rem;
  border: 1px solid #d2d6de;
  border-radius: 0.375rem;
  background-color: #fff;
  color: #525f7f;
  font-size: 0.875rem;
  cursor: pointer;
  transition: all 0.3s ease;
}

.dt-length select:hover {
  border-color: #80bdff;
}

.dt-length select:focus {
  outline: none;
  border-color: #80bdff;
  box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.dt-search {
  margin-bottom: 1rem;
  padding: 0.75rem 0;
}

.dt-search label {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 0.875rem;
  font-weight: 500;
  color: #525f7f;
}

.dt-search input {
  padding: 0.375rem 0.75rem;
  border: 1px solid #d2d6de;
  border-radius: 0.375rem;
  background-color: #fff;
  color: #525f7f;
  font-size: 0.875rem;
  transition: all 0.3s ease;
}

.dt-search input:placeholder-shown {
  color: #b2bec3;
}

.dt-search input:hover {
  border-color: #80bdff;
  box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.1);
}

.dt-search input:focus {
  outline: none;
  border-color: #80bdff;
  box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.dt-info {
  margin-top: 1rem;
  padding: 0.75rem 0;
  font-size: 0.875rem;
  color: #525f7f;
  font-weight: 500;
}

.dt-paging {
  margin-top: 1rem;
  padding: 0.75rem 0;
  display: flex;
  justify-content: center;
}

.dt-paging .pagination {
  margin: 0;
  display: flex;
  gap: 0.25rem;
}

.dt-paging .pagination .page-link {
  padding: 0.375rem 0.75rem;
  font-size: 0.875rem;
  color: #525f7f;
  border: 1px solid #d2d6de;
  border-radius: 0.375rem;
  transition: all 0.3s ease;
  background-color: #fff;
}

.dt-paging .pagination .page-link:hover {
  color: #fff;
  background-color: #80bdff;
  border-color: #80bdff;
}

.dt-paging .pagination .page-item.active .page-link {
  background-color: #667eea;
  border-color: #667eea;
  color: #fff;
  font-weight: 600;
}

.dt-paging .pagination .page-item.disabled .page-link {
  color: #b2bec3;
  background-color: #f8f9fa;
  cursor: not-allowed;
  opacity: 0.5;
}

.dt-container {
  width: 100%;
}

/* Wrapper styling for DataTable controls */
.dt-container .dataTables_wrapper {
  padding: 0.75rem;
}

.dt-container .dataTables_top {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 1rem;
  margin-bottom: 1rem;
  padding-bottom: 1rem;
  border-bottom: 2px solid #f0f0f0;
}

.dt-container .dataTables_bottom {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 1rem;
  margin-top: 1rem;
  padding-top: 1rem;
  border-top: 2px solid #f0f0f0;
}
</style>
