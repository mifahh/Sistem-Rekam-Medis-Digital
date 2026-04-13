<template>
  <Teleport to="body">
    <!-- Modal -->
    <div
      class="modal fade"
      :class="{ show: show }"
      :style="{ display: show ? 'block' : 'none' }"
      tabindex="-1"
      role="dialog"
    >
      <div class="modal-dialog" :class="`modal-${size}`" role="document">
        <div class="modal-content">
          <!-- Header -->
          <div class="modal-header">
            <h5 class="modal-title">{{ title }}</h5>
            <button
              type="button"
              class="btn-close"
              @click="handleClose"
              :disabled="!closeable"
              aria-label="Close"
            ></button>
          </div>

          <!-- Body -->
          <div class="modal-body">
            <!-- Delete Confirmation Message -->
            <div v-if="mode === 'delete'" class="text-center mb-3">
                <i class="fa fa-exclamation-triangle text-warning" style="font-size: 3rem;"></i>
            </div>
            <p v-if="mode === 'delete'" class="text-center">
                {{ confirmMessage || 'Apakah Anda yakin ingin menghapus data ini?' }}
            </p>
            <!-- Content Slot -->
            <slot></slot>
          </div>

          <!-- Footer -->
          <div class="modal-footer">
            <button
              type="button"
              class="btn btn-secondary"
              @click="handleClose"
              :disabled="!closeable"
            >
              {{ cancelButtonText }}
            </button>
            <button
              type="button"
              :disabled="submitState"
              :class="primaryButtonClass"
              @click="handleConfirm"
            >
              <span v-if="!submitState">{{ primaryButtonText }}</span>
              <span v-else>
                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                Memproses...
              </span>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Backdrop -->
    <div
      v-if="show"
      class="modal-backdrop fade show"
    ></div>
  </Teleport>
</template>

<script setup>
import { computed, onMounted, onUnmounted, watch } from 'vue';

const props = defineProps({
  // Control visibility
  show: {
    type: Boolean,
    default: false,
  },

  // Modal content & behavior
  title: {
    type: String,
    required: true,
  },
  mode: {
    type: String,
    enum: ['create', 'update', 'delete'],
    default: 'create',
  },
  size: {
    type: String,
    enum: ['sm', 'lg', 'xl'],
  },
  closeable: {
    type: Boolean,
    default: true,
  },

  // Custom button text
  submitState:{
    type:Boolean,
    default:false,
  },
  primaryButtonText: {
    type: String,
    default: null,
  },
  cancelButtonText: {
    type: String,
    default: 'Batal',
  },
  confirmMessage: {
    type: String,
    default: null,
  },
});

const emit = defineEmits(['close', 'confirm', 'cancel']);

// Computed properties for button text and styling
const primaryButtonText = computed(() => {
  if (props.primaryButtonText) return props.primaryButtonText;

  const buttonLabels = {
    create: 'Simpan',
    update: 'Perbarui',
    delete: 'Hapus',
  };

  return buttonLabels[props.mode] || 'Simpan';
});

const primaryButtonClass = computed(() => {
  const baseClass = 'btn';
  const modeClass = {
    create: 'btn-primary',
    update: 'btn-info',
    delete: 'btn-danger',
  };

  return `${baseClass} ${modeClass[props.mode] || 'btn-primary'}`;
});

// Handle close
const handleClose = () => {
  if (props.closeable) {
    emit('close');
  }
};

// Handle confirm action
const handleConfirm = () => {
  emit('confirm', props.mode);
};

// Close on Escape key
const handleKeyDown = (e) => {
  if (e.key === 'Escape' && props.show && props.closeable) {
    e.preventDefault();
    emit('close');
  }
};

// Manage body scroll
watch(
  () => props.show,
  (newVal) => {
    if (newVal) {
      document.body.style.overflow = 'hidden';
    } else {
      document.body.style.overflow = '';
    }
  }
);

// Setup and cleanup
onMounted(() => {
  document.addEventListener('keydown', handleKeyDown);
});

onUnmounted(() => {
  document.removeEventListener('keydown', handleKeyDown);
  document.body.style.overflow = '';
});
</script>

<style scoped>
.modal {
  animation: fadeIn 0.3s ease-out;
  backdrop-filter: blur(5px);
}

.modal-backdrop {
  animation: fadeIn 0.3s ease-out;
}

@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

.modal-content {
  border: 0;
  border-radius: 0.5rem;
  box-shadow: 0 5rem 15rem rgba(0, 0, 0, 0.3);
}

.modal-header {
  border-bottom: 1px solid #dee2e6;
  border-radius: 0.5rem 0.5rem 0 0;
}

.modal-footer {
  border-top: 1px solid #dee2e6;
}

.btn-close:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.alert {
  margin-bottom: 0;
}

.form-control, .form-select {
  border: 1px solid #d2d6de;
  border-radius: 0.375rem;
  padding: 0.625rem 0.875rem;
  font-size: 0.875rem;
}

.form-control:focus, .form-select:focus {
  border-color: #80bdff;
  box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}
</style>
