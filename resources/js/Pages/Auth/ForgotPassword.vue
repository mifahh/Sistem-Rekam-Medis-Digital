<template>
  <body class="">
    <main class="main-content  mt-0">
      <div class="page-header align-items-start min-vh-50 pt-5 pb-11 m-3 border-radius-lg"
        style="background-image: url('assets/images/doctor/img1.jpg'); background-position: top;">
        <span class="mask bg-gradient-dark opacity-6"></span>
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-5 text-center mx-auto">
              <img src="assets/images/about/K-One Animal Care Logo.png" class="rounded-circle w-40 h-auto" alt="logo">
              <!-- <h1 class="text-white mb-2 mt-5">K-One Animal Care</h1>
              <p class="text-lead text-white">Use these awesome forms to login or create new account in your project for
                free.</p> -->
            </div>
          </div>
        </div>
      </div>
      <div class="container">
        <div class="row mt-lg-n10 mt-md-n11 mt-n10 justify-content-center">
          <div class="col-xl-4 col-lg-5 col-md-7 mx-auto">
            <div class="card z-index-0">
              <div class="card-header text-center pt-4">
                <i class="fa fa-envelope" style="font-size: 48px;"></i>
                <h5>Forgot Password</h5>
                <p class="mb-0">Masukkan email yang akan dikirimkan link reset password</p>
              </div>
              <div class="card-body">
                    <Alert
                      type="success"
                      :message="$page.props.flash.success"
                      @close="$page.props.flash.success = null"
                    />

                    <Alert
                      type="danger"
                      :message="$page.props.flash.error"
                      @close="$page.props.flash.error = null"
                    />

                    <!-- Akan menampilkan errors.error saja -->
                    <Alert
                      type="danger"
                      :errors="$page.props.errors"
                      @close="$page.props.errors.error = null"
                    />

                <form @submit.prevent="handleSubmit" role="form">
                  <div class="mb-3">
                    <input
                      v-model="form.email"
                      type="email"
                      class="form-control"
                      :class="{ 'is-invalid': errors.email }"
                      placeholder="Email"
                      aria-label="Email"
                      autocomplete="email">
                    <div v-if="errors.email" class="invalid-feedback d-block">
                      {{ errors.email }}
                    </div>
                  </div>
                  <div class="text-center">
                    <button type="submit" :disabled="isLoading" class="btn bg-gradient-dark w-100 my-4 mb-2">
                      <span v-if="!isLoading">Send Link</span>
                      <span v-else>
                        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                        Loading...
                      </span>
                    </button>
                  </div>
                  <p class="text-sm mt-3 mb-0">Kembali lagi ke Login?
                    <Link :href="route('login')" class="text-dark font-weight-bolder">Klik disini</Link>
                  </p>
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
import { Link, useForm } from '@inertiajs/vue3';
import { ref, computed, onMounted } from 'vue';
import { usePage } from '@inertiajs/vue3';
import Alert from '@/Components/Alert.vue';

const page = usePage();
const isLoading = ref(false);

const form = useForm({
  email: '',
});

const errors = computed(() => form.errors);

const handleSubmit = () => {
  isLoading.value = true;

  form.post(route('password.email'), {
    onError: (error) => {
      // Handle general error message
    //   if (page.props.message) {
    //     errorMessage.value = page.props.message;
    //   } else if (!Object.keys(form.errors).length) {
    //     errorMessage.value = 'Terjadi kesalahan saat mengirim link reset password.';
    //   }
      isLoading.value = false;
    },
    onSuccess: () => {
      form.reset('email');
      isLoading.value = false;
    },
    onFinish: () => {
      isLoading.value = false;
    },
  });
};

// ─── Lifecycle ───
onMounted(() => {
  document.title = 'Forgot Password - K-One Animal Care'
})
</script>

<style scoped>
</style>
