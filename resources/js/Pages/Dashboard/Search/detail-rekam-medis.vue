<template>
  <div class="row mb-4">
    <div class="col-12">
      <div class="d-flex align-items-center gap-3 mb-4">
        <ArrowNav :routeFunction="goBack" color="white" size="fa-2x" direction="left" />
        <h3 class="text-white">Detail Rekam Medis Pasien</h3>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-lg-10 mx-auto">

      <!-- Patient Info -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header pb-3 pt-4 px-4">
          <h5 class="mb-0">Informasi Pasien</h5>
        </div>
        <div class="card-body px-4 pb-4">
          <div class="row mb-3">
            <div class="col-md-6">
              <p class="text-sm text-secondary mb-1">Nama Pasien</p>
              <h6 class="mb-3">{{ record.hewan?.nama_hewan || '-' }}</h6>
            </div>
            <div class="col-md-6">
              <p class="text-sm text-secondary mb-1">Spesies / Jenis</p>
              <h6 class="mb-3">{{ record.hewan?.jenis?.nama_jenis || '-' }}</h6>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-6">
              <p class="text-sm text-secondary mb-1">Pemilik</p>
              <h6 class="mb-3">{{ record.hewan?.pemilik?.nama_lengkap || '-' }}</h6>
            </div>
            <div class="col-md-6">
              <p class="text-sm text-secondary mb-1">Nomor Telepon Pemilik</p>
              <h6 class="mb-3">{{ record.hewan?.pemilik?.nomor_telepon || '-' }}</h6>
            </div>
          </div>
        </div>
      </div>

      <!-- Step 1: Pemeriksaan Umum -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header pb-3 pt-4 px-4 d-flex justify-content-between align-items-center">
          <h5 class="mb-0 mr-1">Pemeriksaan Umum</h5>
          <div v-if="!record.is_locked && page.props.auth.user.role === 'dokter'">
            <button v-if="!editingStep1" @click="startEdit(1)" class="btn btn-sm btn-info mb-0">Edit</button>
            <div v-else class="btn-group btn-group-sm mb-0">
               <button @click="saveStep(1)" class="btn btn-success" :disabled="isSubmitting">Simpan</button>
               <button @click="cancelEdit(1)" class="btn btn-secondary" :disabled="isSubmitting">Batal</button>
            </div>
          </div>
        </div>
        <div class="card-body px-4 pb-4">
          <!-- View -->
          <div v-if="!editingStep1">
            <div class="row mb-3">
              <div class="col-md-6">
                <p class="text-sm text-secondary mb-1">Dokter Hewan</p>
                <h6 class="mb-3">{{ record.dokter?.nama_lengkap || '-' }}</h6>
              </div>
              <div class="col-md-6">
                <p class="text-sm text-secondary mb-1">Tanggal Pemeriksaan</p>
                <h6 class="mb-3">{{ formatDate(record.tanggal) || '-' }}</h6>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-md-6">
                <p class="text-sm text-secondary mb-1">Tujuan</p>
                <h6 class="mb-3">{{ record.tujuan || '-' }}</h6>
              </div>
              <div class="col-md-6">
                <p class="text-sm text-secondary mb-1">Suhu Tubuh / Berat Badan</p>
                <h6 class="mb-3">{{ record.suhu }}°C / {{ record.berat_badan }} kg</h6>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-md-6">
                <p class="text-sm text-secondary mb-1">Warna Bulu/Kulit (Ciri Fisik)</p>
                <h6 class="mb-3">{{ record.ciri_fisik || '-'}}</h6>
              </div>
              <div class="col-md-6">
                <p class="text-sm text-secondary mb-1">Usia (Tahun)</p>
                <h6 class="mb-3">{{ record.usia || '-' }}</h6>
              </div>
            </div>
            <div>
                <p class="text-sm text-secondary mb-1">Anamnesis</p>
                <div class="alert alert-light border mb-0" role="alert">
                    <p class="mb-0 text-dark" style="white-space: pre-wrap;">{{ record.anamnesis }}</p>
                </div>
            </div>
          </div>
          <!-- Edit -->
          <div v-else>
            <PemeriksaanUmum
              v-model="formStep1"
              :errors="errors"
              :dokter="dokter"
            />
          </div>
        </div>
      </div>

      <!-- Step 2: Pemeriksaan Fisik -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header pb-3 pt-4 px-4 d-flex justify-content-between align-items-center">
          <h5 class="mb-0 mr-1">Pemeriksaan Fisik</h5>
          <div v-if="!record.is_locked && page.props.auth.user.role === 'dokter'">
            <button v-if="!editingStep2" @click="startEdit(2)" class="btn btn-sm btn-info mb-0">Edit</button>
            <div v-else class="btn-group btn-group-sm mb-0">
               <button @click="saveStep(2)" class="btn btn-success" :disabled="isSubmitting">Simpan</button>
               <button @click="cancelEdit(2)" class="btn btn-secondary" :disabled="isSubmitting">Batal</button>
            </div>
          </div>
        </div>
        <div class="card-body px-4 pb-4">
          <!-- View -->
          <div v-if="!editingStep2">
            <div v-if="record.record_pemeriksaan_fisik?.length" class="list-group list-group-flush">
              <div v-for="(item, index) in record.record_pemeriksaan_fisik" :key="index" class="list-group-item px-0 pb-3 border-bottom">
                <div class="row align-items-center">
                  <div class="col-md-2 pemeriksaan-fisik">
                    <p class="text-sm mb-0 font-weight-bold">{{ item.pemeriksaan_fisik?.nama_pemeriksaan_fisik || 'Unknown' }}</p>
                    <span :class="getStatusBadgeClass(item.hasil)">{{ item.hasil }}</span>
                  </div>
                  <div class="col-md-10">
                    <p class="text-sm mb-0">{{ item.keterangan || '-' }}</p>
                  </div>
                </div>
                <hr class="horizontal dark m-0">
              </div>
            </div>
            <p v-else class="text-secondary text-center mb-0">Belum ada pemeriksaan fisik</p>
          </div>
          <!-- Edit -->
          <div v-else>
            <PemeriksaanFisik
              v-model="formStep2.pemeriksaan_fisik"
              :masterData="masterPemeriksaanFisik"
              :errors="errors"
              @refreshMaster="refreshMasterPemeriksaanFisik"
            />
          </div>
        </div>
      </div>

      <!-- Step 3: Pemeriksaan Penunjang (Optional, displayed when yh) -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header pb-3 pt-4 px-4 d-flex justify-content-between align-items-center">
          <div>
            <h5 class="mb-0 mr-1">Pemeriksaan Penunjang <span class="badge bg-secondary ms-2">Opsional</span></h5>
            <p class="text-sm text-secondary mb-0 mt-1">
              <i class="fa fa-info-circle me-1"></i>
              Lampiran terpisah dari dokumen Rekam Medis
            </p>
          </div>
          <div v-if="!record.is_locked && page.props.auth.user.role === 'dokter'">
            <button v-if="!editingStep3" @click="startEdit(3)" class="btn btn-sm btn-info mb-0">Edit</button>
            <div v-else class="btn-group btn-group-sm mb-0">
               <button @click="saveStep(3)" class="btn btn-success" :disabled="isSubmitting">Simpan</button>
               <button @click="cancelEdit(3)" class="btn btn-secondary" :disabled="isSubmitting">Batal</button>
            </div>
          </div>
        </div>
        <div class="card-body px-4 pb-4">
          <!-- View -->
          <div v-if="!editingStep3">
            <div v-if="record.record_pemeriksaan_penunjang?.length" class="table-responsive">
              <table class="table table-sm table-borderless">
                <thead>
                  <tr class="border-bottom">
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Pemeriksaan</th>
                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder">Harga</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(item, index) in record.record_pemeriksaan_penunjang" :key="index" class="border-bottom">
                    <td class="text-sm font-weight-bold">{{ item.pemeriksaan_penunjang?.nama_pemeriksaan_penunjang || 'Unknown' }}</td>
                    <td class="text-sm text-center">Rp {{ formatCurrency(item.pemeriksaan_penunjang?.harga_dasar || 0) }}</td>
                  </tr>
                  <tr>
                    <td class="text-end"><strong>Total</strong></td>
                    <td class="text-center"><strong>Rp{{ formatCurrency(record.record_pemeriksaan_penunjang.reduce((acc, item) => parseFloat(acc) + parseFloat((item.pemeriksaan_penunjang?.harga_dasar || 0) * item.jumlah ?? 0), 0)) }}</strong></td>
                  </tr>
                </tbody>
              </table>
            </div>
            <!-- Detail & Files -->
            <div v-if="record.record_pemeriksaan_penunjang?.length" class="mt-4">
              <h6 class="mb-3">Detail & File Pemeriksaan Penunjang <i class="fa fa-file-medical"></i></h6>
              <div v-for="(item, index) in record.record_pemeriksaan_penunjang" :key="`detail-${index}`" class="card mb-3">
                <div class="card-body p-3">
                  <div class="mb-2">
                    <p class="text-sm mb-1 font-weight-bold">
                      {{ item.pemeriksaan_penunjang?.nama_pemeriksaan_penunjang || 'Unknown' }}
                    </p>
                    <p class="text-sm text-secondary mb-0">{{ item.keterangan || '-' }}</p>
                  </div>
                  <!-- Files list -->
                  <div v-if="item.files_penunjang?.length" class="mt-2 ms-3">
                    <small class="text-secondary d-block mb-2"><strong>File:</strong></small>
                    <div class="list-group list-group-sm">
                      <a v-for="(file, fileIndex) in item.files_penunjang" :key="fileIndex"
                         :href="`/storage/${file.path_file}`"
                         target="_blank"
                         class="list-group-item list-group-item-action px-2 py-1 text-decoration-none">
                        <i :class="getFileIcon(file.extension)" class="me-2"></i>
                        <span>{{ file.nama_file_asli }}</span>
                        <small class="text-secondary ms-2">({{ formatFileSize(file.ukuran_file) }})</small>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <p v-else class="text-secondary text-center mb-0">Belum ada pemeriksaan penunjang ditambahkan</p>
          </div>
          <!-- Edit -->
          <div v-else>
            <PemeriksaanPenunjang
              v-model="formStep3.pemeriksaan_penunjang"
              :masterData="masterPemeriksaanPenunjang"
              :errors="errors"
              @refreshMaster="refreshMasterPemeriksaanPenunjang"
            />
          </div>
        </div>
      </div>

      <!-- Step 4: Diagnosa -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header pb-3 pt-4 px-4 d-flex justify-content-between align-items-center">
          <h5 class="mb-0 mr-1">Diagnosa</h5>
          <div v-if="!record.is_locked && page.props.auth.user.role === 'dokter'">
            <button v-if="!editingStep4" @click="startEdit(4)" class="btn btn-sm btn-info mb-0">Edit</button>
            <div v-else class="btn-group btn-group-sm mb-0">
               <button @click="saveStep(4)" class="btn btn-success" :disabled="isSubmitting">Simpan</button>
               <button @click="cancelEdit(4)" class="btn btn-secondary" :disabled="isSubmitting">Batal</button>
            </div>
          </div>
        </div>
        <div class="card-body px-4 pb-4">
          <!-- View -->
          <div v-if="!editingStep4">
            <div class="d-flex flex-wrap gap-2" v-if="record.record_diagnosa?.length">
              <span v-for="(diag, index) in record.record_diagnosa" :key="index" class="badge bg-info p-2" :title="diag.keterangan">
                {{ diag.diagnosa?.nama_diagnosa || 'Unknown' }}
              </span>
            </div>
            <p v-else class="text-secondary text-center mb-0">Belum ada diagnosa</p>
          </div>
          <!-- Edit -->
          <div v-else>
            <Diagnosa
              v-model="formStep4.diagnosa"
              :masterData="masterDiagnosa"
              :errors="errors"
              @refreshMaster="refreshMasterDiagnosa"
            />
          </div>
        </div>
      </div>

      <!-- Step 5: Terapi / Tindakan -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header pb-3 pt-4 px-4 d-flex justify-content-between align-items-center">
          <h5 class="mb-0 mr-1">Tindakan / Terapi</h5>
          <div v-if="!record.is_locked && page.props.auth.user.role === 'dokter'">
            <button v-if="!editingStep5" @click="startEdit(5)" class="btn btn-sm btn-info mb-0">Edit</button>
            <div v-else class="btn-group btn-group-sm mb-0">
               <button @click="saveStep(5)" class="btn btn-success" :disabled="isSubmitting">Simpan</button>
               <button @click="cancelEdit(5)" class="btn btn-secondary" :disabled="isSubmitting">Batal</button>
            </div>
          </div>
        </div>
        <div class="card-body px-4 pb-4">
          <!-- View -->
          <div v-if="!editingStep5">
             <div class="table-responsive" v-if="record.record_tindakan?.length">
              <table class="table table-sm table-borderless">
                <thead>
                  <tr class="border-bottom">
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Tindakan</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Harga</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Jumlah</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Subtotal</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(item, index) in record.record_tindakan" :key="index" class="border-bottom">
                    <td class="text-sm font-weight-bold">{{ item.tindakan?.nama_tindakan || 'Unknown' }}</td>
                    <td class="text-sm">Rp {{ formatCurrency(item.tindakan?.harga_dasar || 0) }}</td>
                    <td class="text-sm">{{ item.jumlah }}</td>
                    <td class="text-sm">Rp {{ formatCurrency((item.tindakan?.harga_dasar || 0) * item.jumlah) }}</td>
                  </tr>
                  <tr>
                    <td colspan="3" class="text-end"><strong>Total</strong></td>
                    <td><strong>Rp{{ formatCurrency(record.record_tindakan.reduce((acc, item) => parseFloat(acc) + parseFloat((item.tindakan?.harga_dasar || 0) * item.jumlah ?? 0), 0)) }}</strong></td>
                  </tr>
                </tbody>
              </table>
            </div>
            <p v-else class="text-secondary text-center mb-0">Belum ada tindakan</p>
          </div>
          <!-- Edit -->
          <div v-else>
            <Tindakan
              v-model="formStep5.tindakan"
              :masterData="masterTindakan"
              :errors="errors"
              @refreshMaster="refreshMasterTindakan"
            />
          </div>
        </div>
      </div>

      <!-- Step 6: Obat / Resep -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header pb-3 pt-4 px-4 d-flex justify-content-between align-items-center">
          <h5 class="mb-0 mr-1">Obat / Resep</h5>
          <div v-if="!record.is_locked && page.props.auth.user.role === 'dokter'">
            <button v-if="!editingStep6" @click="startEdit(6)" class="btn btn-sm btn-info mb-0">Edit</button>
            <div v-else class="btn-group btn-group-sm mb-0">
               <button @click="saveStep(6)" class="btn btn-success" :disabled="isSubmitting">Simpan</button>
               <button @click="cancelEdit(6)" class="btn btn-secondary" :disabled="isSubmitting">Batal</button>
            </div>
          </div>
        </div>
        <div class="card-body px-4 pb-4">
          <!-- View -->
          <div v-if="!editingStep6">
            <div class="table-responsive" v-if="record.record_resep?.length">
              <table class="table table-sm table-borderless">
                <thead>
                  <tr class="border-bottom">
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Nama Obat</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Harga</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Jumlah</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Subtotal</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(item, index) in record.record_resep" :key="index" class="border-bottom">
                    <td class="text-sm font-weight-bold">{{ item.obat?.nama_obat || 'Unknown' }} <small>({{item.obat?.satuan}})</small></td>
                    <td class="text-sm">Rp {{ formatCurrency(item.obat?.harga_satuan || 0) }}</td>
                    <td class="text-sm">{{ item.jumlah }}</td>
                    <td class="text-sm">Rp {{ formatCurrency((item.obat?.harga_satuan || 0) * item.jumlah) }}</td>
                  </tr>
                  <tr>
                    <td colspan="3" class="text-end"><strong>Total</strong></td>
                    <td><strong>Rp{{ formatCurrency(record.record_resep.reduce((acc, item) => parseFloat(acc) + parseFloat((item.obat?.harga_satuan || 0) * item.jumlah ?? 0), 0)) }}</strong></td>
                  </tr>
                </tbody>
              </table>
            </div>
             <p v-else class="text-secondary text-center mb-0">Belum ada obat diresepkan</p>
          </div>
          <!-- Edit -->
          <div v-else>
            <Resep
              v-model="formStep6.resep"
              :masterData="masterObat"
              :errors="errors"
              @refreshMaster="refreshMasterObat"
            />
          </div>
        </div>
      </div>

      <!-- Total Keseluruhan -->
      <div class="card mb-4 shadow-sm bg-light" v-if="!record.is_locked && page.props.auth.user.role === 'dokter'">
        <div class="card-body px-4 py-3">
          <div class="row">
            <div class="col-md-4">
              <p class="text-sm text-secondary mb-1">Total Tindakan/Terapi</p>
              <h6 class="mb-0">Rp{{ formatCurrency(getTotalTindakan()) }}</h6>
            </div>
            <div class="col-md-4">
              <p class="text-sm text-secondary mb-1">Total Obat/Resep</p>
              <h6 class="mb-0">Rp{{ formatCurrency(getTotalObat()) }}</h6>
            </div>
            <div class="col-md-4">
              <p class="text-sm text-secondary mb-1">Total Pemeriksaan Penunjang</p>
              <h6 class="mb-0">Rp{{ formatCurrency(getTotalPemeriksaanPenunjang()) }}</h6>
            </div>
          </div>
          <hr class="my-3">
          <div class="row">
            <div class="col-4">
              <p class="text-sm text-secondary mb-1">Total Keseluruhan</p>
              <h4 class="mb-0 text-primary">Rp{{ formatCurrency(getTotalKeseluruhan()) }}</h4>
            </div>
            <div class="col-6">
              <div>
                <label class="form-label">Harga Jasa Dokter <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input
                      v-model.number="formGenerateInvoice.harga_jasa_dokter"
                      type="number"
                      class="form-control"
                      :class="{ 'is-invalid': errors.harga_jasa_dokter }"
                      placeholder="Contoh: 150000"
                      min="0"
                      :disabled="isSubmitting"
                    >
                  </div>
                  <div v-if="errors.harga_jasa_dokter" class="invalid-feedback d-block mt-1">{{ errors.harga_jasa_dokter }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Generate Invoice -->
      <div class="card mb-4 shadow-sm" v-if="!record.is_locked && page.props.auth.user.role === 'dokter'" >
        <div class="card-header pb-3 pt-4 px-4 bg-light">
          <h5 class="mb-0 text-dark">Generate Invoice</h5>
        </div>
        <div class="card-body px-4 pb-4 bg-light">
          <SearchableText
            id="select-penerima-invoice"
            v-model="formGenerateInvoice.nama_penerima"
            :options="pemilikOptions"
            label="Nama Penerima"
            placeholder="Cari atau ketik nama penerima..."
            @update:modelValue="onPemilikSelected"
            required
            :error="errors.nama_penerima"
          />

          <label class="form-label">Alamat</label>
          <textarea
            v-model="formGenerateInvoice.alamat"
            class="form-control"
            :class="{ 'is-invalid': errors.alamat }"
            rows="2"
            placeholder="Alamat penerima"
          ></textarea>
          <div v-if="errors.alamat" class="invalid-feedback d-block mt-1">{{ errors.alamat }}</div>

          <label class="form-label">Nomor Telepon</label>
          <input
            v-model="formGenerateInvoice.nomor_telepon"
            type="text"
            class="form-control"
            :class="{ 'is-invalid': errors.nomor_telepon }"
            placeholder="Nomor telepon penerima"
          >
          <div v-if="errors.nomor_telepon" class="invalid-feedback d-block mt-1">{{ errors.nomor_telepon }}</div>

          <button class="btn btn-warning w-100 mt-3" @click="submitGenerateInvoice" :disabled="isSubmitting || isAnyEditing">
            <i class="fa fa-file-invoice-dollar me-2"></i> Buat Tagihan
          </button>
        </div>
      </div>

      <!-- Finalisasi Rekam Medis -->
      <div class="card mb-4 shadow-sm" v-if="!record.is_locked && page.props.auth.user.role === 'dokter'" >
        <div class="card-header pb-3 pt-4 px-4 bg-light">
          <h5 class="mb-0 text-dark">Finalisasi Rekam Medis</h5>
        </div>
        <div class="card-body px-4 pb-4 bg-light">
          <label class="form-label">Catatan / Kesimpulan Tambahan <span class="text-danger">*</span></label>
          <textarea v-model="formFinalize.catatan" class="form-control mb-2" rows="4"
                    placeholder="Masukkan catatan akhir untuk pasien"
                    :class="{'is-invalid': errors.catatan}"></textarea>
          <div class="invalid-feedback d-block mb-3" v-if="errors.catatan">{{ errors.catatan }}</div>

          <button class="btn btn-primary w-100 mb-1" @click="showFinalizeModal = true" :disabled="isSubmitting || isAnyEditing">
            <i class="fa fa-lock me-2"></i> Finalisasi
          </button>
          <button class="btn btn-danger w-100 mb-0" @click="showDeleteModal = true" :disabled="isSubmitting">
            <i class="fa fa-trash me-2"></i> Hapus Rekam Medis
          </button>
          <small class="text-muted mt-2 d-block text-center" v-if="isAnyEditing">
             Selesaikan proses edit di atas sebelum melakukan finalisasi.
          </small>
        </div>
      </div>

      <!-- Result Finalisasi (Selesai) -->
      <div class="card mb-4 shadow-sm" v-if="record.is_locked">
        <div class="card-body px-4 py-5 text-center">
            <i class="fa fa-check-circle text-success mb-3" style="font-size: 5rem;"></i>
            <h4 class="mb-3">Rekam Medis Selesai</h4>
            <div class="alert alert-info text-start d-inline-block mx-auto" style="min-width: 300px;">
              <p class="mb-2"><strong>Catatan Khusus:</strong></p>
              <p class="mb-3" style="white-space: pre-wrap;">{{ record.catatan || '-' }}</p>
              <hr>
            </div>

            <div class="mt-4">
              <button class="btn btn-info" @click="printRecord">
                <i class="fa fa-print me-2"></i> Cetak Rekam Medis
              </button>
            </div>
        </div>
      </div>

    </div>
  </div>

  <!-- Modal Finalisasi -->
  <Modal
      :show="showFinalizeModal"
      title="Finalisasi Rekam Medis"
      mode="update"
      primaryButtonText="Ya, Finalisasi"
      cancelButtonText="Batal"
      @confirm="submitFinalize"
      @close="showFinalizeModal = false"
  >
      <div class="text-center mb-3">
          <i class="fa fa-lock text-warning" style="font-size: 3rem;"></i>
      </div>
      <p class="text-center">
          Apakah Anda yakin ingin memfinalisasi rekam medis ini?<br><br>
          <strong>Rekam medis yang sudah difinalisasi tidak dapat diubah lagi.</strong>
      </p>
  </Modal>


  <Modal
      :show="showDeleteModal"
      title="Hapus Rekam Medis"
      mode="delete"
      confirmMessage="Apakah Anda yakin ingin menghapus rekam medis ini?"
      primaryButtonText="Hapus"
      cancelButtonText="Batal"
      @confirm="submitDelete"
      @close="showDeleteModal = false"
  />
</template>

<script setup>
import Layout from '@/Layouts/Layout.vue';
import { ref, reactive, computed, onMounted, inject } from 'vue';
import { router, usePage} from '@inertiajs/vue3';
import axios from 'axios';
import Modal from '@/Components/Modal.vue';
import Diagnosa from '@/Components/Rekam Medis/Diagnosa.vue';
import PemeriksaanFisik from '@/Components/Rekam Medis/PemeriksaanFisik.vue';
import PemeriksaanPenunjang from '@/Components/Rekam Medis/PemeriksaanPenunjang.vue';
import Tindakan from '@/Components/Rekam Medis/Tindakan.vue';
import Resep from '@/Components/Rekam Medis/Resep.vue';
import { clearErrors, assignErrors, flattenErrors } from '@/helpers/formHelper';
import { apiRequest, deleteRequest } from '@/helpers/fetchHelper';
import { formatDate } from '@/helpers/dateHelper';
import { formatCurrency } from '@/helpers/stringHelper';
import ArrowNav from '@/Components/ArrowNav.vue';
import PemeriksaanUmum from '@/Components/Rekam Medis/PemeriksaanUmum.vue';
import SearchableText from '@/Components/SearchableText.vue';

defineOptions({ layout: Layout })

const props = defineProps({
  record: {
    type: Object,
    required: true
  }
})

const page = usePage();
const addNotification = inject('addNotification');

// Modals
const showFinalizeModal = ref(false)
const showDeleteModal = ref(false)

// Edit States
const editingStep1 = ref(false)
const editingStep2 = ref(false)
const editingStep3 = ref(false)
const editingStep4 = ref(false)
const editingStep5 = ref(false)
const editingStep6 = ref(false)

const isSubmitting = ref(false)
const errors = reactive({})

const isAnyEditing = computed(() => {
   return editingStep1.value || editingStep2.value || editingStep3.value || editingStep4.value || editingStep5.value || editingStep6.value;
})

// // Computed property to check if there are abnormal results in pemeriksaan fisik
// const hasAbnormalResults = computed(() => {
//   return props.record.record_pemeriksaan_fisik?.some(item => item.hasil === 'Abnormal') ?? false
// })

// Form Data Step
const formStep1 = reactive({ user_id: props.record.user_id?.value || null, tanggal: '', tujuan: '', anamnesis: '', suhu: '', berat_badan: '', usia: props.record.usia?.value || null, ciri_fisik: props.record.ciri_fisik?.value || '' })
const formStep2 = reactive({ pemeriksaan_fisik: [] })
const formStep3 = reactive({ pemeriksaan_penunjang: [] })
const formStep4 = reactive({ diagnosa: [] })
const formStep5 = reactive({ tindakan: [] })
const formStep6 = reactive({ resep: [] })
const formFinalize = reactive({ catatan: props.record.catatan || '' })
const formGenerateInvoice = reactive({
  pemilik_id: props.record.hewan?.pemilik?.id || null,
  nama_penerima: props.record.hewan?.pemilik?.nama_lengkap || '',
  alamat: props.record.hewan?.pemilik?.alamat || '',
  nomor_telepon: props.record.hewan?.pemilik?.nomor_telepon || '',
  harga_jasa_dokter: 0,
})

// Master data
const masterPemeriksaanFisik = ref([])
const masterPemeriksaanPenunjang = ref([])
const masterDiagnosa = ref([])
const masterTindakan = ref([])
const masterObat = ref([])
const masterPemilik = ref([])

// user/dokter
const dokter = ref([])

onMounted(() => {
  document.title = 'Detail Rekam Medis - K-One Animal Care'
  // console.log('Mounted with record:', props.record)
  if (!props.record.is_locked) {
    loadData()
  }
})

const pemilikOptions = computed(() => {
  return masterPemilik.value.map(p => ({
    id: p.id,
    label: p.nama_lengkap
  }));
});

function onPemilikSelected(val) {
  if (val) {
    const pemilik = masterPemilik.value.find(p => p.nama_lengkap === val);
    if (pemilik) {
      formGenerateInvoice.nama_penerima = pemilik.nama_lengkap;
      formGenerateInvoice.nomor_telepon = pemilik.nomor_telepon;
      formGenerateInvoice.alamat = pemilik.alamat;
      formGenerateInvoice.pemilik_id = pemilik.id;
    }
  }
}

// Helper fetch fresh data
function refreshData() {
  router.reload({ only: ['record'], preserveScroll: true })
}

// FORMATTERS
function getStatusBadgeClass(status) {
  if (status === 'Normal') return 'badge bg-success';
  if (status === 'Abnormal') return 'badge bg-danger';
  return 'badge bg-secondary';
}

function printRecord() {
  router.get(route('rekam-medis.print', props.record.id));
}

// PREFILL DATA
function startEdit(step) {
  clearErrors(errors);
  // Fallbacks depending on the step
  switch(step) {
      case 1:
        formStep1.user_id = props.record.user_id || null;
        formStep1.tanggal = props.record.tanggal ? props.record.tanggal.substring(0,10) : '';
        formStep1.tujuan = props.record.tujuan || '';
        formStep1.anamnesis = props.record.anamnesis || '';
        formStep1.suhu = props.record.suhu || '';
        formStep1.berat_badan = props.record.berat_badan || '';
        formStep1.ciri_fisik = props.record.ciri_fisik || '';
        formStep1.usia = props.record.usia || '';
        editingStep1.value = true;
        break;
      case 2:
        formStep2.pemeriksaan_fisik = (props.record.record_pemeriksaan_fisik || []).map(r => ({
           pemeriksaan_fisik_id: r.pemeriksaan_fisik_id,
           hasil: r.hasil || 'Normal',
           keterangan: r.keterangan || ''
        }));
        editingStep2.value = true;
        break;
      case 3:
        formStep3.pemeriksaan_penunjang = (props.record.record_pemeriksaan_penunjang || []).map(r => ({
           pemeriksaan_penunjang_id: r.pemeriksaan_penunjang_id,
           jumlah: r.jumlah || 1,
           keterangan: r.keterangan || '',
           files: r.files_penunjang || [],
           harga_saat_ini: r.pemeriksaan_penunjang?.harga_dasar
        }));
        editingStep3.value = true;
        break;
      case 4:
        formStep4.diagnosa = (props.record.record_diagnosa || []).map(r => ({
           diagnosa_id: r.diagnosa_id,
           keterangan: r.keterangan || ''
        }));
        editingStep4.value = true;
        break;
      case 5:
        formStep5.tindakan = (props.record.record_tindakan || []).map(r => ({
          tindakan_id: r.tindakan_id,
          jumlah: r.jumlah,
        }));
        editingStep5.value = true;
        break;
      case 6:
        formStep6.resep = (props.record.record_resep || []).map(r => ({
          obat_id: r.obat_id,
          jumlah: r.jumlah,
        }));
        editingStep6.value = true;
        break;
  }
}

function cancelEdit(step) {
   switch(step) {
      case 1: editingStep1.value = false; break;
      case 2: editingStep2.value = false; break;
      case 3: editingStep3.value = false; break;
      case 4: editingStep4.value = false; break;
      case 5: editingStep5.value = false; break;
      case 6: editingStep6.value = false; break;
   }
}

// SAVE ACTIONS
function saveStep(step) {
    isSubmitting.value = true;
    clearErrors(errors);

    // Handle Step 3 dengan FormData untuk file uploads
    if (step === 3) {
        return saveStep3WithFiles();
    }

    let payload = { rekam_medis_id: props.record.id };
    if (step === 1) payload = { ...payload, ...formStep1, hewan_id: props.record.hewan_id };
    if (step === 2) payload.pemeriksaan_fisik = formStep2.pemeriksaan_fisik;
    if (step === 4) payload.diagnosa = formStep4.diagnosa;
    if (step === 5) payload.tindakan = formStep5.tindakan;
    if (step === 6) payload.resep = formStep6.resep;

    apiRequest(route('rekam-medis.storeStep', step), 'POST', payload)
        .then(data => {
            if (data.success) {
                addNotification('success', data.message);
                cancelEdit(step);
                refreshData();
            } else if (data.errors) {
                Object.assign(errors, flattenErrors(data.errors));
                addNotification('danger', 'Periksa kembali data yang disubmit');
            } else {
                addNotification('danger', data.message || 'Gagal menyimpan');
            }
        })
        .catch(err => {
            addNotification('danger', err?.message || 'Terjadi kesalahan sistem');
        })
        .finally(() => {
            isSubmitting.value = false;
        });
}

// Handle Step 3 with FormData for file uploads
function saveStep3WithFiles() {
    const formData = new FormData();
    formData.append('rekam_medis_id', props.record.id);

    // Append pemeriksaan penunjang data dengan files
    formStep3.pemeriksaan_penunjang.forEach((item, index) => {
        formData.append(`pemeriksaan_penunjang[${index}][pemeriksaan_penunjang_id]`, item.pemeriksaan_penunjang_id);
        formData.append(`pemeriksaan_penunjang[${index}][jumlah]`, item.jumlah);
        formData.append(`pemeriksaan_penunjang[${index}][keterangan]`, item.keterangan || '');

        // Append files untuk item ini
        if (item.files && item.files.length > 0) {
            item.files.forEach((fileObj, fileIndex) => {
                // Hanya append file yang belum disimpan (punya property 'file') dan tidak di-mark delete
                if (fileObj.file instanceof File) {
                    formData.append(`pemeriksaan_penunjang[${index}][files][${fileIndex}]`, fileObj.file);
                }
            });
        }
    });

    // POST dengan FormData (axios otomatis set Content-Type multipart/form-data)
    return axios.post(route('rekam-medis.storeStep', 3), formData)
        .then(response => {
            const data = response.data;
            if (data.success) {
                addNotification('success', data.message);
                cancelEdit(3);
                refreshData();
            } else if (data.errors) {
                Object.assign(errors, flattenErrors(data.errors));
                addNotification('danger', 'Periksa kembali data pemeriksaan penunjang');
            } else {
                addNotification('danger', data.message || 'Gagal menyimpan');
            }
        })
        .catch(error => {
            if (error.response?.data?.errors) {
                Object.assign(errors, flattenErrors(error.response.data.errors));
                addNotification('danger', 'Periksa kembali data pemeriksaan penunjang');
            } else {
                addNotification('danger', error.response?.data?.message || 'Gagal menyimpan');
            }
        })
        .finally(() => {
            isSubmitting.value = false;
        });
}

// FINALISASI
function submitFinalize() {
    isSubmitting.value = true;
    clearErrors(errors);

    apiRequest(route('rekam-medis.finalize', props.record.id), 'POST', {
        catatan: formFinalize.catatan,
    }).then(data => {
       isSubmitting.value = false;
       showFinalizeModal.value = false;
       if (data.success) {
           addNotification('success', data.message);
           refreshData();
       } else if (data.errors) {
           Object.assign(errors, flattenErrors(data.errors));
           addNotification('danger', 'Periksa kembali catatan finalisasi');
       } else {
           addNotification('danger', data.message || 'Gagal finalisasi rekam medis.');
       }
    }).catch(err => {
       isSubmitting.value = false;
       showFinalizeModal.value = false;
       addNotification('danger', err?.message || 'Terjadi kesalahan sistem');
    });
}

function submitGenerateInvoice() {
    isSubmitting.value = true;
    clearErrors(errors);

    apiRequest(route('rekam-medis.generateInvoice', props.record.id), 'POST', {
        pemilik_id: formGenerateInvoice.pemilik_id,
        catatan: formGenerateInvoice.catatan,
        harga_jasa_dokter: formGenerateInvoice.harga_jasa_dokter,
        nama_penerima: formGenerateInvoice.nama_penerima,
        alamat: formGenerateInvoice.alamat,
        nomor_telepon: formGenerateInvoice.nomor_telepon,
    }).then(data => {
       isSubmitting.value = false;
       if (data.success) {
           addNotification('success', data.message);
           refreshData();
       } else if (data.errors) {
           Object.assign(errors, flattenErrors(data.errors));
           addNotification('danger', 'Periksa kembali data invoice');
       } else {
           addNotification('danger', data.message || 'Gagal generate invoice.');
       }
    }).catch(err => {
       isSubmitting.value = false;
       addNotification('danger', err?.message || 'Terjadi kesalahan sistem');
    });
}

function submitDelete() {
  isSubmitting.value = true;
  deleteRequest(route('rekam-medis.deleteDraft', props.record.id))
  .then(data => {
    if (data.success) {
      isSubmitting.value = false;
      showDeleteModal.value = false;
      addNotification('success', data.message || 'Rekam Medis berhasil dihapus');
      goBack();
    } else {
      addNotification('danger', data.message || 'Gagal menghapus rekam medis.');
    }
  })
  .catch(err => {
    isSubmitting.value = false;
    showDeleteModal.value = false;
    addNotification('danger', err?.message || 'Terjadi kesalahan sistem');
  })
}

// --- Master Data Setup ---
function loadData() {
  fetch(route('pemeriksaan-fisik.getData')).then(r => r.json()).then(d => { masterPemeriksaanFisik.value = d })
  fetch(route('pemeriksaan-penunjang.getData')).then(r => r.json()).then(d => { masterPemeriksaanPenunjang.value = d })
  fetch(route('diagnosa.getData')).then(r => r.json()).then(d => { masterDiagnosa.value = d })
  fetch(route('tindakan.getData')).then(r => r.json()).then(d => { masterTindakan.value = d })
  fetch(route('obat.getData')).then(r => r.json()).then(d => { masterObat.value = d })
  fetch(route('pemilik.getData')).then(r => r.json()).then(d => { masterPemilik.value = d; })
  fetch(route('user.getDokterData')).then(r => r.json()).then(d => { dokter.value = d });
}

function refreshMasterPemeriksaanFisik() {
  fetch(route('pemeriksaan-fisik.getData')).then(r => r.json()).then(d => { masterPemeriksaanFisik.value = d })
}
function refreshMasterPemeriksaanPenunjang() {
  fetch(route('pemeriksaan-penunjang.getData')).then(r => r.json()).then(d => { masterPemeriksaanPenunjang.value = d })
}
function refreshMasterDiagnosa() {
  fetch(route('diagnosa.getData')).then(r => r.json()).then(d => { masterDiagnosa.value = d })
}
function refreshMasterTindakan() {
  fetch(route('tindakan.getData')).then(r => r.json()).then(d => { masterTindakan.value = d })
}
function refreshMasterObat() {
  fetch(route('obat.getData')).then(r => r.json()).then(d => { masterObat.value = d })
}

function goBack() {
  if (window.history.length > 1) {
    window.history.back();
  } else {
    router.visit(route('kelola-rekam-medis'));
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

function getTotalTindakan() {
  return props.record.record_tindakan?.reduce((acc, item) => parseFloat(acc) + parseFloat((item.tindakan?.harga_dasar || 0) * item.jumlah ?? 0), 0) || 0;
}

function getTotalObat() {
  return props.record.record_resep?.reduce((acc, item) => parseFloat(acc) + parseFloat((item.obat?.harga_satuan || 0) * item.jumlah ?? 0), 0) || 0;
}

function getTotalPemeriksaanPenunjang() {
  return props.record.record_pemeriksaan_penunjang?.reduce((acc, item) => parseFloat(acc) + parseFloat((item.pemeriksaan_penunjang?.harga_dasar || 0) * item.jumlah ?? 0), 0) || 0;
}

function getTotalJasaDokter() {
  return formGenerateInvoice.harga_jasa_dokter || 0;
}

function getTotalKeseluruhan() {
  return getTotalTindakan() + getTotalObat() + getTotalPemeriksaanPenunjang() + (formGenerateInvoice.harga_jasa_dokter || 0);
}

</script>

<style scoped>
.badge {
  font-weight: 500;
}
.list-group-item {
  border-width: 0 0 1px 0 !important;
}

.form-control,
.form-select,
.input-group-text {
  border: 1px solid #d2d6de;
  border-radius: 0.375rem;
  font-size: 0.875rem;
}

.input-group-text {
  background-color: #f8f9fa;
  color: #495057;
  border-right: 0;
  padding: 0.625rem 0.875rem;
}

.input-group .form-control {
  border-left: 0;
  height: calc(1.5em + 1.5rem + 2px);
}

@media screen and (max-width: 768px) {
  .pemeriksaan-fisik{
    display: flex;
  }

  .pemeriksaan-fisik .badge{
    margin-left: 1rem;
  }
}

@media print {
  body { background: white !important; }
  .btn, .d-flex.gap-3, header, .navbar, .sidebar { display: none !important; }
  .card { box-shadow: none !important; border: 1px solid #dee2e6 !important; }
  main { margin-left: 0 !important; padding: 0 !important; }
}
</style>
