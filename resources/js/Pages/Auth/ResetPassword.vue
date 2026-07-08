<template>
  <body class="">
    <main class="main-content  mt-0">
      <div class="page-header align-items-start min-vh-50 pt-5 pb-11 m-3 border-radius-lg"
        style="background-image: url('/assets/images/doctor/img1.jpg'); background-position: top;">
        <span class="mask bg-gradient-dark opacity-6"></span>
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-5 text-center mx-auto">
              <img src="/assets/images/about/K-One Animal Care Logo.png" class="rounded-circle w-40 h-auto" alt="logo">
            </div>
          </div>
        </div>
      </div>
      <div class="container">
        <div class="row mt-lg-n10 mt-md-n11 mt-n10 justify-content-center">
          <div class="col-xl-4 col-lg-5 col-md-7 mx-auto">
            <div class="card z-index-0">
              <div class="card-header text-center pt-4">
                <i class="fa fa-lock" style="font-size: 48px;"></i>
                <h5>Reset Password</h5>
                <p class="mb-0">Masukkan password baru serta konfirmasi password</p>
              </div>

              <div v-if="hasSuccess" class="card-body text-center pt-4">
                <i class="fa fa-check-circle m-4" style="font-size: 48px; color: green;"></i>
                <h5>Password berhasil direset</h5>
                <p class="mb-0">Silakan kembali ke halaman login untuk masuk dengan password baru Anda.</p>
                <div class="text-center mt-4">
                  <Link :href="route('login')" class="btn bg-gradient-dark w-100 my-4 mb-2">
                    Kembali ke Login
                  </Link>
                </div>
              </div>

              <div v-else class="card-body">
                <Alert
                  type="danger"
                  :message="$page.props.flash.error"
                  @close="$page.props.flash.error = null"
                />

                <Alert
                  type="danger"
                  :errors="$page.props.errors"
                  @close="$page.props.errors.error = null"
                />

                <form @submit.prevent="handleSubmit" role="form">
                  <input type="hidden" v-model="form.token" />
                  <input type="hidden" v-model="form.email" />

                  <div class="mb-3">
                    <div class="input-group">
                      <input
                        id="password"
                        v-model="form.password"
                        type="password"
                        class="form-control"
                        :class="{ 'is-invalid': errors.password }"
                        placeholder="Password baru"
                        aria-label="Password"
                        autocomplete="new-password">
                        <button @click="togglePasswordVisibility" class="btn btn-outline-secondary" type="button" id="togglePassword">
                          <i class="fa fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                    <div v-if="errors.password" class="invalid-feedback d-block">
                      {{ errors.password }}
                    </div>
                  </div>

                  <div class="mb-3">
                    <div class="input-group">
                      <input
                        id="confirmPassword"
                        v-model="form.password_confirmation"
                        type="password"
                        class="form-control"
                        :class="{ 'is-invalid': errors.password_confirmation }"
                        placeholder="Konfirmasi password"
                        aria-label="Confirm Password"
                        autocomplete="new-password">
                        <button @click="toggleConfirmPasswordVisibility" class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                          <i class="fa fa-eye" id="toggleConfirmIcon"></i>
                        </button>
                    </div>
                    <div v-if="errors.password_confirmation" class="invalid-feedback d-block">
                      {{ errors.password_confirmation }}
                    </div>
                  </div>

                  <div class="text-center">
                    <button type="submit" :disabled="isLoading" class="btn bg-gradient-dark w-100 my-4 mb-2">
                      <span v-if="!isLoading">Reset Password</span>
                      <span v-else>
                        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                        Loading...
                      </span>
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </body>
</template>

<script setup>
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { ref, computed, onMounted } from 'vue';
import Alert from '@/Components/Alert.vue';

const page = usePage();
const isLoading = ref(false);

const form = useForm({
  token: page.props.token || '',
  email: page.props.email || '',
  password: '',
  password_confirmation: '',
});

const errors = computed(() => form.errors);
const hasSuccess = computed(() => !!page.props.flash?.status);

const handleSubmit = () => {
  isLoading.value = true;

  form.post(route('password.store'), {
    onError: () => {
      isLoading.value = false;
    },
    onSuccess: () => {
      isLoading.value = false;
    },
    onFinish: () => {
      isLoading.value = false;
    },
  });
};

const togglePasswordVisibility = () => {
  const passwordInput = document.getElementById('password');
  const toggleIcon = document.getElementById('toggleIcon');
  if (passwordInput.type === 'password') {
    passwordInput.type = 'text';
    toggleIcon.classList.remove('fa-eye');
    toggleIcon.classList.add('fa-eye-slash');
  } else {
    passwordInput.type = 'password';
    toggleIcon.classList.remove('fa-eye-slash');
    toggleIcon.classList.add('fa-eye');
  }
};

const toggleConfirmPasswordVisibility = () => {
  const confirmPasswordInput = document.getElementById('confirmPassword');
  const toggleConfirmIcon = document.getElementById('toggleConfirmIcon');
  if (confirmPasswordInput.type === 'password') {
    confirmPasswordInput.type = 'text';
    toggleConfirmIcon.classList.remove('fa-eye');
    toggleConfirmIcon.classList.add('fa-eye-slash');
  } else {
    confirmPasswordInput.type = 'password';
    toggleConfirmIcon.classList.remove('fa-eye-slash');
    toggleConfirmIcon.classList.add('fa-eye');
  }
};

onMounted(() => {
  document.title = 'Reset Password - K-One Animal Care';
});
</script>

<style scoped>
.input-group .form-control {
  border-left: 0;
  height: calc(1.5em + 1.2rem + 2px);
}
</style>
