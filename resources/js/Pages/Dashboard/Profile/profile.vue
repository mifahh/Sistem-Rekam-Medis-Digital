<template>
  <div class="page-header min-height-300 border-radius-xl mt-4"
    style="background-image: url('argon/assets/img/curved-images/curved0.jpg'); background-position-y: 50%;">
    <span class="mask bg-gradient-primary opacity-6"></span>
  </div>
  <div class="card card-body blur shadow-blur mx-4 mt-n6 overflow-hidden">
    <div class="row gx-4 justify-content-between">
      <div class="d-flex col-auto align-items-center">
        <div class="avatar avatar-xl position-relative">
          <img src="" alt="profile_image" class="w-100 border-radius-lg shadow-sm" @error="e => e.target.src = '/assets/images/profile/User-Profile.jpg'">
        </div>
        <div class="col-auto my-auto">
          <div class="h-100">
            <h5 class="mb-1">{{ $page.props.auth.user.nama_lengkap || 'Nama Pengguna' }}</h5>
            <p class="mb-0 font-weight-bold text-sm">{{ $page.props.auth.user.role }}</p>
          </div>
        </div>
      </div>
      <div class="col-auto">
        <p class="mb-0 text-muted text-xs mt-2" v-if="$page.props.auth.user.updated_at">
          <i class="fa fa-clock"></i> Terakhir diperbarui: {{ formatDate($page.props.auth.user.updated_at) }}
        </p>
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
                <p class="h6 mb-0">{{ $page.props.auth.user.nama_lengkap || 'Belum diatur' }}</p>
              </div>
              <div class="col-md-6 mb-3">
                <p class="text-muted text-sm mb-1">Nomor Telepon / WA</p>
                <p class="h6 mb-0">{{ $page.props.auth.user.nomor_telepon || 'Belum diatur' }}</p>
              </div>
            </div>
          </div>

          <!-- Edit Mode -->
          <div v-else>
            <form @submit.prevent="saveContacts">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                  <input id="nama_lengkap" v-model="contactsForm.nama_lengkap" type="text" class="form-control" :class="{ 'is-invalid': contactsErrors.nama_lengkap }" placeholder="Masukkan nama lengkap" autocomplete="name">
                  <div v-if="contactsErrors.nama_lengkap" class="invalid-feedback d-block">
                    {{ contactsErrors.nama_lengkap }}
                  </div>
                </div>
                <div class="col-md-6 mb-3">
                  <label for="nomor_telepon" class="form-label">Nomor Telepon / WA</label>
                  <input id="nomor_telepon" v-model="contactsForm.nomor_telepon" type="tel" placeholder="0812xxxxxxxx"  class="form-control" :class="{ 'is-invalid': contactsErrors.nomor_telepon }" autocomplete="tel-national">
                  <div v-if="contactsErrors.nomor_telepon" class="invalid-feedback d-block">
                    {{ contactsErrors.nomor_telepon }}
                  </div>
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
          <!-- Verification Email Message -->
          <Alert
            v-if="showEmailVerificationMessage"
            :type="$page.props.errors ? 'danger' : 'success'"
            :message="$page.props.errors || 'Link verifikasi email telah dikirim. Silakan periksa inbox email Anda.'"
            :status-indicator="true"
            @close="showEmailVerificationMessage = false"
          />
          <!-- <div v-if="showEmailVerificationMessage" class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            <i class="fa fa-check-circle"></i>
            <strong>Berhasil!</strong> Link verifikasi email telah dikirim. Silakan periksa inbox email Anda.
            <button type="button" class="btn-close" @click="showEmailVerificationMessage = false"></button>
          </div> -->

          <!-- View Mode -->
          <div v-if="!editingEmail">
            <div class="row align-items-center">
              <div class="col-md-8 mb-3">
                <p class="text-muted text-sm mb-1">Email</p>
                <p class="h6 mb-0">{{ $page.props.auth.user.email || 'Belum diatur' }}</p>
              </div>
              <div class="col-md-4 mb-3 text-end">
                <span v-if="$page.props.auth.user.email_verified_at" class="badge bg-success">
                  <i class="fa fa-check"></i> Terverifikasi
                </span>
                <span v-else class="badge bg-warning">
                  <i class="fa fa-exclamation-circle"></i> Belum Terverifikasi
                </span>
                <button v-if="!$page.props.auth.user.email_verified_at" @click="sendVerificationEmail" class="btn btn-sm btn-info mt-2 mb-0">
                  <i class="fa fa-envelope"></i> Kirim Link Verifikasi
                </button>
              </div>
            </div>
          </div>

          <!-- Edit Mode -->
          <div v-else>
            <form @submit.prevent="saveEmail">
              <div class="row">
                <div class="col-md-8 mb-3">
                  <label for="email" class="form-label">Email Baru</label>
                  <input id="email" v-model="emailForm.email" type="email" class="form-control" :class="{ 'is-invalid': emailErrors.email }" placeholder="Masukkan email baru" autocomplete="email">
                  <div v-if="emailErrors.email" class="invalid-feedback d-block">
                    {{ emailErrors.email }}
                  </div>
                  <label for="current_password" class="form-label">Password</label>
                  <input id="current_password" v-model="emailForm.current_password" type="password" class="form-control" :class="{ 'is-invalid': emailErrors.current_password }" placeholder="Masukkan password">
                  <div v-if="emailErrors.current_password" class="invalid-feedback d-block">
                    {{ emailErrors.current_password }}
                  </div>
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
          <Alert
            v-if="showPasswordResetMessage"
            :type="$page.props.errors ? 'danger' : 'success'"
            :message="$page.props.errors || 'Link reset password telah dikirim. Silakan periksa inbox email Anda.'"
            :status-indicator="true"
            @close="showPasswordResetMessage = false"
          />

          <!-- Default Content -->
          <div v-if="!showPasswordResetMessage">
            <p class="text-muted text-sm mb-3">
              <i class="fa fa-info-circle"></i>
              Untuk keamanan akun Anda, pastikan password yang digunakan kuat dan sulit ditebak.
            </p>
          </div>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup>
import Alert from '@/Components/Alert.vue'
import Layout from '@/Layouts/Layout.vue'
import { ref, reactive, onMounted, computed } from 'vue'
import { usePage, useForm, router } from '@inertiajs/vue3'

defineOptions({ layout: Layout })

// Format date utility
function formatDate(date) {
  if (!date) return ''
  const options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' }
  return new Date(date).toLocaleDateString('id-ID', options)
}

// State
const page = usePage()
const editingContacts = ref(false)
const editingEmail = ref(false)
const showPasswordResetMessage = ref(false)
const showEmailVerificationMessage = ref(false)

const contactsForm = useForm({
  nama_lengkap: page.props.auth.user.nama_lengkap,
  nomor_telepon: page.props.auth.user.nomor_telepon,
});
const contactsErrors = computed(() => contactsForm.errors);

const emailForm = useForm({
  email: '',
  current_password:'',
});
const emailErrors = computed(() => emailForm.errors);

function validateContactForm() {
  const regex = /^08[0-9]{10,13}$/
  let isValid = true

  // Validasi nama
  if (!contactsForm.nama_lengkap?.trim()) {
    contactsForm.errors.nama_lengkap = 'Nama lengkap tidak boleh kosong.'
    isValid = false
  } else {
    contactsForm.errors.nama_lengkap = ''
  }

  // Validasi nomor telepon
  if (!contactsForm.nomor_telepon?.trim()) {
    contactsForm.errors.nomor_telepon = 'Nomor telepon tidak boleh kosong.'
    isValid = false
  } else if (!regex.test(contactsForm.nomor_telepon)) {
    contactsForm.errors.nomor_telepon = 'Nomor telepon harus 10–13 digit angka dan dimulai dengan 08'
    isValid = false
  } else {
    contactsForm.errors.nomor_telepon = ''
  }

  return isValid
}

function validateEmailForm() {
  let isValid = true

  // Validasi nama
  if (!emailForm.email?.trim()) {
    emailForm.errors.email = 'Email tidak boleh kosong.'
    isValid = false
  } else {
    emailForm.errors.email = ''
  }

  // Validasi nomor telepon
  if (!emailForm.current_password?.trim()) {
    emailForm.errors.current_password = 'Password tidak boleh kosong.'
    isValid = false
  } else {
    emailForm.errors.current_password = ''
  }

  return isValid
}


function saveContacts() {
  if(!validateContactForm()) {
    return
  }

  contactsForm.patch(route('profile.update'), {
    preserveScroll: true,
    onError: (error) => {
        editingContacts.value = true
    },
    onSuccess: () => {
        editingContacts.value = false
    },
  });
}

function cancelEditContacts() {
  editingContacts.value = false
  contactsForm.reset();
}

function saveEmail() {
  if(!validateEmailForm()) {
    return
  }

  emailForm.patch(route('profile.update'), {
    preserveScroll: true,
    onError: (error) => {
        editingEmail.value = true
    },
    onSuccess: () => {
        emailForm.reset()
        editingEmail.value = false
    },
  });
}

function cancelEditEmail() {
  editingEmail.value = false
  emailForm.reset()
}

function sendVerificationEmail() {
  router.post(route('email/verification-notification'), {}, {
    preserveScroll: true,
    onSuccess: () => {
      showEmailVerificationMessage.value = true
      setTimeout(() => {
        showEmailVerificationMessage.value = false
      }, 5000)
    },
    onError: () => {
      alert('Gagal mengirim link verifikasi. Silakan coba lagi.')
    }
  })
}

function resetPasswordClick() {
  router.post(route('password.email.authenticated'), {}, {
    preserveScroll: true,
    onSuccess: () => {
        showPasswordResetMessage.value = true

        setTimeout(() => {
          showPasswordResetMessage.value = false
        }, 5000)
    },
    onError: () => {
        showPasswordResetMessage.value = true

        setTimeout(() => {
          showPasswordResetMessage.value = false
        }, 5000)    }
  })
}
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

