<template>
  <div class="print-container bg-white">
    <!-- Header Klinik -->
    <div class="print-header mb-3">
      <div class="row align-items-center">
        <div class="col-md-1 text-center">
          <img :src="logoPath" class="logo-image" alt="logo">
        </div>
        <div class="col-md-7">
          <h6 style="font-weight: bold; margin: 0;">K-One Animal Care</h6>
          <small class="d-block" style="font-size: 11px;">Ruko Lotus Regency D - 26</small>
          <small class="d-block" style="font-size: 11px;">Surabaya - Indonesia</small>
          <small class="d-block" style="font-size: 11px;">Telp.081 3366 34580</small>
        </div>
        <div class="col-md-4 text-end">
          <p class="mb-1" style="font-size: 12px;"><strong>No. Ambulator</strong> : {{ record.nomor_ambulator }}</p>
          <p class="mb-1" style="font-size: 12px;"><strong>Tanggal</strong> : {{ formatDate(record.tanggal_waktu) }}</p>
          <p class="mb-0" style="font-size: 12px;"><strong>No. Pasien</strong> : -</p>
        </div>
      </div>
      <hr style="margin: 0.5rem 0;">
    </div>

    <!-- Patient Info -->
    <div class="patient-info mb-3">
      <div class="row">
        <div class="col-md-6">
          <p class="mb-1" style="font-size: 12px;"><strong>Nama Hewan</strong> : {{ record.nama_hewan }}</p>
          <p class="mb-1" style="font-size: 12px;"><strong>Jenis Hewan</strong> : {{ record.jenis_hewan }}</p>
          <p class="mb-1" style="font-size: 12px;"><strong>Jenis Kelamin</strong> : {{ record.jenis_kelamin }}</p>
          <p class="mb-1" style="font-size: 12px;"><strong>Warna bulu</strong> : {{ record.ciri_fisik }}</p>
          <p style="font-size: 12px;"><strong>Tanggal Lahir / Usia</strong> :</p>
        </div>
        <div class="col-md-6">
          <p class="mb-1" style="font-size: 12px;"><strong>Nama Pemilik</strong> : {{ record.nama_pemilik }}</p>
          <p class="mb-1" style="font-size: 12px;"><strong>Alamat</strong> : {{ record.alamat }}</p>
          <p style="font-size: 12px;"><strong>Telp.</strong> : {{ record.nomor_telepon }}</p>
          <p style="font-size: 12px;"><strong>Tujuan</strong> : {{ record.tujuan }}</p>
        </div>
      </div>
    </div>

    <!-- Vital Signs -->
    <div class="vital-signs mb-3">
      <div class="row">
        <div class="col-md-6">
          <p style="font-size: 12px;"><strong>Temp/BB</strong> : {{ record.suhu }}°C / {{ record.berat_badan }} kg</p>
          <p style="font-size: 12px;"><strong>Pulsus/Resp.</strong> : _____ / _____ </p>
          <p style="font-size: 12px;"><strong>Memb colour</strong> : _______________</p>
        </div>
        <div class="col-md-6">
          <p style="font-size: 12px;"><strong>Status Vaccination</strong> :</p>
          <p style="font-size: 12px;"><strong>Date Vaccination</strong> :</p>
          <p style="font-size: 12px;"><strong>Cap. refill time</strong> :</p>
        </div>
      </div>
      <p style="font-size: 12px; margin-bottom: 0.5rem;"><strong>Body Condition</strong> : ☐ Underweight ☐ Normal ☐ Overweight</p>
    </div>

    <!-- General Examination -->
    <h6 style="font-weight: bold; font-size: 13px; margin-bottom: 0.5rem;">General Examination</h6>
    <table class="examination-table mb-3">
      <tr>
        <td class="exam-cell">1.Integumentary<br><span style="font-size: 11px;">☑ Normal ☐ Abnormal</span></td>
        <td class="exam-cell">2.Otic<br><span style="font-size: 11px;">☑ Normal ☐ Abnormal</span></td>
        <td class="exam-cell">3.Ophthalmic<br><span style="font-size: 11px;">☑ Normal ☐ Abnormal</span></td>
        <td class="exam-cell">4.Musculoskeletal<br><span style="font-size: 11px;">☑ Normal ☐ Abnormal</span></td>
      </tr>
      <tr>
        <td class="exam-cell">5.Nervous<br><span style="font-size: 11px;">☑ Normal ☐ Abnormal</span></td>
        <td class="exam-cell">6.Cardiovascular<br><span style="font-size: 11px;">☑ Normal ☐ Abnormal</span></td>
        <td class="exam-cell">7.Respiratory<br><span style="font-size: 11px;">☑ Normal ☐ Abnormal</span></td>
        <td class="exam-cell">8.Digestive<br><span style="font-size: 11px;">☑ Normal ☐ Abnormal</span></td>
      </tr>
      <tr>
        <td class="exam-cell">9.Lymphatic<br><span style="font-size: 11px;">☑ Normal ☐ Abnormal</span></td>
        <td class="exam-cell">10.Reproductive<br><span style="font-size: 11px;">☑ Normal ☐ Abnormal</span></td>
        <td class="exam-cell" colspan="2">11.Urinary<br><span style="font-size: 11px;">☑ Normal ☐ Abnormal</span></td>
      </tr>
    </table>

    <!-- Notes -->
    <div class="notes-section mb-3">
      <p style="font-size: 12px; font-weight: bold; margin-bottom: 0.5rem;">Notes :</p>
      <p style="font-size: 12px; min-height: 60px; border: 1px solid #000; padding: 4px;">{{ record.catatan }}</p>
    </div>

    <!-- Print Actions -->
    <div class="print-actions text-center mt-4" style="no-print: no-print;">
      <button class="btn btn-primary me-2" @click="printPage">
        <i class="fa fa-print me-2"></i>Cetak
      </button>
      <button class="btn btn-secondary" @click="goBack">
        <i class="fa fa-arrow-left me-2"></i>Kembali
      </button>
    </div>
  </div>
</template>

<script>
export default {
  name: 'PrintDetailRekamMedis',
  data() {
    return {
      logoPath: '/assets/images/about/K-One Animal Care Logo.png',
      record: {
        id: 1,
        nomor_ambulator: '001871',
        tanggal_waktu: new Date('2024-12-20'),
        nama_hewan: 'Kungil',
        jenis_hewan: 'Kelinci',
        jenis_kelamin: '♀',
        ciri_fisik: 'Putih',
        nama_pemilik: 'Nilar',
        alamat: 'Ngon Jel-olahan',
        nomor_telepon: '085 3459198 500',
        tujuan: 'Check Up',
        suhu: 38.5,
        berat_badan: 0.66,
        catatan: 'REVO 0.03 ml\n- Vaksinasi 10 Des 2023\nPengalaman'
      }
    };
  },

  mounted() {
    // Ambil data dari route params jika ada
    if (this.$route.params.id) {
      this.loadMedicalData(this.$route.params.id);
    }
  },

  methods: {
    formatDate(date) {
      return new Intl.DateTimeFormat('id-ID', {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit'
      }).format(new Date(date));
    },

    loadMedicalData(id) {
      // Load medical record data from API or parent state
      console.log('Loading medical record data for ID:', id);
    },

    printPage() {
      window.print();
    },

    goBack() {
      this.$router.go(-1);
    }
  }
};
</script>

<style scoped>
.print-container {
  padding: 2rem;
  font-family: Arial, sans-serif;
  color: #000;
  line-height: 1.3;
}

.print-header {
  margin-bottom: 1rem;
}

.print-header small {
  font-size: 11px;
  line-height: 1.2;
}

.patient-info p {
  margin-bottom: 4px;
}

.vital-signs p {
  margin-bottom: 4px;
}

.examination-table {
  width: 100%;
  border-collapse: collapse;
  margin: 0;
  font-size: 11px;
}

.exam-cell {
  border: 1px solid #000;
  padding: 6px;
  text-align: center;
  vertical-align: middle;
}

.notes-section {
  font-size: 12px;
}

.logo-image {
  max-width: 60px;
  height: auto;
  object-fit: contain;
}

/* Hide print action buttons during actual print */
@media print {
  .print-actions {
    display: none !important;
  }

  .print-container {
    padding: 0;
  }

  body {
    background: white;
  }

  /* Logo optimization for print */
  .logo-image {
    max-width: 50px;
    height: auto;
    object-fit: contain;
    display: block;
  }

  /* Optimize for A4 paper */
  @page {
    size: A4;
    margin: 0.5cm;
  }

  .print-header {
    page-break-after: avoid;
  }
}

/* Show print actions on screen */
@media screen {
  .print-actions {
    display: block;
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 2px solid #ddd;
  }
}
</style>
