<template>
  <div class="mb-3">
    <SearchableSelect
      id="select-diagnosa"
      v-model="selectedDiagnosa"
      :options="diagnosaOptions"
      label="Tambah Diagnosa"
      placeholder="Cari diagnosa..."
      @update:modelValue="onDiagnosaSelected"
      :disabled="selectedDiagnosa === 'lainnya'"
    />
  </div>

  <InlineAdd
    v-if="selectedDiagnosa === 'lainnya'"
    title="Diagnosa Baru"
    :is-submitting="isSubmittingInline"
    :disable-save="!newDiagnosaName.trim()"
    @cancel="selectedDiagnosa = ''; newDiagnosaName = ''; newDiagnosaDeskripsi = ''"
    @save="createNew"
  >
    <div class="row">
      <div class="col-md-6">
        <label class="form-label">Nama Diagnosa Baru <span class="text-danger">*</span></label>
        <input v-model="newDiagnosaName" type="text" class="form-control" placeholder="Contoh: Dermatitis" :class="{ 'is-invalid': errors.nama_diagnosa }" :disabled="isSubmittingInline">
        <small v-if="errors.nama_diagnosa" class="text-danger d-block mt-1">{{ errors.nama_diagnosa }}</small>
      </div>
      <div class="col-md-6">
        <label class="form-label">Deskripsi</label>
        <textarea v-model="newDiagnosaDeskripsi" class="form-control" rows="2" placeholder="Deskripsi diagnosa(Opsional)" :class="{ 'is-invalid': errors.deskripsi }" :disabled="isSubmittingInline"></textarea>
        <small v-if="errors.deskripsi" class="text-danger d-block mt-1">{{ errors.deskripsi }}</small>
      </div>
    </div>
  </InlineAdd>

  <div v-if="modelValue.length > 0" class="mt-3">
    <div v-for="(item, index) in modelValue" :key="index" class="card mb-2">
      <div class="card-body p-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <strong>{{ getDiagnosaName(item.diagnosa_id) }}</strong>
          <button class="btn btn-sm btn-outline-danger" @click="removeItem(index)">
            <i class="fa fa-times"></i>
          </button>
        </div>
        <div>
          <label class="form-label text-sm">Keterangan</label>
          <textarea v-model="item.keterangan" class="form-control form-control-sm" rows="2"
            placeholder="Keterangan diagnosa" :class="{ 'is-invalid': errors['diagnosa.' + index + '.keterangan'] }"></textarea>
          <small v-if="errors['diagnosa.' + index + '.keterangan']" class="text-danger">{{ errors['diagnosa.' + index + '.keterangan'] }}</small>
        </div>
      </div>
    </div>
  </div>
  <div v-else class="text-center text-secondary py-3">
    <i class="fa fa-notes-medical mb-2" style="font-size: 2rem;"></i>
    <p class="mb-0">Belum ada diagnosa ditambahkan</p>
  </div>
</template>

<script setup>
import { ref, computed, inject } from 'vue';
import SearchableSelect from '@/Components/SearchableSelect.vue';
import InlineAdd from '@/Components/InlineAdd.vue';
import { createNewDiagnosaApi } from '@/helpers/rekamMedisHelper';
import { findMasterItem, hasUsedId, normalizeId } from '@/helpers/idHelper';

const props = defineProps({
  modelValue: { type: Array, required: true },
  masterData: { type: Array, required: true },
  errors: { type: Object, default: () => ({}) }
});

const emit = defineEmits(['update:modelValue', 'refreshMaster']);
const addNotification = inject('addNotification');

const selectedDiagnosa = ref('');
const newDiagnosaName = ref('');
const newDiagnosaDeskripsi = ref('');
const isSubmittingInline = ref(false);

const availableData = computed(() => {
  const usedIds = props.modelValue.map(i => i.diagnosa_id);
  return props.masterData.filter(d => !hasUsedId(usedIds, d.id));
});

const diagnosaOptions = computed(() => {
  const opts = availableData.value.map(d => ({ id: d.id, label: d.nama_diagnosa }));
  opts.push({ id: 'lainnya', label: '+ Tambah Baru' });
  return opts;
});

function getDiagnosaName(id) {
  const item = findMasterItem(props.masterData, id);
  return item ? item.nama_diagnosa : 'Unknown';
}

function onDiagnosaSelected(val) {
  if (val && val !== 'lainnya') {
    const list = [...props.modelValue];
    list.push({ diagnosa_id: normalizeId(val), keterangan: '' });
    emit('update:modelValue', list);
    selectedDiagnosa.value = '';
  }
}

function removeItem(index) {
  const list = [...props.modelValue];
  list.splice(index, 1);
  emit('update:modelValue', list);
}

function createNew() {
  if (!newDiagnosaName.value.trim() || isSubmittingInline.value) return;
  isSubmittingInline.value = true;
  createNewDiagnosaApi(newDiagnosaName.value, newDiagnosaDeskripsi.value).then(data => {
    isSubmittingInline.value = false;
    if (data.success) {
      emit('refreshMaster');
      if (data.diagnosa) {
        const list = [...props.modelValue];
        list.push({ diagnosa_id: normalizeId(data.diagnosa.id), keterangan: '' });
        emit('update:modelValue', list);
      }
      newDiagnosaName.value = '';
      newDiagnosaDeskripsi.value = '';
      selectedDiagnosa.value = '';
    } else {
      addNotification('danger', data.message || 'Gagal menambahkan');
    }
  }).catch(() => {
    isSubmittingInline.value = false;
  });
}
</script>
