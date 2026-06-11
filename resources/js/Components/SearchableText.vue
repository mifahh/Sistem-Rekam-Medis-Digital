<template>
  <div class="searchable-text-wrapper">
    <label v-if="label" :for="id" class="form-label">
      {{ label }}
      <span v-if="required" class="text-danger">*</span>
    </label>
    <div class="searchable-text-container">
      <div class="input-group">
        <input
          :id="id"
          v-model="inputValue"
          type="text"
          class="form-control searchable-text-input"
          :class="{ 'is-invalid': error }"
          :placeholder="placeholder || 'Ketik teks atau pilih dari saran...'"
          @focus="handleFocus"
          @blur="handleBlur"
          @keydown.escape="isOpen = false"
          @keydown.arrow-down.prevent="highlightNext"
          @keydown.arrow-up.prevent="highlightPrev"
          @keydown.enter.prevent="selectHighlighted"
          @input="handleInput"
          autocomplete="off" />
          <button v-if="modelValue"
            type="button"
            class="btn btn-sm btn-link m-0"
            @click="emit('update:modelValue', null); searchQuery = ''; isOpen = false; highlightedIndex = 0;">
              <i class="fa fa-times"></i>
          </button>
      </div>
      <!-- Dropdown Suggestions -->
      <div v-if="isOpen && filteredOptions.length > 0" class="searchable-text-dropdown">
        <div
          v-for="(option, index) in filteredOptions"
          :key="option.id"
          class="searchable-text-option"
          :class="{ highlighted: index === highlightedIndex }"
          @click="selectOption(option)"
          @mouseover="highlightedIndex = index">
          {{ option.label }}
        </div>
      </div>
    </div>
    <small v-if="error" class="text-danger">{{ error }}</small>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';

const props = defineProps({
  id: {
    type: String,
    required: true
  },
  modelValue: {
    type: [String, Number],
    default: ''
  },
  options: {
    type: Array,
    required: true
  },
  label: {
    type: String,
    default: ''
  },
  placeholder: {
    type: String,
    default: ''
  },
  error: {
    type: String,
    default: ''
  },
  required: {
    type: Boolean,
    default: false
  }
});

const emit = defineEmits(['update:modelValue']);

const inputValue = ref('');
const isOpen = ref(false);
const highlightedIndex = ref(0);

// Sync inputValue with modelValue
watch(() => props.modelValue, (newValue) => {
  inputValue.value = newValue !== null && newValue !== undefined ? String(newValue) : '';
}, { immediate: true });

const filteredOptions = computed(() => {
  const query = inputValue.value.toLowerCase();
  if (!query) {
    return props.options;
  }

  return props.options.filter(option =>
    option.label.toLowerCase().includes(query)
  );
});

function handleFocus() {
  isOpen.value = true;
  highlightedIndex.value = 0;
}

function selectOption(option) {
  inputValue.value = option.label;
  emit('update:modelValue', option.label);
  isOpen.value = false;
  highlightedIndex.value = 0;
}

function selectHighlighted() {
  if (filteredOptions.value.length > 0 && highlightedIndex.value < filteredOptions.value.length) {
    selectOption(filteredOptions.value[highlightedIndex.value]);
  }
}

function highlightNext() {
  if (highlightedIndex.value < filteredOptions.value.length - 1) {
    highlightedIndex.value++;
  }
}

function highlightPrev() {
  if (highlightedIndex.value > 0) {
    highlightedIndex.value--;
  }
}

function handleBlur() {
  // Delay to allow click on dropdown to register
  setTimeout(() => {
    isOpen.value = false;
    highlightedIndex.value = 0;
  }, 200);
}

function handleInput() {
  // Emit the current input value immediately
  const value = inputValue.value.trim();
  const customValue = isNaN(value) ? value : Number(value);
  emit('update:modelValue', customValue);

  // Open dropdown if typing and has matching options
  if (value && filteredOptions.value.length > 0) {
    isOpen.value = true;
  } else {
    isOpen.value = false;
  }
}
</script>

<style scoped>
.searchable-text-wrapper {
  width: 100%;
}

.searchable-text-container {
  position: relative;
}

.searchable-text-input {
  cursor: text;
  padding-right: 2.5rem;
  position: relative;
  z-index: 2;
}

.searchable-text-input:focus {
  border-color: #80bdff;
  box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.searchable-text-input.is-invalid {
  border-color: #dc3545;
}

.searchable-text-input.is-invalid:focus {
  border-color: #dc3545;
  box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}

.searchable-text-dropdown {
  position: absolute;
  top: 100%;
  left: 0;
  right: 0;
  background: white;
  border: 1px solid #ced4da;
  border-top: none;
  border-radius: 0 0 0.25rem 0.25rem;
  max-height: 250px;
  overflow-y: auto;
  z-index: 1000;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.searchable-text-option {
  padding: 10px 12px;
  cursor: pointer;
  color: #212529;
  transition: all 0.15s ease-in-out;
}

.searchable-text-option:hover,
.searchable-text-option.highlighted {
  background-color: #e9ecef;
  color: #0066ff;
}

/* Scrollbar styling */
.searchable-text-dropdown::-webkit-scrollbar {
  width: 6px;
}

.searchable-text-dropdown::-webkit-scrollbar-track {
  background: #f1f1f1;
}

.searchable-text-dropdown::-webkit-scrollbar-thumb {
  background: #888;
  border-radius: 3px;
}

.searchable-text-dropdown::-webkit-scrollbar-thumb:hover {
  background: #555;
}
</style>
