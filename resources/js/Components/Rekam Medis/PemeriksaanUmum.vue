<template>
  <div class="row">
    <div class="col-md-4 mb-3">
      <SearchableSelect id="nama_dokter" label="Nama Dokter" v-model="modelValue.user_id" :options="userOptions" placeholder="Pilih dokter" required/>
      <small v-if="errors.user_id" class="text-danger d-block mt-1">{{ errors.user_id }}</small>
      <!-- <label class="form-label">Dokter Hewan <span class="text-danger">*</span></label>
      <input v-model="modelValue.nama_dokter_hewan" type="text" class="form-control" placeholder="Nama dokter hewan"
        :class="{ 'is-invalid': errors.nama_dokter_hewan }">
      <small v-if="errors.nama_dokter_hewan" class="text-danger">{{ errors.nama_dokter_hewan }}</small> -->
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Tanggal <span class="text-danger">*</span></label>
      <input v-model="modelValue.tanggal" type="date" class="form-control" :class="{ 'is-invalid': errors.tanggal }">
      <small v-if="errors.tanggal" class="text-danger">{{ errors.tanggal }}</small>
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Tujuan</label>
      <input v-model="modelValue.tujuan" type="text" class="form-control" placeholder="Tujuan pemeriksaan"
        :class="{ 'is-invalid': errors.tujuan }">
      <small v-if="errors.tujuan" class="text-danger">{{ errors.tujuan }}</small>
    </div>
  </div>
  <div class="row">
    <div class="col-md-4 mb-3">
      <label class="form-label">Suhu Tubuh (°C) <span class="text-danger">*</span></label>
      <input v-model="modelValue.suhu" type="number" step="0.1" class="form-control" placeholder="Contoh: 38"
        :class="{ 'is-invalid': errors.suhu }">
      <small v-if="errors.suhu" class="text-danger">{{ errors.suhu }}</small>
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Berat Badan (kg) <span class="text-danger">*</span></label>
      <input v-model="modelValue.berat_badan" type="number" step="0.1" class="form-control" placeholder="Contoh: 5.5"
        :class="{ 'is-invalid': errors.berat_badan }">
      <small v-if="errors.berat_badan" class="text-danger">{{ errors.berat_badan }}</small>
    </div>
  </div>
  <div class="row">
    <div class="col-md-4 mb-3">
      <label class="form-label">Warna Bulu/Kulit (Ciri Fisik)</label>
      <input v-model="modelValue.ciri_fisik" type="text" class="form-control" placeholder="Masukkan ciri fisik"
        :class="{ 'is-invalid': errors.ciri_fisik }">
      <small v-if="errors.ciri_fisik" class="text-danger">{{ errors.ciri_fisik }}</small>
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Usia (Tahun)</label>
      <input v-model.number="modelValue.usia" type="number" class="form-control" placeholder="Contoh: 2"
        :class="{ 'is-invalid': errors.usia }">
      <small v-if="errors.usia" class="text-danger">{{ errors.usia }}</small>
    </div>
  </div>
  <div class="row">
    <div class="col-md-12 mb-3">
      <label class="form-label">Anamnesis <span class="text-danger">*</span></label>
      <textarea v-model="modelValue.anamnesis" class="form-control" rows="3"
        placeholder="Masukkan hasil wawancara / anamnesis" :class="{ 'is-invalid': errors.anamnesis }"></textarea>
      <small v-if="errors.anamnesis" class="text-danger">{{ errors.anamnesis }}</small>
    </div>
  </div>
</template>

<script setup>
import { computed, inject } from 'vue';
import SearchableSelect from '@/Components/SearchableSelect.vue';
import { normalizeId } from '@/helpers/idHelper';

const props = defineProps({
  modelValue: { type: Object, required: true },
  errors: { type: Object, default: () => ({}) },
  dokter: { type: Array, required: true },
});

const userOptions = computed(() => {
  return props.dokter.map(u => ({ id: normalizeId(u.id), label: `${u.nama_lengkap}` }));
});
</script>
