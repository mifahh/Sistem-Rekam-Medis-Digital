<template>
  <nav class="sidestbar sidestbar-main sidestbar-expand-lg px-0 mx-4 shadow-none border-radius-xl " id="sidestbarBlur"
    data-scroll="false">
    <div class="container-fluid py-1 px-3">
      <div class="collapse sidestbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="sidestbar">
        <div class="ms-md-auto pe-md-3 d-flex align-items-center">
          <div class="input-group">
            <ul class="sidestbar-nav  justify-content-end">
              <li v-if="showAside == false" class="nav-item ps-3 d-flex align-items-center">
                <a href="javascript:;" class="nav-link text-white p-0" id="iconsidestbarsidenavbar"
                  @click="toggleAside">
                  <div class="sidenavbar-toggler-inner">
                    <i class="sidenavbar-toggler-line bg-white"></i>
                    <i class="sidenavbar-toggler-line bg-white"></i>
                    <i class="sidenavbar-toggler-line bg-white"></i>
                  </div>
                </a>
              </li>
              <li v-if="showAside == true" class="nav-item ps-3 d-flex align-items-center">
                <a href="javascript:;" class="nav-link text-white p-0" id="iconsidestbarsidenavbar" @click="toggleAside">
                  <div class="sidenavbar-toggler-inner">
                    <i class="fa fa-close"></i>
                  </div>
                </a>
              </li>
            </ul>
          </div>
        </div>

        <ul class="sidestbar-nav  justify-content-end">
          <li class="nav-item px-3 d-flex align-items-center">
            <Link :href="route('profile.edit')" class="nav-link text-white p-0">
              <i class="fa fa-user fixed-plugin-button-nav cursor-pointer"></i>
              <span class="d-sm-inline d-none ms-1">{{ $page.props.auth.user.nama_lengkap }}</span>
            </Link>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { ref, computed, onMounted } from 'vue';

const props = defineProps({
  showAside: Boolean
});
const emit = defineEmits(['toggle-aside']);

function toggleAside() {
  emit('toggle-aside', !props.showAside);
}
</script>
