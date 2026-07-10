<template>
  <div class="mb-3">
    <SearchableSelect
      id="select-tindakan"
      v-model="selectedTindakan"
      :options="tindakanOptions"
      label="Tambah Tindakan"
      placeholder="Cari tindakan..."
      @update:modelValue="onTindakanSelected"
      :disabled="selectedTindakan === 'lainnya'"
    />
  </div>

  <InlineAdd
    v-if="selectedTindakan === 'lainnya'"
    title="Tindakan Baru"
    :is-submitting="isSubmittingInline"
    :disable-save="!newTindakanNama.trim()"
    @cancel="selectedTindakan = ''; newTindakanNama = ''; newTindakanHarga = 0; newTindakanDeskripsi = ''"
    @save="createNew"
  >
    <div class="row">
      <div class="col-md-4 mb-2">
        <label class="form-label">Nama Tindakan Baru <span class="text-danger">*</span></label>
        <input v-model="newTindakanNama" type="text" class="form-control" placeholder="Contoh: Operasi Minor" :disabled="isSubmittingInline">
      </div>
      <div class="col-md-4 mb-2">
        <label class="form-label">Harga Dasar (Rp)</label>
        <input v-model.number="newTindakanHarga" type="number" class="form-control" placeholder="0" :disabled="isSubmittingInline">
      </div>
      <div class="col-md-4 mb-2">
        <label class="form-label">Deskripsi</label>
        <textarea v-model="newTindakanDeskripsi" class="form-control" rows="2" placeholder="Deskripsi tindakan(Opsional)" :class="{ 'is-invalid': errors.deskripsi }" :disabled="isSubmittingInline"></textarea>
        <small v-if="errors.deskripsi" class="text-danger d-block mt-1">{{ errors.deskripsi }}</small>
      </div>
    </div>
  </InlineAdd>

  <div v-if="modelValue.length > 0" class="mt-3">
    <div class="table-responsive">
      <table class="table table-sm align-middle">
        <thead>
          <tr>
            <th>Tindakan</th>
            <th>Harga</th>
            <th style="width: 100px;">Jumlah</th>
            <th class="text-center">Subtotal</th>
            <th style="width: 100px;"></th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(item, index) in modelValue" :key="index">
            <td>{{ getTindakanName(item.tindakan_id) }}</td>
            <td>Rp{{ formatCurrency(getHarga(item)) }}</td>
            <td>
              <input v-model.number="item.jumlah" type="number" min="1" class="form-control form-control-sm"
                :class="{ 'is-invalid': errors['tindakan.' + index + '.jumlah'] }">
            </td>
            <td class="text-center"><strong>Rp{{ formatCurrency(getSubtotal(item)) }}</strong></td>
            <td>
              <button class="btn btn-sm btn-outline-danger" @click="removeItem(index)">
                <i class="fa fa-times"></i>
              </button>
            </td>
          </tr>
          <tr>
            <td colspan="3" class="text-end"><strong>Total</strong></td>
            <td class="text-center"><strong>Rp{{ formatCurrency(getTotal()) }}</strong></td>
            <td></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
  <div v-else class="text-center text-secondary py-3">
    <i class="fa fa-syringe mb-2" style="font-size: 2rem;"></i>
    <p class="mb-0">Belum ada tindakan ditambahkan</p>
  </div>
</template>

<script setup>
import { ref, computed, inject } from 'vue';
import SearchableSelect from '@/Components/SearchableSelect.vue';
import InlineAdd from '@/Components/InlineAdd.vue';
import { createNewTindakanApi, calculateHargaItem, calculateSubtotalItem, calculateTotalItems } from '@/helpers/rekamMedisHelper';
import { formatCurrency } from '@/helpers/stringHelper';
import { findMasterItem, hasUsedId, normalizeId } from '@/helpers/idHelper';

const props = defineProps({
  modelValue: { type: Array, required: true },
  masterData: { type: Array, required: true },
  errors: { type: Object, default: () => ({}) }
});

const emit = defineEmits(['update:modelValue', 'refreshMaster']);
const addNotification = inject('addNotification');

const selectedTindakan = ref('');
const newTindakanNama = ref('');
const newTindakanHarga = ref(0);
const newTindakanDeskripsi = ref('');
const isSubmittingInline = ref(false);

const availableData = computed(() => {
  const usedIds = props.modelValue.map(i => i.tindakan_id);
  return props.masterData.filter(d => d.is_active && !hasUsedId(usedIds, d.id));
});

const tindakanOptions = computed(() => {
  const opts = availableData.value.map(d => ({ id: d.id, label: `${d.nama_tindakan} — Rp${formatCurrency(d.harga_dasar)}` }));
  opts.push({ id: 'lainnya', label: '+ Tambah Baru' });
  return opts;
});

function getHarga(item) {
  return calculateHargaItem(item, props.masterData, 'tindakan_id', 'harga_dasar');
}

function getSubtotal(item) {
  return calculateSubtotalItem(item, props.masterData, 'tindakan_id', 'harga_dasar');
}

function getTotal() {
  return calculateTotalItems(props.modelValue, props.masterData, 'tindakan_id', 'harga_dasar');
}

function getTindakanName(id) {
  const item = findMasterItem(props.masterData, id);
  return item ? item.nama_tindakan : 'Unknown';
}

function onTindakanSelected(val) {
  if (val && val !== 'lainnya') {
    const master = findMasterItem(props.masterData, val);
    if (master) {
      const list = [...props.modelValue];
      list.push({ tindakan_id: normalizeId(master.id), jumlah: 1 });
      emit('update:modelValue', list);
    }
    selectedTindakan.value = '';
  }
}

function removeItem(index) {
  const list = [...props.modelValue];
  list.splice(index, 1);
  emit('update:modelValue', list);
}

function createNew() {
  if (!newTindakanNama.value.trim() || isSubmittingInline.value) return;
  isSubmittingInline.value = true;
  createNewTindakanApi(newTindakanNama.value, newTindakanHarga.value, newTindakanDeskripsi.value).then(data => {
    isSubmittingInline.value = false;
    if (data.success) {
      emit('refreshMaster');
      const item = data.treatment || data.tindakan; // Handle varying backend keys
      if (item) {
        const list = [...props.modelValue];
        list.push({ tindakan_id: normalizeId(item.id), jumlah: 1 });
        emit('update:modelValue', list);
      }
      newTindakanNama.value = '';
      newTindakanHarga.value = 0;
      newTindakanDeskripsi.value = '';
      selectedTindakan.value = '';
    } else {
      addNotification('danger', data.message || 'Gagal menambahkan');
    }
  }).catch(() => {
    isSubmittingInline.value = false;
  });
}
</script>
