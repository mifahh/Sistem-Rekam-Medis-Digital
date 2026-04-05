<template>
  <div class="mb-3 p-3 border border-indigo-200 rounded position-relative" style="background-color: #f8fafc;">
    <button type="button" class="btn-close position-absolute top-0 end-0 m-2" @click="$emit('cancel')" aria-label="Close" :disabled="isSubmitting"></button>
    <h6 class="mb-3 text-primary"><i class="fa fa-plus-circle me-1"></i> {{ title }}</h6>

    <slot></slot>

    <div class="mt-3 text-end border-top border-light pt-3">
      <button class="btn btn-secondary btn-sm me-2" @click="$emit('cancel')" :disabled="isSubmitting">
        <i class="fa fa-times me-1"></i>
        <span class="d-none d-md-inline">Batal</span>
      </button>
      <button class="btn btn-success btn-sm" @click="$emit('save')" :disabled="isSubmitting || disableSave">
        <span v-if="isSubmitting"><i class="fa fa-spinner fa-spin me-1"></i><span class="d-none d-md-inline"> Menyimpan...</span></span>
        <span v-else><i class="fa fa-check me-1"></i><span class="d-none d-md-inline"> Simpan & Lanjut</span></span>
      </button>
    </div>
  </div>
</template>

<script setup>
defineProps({
  title: {
    type: String,
    required: true
  },
  isSubmitting: {
    type: Boolean,
    default: false
  },
  disableSave: {
    type: Boolean,
    default: false
  }
})

defineEmits(['save', 'cancel'])
</script>
