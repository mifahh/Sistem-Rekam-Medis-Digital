<template>
  <body class="g-sidenavbar-show bg-gray-100">
    <div class="min-height-300 bg-primary position-absolute w-100"></div>
    <AdminDesktopNav></AdminDesktopNav>
    <AdminMobileNav v-if="showAside == true"></AdminMobileNav>
    <div class="main-content position-relative border-radius-lg ">
      <!-- Navbar -->
      <AdminTopNav @toggle-aside="showAside = $event"></AdminTopNav>
      <!-- End Navbar -->
      <div class="container-fluid">
        <div class="page-header min-height-300 border-radius-xl mt-4"
          style="background-image: url('argon/assets/img/curved-images/curved0.jpg'); background-position-y: 50%;">
          <span class="mask bg-gradient-primary opacity-6"></span>
        </div>
        <div class="card card-body blur shadow-blur mx-4 mt-n6 overflow-hidden">
          <div class="row gx-4">
            <div class="col-auto">
              <div class="avatar avatar-xl position-relative">
                <img src="argon/assets/img/bruce-mars.jpg" alt="profile_image" class="w-100 border-radius-lg shadow-sm">
              </div>
            </div>
            <div class="col-auto my-auto">
              <div class="h-100">
                <h5 class="mb-1">{{ profileData.fullName || 'Nama Pengguna' }}</h5>
                <p class="mb-0 font-weight-bold text-sm">{{ currentRole === 'staff' ? 'Staff' : 'Dokter' }}</p>
              </div>
            </div>
          </div>
        </div>
        <div class="row mt-4">
          <div class="col-lg-8 mx-auto">
            <!-- Card Nama Lengkap dan Nomor Telepon -->
            <div class="card mb-4">
              <div class="card-header pb-0 pt-3">
                <div class="d-flex justify-content-between align-items-center">
                  <h6 class="mb-0">Informasi Kontak</h6>
                  <button v-if="!editingContacts" @click="editingContacts = true" class="btn btn-sm btn-info">
                    <i class="fa fa-edit"></i> Edit
                  </button>
                  <div v-else class="btn-group btn-group-sm">
                    <button @click="saveContacts" class="btn btn-success">
                      <i class="fa fa-save"></i> Simpan
                    </button>
                    <button @click="cancelEditContacts" class="btn btn-secondary">
                      <i class="fa fa-times"></i> Batal
                    </button>
                  </div>
                </div>
              </div>
              <div class="card-body pt-2">
                <!-- View Mode -->
                <div v-if="!editingContacts">
                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <p class="text-muted text-sm mb-1">Nama Lengkap</p>
                      <p class="h6 mb-0">{{ profileData.fullName || 'Belum diatur' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                      <p class="text-muted text-sm mb-1">Nomor Telepon / WA</p>
                      <p class="h6 mb-0">{{ profileData.phone || 'Belum diatur' }}</p>
                    </div>
                  </div>
                </div>

                <!-- Edit Mode -->
                <div v-else>
                  <form @submit.prevent="saveContacts">
                    <div class="row">
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input v-model="formData.fullName" type="text" class="form-control" placeholder="Masukkan nama lengkap">
                      </div>
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Nomor Telepon / WA</label>
                        <input v-model="formData.phone" type="text" class="form-control" placeholder="Masukkan nomor telepon">
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>

            <!-- Card Email dan Status Verifikasi -->
            <div class="card mb-4">
              <div class="card-header pb-0 pt-3">
                <div class="d-flex justify-content-between align-items-center">
                  <h6 class="mb-0">Email</h6>
                  <button v-if="!editingEmail" @click="editingEmail = true" class="btn btn-sm btn-info">
                    <i class="fa fa-edit"></i> Ubah
                  </button>
                  <div v-else class="btn-group btn-group-sm">
                    <button @click="saveEmail" class="btn btn-success">
                      <i class="fa fa-save"></i> Simpan
                    </button>
                    <button @click="cancelEditEmail" class="btn btn-secondary">
                      <i class="fa fa-times"></i> Batal
                    </button>
                  </div>
                </div>
              </div>
              <div class="card-body pt-2">
                <!-- View Mode -->
                <div v-if="!editingEmail">
                  <div class="row align-items-center">
                    <div class="col-md-8 mb-3">
                      <p class="text-muted text-sm mb-1">Email</p>
                      <p class="h6 mb-0">{{ profileData.email || 'Belum diatur' }}</p>
                    </div>
                    <div class="col-md-4 mb-3 text-end">
                      <span v-if="profileData.emailVerified" class="badge bg-success">
                        <i class="fa fa-check"></i> Terverifikasi
                      </span>
                      <span v-else class="badge bg-warning">
                        <i class="fa fa-exclamation-circle"></i> Belum Terverifikasi
                      </span>
                    </div>
                  </div>
                </div>

                <!-- Edit Mode -->
                <div v-else>
                  <form @submit.prevent="saveEmail">
                    <div class="row">
                      <div class="col-md-8 mb-3">
                        <label class="form-label">Email Baru</label>
                        <input v-model="formData.email" type="email" class="form-control" placeholder="Masukkan email baru">
                        <small class="text-muted d-block mt-2">
                          Link verifikasi akan dikirim ke email baru Anda
                        </small>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>

            <!-- Card Ubah Password -->
            <div class="card mb-4">
              <div class="card-header pb-0 pt-3">
                <div class="d-flex justify-content-between align-items-center">
                  <h6 class="mb-0">Password</h6>
                  <button @click="resetPasswordClick" class="btn btn-sm btn-info">
                    <i class="fa fa-key"></i> Ubah Password
                  </button>
                </div>
              </div>
              <div class="card-body pt-2">
                <!-- Message -->
                <div v-if="showPasswordResetMessage" class="alert alert-success alert-dismissible fade show" role="alert">
                  <i class="fa fa-check-circle"></i>
                  <strong>Berhasil!</strong> Link reset password telah dikirim ke email Anda. Silakan periksa inbox email Anda.
                  <button type="button" class="btn-close" @click="showPasswordResetMessage = false"></button>
                </div>

                <!-- Default Content -->
                <div v-if="!showPasswordResetMessage">
                  <p class="text-muted text-sm mb-3">
                    <i class="fa fa-info-circle"></i>
                    Untuk keamanan akun Anda, pastikan password yang digunakan kuat dan sulit ditebak.
                  </p>
                  <p class="text-muted text-sm mb-0">
                    <i class="fa fa-lock"></i>
                    Password terakhir diubah: <strong>{{ profileData.lastPasswordChange || 'Belum pernah diubah' }}</strong>
                  </p>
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
      currentRole: 'staff', // default role
      editingContacts: false,
      editingEmail: false,
      showPasswordResetMessage: false,

      profileData: {
        fullName: 'Alec Thompson',
        phone: '08123456789',
        email: 'alec.thompson@example.com',
        emailVerified: true,
        lastPasswordChange: '10 Desember 2024',
      },

      formData: {
        fullName: '',
        phone: '',
        email: '',
      },

      // Backup untuk cancel
      backupProfileData: {},
    };
  },

  mounted() {
    document.title = 'Profile - Intelligent system';
    // Set default role dari localStorage atau props
    this.currentRole = localStorage.getItem('userRole') || 'staff';
    // Initialize backup
    this.backupProfileData = { ...this.profileData };
  },

  methods: {
    // Contacts Methods
    editContacts() {
      this.formData.fullName = this.profileData.fullName;
      this.formData.phone = this.profileData.phone;
    },

    saveContacts() {
      // Validasi
      if (!this.formData.fullName.trim() || !this.formData.phone.trim()) {
        alert('Nama lengkap dan nomor telepon tidak boleh kosong');
        return;
      }

      // Update profileData
      this.profileData.fullName = this.formData.fullName;
      this.profileData.phone = this.formData.phone;

      // Call API here
      // await axios.put('/api/profile/contacts', this.formData);

      this.editingContacts = false;
      alert('Data kontak berhasil diubah');
    },

    cancelEditContacts() {
      this.editingContacts = false;
      this.formData = { ...this.formData };
    },

    // Email Methods
    saveEmail() {
      // Validasi
      if (!this.formData.email.trim()) {
        alert('Email tidak boleh kosong');
        return;
      }

      // Validasi email format
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(this.formData.email)) {
        alert('Format email tidak valid');
        return;
      }

      // Update profileData
      this.profileData.email = this.formData.email;
      this.profileData.emailVerified = false; // Reset verifikasi saat email diubah

      // Call API here
      // await axios.put('/api/profile/email', { email: this.formData.email });

      this.editingEmail = false;
      alert('Email berhasil diubah. Silakan cek email Anda untuk verifikasi');
    },

    cancelEditEmail() {
      this.editingEmail = false;
      this.formData.email = '';
    },

    // Password Methods
    resetPasswordClick() {
      // Call API to send reset password email
      // await axios.post('/api/profile/reset-password-request');

      this.showPasswordResetMessage = true;

      // Hide message setelah 5 detik
      setTimeout(() => {
        this.showPasswordResetMessage = false;
      }, 5000);
    }
  },
};
</script>

<style scoped>
.card {
  border: 0;
  box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
  border-radius: 0.5rem;
}

.card-header {
  background-color: #f7f8f9;
  border-bottom: 1px solid #e3e6f0;
  padding: 1rem 1.5rem;
}

.card-body {
  padding: 1.5rem;
}

.form-label {
  font-weight: 600;
  font-size: 0.875rem;
  margin-bottom: 0.5rem;
  color: #32325d;
}

.form-control {
  padding: 0.625rem 0.875rem;
  font-size: 0.875rem;
  border-radius: 0.375rem;
  border: 1px solid #d2d6de;
}

.form-control:focus {
  border-color: #80bdff;
  box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.btn-sm {
  padding: 0.375rem 0.75rem;
  font-size: 0.75rem;
}

.btn-info {
  background-color: #11cdef;
  border-color: #11cdef;
  color: white;
}

.btn-info:hover {
  background-color: #0da5c0;
  border-color: #0da5c0;
}

.btn-success {
  background-color: #2dce89;
  border-color: #2dce89;
  color: white;
}

.btn-success:hover {
  background-color: #1fa471;
  border-color: #1fa471;
}

.btn-secondary {
  background-color: #6c757d;
  border-color: #6c757d;
  color: white;
}

.btn-secondary:hover {
  background-color: #5a6268;
  border-color: #5a6268;
}

.badge {
  padding: 0.5rem 0.75rem;
  font-size: 0.75rem;
  font-weight: 600;
}

.alert {
  border: 0;
  border-radius: 0.375rem;
  padding: 1rem 1.5rem;
}

.alert-success {
  background-color: #d4edda;
  color: #155724;
  border-color: #c3e6cb;
}

.text-muted {
  color: #8898aa !important;
}

h6 {
  font-size: 0.875rem;
  font-weight: 600;
  color: #32325d;
}

.h6 {
  font-size: 1rem;
  font-weight: 500;
  color: #32325d;
}

.avatar {
  width: 80px;
  height: 80px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.avatar img {
  border-radius: 0.5rem;
  object-fit: cover;
}
</style>

