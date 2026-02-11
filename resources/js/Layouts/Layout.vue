<template>
  <div class="g-sidenavbar-show bg-gray-100">
    <div class="min-height-300 bg-primary position-absolute w-100"></div>

    <AdminSideNav v-if="showAside" :showAside="showAside" @close-aside="showAside = false" />
    <!-- <AdminMobileNav v-if="showAside == true"></AdminMobileNav> -->

    <main class="main-content position-relative border-radius-lg">
      <!-- sidestbar -->
      <AdminTopNav :showAside="showAside" @toggle-aside="showAside = $event" />
      <!-- End sidestbar -->
      <div class="container-fluid py-4">
        <!-- Statistics Cards -->
        <slot></slot>
      </div>
      <hr />
    </main>
  </div>
</template>

<script setup>
import AdminSideNav from '@/Layouts/Components/Dashboard/SideNav.vue';
import AdminTopNav from '@/Layouts/Components/Dashboard/TopNav.vue';
import { ref, computed } from 'vue';

const showAside = ref(true);
</script>
