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
                <i class="fa fa-lock" style="font-size: 48px;"></i>
                <h5>Forgot Password</h5>
                <p class="mb-0">Masukkan password baru serta konfirmasi password</p>
              </div>
              <div class="card-body">
                <form role="form">
                  <div class="mb-3">
                    <input type="password" class="form-control" placeholder="Password" aria-label="Password">
                  </div>
                  <div class="mb-3">
                    <input type="password" class="form-control" placeholder="Confirm Password" aria-label="Confirm Password">
                  </div>
                  <div class="text-center">
                    <button type="button" class="btn bg-gradient-dark w-100 my-4 mb-2">Reset Password</button>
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
    document.title = 'Home :- Intelligent system';
  },
  methods: {
    //
  },
};
</script>

<style scoped>
</style>
