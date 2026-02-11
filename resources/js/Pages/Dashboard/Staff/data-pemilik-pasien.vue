<template>
  <body class="g-sidenavbar-show bg-gray-100">
    <div class="min-height-300 bg-primary position-absolute w-100"></div>
    <AdminDesktopNav></AdminDesktopNav>
    <AdminMobileNav v-if="showAside == true"></AdminMobileNav>
    <main class="main-content position-relative border-radius-lg ">
      <!-- Navbar -->
      <AdminTopNav @toggle-aside="showAside = $event"></AdminTopNav>
      <!-- End Navbar -->
      <div class="container-fluid py-4">
        <!-- Tabel Pemilik -->
        <div class="row">
          <div class="col-12">
            <div class="card mb-4">
              <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                <h6>Tabel Pemilik</h6>
                <!-- <button @click="openAddOwnerModal" class="btn btn-sm btn-primary">
                  <i class="fa fa-plus"></i> Tambah Pemilik
                </button> -->
              </div>
              <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-3">
                  <DataTableVue :data="owners" :columns="ownerColumns" :options="ownerOptions" class="table table-striped align-items-center mb-0"></DataTableVue>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Tabel Hewan/Pasien -->
        <div class="row">
          <div class="col-12">
            <div class="card mb-4">
              <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                <h6>Tabel Hewan (Pasien)</h6>
                <!-- <button @click="openAddAnimalModal" class="btn btn-sm btn-primary">
                  <i class="fa fa-plus"></i> Tambah Hewan
                </button> -->
              </div>
              <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-3">
                  <DataTableVue :data="animals" :columns="animalColumns" :options="animalOptions" class="table table-striped align-items-center mb-0"></DataTableVue>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>

    <!-- Modal Pemilik -->
    <div class="modal fade" :class="{ show: showOwnerModal }" :style="{ display: showOwnerModal ? 'block' : 'none' }" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">{{ ownerMode === 'add' ? 'Tambah Pemilik' : 'Edit Pemilik' }}</h5>
            <button type="button" class="btn-close" @click="closeOwnerModal"></button>
          </div>
          <div class="modal-body">
            <form>
              <div class="mb-3">
                <label class="form-label">Nama Pemilik</label>
                <input v-model="ownerForm.name" type="text" class="form-control" placeholder="Masukkan nama pemilik">
              </div>
              <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea v-model="ownerForm.address" class="form-control" rows="3" placeholder="Masukkan alamat"></textarea>
              </div>
              <div class="mb-3">
                <label class="form-label">No. Telepon/WhatsApp</label>
                <input v-model="ownerForm.phone" type="text" class="form-control" placeholder="Masukkan nomor telepon">
              </div>
            </form>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="closeOwnerModal">Batal</button>
            <button type="button" class="btn btn-primary" @click="saveOwner">Simpan</button>
          </div>
        </div>
      </div>
    </div>
    <div v-if="showOwnerModal" class="modal-backdrop fade show"></div>

    <!-- Modal Hewan -->
    <div class="modal fade" :class="{ show: showAnimalModal }" :style="{ display: showAnimalModal ? 'block' : 'none' }" tabindex="-1">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">{{ animalMode === 'add' ? 'Tambah Hewan' : 'Edit Hewan' }}</h5>
            <button type="button" class="btn-close" @click="closeAnimalModal"></button>
          </div>
          <div class="modal-body">
            <form>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Nama Pemilik</label>
                  <select v-model="animalForm.ownerName" class="form-control">
                    <option value="">Pilih Pemilik</option>
                    <option v-for="owner in owners" :key="owner.id" :value="owner.name">{{ owner.name }}</option>
                  </select>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Nama Hewan</label>
                  <input v-model="animalForm.name" type="text" class="form-control" placeholder="Masukkan nama hewan">
                </div>
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Jenis Hewan</label>
                  <input v-model="animalForm.species" type="text" class="form-control" placeholder="Contoh: Kucing, Anjing">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Jenis Kelamin</label>
                  <select v-model="animalForm.gender" class="form-control">
                    <option value="">Pilih Jenis Kelamin</option>
                    <option value="Jantan">Jantan</option>
                    <option value="Betina">Betina</option>
                  </select>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Warna Bulu/Kulit</label>
                  <input v-model="animalForm.color" type="text" class="form-control" placeholder="Masukkan warna">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Usia</label>
                  <input v-model="animalForm.age" type="text" class="form-control" placeholder="Contoh: 2 tahun">
                </div>
              </div>
            </form>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="closeAnimalModal">Batal</button>
            <button type="button" class="btn btn-primary" @click="saveAnimal">Simpan</button>
          </div>
        </div>
      </div>
    </div>
    <div v-if="showAnimalModal" class="modal-backdrop fade show"></div>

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
import 'datatables.net-bs5/css/dataTables.bootstrap5.css';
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
      showOwnerModal: false,
      showAnimalModal: false,
      showDeleteModal: false,
      ownerMode: 'add',
      animalMode: 'add',
      deleteType: null, // 'owner' atau 'animal'
      deleteId: null,
      ownerColumns: [
        { data: 'name', title: 'Nama Pemilik' },
        { data: 'address', title: 'Alamat' },
        { data: 'phone', title: 'No. Telepon/WhatsApp' },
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
      ownerOptions: {
        columnDefs: [{ targets: -1, orderable: false }],
        language: {
          search: 'Cari:',
          lengthMenu: 'Tampilkan _MENU_ data',
          info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
          infoEmpty: 'Tidak ada data',
        }
      },
      animalColumns: [
        { data: 'ownerName', title: 'Nama Pemilik' },
        { data: 'name', title: 'Nama Hewan' },
        { data: 'species', title: 'Jenis Hewan' },
        { data: 'gender', title: 'Jenis Kelamin' },
        { data: 'color', title: 'Warna Bulu/Kulit' },
        { data: 'age', title: 'Usia' },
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
      animalOptions: {
        columnDefs: [{ targets: -1, orderable: false }],
        language: {
          search: 'Cari:',
          lengthMenu: 'Tampilkan _MENU_ data',
          info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
          infoEmpty: 'Tidak ada data',
        }
      },

      owners: [
        { id: 1, name: 'Budi Santoso', address: 'Jl. Merdeka No. 123', phone: '08123456789' },
        { id: 2, name: 'Siti Rahayu', address: 'Jl. Ahmad Yani No. 456', phone: '08987654321' },
        { id: 3, name: 'Ahmad Wijaya', address: 'Jl. Sudirman No. 789', phone: '08765432109' },
      ],

      animals: [
        { id: 1, ownerName: 'Budi Santoso', name: 'Fluffy', species: 'Kucing', gender: 'Betina', color: 'Putih', age: '2 tahun' },
        { id: 2, ownerName: 'Siti Rahayu', name: 'Max', species: 'Anjing', gender: 'Jantan', color: 'Coklat', age: '3 tahun' },
        { id: 3, ownerName: 'Ahmad Wijaya', name: 'Tweety', species: 'Burung', gender: 'Betina', color: 'Kuning', age: '1 tahun' },
      ],

      ownerForm: {
        id: null,
        name: '',
        address: '',
        phone: '',
      },

      animalForm: {
        id: null,
        ownerName: '',
        name: '',
        species: '',
        gender: '',
        color: '',
        age: '',
      },
    };
  },

  mounted() {
    document.title = 'Data Pemilik dan Pasien - Intelligent system';
  },

  methods: {
    // Owner Methods
    openAddOwnerModal() {
      this.ownerMode = 'add';
      this.ownerForm = { id: null, name: '', address: '', phone: '' };
      this.showOwnerModal = true;
    },

    editOwner(owner) {
      this.ownerMode = 'edit';
      this.ownerForm = { ...owner };
      this.showOwnerModal = true;
    },

    closeOwnerModal() {
      this.showOwnerModal = false;
      this.ownerForm = { id: null, name: '', address: '', phone: '' };
    },

    saveOwner() {
      if (!this.ownerForm.name.trim()) {
        alert('Nama pemilik tidak boleh kosong');
        return;
      }

      if (this.ownerMode === 'add') {
        this.ownerForm.id = Math.max(...this.owners.map(o => o.id), 0) + 1;
        this.owners.push({ ...this.ownerForm });
      } else {
        const index = this.owners.findIndex(o => o.id === this.ownerForm.id);
        if (index !== -1) {
          this.owners[index] = { ...this.ownerForm };
        }
      }

      this.closeOwnerModal();
      alert('Data pemilik berhasil disimpan');
    },

    deleteOwner(owner) {
      this.deleteType = 'owner';
      this.deleteId = owner.id;
      this.showDeleteModal = true;
    },

    // Animal Methods
    openAddAnimalModal() {
      this.animalMode = 'add';
      this.animalForm = { id: null, ownerName: '', name: '', species: '', gender: '', color: '', age: '' };
      this.showAnimalModal = true;
    },

    editAnimal(animal) {
      this.animalMode = 'edit';
      this.animalForm = { ...animal };
      this.showAnimalModal = true;
    },

    closeAnimalModal() {
      this.showAnimalModal = false;
      this.animalForm = { id: null, ownerName: '', name: '', species: '', gender: '', color: '', age: '' };
    },

    saveAnimal() {
      if (!this.animalForm.name.trim()) {
        alert('Nama hewan tidak boleh kosong');
        return;
      }

      if (this.animalMode === 'add') {
        this.animalForm.id = Math.max(...this.animals.map(a => a.id), 0) + 1;
        this.animals.push({ ...this.animalForm });
      } else {
        const index = this.animals.findIndex(a => a.id === this.animalForm.id);
        if (index !== -1) {
          this.animals[index] = { ...this.animalForm };
        }
      }

      this.closeAnimalModal();
      alert('Data hewan berhasil disimpan');
    },

    deleteAnimal(animal) {
      this.deleteType = 'animal';
      this.deleteId = animal.id;
      this.showDeleteModal = true;
    },

    // Delete Confirmation
    confirmDelete() {
      if (this.deleteType === 'owner') {
        this.owners = this.owners.filter(o => o.id !== this.deleteId);
      } else if (this.deleteType === 'animal') {
        this.animals = this.animals.filter(a => a.id !== this.deleteId);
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
</style>
