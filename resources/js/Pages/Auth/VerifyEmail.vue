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
              <!-- <h1 class="text-white mb-2 mt-5">K-One Animal Care</h1> -->
              <!-- <p class="text-lead text-white">Use these awesome forms to login or create new account in your project for
                free.</p> -->
            </div>
          </div>
        </div>
      </div>
      <div class="container">
        <div class="row mt-lg-n10 mt-md-n11 mt-n10 justify-content-center">
          <div class="col-xl-4 col-lg-5 col-md-7 mx-auto">
            <div class="card z-index-0">
              <div class="card-body text-center pt-4">
                <i class="fa fa-check-circle m-4" style="font-size: 48px; color: green;"></i>
                <h5>Email berhasil diverifikasi</h5>
                <p class="mb-0">Silahkan kembali ke halaman login dan tutup halaman ini</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </body>
</template>

<script>

export default {
  components: {

  },

  data() {
    return {
      //
    };
  },

  mounted() {
    document.title = 'Verifikasi Email - K-One Animal Care';
  },
  methods: {
    //
  },
};
</script>

<style scoped>
img {
  width: 40% !important;
  height: auto !important;
}
</style>
