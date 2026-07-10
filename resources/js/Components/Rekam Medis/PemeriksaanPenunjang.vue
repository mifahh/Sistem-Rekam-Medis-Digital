<template>
  <div class="mb-3">
    <div class="alert alert-info mb-3">
      <i class="fa fa-info-circle me-2"></i>
      <strong>Catatan:</strong> Pemeriksaan Penunjang bersifat opsional dan akan disimpan sebagai lampiran terpisah dari dokumen Rekam Medis.
    </div>

    <SearchableSelect
      id="select-pempenunjang"
      v-model="selectedPemPenunjang"
      :options="pemPenunjangOptions"
      label="Tambah Pemeriksaan Penunjang"
      placeholder="Cari pemeriksaan penunjang..."
      @update:modelValue="onPemPenunjangSelected"
      :disabled="selectedPemPenunjang === 'lainnya'"
    />
  </div>

  <InlineAdd
    v-if="selectedPemPenunjang === 'lainnya'"
    title="Pemeriksaan Penunjang Baru"
    :is-submitting="isSubmittingInline"
    :disable-save="!newPemPenunjangName.trim()"
    @cancel="selectedPemPenunjang = ''; newPemPenunjangName = ''; newPemPenunjangHarga = 0; newPemPenunjangDeskripsi = ''"
    @save="createNew"
  >
  <div class="row">
    <div class="col-md-4">
      <label class="form-label">Nama Pemeriksaan Penunjang Baru <span class="text-danger">*</span></label>
      <input v-model="newPemPenunjangName" type="text" class="form-control" placeholder="Contoh: Rontgen, USG, Darah Lengkap" :class="{ 'is-invalid': errors.nama_pemeriksaan_penunjang }" :disabled="isSubmittingInline">
      <small v-if="errors.nama_pemeriksaan_penunjang" class="text-danger d-block mt-1">{{ errors.nama_pemeriksaan_penunjang }}</small>
    </div>
    <div class="col-md-4">
      <label class="form-label">Harga Dasar (Rp)</label>
      <input v-model.number="newPemPenunjangHarga" type="number" class="form-control" placeholder="0" :disabled="isSubmittingInline">
    </div>
    <div class="col-md-4">
      <label class="form-label">Deskripsi</label>
      <textarea v-model="newPemPenunjangDeskripsi" class="form-control" rows="2" placeholder="Deskripsi pemeriksaan penunjang (Opsional)" :class="{ 'is-invalid': errors.deskripsi }" :disabled="isSubmittingInline"></textarea>
      <small v-if="errors.deskripsi" class="text-danger d-block mt-1">{{ errors.deskripsi }}</small>
    </div>
  </div>
  </InlineAdd>

  <div v-if="modelValue.length > 0" class="mt-3">
    <div class="table-responsive mb-3">
      <table class="table table-sm align-middle">
        <thead>
          <tr>
            <th>Pemeriksaan</th>
            <th>Harga</th>
            <th style="width: 100px;">Jumlah</th>
            <th class="text-center">Subtotal</th>
            <th style="width: 100px;"></th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(item, index) in modelValue" :key="index">
            <td>{{ getPemPenunjangName(item.pemeriksaan_penunjang_id) }}</td>
            <td>Rp{{ formatCurrency(getHarga(item)) }}</td>
            <td>
              <input v-model.number="item.jumlah" type="number" min="1" class="form-control form-control-sm"
                :class="{ 'is-invalid': errors['pemeriksaan_penunjang.' + index + '.jumlah'] }">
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

    <!-- Keterangan dan File Uploads -->
    <div class="mt-4">
      <div v-for="(item, index) in modelValue" :key="`detail-${index}`" class="card mb-3">
        <div class="card-body p-3">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <strong>{{ getPemPenunjangName(item.pemeriksaan_penunjang_id) }} - Detail & File <i class="fa fa-file-medical"></i></strong>
          </div>

          <!-- Keterangan -->
          <div class="mb-3">
            <label class="form-label text-sm">Keterangan</label>
            <textarea
              v-model="item.keterangan"
              class="form-control form-control-sm"
              rows="2"
              placeholder="Keterangan pemeriksaan penunjang"
              :class="{ 'is-invalid': errors['pemeriksaan_penunjang.' + index + '.keterangan'] }"
            ></textarea>
            <small v-if="errors['pemeriksaan_penunjang.' + index + '.keterangan']" class="text-danger">
              {{ errors['pemeriksaan_penunjang.' + index + '.keterangan'] }}
            </small>
          </div>

          <!-- File Uploads -->
          <div class="mb-2">
            <label class="form-label text-sm d-flex align-items-center">
              <i class="fa fa-file me-2"></i> Upload File / Dokumen
            </label>
            <div class="mb-2">
              <small class="text-secondary">Format: PDF, Word, Gambar (Max 10MB per file)</small>
            </div>
            <input
              type="file"
              class="form-control form-control-sm"
              @change="(e) => handleFileSelected(e, index)"
              :disabled="isUploadingFile[index]"
              accept=".pdf,.docx,.doc,.jpg,.jpeg,.png,.gif"
              multiple
            />
          </div>

          <!-- Uploaded Files List -->
          <div v-if="item.files && item.files.length > 0" class="mt-3">
            <small class="text-secondary d-block mb-2"><strong>File yang Diunggah:</strong></small>
            <div class="list-group list-group-sm">
              <div v-for="(file, fileIndex) in item.files" :key="fileIndex" class="list-group-item px-2 py-2 d-flex justify-content-between align-items-center">
                <div class="text-sm flex-grow-1 text-truncate" style="max-width: 70%;">
                  <i :class="getFileIcon(file.extension)" class="me-2"></i>
                  <span>
                    {{ file.nama_file_asli }}
                  </span>
                  <small class="text-secondary ms-2">({{ formatFileSize(file.ukuran_file) }})</small>
                  <span v-if="file.id && !file.file" class="badge bg-info ms-2">File tersimpan</span>
                </div>
                <button
                  class="btn btn-sm btn-outline-danger ms-2"
                  @click="removeFile(index, fileIndex)"
                  :disabled="isUploadingFile[index]"
                >
                  <i :class="'fa fa-trash'"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div v-else class="text-center text-secondary py-3">
    <i class="fa fa-flask mb-2" style="font-size: 2rem;"></i>
    <p class="mb-0">Belum ada pemeriksaan penunjang ditambahkan</p>
  </div>
</template>

<script setup>
import { ref, computed, inject } from 'vue';
import axios from 'axios';
import SearchableSelect from '@/Components/SearchableSelect.vue';
import InlineAdd from '@/Components/InlineAdd.vue';
import { formatCurrency } from '@/helpers/stringHelper';
import { calculateHargaItem, calculateSubtotalItem, calculateTotalItems, createNewPemeriksaanPenunjangApi } from '@/helpers/rekamMedisHelper';
import { findMasterItem, hasUsedId, normalizeId } from '@/helpers/idHelper';

const props = defineProps({
  modelValue: { type: Array, required: true },
  masterData: { type: Array, required: true },
  errors: { type: Object, default: () => ({}) }
});

const emit = defineEmits(['update:modelValue', 'refreshMaster']);
const addNotification = inject('addNotification');

const selectedPemPenunjang = ref('');
const newPemPenunjangName = ref('');
const newPemPenunjangHarga = ref(0);
const newPemPenunjangDeskripsi = ref('');
const isSubmittingInline = ref(false);
const isUploadingFile = ref({});

const availableData = computed(() => {
  const usedIds = props.modelValue.map(i => i.pemeriksaan_penunjang_id);
  return props.masterData.filter(d => d.is_active && !hasUsedId(usedIds, d.id));
});

const pemPenunjangOptions = computed(() => {
  const opts = availableData.value.map(d => ({ id: d.id, label: `${d.nama_pemeriksaan_penunjang} — Rp${formatCurrency(d.harga_dasar)}` }));
  opts.push({ id: 'lainnya', label: '+ Tambah Baru' });
  return opts;
});

function getPemPenunjangName(id) {
  const item = findMasterItem(props.masterData, id);
  return item ? item.nama_pemeriksaan_penunjang : 'Unknown';
}

function getHarga(item) {
  return calculateHargaItem(item, props.masterData, 'pemeriksaan_penunjang_id', 'harga_dasar');
}

function getSubtotal(item) {
  return calculateSubtotalItem(item, props.masterData, 'pemeriksaan_penunjang_id', 'harga_dasar');
}

function getTotal() {
  return calculateTotalItems(props.modelValue, props.masterData, 'pemeriksaan_penunjang_id', 'harga_dasar');
}

function onPemPenunjangSelected(val) {
  if (val && val !== 'lainnya') {
    const master = findMasterItem(props.masterData, val);
    if (master) {
      const list = [...props.modelValue];
      list.push({
        pemeriksaan_penunjang_id: normalizeId(master.id),
        jumlah: 1,
        keterangan: '',
        files: [],
        harga_saat_ini: master.harga_dasar
      });
      emit('update:modelValue', list);
    }
    selectedPemPenunjang.value = '';
  }
}

function removeItem(index) {
  const list = [...props.modelValue];
  list.splice(index, 1);
  emit('update:modelValue', list);
}

function createNew() {
  if (!newPemPenunjangName.value.trim() || isSubmittingInline.value) return;
  isSubmittingInline.value = true;
  createNewPemeriksaanPenunjangApi(newPemPenunjangName.value, newPemPenunjangHarga.value, newPemPenunjangDeskripsi.value).then(data => {
    isSubmittingInline.value = false;
    if (data.success) {
      emit('refreshMaster');
      if (data.pemeriksaan_penunjang) {
        const item = data.pemeriksaan_penunjang;
        const list = [...props.modelValue];
        list.push({
          pemeriksaan_penunjang_id: normalizeId(item.id),
          jumlah: 1,
          keterangan: '',
          files: [],
          harga_saat_ini: item.harga_dasar
        });
        emit('update:modelValue', list);
      }
      newPemPenunjangName.value = '';
      newPemPenunjangHarga.value = 0;
      newPemPenunjangDeskripsi.value = '';
      selectedPemPenunjang.value = '';
    } else {
      addNotification('danger', data.message || 'Gagal menambahkan');
    }
  }).catch(() => {
    isSubmittingInline.value = false;
  });
}

function handleFileSelected(event, index) {
  const files = Array.from(event.target.files);
  if (files.length === 0) return;

  const item = props.modelValue[index];
  if (!item.files) {
    item.files = [];
  }

  for (const file of files) {
    // Validate file size (10MB)
    if (file.size > 10 * 1024 * 1024) {
      addNotification('danger', `File ${file.name} terlalu besar (Max 10MB)`);
      continue;
    }

    // Add file to item
    const extension = file.name.split('.').pop().toLowerCase();
    item.files.push({
      file: file,
      nama_file_asli: file.name,
      extension: extension,
      ukuran_file: file.size,
      mime_type: file.type,
      tipe_file: 'Hasil'
    });
  }

  // Trigger reactivity
  const list = [...props.modelValue];
  list[index] = { ...item };
  emit('update:modelValue', list);

  // Reset input
  event.target.value = '';
}

function removeFile(itemIndex, fileIndex) {
  const item = props.modelValue[itemIndex];
  if (item.files) {
    const file = item.files[fileIndex];


    // Jika file sudah tersimpan di database (punya id), lakukan request ke server untuk hapus
    if (file.id) {
      return axios.delete(route('pemeriksaan-penunjang.deleteFilePenunjang', file.id))
      .then(response => {
        const data = response.data
        if (data.success) {
          item.files.splice(fileIndex, 1);
          const list = [...props.modelValue];
          list[itemIndex] = { ...item };
          emit('update:modelValue', list);
          addNotification('success', data.message)
        } else {
          addNotification('danger', data.message || 'Gagal menyimpan')
        }
      })
      .catch(error => {
          console.log(error.response?.data);
          addNotification('danger', error.response?.data?.message || 'Gagal menyimpan')
      })
    } else {
      // Jika file baru (belum save), langsung hapus dari array
      item.files.splice(fileIndex, 1);
      const list = [...props.modelValue];
      list[itemIndex] = { ...item };
      emit('update:modelValue', list);
    }
  }
}

function getFileIcon(extension) {
  const iconMap = {
    'pdf': 'fa fa-file-pdf text-danger',
    'doc': 'fa fa-file-word text-primary',
    'docx': 'fa fa-file-word text-primary',
    'jpg': 'fa fa-file-image text-success',
    'jpeg': 'fa fa-file-image text-success',
    'png': 'fa fa-file-image text-success',
    'gif': 'fa fa-file-image text-success'
  };
  return iconMap[extension?.toLowerCase()] || 'fa fa-file text-secondary';
}

function formatFileSize(bytes) {
  if (!bytes) return '0 B';
  const k = 1024;
  const sizes = ['B', 'KB', 'MB'];
  const i = Math.floor(Math.log(bytes) / Math.log(k));
  return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
}
</script>

<style scoped>
.text-truncate {
  white-space: wrap;
}
</style>
