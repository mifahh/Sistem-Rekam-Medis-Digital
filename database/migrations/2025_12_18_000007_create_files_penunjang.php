<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     * Tabel penampung file hasil pemeriksaan penunjang (PDF, Word, gambar, dll)
     * yang di-upload per item record pemeriksaan penunjang.
     */
    public function up(): void
    {
        Schema::create('files_penunjang', function (Blueprint $table) {
            $table->id();

            // FK ke record pemeriksaan penunjang (bukan ke tabel rekam_medis langsung)
            $table->unsignedBigInteger('record_pemeriksaan_penunjang_id');

            // FK ke user yang mengupload (nullable: bisa diupload sistem/import)
            $table->unsignedBigInteger('uploaded_by')->nullable();

            $table->string('nama_file_asli', 255);           // nama file dari user
            $table->string('nama_file_disk', 255)->unique(); // nama file tersimpan di disk (UUID)
            $table->string('path_file', 500);                // path relatif storage
            $table->string('mime_type', 100)->nullable();    // contoh: application/pdf
            $table->string('extension', 10)->nullable();     // pdf, docx, jpg, png
            $table->unsignedBigInteger('ukuran_file')->nullable(); // ukuran dalam bytes
            $table->enum('tipe_file', ['Hasil', 'Lampiran', 'Pendukung'])->default('Hasil');
            $table->timestamps();

            $table->foreign('record_pemeriksaan_penunjang_id')->references('id')->on('record_pemeriksaan_penunjang')->cascadeOnDelete();            // file ikut hapus jika record dihapus
            $table->foreign('uploaded_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('files_penunjang');
    }
};
