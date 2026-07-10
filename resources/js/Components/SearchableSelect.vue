<template>
  <div class="searchable-select-wrapper">
    <label v-if="label" :for="id" class="form-label">
      {{ label }}
      <span v-if="required" class="text-danger">*</span>
    </label>
    <div class="searchable-select-container">
      <div v-if="!searching && selectedLabel" class="searchable-select-display">
        {{ selectedLabel }}
      </div>
      <div class="input-group">
        <input
          :id="id"
          v-model="searchQuery"
          type="text"
          class="form-select searchable-select-input"
          :class="{ 'is-invalid': error, 'has-value': selectedLabel && !searching }"
          :placeholder="(selectedLabel && !searching) ? '' : (placeholder || 'Cari atau pilih...')"
          @focus="handleFocus"
          @blur="handleBlur"
          @keydown.escape="isOpen = false"
          @keydown.arrow-down.prevent="highlightNext"
          @keydown.arrow-up.prevent="highlightPrev"
          @keydown.enter.prevent="selectHighlighted"
          autocomplete="off" />
          <button v-if="modelValue"
            type="button"
            class="btn btn-sm btn-link m-0"
            @click="emit('update:modelValue', null); searchQuery = ''; isOpen = false; highlightedIndex = 0;">
              <i class="fa fa-times"></i>
          </button>
      </div>
      <!-- Dropdown List -->
      <div v-if="isOpen" class="searchable-select-dropdown">
        <div v-if="filteredOptions.length === 0" class="searchable-select-empty">
          Tidak ada pilihan
        </div>
        <div
          v-for="(option, index) in filteredOptions"
          :key="option.id"
          class="searchable-select-option"
          :class="{ highlighted: index === highlightedIndex, selected: isOptionSelected(option) }"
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
import { ref, computed } from 'vue';
import { normalizeId } from '@/helpers/idHelper';

const props = defineProps({
  id: {
    type: Number,
    required: true
  },
  modelValue: {
    type: [String, Number],
    default: null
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

const searchQuery = ref('');
const isOpen = ref(false);
const highlightedIndex = ref(0);

const searching = computed(() => searchQuery.value.length > 0);

const filteredOptions = computed(() => {
  const query = searchQuery.value.toLowerCase();
  if (!query) {
    return props.options;
  }

  return props.options.filter(option =>
    option.label.toLowerCase().includes(query)
  );
});

const selectedLabel = computed(() => {
  if (props.modelValue === null || props.modelValue === undefined || props.modelValue === '') return '';
  const selected = props.options.find(opt => normalizeId(opt.id) === normalizeId(props.modelValue));
  return selected ? selected.label : '';
});

function isOptionSelected(option) {
  return normalizeId(option.id) === normalizeId(props.modelValue);
}

function handleFocus() {
  isOpen.value = true;
  searchQuery.value = '';
  highlightedIndex.value = 0;
}

function selectOption(option) {
  emit('update:modelValue', normalizeId(option.id));
  searchQuery.value = '';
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
    searchQuery.value = '';
  }, 200);
}
</script>

<style scoped>

.searchable-select-wrapper {
  width: 100%;
}

.searchable-select-container {
  position: relative;
}

.searchable-select-input {
  cursor: pointer;
  padding-right: 2.5rem;
  position: relative;
  z-index: 2;
}

.searchable-select-input:focus {
  border-color: #80bdff;
  box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.searchable-select-input.has-value { background-color: transparent; /* tetap transparan */ }

.searchable-select-input.is-invalid {
  border-color: #dc3545;
}

.searchable-select-input.is-invalid:focus {
  border-color: #dc3545;
  box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}

.searchable-select-display {
  position: absolute;
  left: 12px;
  top: 50%;
  transform: translateY(-50%);
  pointer-events: none;
  color: #212529;
  max-width: calc(100% - 50px);
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.searchable-select-icon {
  position: absolute;
  right: 12px;
  top: 50%;
  transform: translateY(-50%);
  pointer-events: none;
  color: #6c757d;
  font-size: 0.875rem;
  z-index: 3;
}

.searchable-select-dropdown {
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

.searchable-select-empty {
  padding: 10px 12px;
  color: #6c757d;
  text-align: center;
  font-size: 0.875rem;
}

.searchable-select-option {
  padding: 10px 12px;
  cursor: pointer;
  color: #212529;
  transition: all 0.15s ease-in-out;
}

.searchable-select-option:hover,
.searchable-select-option.highlighted {
  background-color: #e9ecef;
  color: #0066ff;
}

.searchable-select-option.selected {
  background-color: #f0f0ff;
  color: #0066ff;
  font-weight: 500;
}

/* Scrollbar styling */
.searchable-select-dropdown::-webkit-scrollbar {
  width: 6px;
}

.searchable-select-dropdown::-webkit-scrollbar-track {
  background: #f1f1f1;
}

.searchable-select-dropdown::-webkit-scrollbar-thumb {
  background: #888;
  border-radius: 3px;
}

.searchable-select-dropdown::-webkit-scrollbar-thumb:hover {
  background: #555;
}
</style>
