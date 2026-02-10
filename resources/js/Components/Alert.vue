<script setup>
import { computed } from 'vue';

const props = defineProps({
    type: {
        type: String,
        default: 'danger',
        validator: (value) => ['success', 'danger', 'warning', 'info'].includes(value),
    },
    message: {
        type: String,
        required: false,
    },
    errors: {
        type: Object,
        required: false,
    },
    dismissible: {
        type: Boolean,
        default: true,
    },
});

const emit = defineEmits(['close']);

const showAlert = computed(() => {
    // Tampilkan jika ada message
    if (props.message && props.message.trim() !== '') {
        return true;
    }

    // Tampilkan jika ada errors.error
    if (props.errors && props.errors.error) {
        if (Array.isArray(props.errors.error)) {
            return props.errors.error.length > 0;
        } else if (typeof props.errors.error === 'string') {
            return props.errors.error.trim() !== '';
        }
    }

    return false;
});

const errorMessage = computed(() => {
    if (props.errors && props.errors.error) {
        if (Array.isArray(props.errors.error)) {
            return props.errors.error;
        } else {
            return [props.errors.error];
        }
    }
    return [];
});

const alertClass = computed(() => {
    return `alert alert-${props.type} fade show ${props.errors && props.errors.error ? 'd-flex align-items-center justify-content-between' : ''}`;
});

const iconClass = computed(() => {
    const icons = {
        success: 'fas fa-check',
        danger: 'fas fa-exclamation-circle',
        warning: 'fas fa-exclamation-triangle',
        info: 'fas fa-info-circle',
    };
    return icons[props.type] || 'fas fa-info-circle';
});

const handleClose = () => {
    emit('close');
};
</script>

<template>
    <div v-show="showAlert" :class="alertClass" role="alert">
        <div class="d-flex gap-2 align-items-center">
            <span class="alert-icon">
                <i :class="iconClass"></i>
            </span>
            <span class="alert-text text-white">
                <!-- Message tunggal -->
                <span v-if="message">{{ message }}</span>

                <!-- Error message(s) -->
                <div v-else-if="errorMessage.length > 0">
                    <div v-if="errorMessage.length === 1">
                        {{ errorMessage[0] }}
                    </div>
                    <ul v-else class="mb-0 ps-3">
                        <li v-for="(err, index) in errorMessage" :key="index">
                            {{ err }}
                        </li>
                    </ul>
                </div>
            </span>
        </div>
        <button v-if="dismissible" type="button" class="btn-close" @click="handleClose" aria-label="Close"></button>
    </div>
</template>
