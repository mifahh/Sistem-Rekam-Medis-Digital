<template>
  <body class="">
    <main class="main-content  mt-0">
      <section>
        <div class="page-header min-vh-100">
          <div class="container">
            <div class="row">
              <div class="col-xl-4 col-lg-5 col-md-7 d-flex flex-column mx-lg-0 mx-auto">
                <div class="card card-plain">
                  <div class="card-header pb-0 text-start">
                    <h4 class="font-weight-bolder">Sign In</h4>
                    <p class="mb-0">Masukkan email dan password anda untuk sign in</p>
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

                    <form @submit.prevent="handleLogin" role="form">
                      <div class="mb-3">
                        <input
                          v-model="form.email"
                          type="email"
                          class="form-control form-control-lg"
                          :class="{ 'is-invalid': errors.email }"
                          placeholder="Email"
                          aria-label="Email"
                          autocomplete="email">
                        <div v-if="errors.email" class="invalid-feedback d-block">
                          {{ errors.email }}
                        </div>
                      </div>
                      <div class="mb-3">
                        <input
                          v-model="form.password"
                          type="password"
                          class="form-control form-control-lg"
                          :class="{ 'is-invalid': errors.password }"
                          placeholder="Password"
                          aria-label="Password"
                          autocomplete="current-password">
                        <div v-if="errors.password" class="invalid-feedback d-block">
                          {{ errors.password }}
                        </div>
                      </div>
                      <div class="text-center">
                        <button type="submit" :disabled="isLoading" class="btn btn-lg btn-primary btn-lg w-100 mt-4 mb-0">
                          <span v-if="!isLoading">Sign in</span>
                          <span v-else>
                            <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                            Loading...
                          </span>
                        </button>
                      </div>
                    </form>
                  </div>
                  <div class="card-footer text-center pt-0 px-lg-2 px-1">
                      <Link :href="route('password.request')" class="text-primary text-gradient font-weight-bold">Lupa Password?</Link>
                  </div>
                </div>
              </div>
              <div
                class="col-6 d-lg-flex d-none h-100 my-auto pe-0 position-absolute top-0 end-0 text-center justify-content-center flex-column">
                <div
                  class="position-relative bg-gradient-primary h-100 m-3 px-7 border-radius-lg d-flex flex-column justify-content-center overflow-hidden"
                  style="background-image: url('assets/images/about/K-one Animal Care Profile.jpg');
                  background-size: cover; background-position: center;">
                  <span class="mask bg-gradient-primary opacity-6"></span>
                  <img src="assets/images/about/K-One Animal Care Logo.png" class="rounded-circle position-relative mx-auto w-50 h-auto" alt="logo">
                  <p class="mt-5 text-white position-relative">Sistem Rekam Medis dan Invoice digital</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>
  </body>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import { ref, computed, onMounted } from 'vue';
import Alert from '@/Components/Alert.vue';

const isLoading = ref(false);

const form = useForm({
  email: '',
  password: '',
});

const errors = computed(() => form.errors);

const handleLogin = () => {
  isLoading.value = true;

  form.post(route('login'), {
    onError: (error) => {
    //   // Handle general error message
    //   if (page.props.message) {
    //     errorMessage.value = page.props.message;
    //   } else if (!Object.keys(form.errors).length) {
    //     errorMessage.value = 'Terjadi kesalahan saat login. Silakan coba lagi.';
    //   }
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

onMounted(() => {
  document.title = 'Login - K-One Animal Care'
})
</script>

<style scoped>
</style>
