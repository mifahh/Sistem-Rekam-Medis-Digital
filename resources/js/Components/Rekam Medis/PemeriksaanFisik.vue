<template>
  <div class="mb-3">
    <SearchableSelect
      id="select-pemfis"
      v-model="selectedPemFis"
      :options="pemFisOptions"
      label="Tambah Pemeriksaan"
      placeholder="Cari pemeriksaan fisik..."
      @update:modelValue="onPemFisSelected"
      :disabled="selectedPemFis === 'lainnya'"
    />
  </div>

  <InlineAdd
    v-if="selectedPemFis === 'lainnya'"
    title="Pemeriksaan Fisik Baru"
    :is-submitting="isSubmittingInline"
    :disable-save="!newPemFisName.trim()"
    @cancel="selectedPemFis = ''; newPemFisName = ''; newPemFisDeskripsi = ''"
    @save="createNew"
  >
  <div class="row">
    <div class="col-md-6">
      <label class="form-label">Nama Pemeriksaan Fisik Baru <span class="text-danger">*</span></label>
      <input v-model="newPemFisName" type="text" class="form-control" placeholder="Contoh: Urine" :class="{ 'is-invalid': errors.nama_pemeriksaan_fisik }" :disabled="isSubmittingInline">
      <small v-if="errors.nama_pemeriksaan_fisik" class="text-danger d-block mt-1">{{ errors.nama_pemeriksaan_fisik }}</small>
    </div>
    <div class="col-md-6">
      <label class="form-label">Deskripsi</label>
      <textarea v-model="newPemFisDeskripsi" class="form-control" rows="2" placeholder="Deskripsi pemeriksaan fisik(Opsional)" :class="{ 'is-invalid': errors.deskripsi }" :disabled="isSubmittingInline"></textarea>
      <small v-if="errors.deskripsi" class="text-danger d-block mt-1">{{ errors.deskripsi }}</small>
    </div>
  </div>
  </InlineAdd>

  <div v-if="modelValue.length > 0" class="mt-3">
    <div v-for="(item, index) in modelValue" :key="index" class="card mb-2">
      <div class="card-body p-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <strong>{{ getPemFisName(item.pemeriksaan_fisik_id) }}</strong>
          <button class="btn btn-sm btn-outline-danger" @click="removeItem(index)">
            <i class="fa fa-times"></i>
          </button>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label class="form-label text-sm">Hasil <span class="text-danger">*</span></label>
            <select v-model="item.hasil" class="form-control form-select" :class="{ 'is-invalid': errors['pemeriksaan_fisik.' + index + '.hasil'] }">
              <option value="Normal">Normal</option>
              <option value="Abnormal">Abnormal</option>
            </select>
            <small v-if="errors['pemeriksaan_fisik.' + index + '.hasil']" class="text-danger">{{ errors['pemeriksaan_fisik.' + index + '.hasil'] }}</small>
          </div>
          <div class="col-md-8">
            <label class="form-label text-sm">Keterangan</label>
            <textarea v-model="item.keterangan" class="form-control form-control-sm" rows="2"
              placeholder="Keterangan tambahan" :class="{ 'is-invalid': errors['pemeriksaan_fisik.' + index + '.keterangan'] }"></textarea>
            <small v-if="errors['pemeriksaan_fisik.' + index + '.keterangan']" class="text-danger">{{ errors['pemeriksaan_fisik.' + index + '.keterangan'] }}</small>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div v-else class="text-center text-secondary py-3">
    <i class="fa fa-stethoscope mb-2" style="font-size: 2rem;"></i>
    <p class="mb-0">Belum ada pemeriksaan fisik ditambahkan</p>
  </div>
</template>

<script setup>
import { ref, computed, inject } from 'vue';
import SearchableSelect from '@/Components/SearchableSelect.vue';
import InlineAdd from '@/Components/InlineAdd.vue';
import { createNewPemeriksaanFisikApi } from '@/helpers/rekamMedisHelper';
import { findMasterItem, hasUsedId, normalizeId } from '@/helpers/idHelper';

const props = defineProps({
  modelValue: { type: Array, required: true },
  masterData: { type: Array, required: true },
  errors: { type: Object, default: () => ({}) }
});

const emit = defineEmits(['update:modelValue', 'refreshMaster']);
const addNotification = inject('addNotification');

const selectedPemFis = ref('');
const newPemFisName = ref('');
const newPemFisDeskripsi = ref('');
const isSubmittingInline = ref(false);

const availableData = computed(() => {
  const usedIds = props.modelValue.map(i => i.pemeriksaan_fisik_id);
  return props.masterData.filter(d => !hasUsedId(usedIds, d.id));
});

const pemFisOptions = computed(() => {
  const opts = availableData.value.map(d => ({ id: d.id, label: d.nama_pemeriksaan_fisik }));
  opts.push({ id: 'lainnya', label: '+ Tambah Baru' });
  return opts;
});

function getPemFisName(id) {
  const item = findMasterItem(props.masterData, id);
  return item ? item.nama_pemeriksaan_fisik : 'Unknown';
}

function onPemFisSelected(val) {
  if (val && val !== 'lainnya') {
    const list = [...props.modelValue];
    list.push({ pemeriksaan_fisik_id: normalizeId(val), hasil: 'Normal', keterangan: '' });
    emit('update:modelValue', list);
    selectedPemFis.value = '';
  }
}

function removeItem(index) {
  const list = [...props.modelValue];
  list.splice(index, 1);
  emit('update:modelValue', list);
}

function createNew() {
  if (!newPemFisName.value.trim() || isSubmittingInline.value) return;
  isSubmittingInline.value = true;
  createNewPemeriksaanFisikApi(newPemFisName.value, newPemFisDeskripsi.value).then(data => {
    isSubmittingInline.value = false;
    if (data.success) {
      emit('refreshMaster');
      if (data.pemeriksaan_fisik) {
        const list = [...props.modelValue];
        list.push({ pemeriksaan_fisik_id: normalizeId(data.pemeriksaan_fisik.id), hasil: 'Normal', keterangan: '' });
        emit('update:modelValue', list);
      }
      newPemFisName.value = '';
      newPemFisDeskripsi.value = '';
      selectedPemFis.value = '';
    } else {
      addNotification('danger', data.message || 'Gagal menambahkan');
    }
  }).catch(() => {
    isSubmittingInline.value = false;
  });
}
</script>
