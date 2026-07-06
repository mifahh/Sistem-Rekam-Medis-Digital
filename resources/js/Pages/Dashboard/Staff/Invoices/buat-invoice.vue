<template>
  <div class="row mb-4">
    <div class="col-12">
      <div class="d-flex align-items-center gap-3 mb-4">
        <ArrowNav :routeFunction="goBack" color="white" size="fa-2x" direction="left" />
        <h3 class="text-white">Buat Invoice Baru</h3>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-lg-10 mx-auto">

      <!-- Patient Info -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header pb-3 pt-4 px-4">
          <h5 class="mb-0">Informasi Pasien & Pemilik</h5>
        </div>
        <div class="card-body px-4 pb-4">
          <div class="row mb-3">
            <div class="col-md-6">
              <SearchableSelect
                id="select-hewan"
                v-model="formData.hewan_id"
                :options="hewanOptions"
                label="Pilih Pasien / Hewan"
                placeholder="Cari pasien (opsional)..."
                @update:modelValue="onHewanSelected"
              />
              <small v-if="errors.hewan_id" class="text-danger d-block mt-1">{{ errors.hewan_id }}</small>
            </div>
            <div class="col-md-6">
              <SearchableText
                id="select-penerima"
                v-model="formData.nama_penerima"
                :options="pemilikOptions"
                label="Nama Penerima"
                placeholder="Cari atau ketik nama penerima..."
                @update:modelValue="onPemilikSelected"
                required
                :error="errors.nama_penerima"
              />
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Nomor Telepon</label>
              <input
                v-model="formData.nomor_telepon"
                type="text"
                class="form-control"
                :class="{ 'is-invalid': errors.nomor_telepon }"
                placeholder="Nomor telepon penerima"
              >
              <small v-if="errors.nomor_telepon" class="text-danger d-block mt-1">{{ errors.nomor_telepon }}</small>
            </div>
            <div class="col-md-6">
              <label class="form-label">Harga Jasa Dokter (Rp)</label>
              <input
                v-model.number="formData.harga_jasa_dokter"
                type="number"
                class="form-control"
                :class="{ 'is-invalid': errors.harga_jasa_dokter }"
                placeholder="0"
                min="0"
              >
              <small v-if="errors.harga_jasa_dokter" class="text-danger d-block mt-1">{{ errors.harga_jasa_dokter }}</small>
            </div>
          </div>

          <div>
            <label class="form-label">Alamat</label>
            <textarea
              v-model="formData.alamat"
              class="form-control"
              :class="{ 'is-invalid': errors.alamat }"
              rows="2"
              placeholder="Alamat penerima"
            ></textarea>
            <small v-if="errors.alamat" class="text-danger d-block mt-1">{{ errors.alamat }}</small>
          </div>
        </div>
      </div>

      <!-- Tindakan Section -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header pb-3 pt-4 px-4">
          <h5 class="mb-0">Tindakan / Terapi</h5>
        </div>
        <div class="card-body px-4 pb-4">
          <Tindakan
            v-model="formData.items.tindakan"
            :masterData="masterTindakan"
            :errors="errors"
            @refreshMaster="refreshMasterTindakan"
          />
        </div>
      </div>

      <!-- Resep / Obat Section -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header pb-3 pt-4 px-4">
          <h5 class="mb-0">Obat / Resep</h5>
        </div>
        <div class="card-body px-4 pb-4">
          <Resep
            v-model="formData.items.resep"
            :masterData="masterObat"
            :errors="errors"
            @refreshMaster="refreshMasterObat"
          />
        </div>
      </div>

      <!-- Penitipan Section -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header pb-3 pt-4 px-4 d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Penitipan</h5>
          <button
            v-if="formData.items.penitipan.length < 1"
            @click="addPenitipan"
            class="btn btn-sm btn-info mb-0"
          >
            <i class="fa fa-plus me-1"></i><span class="d-none d-md-inline">Tambah Penitipan</span>
          </button>
        </div>
        <div class="card-body px-4 pb-4">
          <div v-if="formData.items.penitipan.length > 0">
            <div class="table-responsive">
              <table class="table table-sm align-middle">
                <thead>
                  <tr>
                    <th>Harga per Hari</th>
                    <th style="width: 120px;">Tanggal Mulai</th>
                    <th style="width: 120px;">Tanggal Selesai</th>
                    <th style="width: 80px;">Jumlah Hari</th>
                    <th class="text-center">Subtotal</th>
                    <th style="width: 100px;"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(item, index) in formData.items.penitipan" :key="index">
                    <td>
                      <input
                        v-model.number="item.harga_per_hari"
                        type="number"
                        class="form-control form-control-sm"
                        :class="{ 'is-invalid': errors[`penitipan.${index}.harga_per_hari`] }"
                        placeholder="0"
                        min="0"
                        @input="calculatePenitipan(index)"
                      >
                      <small v-if="errors[`penitipan.${index}.harga_per_hari`]" class="text-danger d-block mt-1">{{ errors[`penitipan.${index}.harga_per_hari`] }}</small>
                    </td>
                    <td>
                      <input
                        v-model="item.tanggal_mulai"
                        type="date"
                        class="form-control form-control-sm"
                        :class="{ 'is-invalid': errors[`penitipan.${index}.tanggal_mulai`] }"
                        :max="item.tanggal_selesai || ''"
                        @change="calculatePenitipan(index)"
                      >
                      <small v-if="errors[`penitipan.${index}.tanggal_mulai`]" class="text-danger d-block mt-1">{{ errors[`penitipan.${index}.tanggal_mulai`] }}</small>
                    </td>
                    <td>
                      <input
                        v-model="item.tanggal_selesai"
                        type="date"
                        class="form-control form-control-sm"
                        :class="{ 'is-invalid': errors[`penitipan.${index}.tanggal_selesai`] }"
                        :min="item.tanggal_mulai || ''"
                        @change="calculatePenitipan(index)"
                      >
                      <small v-if="errors[`penitipan.${index}.tanggal_selesai`]" class="text-danger d-block mt-1">{{ errors[`penitipan.${index}.tanggal_selesai`] }}</small>
                    </td>
                    <td class="text-center">{{ item.jumlah_hari }}</td>
                    <td class="text-center"><strong>Rp{{ formatCurrency(item.subtotal) }}</strong></td>
                    <td>
                      <button class="btn btn-sm btn-outline-danger" @click="removePenitipan(index)">
                        <i class="fa fa-times"></i>
                      </button>
                    </td>
                  </tr>
                  <tr>
                    <td colspan="5" class="text-end"><strong>Total Penitipan</strong></td>
                    <td class="text-center"><strong>Rp{{ formatCurrency(getTotalPenitipan()) }}</strong></td>
                    <td></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <div v-else class="text-center text-secondary py-3">
            <p class="mb-0">Belum ada penitipan ditambahkan</p>
          </div>
        </div>
      </div>

      <!-- Rawat Inap / Intensif Section -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header pb-3 pt-4 px-4 d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Rawat Inap / Intensif</h5>
          <button
            v-if="formData.items.rawatInap.length < 1"
            @click="addRawatInap"
            class="btn btn-sm btn-info mb-0"
          >
            <i class="fa fa-plus me-1"></i> <span class="d-none d-md-inline">Tambah Rawat Inap</span>
          </button>
        </div>
        <div class="card-body px-4 pb-4">
          <div v-if="formData.items.rawatInap.length > 0">
            <div class="table-responsive">
              <table class="table table-sm align-middle">
                <thead>
                  <tr>
                    <th>Tipe Rawat</th>
                    <th>Harga per Hari</th>
                    <th style="width: 120px;">Tanggal Mulai</th>
                    <th style="width: 120px;">Tanggal Selesai</th>
                    <th style="width: 80px;">Jumlah Hari</th>
                    <th class="text-center">Subtotal</th>
                    <th style="width: 100px;"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(item, index) in formData.items.rawatInap" :key="index">
                    <td>
                      <select
                        v-model="item.tipe"
                        class="form-select form-select-sm"
                        :class="{ 'is-invalid': errors[`rawatInap.${index}.tipe`] }"
                      >
                        <option value="">Pilih tipe</option>
                        <option value="inap">Inap</option>
                        <option value="intensif">Intensif</option>
                      </select>
                      <small v-if="errors[`rawatInap.${index}.tipe`]" class="text-danger d-block mt-1">{{ errors[`rawatInap.${index}.tipe`] }}</small>
                    </td>
                    <td>
                      <input
                        v-model.number="item.harga_per_hari"
                        type="number"
                        class="form-control form-control-sm"
                        :class="{ 'is-invalid': errors[`rawatInap.${index}.harga_per_hari`] }"
                        placeholder="0"
                        min="0"
                        @input="calculateRawatInap(index)"
                      >
                      <small v-if="errors[`rawatInap.${index}.harga_per_hari`]" class="text-danger d-block mt-1">{{ errors[`rawatInap.${index}.harga_per_hari`] }}</small>
                    </td>
                    <td>
                      <input
                        v-model="item.tanggal_mulai"
                        type="date"
                        class="form-control form-control-sm"
                        :class="{ 'is-invalid': errors[`rawatInap.${index}.tanggal_mulai`] }"
                        :max="item.tanggal_selesai || ''"
                        @change="calculateRawatInap(index)"
                      >
                      <small v-if="errors[`rawatInap.${index}.tanggal_mulai`]" class="text-danger d-block mt-1">{{ errors[`rawatInap.${index}.tanggal_mulai`] }}</small>
                    </td>
                    <td>
                      <input
                        v-model="item.tanggal_selesai"
                        type="date"
                        class="form-control form-control-sm"
                        :class="{ 'is-invalid': errors[`rawatInap.${index}.tanggal_selesai`] }"
                        :min="item.tanggal_mulai || ''"
                        @change="calculateRawatInap(index)"
                      >
                      <small v-if="errors[`rawatInap.${index}.tanggal_selesai`]" class="text-danger d-block mt-1">{{ errors[`rawatInap.${index}.tanggal_selesai`] }}</small>
                    </td>
                    <td class="text-center">{{ item.jumlah_hari }}</td>
                    <td class="text-center"><strong>Rp{{ formatCurrency(item.subtotal) }}</strong></td>
                    <td>
                      <button class="btn btn-sm btn-outline-danger" @click="removeRawatInap(index)">
                        <i class="fa fa-times"></i>
                      </button>
                    </td>
                  </tr>
                  <tr>
                    <td colspan="5" class="text-end"><strong>Total Rawat Inap</strong></td>
                    <td class="text-center"><strong>Rp{{ formatCurrency(getTotalRawatInap()) }}</strong></td>
                    <td></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <div v-else class="text-center text-secondary py-3">
            <p class="mb-0">Belum ada rawat inap ditambahkan</p>
          </div>
        </div>
      </div>

      <!-- Kategori Lain-lain Section -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header pb-3 pt-4 px-4 d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Kategori Lain-lain</h5>
          <button @click="addLainnya" class="btn btn-sm btn-info mb-0">
            <i class="fa fa-plus me-1"></i><span class="d-none d-md-inline">Tambah Item</span>
          </button>
        </div>
        <div class="card-body px-4 pb-4">
          <div v-if="formData.items.lainnya.length > 0">
            <div class="table-responsive">
              <table class="table table-sm align-middle">
                <thead>
                  <tr>
                    <th>Nama Item</th>
                    <th class="text-center">Subtotal</th>
                    <th style="width: 100px;"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(item, index) in formData.items.lainnya" :key="index">
                    <td>
                      <input
                        v-model="item.nama"
                        type="text"
                        class="form-control form-control-sm"
                        :class="{ 'is-invalid': errors[`lainnya.${index}.nama`] }"
                        placeholder="Nama item"
                      >
                      <small v-if="errors[`lainnya.${index}.nama`]" class="text-danger d-block mt-1">{{ errors[`lainnya.${index}.nama`] }}</small>
                    </td>
                    <td>
                      <input
                        v-model.number="item.subtotal"
                        type="number"
                        class="form-control form-control-sm text-end"
                        :class="{ 'is-invalid': errors[`lainnya.${index}.subtotal`] }"
                        placeholder="0"
                        min="0"
                      >
                      <small v-if="errors[`lainnya.${index}.subtotal`]" class="text-danger d-block mt-1">{{ errors[`lainnya.${index}.subtotal`] }}</small>
                    </td>
                    <td class="text-center">
                      <button class="btn btn-sm btn-outline-danger" @click="removeLainnya(index)">
                        <i class="fa fa-times"></i>
                      </button>
                    </td>
                  </tr>
                  <tr>
                    <td class="text-end"><strong>Total Lain-lain</strong></td>
                    <td class="text-center"><strong>Rp{{ formatCurrency(getTotalLainnya()) }}</strong></td>
                    <td></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <div v-else class="text-center text-secondary py-3">
            <p class="mb-0">Belum ada item lain-lain ditambahkan</p>
          </div>
        </div>
      </div>

      <!-- Total Keseluruhan -->
      <div class="card mb-4 shadow-sm bg-light">
        <div class="card-body px-4 py-3">
          <div class="row mb-3">
            <div class="col-md-6">
              <p class="text-sm text-secondary mb-1">Total Tindakan</p>
              <h6 class="mb-0">Rp{{ formatCurrency(getTotalTindakan()) }}</h6>
            </div>
            <div class="col-md-6">
              <p class="text-sm text-secondary mb-1">Total Obat</p>
              <h6 class="mb-0">Rp{{ formatCurrency(getTotalObat()) }}</h6>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-6">
              <p class="text-sm text-secondary mb-1">Total Penitipan</p>
              <h6 class="mb-0">Rp{{ formatCurrency(getTotalPenitipan()) }}</h6>
            </div>
            <div class="col-md-6">
              <p class="text-sm text-secondary mb-1">Total Rawat Inap</p>
              <h6 class="mb-0">Rp{{ formatCurrency(getTotalRawatInap()) }}</h6>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-6">
              <p class="text-sm text-secondary mb-1">Total Lain-lain</p>
              <h6 class="mb-0">Rp{{ formatCurrency(getTotalLainnya()) }}</h6>
            </div>
            <div class="col-md-6">
              <p class="text-sm text-secondary mb-1">Harga Jasa Dokter</p>
              <h6 class="mb-0">Rp{{ formatCurrency(formData.harga_jasa_dokter) }}</h6>
            </div>
          </div>
          <hr class="my-3">
          <div class="row">
            <div class="col-12">
              <p class="text-sm text-secondary mb-1">TOTAL KESELURUHAN</p>
              <h4 class="mb-0 text-primary">Rp{{ formatCurrency(getTotalKeseluruhan()) }}</h4>
            </div>
          </div>
        </div>
      </div>

      <!-- Action Button -->
      <div class="card mb-4 shadow-sm">
        <div class="card-body px-4 pb-4">
          <div class="d-flex gap-2">
            <button
              class="btn btn-primary flex-grow-1"
              @click="submitInvoice"
              :disabled="isSubmitting"
            >
              <i class="fa fa-save me-2"></i> {{ isSubmitting ? 'Menyimpan...' : 'Simpan Invoice' }}
            </button>
            <button class="btn btn-secondary" @click="goBack" :disabled="isSubmitting">
              <i class="fa fa-times me-2"></i> Batal
            </button>
          </div>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup>
import Layout from '@/Layouts/Layout.vue';
import { ref, reactive, computed, onMounted, inject } from 'vue';
import { router } from '@inertiajs/vue3';
import Tindakan from '@/Components/Rekam Medis/Tindakan.vue';
import Resep from '@/Components/Rekam Medis/Resep.vue';
import SearchableSelect from '@/Components/SearchableSelect.vue';
import SearchableText from '@/Components/SearchableText.vue';
import { clearErrors, flattenErrors } from '@/helpers/formHelper';
import { apiRequest } from '@/helpers/fetchHelper';
import { formatCurrency } from '@/helpers/stringHelper';
import ArrowNav from '@/Components/ArrowNav.vue';

defineOptions({ layout: Layout })

const addNotification = inject('addNotification');

const isSubmitting = ref(false);
const errors = reactive({});

const masterPemilik = ref([]);
const masterHewan = ref([]);
const masterTindakan = ref([]);
const masterObat = ref([]);

const formData = reactive({
  hewan_id: null,
  pemilik_id: null,
  nama_penerima: '',
  nomor_telepon: '',
  alamat: '',
  harga_jasa_dokter: 0,
  items: {
    tindakan: [],
    resep: [],
    penitipan: [],
    rawatInap: [],
    lainnya: []
  }
});

const hewanOptions = computed(() => {
  return masterHewan.value.map(h => ({
    id: h.id,
    label: `${h.nama_hewan} (${h.pemilik?.nama_lengkap || 'N/A'})`
  }));
});

const pemilikOptions = computed(() => {
  return masterPemilik.value.map(p => ({
    id: p.id,
    label: p.nama_lengkap
  }));
});

onMounted(() => {
  document.title = 'Buat Invoice - K-One Animal Care';
  loadMasterData();
});

function loadMasterData() {
  fetch(route('hewan.getAllData')).then(r => r.json()).then(d => { masterHewan.value = d; });
  fetch(route('pemilik.getAllData')).then(r => r.json()).then(d => { masterPemilik.value = d; });
  fetch(route('tindakan.getData')).then(r => r.json()).then(d => { masterTindakan.value = d; });
  fetch(route('obat.getData')).then(r => r.json()).then(d => { masterObat.value = d; });
}

function refreshMasterTindakan() {
  fetch(route('tindakan.getData')).then(r => r.json()).then(d => { masterTindakan.value = d; });
}

function refreshMasterObat() {
  fetch(route('obat.getData')).then(r => r.json()).then(d => { masterObat.value = d; });
}

function onHewanSelected(val) {
  if (val) {
    const hewan = masterHewan.value.find(h => h.id === Number(val));
    if (hewan) {
      formData.hewan_id = hewan.id;
      formData.pemilik_id = hewan.pemilik_id;
      formData.nama_penerima = hewan.pemilik?.nama_lengkap || '';
      formData.nomor_telepon = hewan.pemilik?.nomor_telepon || '';
      formData.alamat = hewan.pemilik?.alamat || '';
    }
  }
}

function onPemilikSelected(val) {
  if (val) {
    const pemilik = masterPemilik.value.find(p => p.nama_lengkap === val);
    if (pemilik) {
      formData.pemilik_id = pemilik.id;
      formData.nama_penerima = pemilik.nama_lengkap;
      formData.nomor_telepon = pemilik.nomor_telepon;
      formData.alamat = pemilik.alamat;
    }
  }
}

function addPenitipan() {
  formData.items.penitipan.push({
    harga_per_hari: 0,
    tanggal_mulai: '',
    tanggal_selesai: '',
    jumlah_hari: 0,
    subtotal: 0
  });
}

function removePenitipan(index) {
  formData.items.penitipan.splice(index, 1);
}

function calculatePenitipan(index) {
  const item = formData.items.penitipan[index];

  if (!item.tanggal_mulai || !item.tanggal_selesai) {
    item.jumlah_hari = 0;
    item.subtotal = 0;
    return;
  }

  const start = new Date(item.tanggal_mulai);
  const end = new Date(item.tanggal_selesai);

  if (end < start) {
    item.jumlah_hari = 0;
    item.subtotal = 0;
    return;
  }

  const days = Math.ceil((end - start) / (1000 * 60 * 60 * 24)) + 1;
  item.jumlah_hari = Math.max(1, days);
  item.subtotal = item.harga_per_hari * item.jumlah_hari;
}

function addRawatInap() {
  formData.items.rawatInap.push({
    tipe: '',
    harga_per_hari: 0,
    tanggal_mulai: '',
    tanggal_selesai: '',
    jumlah_hari: 0,
    subtotal: 0
  });
}

function removeRawatInap(index) {
  formData.items.rawatInap.splice(index, 1);
}

function calculateRawatInap(index) {
  const item = formData.items.rawatInap[index];

  if (!item.tanggal_mulai || !item.tanggal_selesai) {
    item.jumlah_hari = 0;
    item.subtotal = 0;
    return;
  }

  const start = new Date(item.tanggal_mulai);
  const end = new Date(item.tanggal_selesai);

  if (end < start) {
    item.jumlah_hari = 0;
    item.subtotal = 0;
    return;
  }

  const days = Math.ceil((end - start) / (1000 * 60 * 60 * 24)) + 1;
  item.jumlah_hari = Math.max(1, days);
  item.subtotal = item.harga_per_hari * item.jumlah_hari;
}

function addLainnya() {
  formData.items.lainnya.push({
    nama: '',
    subtotal: 0
  });
}

function removeLainnya(index) {
  formData.items.lainnya.splice(index, 1);
}

function getTotalTindakan() {
  return formData.items.tindakan.reduce((acc, item) => {
    const tindakan = masterTindakan.value.find(t => t.id === item.tindakan_id);
    return acc + ((tindakan?.harga_dasar || 0) * item.jumlah);
  }, 0);
}

function getTotalObat() {
  return formData.items.resep.reduce((acc, item) => {
    const obat = masterObat.value.find(o => o.id === item.obat_id);
    return acc + ((obat?.harga_satuan || 0) * item.jumlah);
  }, 0);
}

function getTotalPenitipan() {
  return formData.items.penitipan.reduce((acc, item) => acc + item.subtotal, 0);
}

function getTotalRawatInap() {
  return formData.items.rawatInap.reduce((acc, item) => acc + item.subtotal, 0);
}

function getTotalLainnya() {
  return formData.items.lainnya.reduce((acc, item) => acc + item.subtotal, 0);
}

function getTotalKeseluruhan() {
  return getTotalTindakan() + getTotalObat() + getTotalPenitipan() + getTotalRawatInap() + getTotalLainnya() + formData.harga_jasa_dokter;
}

function submitInvoice() {
  if (isSubmitting.value) return;

  isSubmitting.value = true;
  clearErrors(errors);

  const payload = {
    hewan_id: formData.hewan_id,
    pemilik_id: formData.pemilik_id,
    nama_penerima: formData.nama_penerima,
    nomor_telepon: formData.nomor_telepon,
    alamat: formData.alamat,
    harga_jasa_dokter: formData.harga_jasa_dokter,
    jumlah_total: getTotalKeseluruhan(),
    items: {
      tindakan: formData.items.tindakan,
      resep: formData.items.resep,
      penitipan: formData.items.penitipan,
      rawatInap: formData.items.rawatInap,
      lainnya: formData.items.lainnya
    }
  };

  apiRequest(route('invoice.store'), 'POST', payload)
    .then(data => {
      if (data.success) {
        addNotification('success', data.message || 'Invoice berhasil dibuat');
        router.visit(route('daftar-pembayaran'));
      } else if (data.errors) {
        Object.assign(errors, flattenErrors(data.errors));
        addNotification('danger', 'Periksa kembali data yang disubmit');
      } else {
        addNotification('danger', data.message || 'Gagal membuat invoice');
      }
      isSubmitting.value = false;
    })
    .catch(err => {
      addNotification('danger', err?.message || 'Terjadi kesalahan sistem');
      isSubmitting.value = false;
    });
}

function goBack() {
  if (window.history.length > 1) {
    window.history.back();
  } else {
    router.visit(route('daftar-pembayaran'));
  }
}
</script>

<style scoped>
.card {
  border: 0;
  box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

@media print {
  body { background: white !important; }
  .btn, .d-flex.gap-3, header, .navbar, .sidebar { display: none !important; }
  .card { box-shadow: none !important; border: 1px solid #dee2e6 !important; }
  main { margin-left: 0 !important; padding: 0 !important; }
}
</style>
