<template>
  <div class="mb-3">
    <SearchableSelect
      id="select-obat"
      v-model="selectedObat"
      :options="obatOptions"
      label="Tambah Obat"
      placeholder="Cari obat..."
      @update:modelValue="onObatSelected"
      :disabled="selectedObat === 'lainnya'"
    />
  </div>

  <InlineAdd
    v-if="selectedObat === 'lainnya'"
    title="Obat Baru"
    :is-submitting="isSubmittingInline"
    :disable-save="!newObatNama.trim() || !newObatSatuan.trim()"
    @cancel="selectedObat = ''; newObatNama = ''; newObatSatuan = ''; newObatHarga = 0"
    @save="createNew"
  >
    <div class="row">
      <div class="col-md-4 mb-2">
        <label class="form-label">Nama Obat Baru <span class="text-danger">*</span></label>
        <input v-model="newObatNama" type="text" class="form-control" placeholder="Contoh: Amoxicillin" :disabled="isSubmittingInline">
      </div>
      <div class="col-md-4 mb-2">
        <label class="form-label">Satuan <span class="text-danger">*</span></label>
        <input v-model="newObatSatuan" type="text" class="form-control" placeholder="Tablet, ml, dll" :disabled="isSubmittingInline">
      </div>
      <div class="col-md-4 mb-2">
        <label class="form-label">Harga Satuan (Rp)</label>
        <input v-model.number="newObatHarga" type="number" class="form-control" placeholder="0" :disabled="isSubmittingInline">
      </div>
    </div>
  </InlineAdd>

  <div v-if="modelValue.length > 0" class="mt-3">
    <div class="table-responsive">
      <table class="table table-sm align-middle">
        <thead>
          <tr>
            <th>Obat</th>
            <th>Harga Satuan</th>
            <th style="width: 100px;">Jumlah</th>
            <th class="text-center">Subtotal</th>
            <th style="width: 100px;"></th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(item, index) in modelValue" :key="index">
            <td>{{ getMasterName(item.obat_id) }}</td>
            <td>Rp{{ formatCurrency(item.harga_saat_ini) }}</td>
            <td>
              <input v-model.number="item.jumlah" type="number" min="1" class="form-control form-control-sm"
                :class="{ 'is-invalid': errors['resep.' + index + '.jumlah'] }"
                @input="item.subtotal = item.harga_saat_ini * item.jumlah">
            </td>
            <td class="text-center"><strong>Rp{{ formatCurrency(item.subtotal) }}</strong></td>
            <td>
              <button class="btn btn-sm btn-outline-danger" @click="removeItem(index)">
                <i class="fa fa-times"></i>
              </button>
            </td>
          </tr>
          <tr>
            <td colspan="3" class="text-end"><strong>Total</strong></td>
            <td class="text-center"><strong>Rp{{ formatCurrency(modelValue.reduce((acc, item) => acc + item.subtotal, 0)) }}</strong></td>
            <td></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
  <div v-else class="text-center text-secondary py-3">
    <i class="fa fa-pills mb-2" style="font-size: 2rem;"></i>
    <p class="mb-0">Belum ada obat ditambahkan</p>
  </div>
</template>

<script setup>
import { ref, computed, inject } from 'vue';
import SearchableSelect from '@/Components/SearchableSelect.vue';
import InlineAdd from '@/Components/InlineAdd.vue';
import { createNewObatApi } from '@/helpers/rekamMedisHelper';
import { formatCurrency } from '@/helpers/stringHelper';

const props = defineProps({
  modelValue: { type: Array, required: true },
  masterData: { type: Array, required: true },
  errors: { type: Object, default: () => ({}) }
});

const emit = defineEmits(['update:modelValue', 'refreshMaster']);
const addNotification = inject('addNotification');

const selectedObat = ref('');
const newObatNama = ref('');
const newObatSatuan = ref('');
const newObatHarga = ref(0);
const isSubmittingInline = ref(false);

const availableData = computed(() => {
  const usedIds = props.modelValue.map(i => i.obat_id);
  return props.masterData.filter(d => !usedIds.includes(d.id));
});

const obatOptions = computed(() => {
  const opts = availableData.value.map(d => ({ id: d.id, label: `${d.nama_obat} (${d.satuan}) — Rp${formatCurrency(d.harga_satuan)}` }));
  opts.push({ id: 'lainnya', label: '+ Tambah Baru' });
  return opts;
});

function getMasterName(id) {
  return props.masterData.find(d => d.id === id)?.nama_obat || 'Unknown';
}

function onObatSelected(val) {
  if (val && val !== 'lainnya') {
    const master = props.masterData.find(o => o.id === Number(val));
    if (master) {
      const list = [...props.modelValue];
      list.push({ obat_id: master.id, jumlah: 1, harga_saat_ini: parseFloat(master.harga_satuan), subtotal: parseFloat(master.harga_satuan) });
      emit('update:modelValue', list);
    }
    selectedObat.value = '';
  }
}

function removeItem(index) {
  const list = [...props.modelValue];
  list.splice(index, 1);
  emit('update:modelValue', list);
}

function createNew() {
  if (!newObatNama.value.trim() || !newObatSatuan.value.trim() || isSubmittingInline.value) return;
  isSubmittingInline.value = true;
  createNewObatApi(newObatNama.value, newObatSatuan.value, newObatHarga.value).then(data => {
    isSubmittingInline.value = false;
    if (data.success) {
      emit('refreshMaster');
      const item = data.drug || data.obat; // Handle varying backend keys
      if (item) {
        const list = [...props.modelValue];
        list.push({ obat_id: item.id, jumlah: 1, harga_saat_ini: parseFloat(item.harga_satuan), subtotal: parseFloat(item.harga_satuan) });
        emit('update:modelValue', list);
      }
      newObatNama.value = '';
      newObatSatuan.value = '';
      newObatHarga.value = 0;
      selectedObat.value = '';
    } else {
      addNotification('danger', data.message || 'Gagal menambahkan');
    }
  }).catch(() => {
    isSubmittingInline.value = false;
  });
}
</script>
