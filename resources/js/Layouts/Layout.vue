<template>
  <div class="g-sidenavbar-show bg-gray-100">
    <div class="min-height-300 bg-primary position-absolute w-100"></div>

    <transition name="slide-sidebar">
      <AdminSideNav v-show="showAside" :showAside="showAside" @close-aside="closeSidebar" />
    </transition>

    <main class="main-content position-relative border-radius-lg">
      <!-- sidestbar -->
      <AdminTopNav :showAside="showAside" @toggle-aside="toggleSidebar" />
      <!-- End sidestbar -->
      <div class="container-fluid py-4">
        <!-- Alert Notification Container -->
        <div class="alert-notification-container">
          <Alert
            v-for="notif in notifications"
            :key="notif.id"
            :type="notif.type"
            :message="notif.message"
            @close="removeNotification(notif.id)" />
          <Alert
            v-if="$page.props.flash.success"
            type="success"
            :message="$page.props.flash.success"
            @close="$page.props.flash.success = null" />
          <Alert
            v-if="$page.props.flash.error"
            type="danger"
            :message="$page.props.flash.error"
            @close="$page.props.flash.error = null" />
        </div>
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
import Alert from '@/Components/Alert.vue';
import { ref, computed, onMounted, onUnmounted, provide } from 'vue';

const showAside = ref(typeof window !== 'undefined' ? window.innerWidth >= 992 : true);

const notifications = ref([]);

const toggleSidebar = (value) => {
  showAside.value = value;
};

const closeSidebar = () => {
  showAside.value = false;
};

const handleResize = () => {
  showAside.value = window.innerWidth >= 992;
};

const addNotification = (type, message) => {
  if (!message) return;

  const id = Date.now();
  notifications.value.push({ id, type, message });

  // Auto-dismiss setelah 5 detik
  setTimeout(() => {
    removeNotification(id);
  }, 10000);
};

const removeNotification = (id) => {
  notifications.value = notifications.value.filter(n => n.id !== id);
};

provide('addNotification', addNotification);

onMounted(() => {
  window.addEventListener('resize', handleResize);
});

onUnmounted(() => {
  window.removeEventListener('resize', handleResize);
});
</script>

<style scoped>
.slide-sidebar-enter-active,
.slide-sidebar-leave-active {
  transition: transform 0.3s ease, opacity 0.3s ease;
}

.slide-sidebar-enter-from,
.slide-sidebar-leave-to {
  transform: translateX(-100%);
  opacity: 0;
}

.slide-sidebar-enter-to,
.slide-sidebar-leave-from {
  transform: translateX(0);
  opacity: 1;
}

.alert-notification-container {
  position: fixed;
  top: 37px;
  right: 0;
  left: 0;
  z-index: 9999;
  pointer-events: none;
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
  padding: 1rem;
  max-width: 600px;
  margin: 0 auto;
}

/* Desktop (≥1200px) - Alert di atas kanan */
@media (min-width: 1200px) {
  .alert-notification-container {
    right: 1rem;
    left: auto;
    width: 600px;
    min-width: 400px;
  }
}

/* Tablet (768px - 1199px) - Alert centered */
@media (min-width: 768px) and (max-width: 1199px) {
  .alert-notification-container {
    right: auto;
    left: 50%;
    transform: translateX(-50%);
    width: calc(100% - 2rem);
    max-width: 500px;
  }
}

/* Mobile (<768px) - Alert full width */
@media (max-width: 767px) {
  .alert-notification-container {
    right: auto;
    left: 0;
    width: 100%;
    padding: 0.75rem;
    max-width: 100%;
  }

  .alert-notification-container :deep(.alert) {
    margin-bottom: 0.5rem;
  }
}

/* Ensure alerts are clickable */
.alert-notification-container :deep(.alert) {
  pointer-events: auto;
  margin-bottom: 0;
}

/* Safe area untuk notch devices (iPhone) */
@supports (padding: max(0px)) {
  .alert-notification-container {
    padding-top: max(1rem, env(safe-area-inset-top));
    padding-right: max(1rem, env(safe-area-inset-right));
    padding-left: max(1rem, env(safe-area-inset-left));
  }
}

/* Animation slide down */
.alert-notification-container :deep(.alert) {
  animation: slideDown 0.3s ease-out;
}

@keyframes slideDown {
  from {
    opacity: 0;
    transform: translateY(-20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>
