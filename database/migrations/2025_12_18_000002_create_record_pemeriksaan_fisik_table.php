<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     * Tabel record pemeriksaan fisik per rekam medis.
     */
    public function up(): void
    {
        Schema::create('record_pemeriksaan_fisik', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('rekam_medis_id');
            $table->unsignedBigInteger('pemeriksaan_fisik_id');
            $table->enum('hasil', ['Normal', 'Abnormal'])->nullable(); // bisa belum diisi
            $table->text('keterangan')->nullable();                    // detail temuan
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('rekam_medis_id')->references('id')->on('rekam_medis')->cascadeOnDelete();
            $table->foreign('pemeriksaan_fisik_id')->references('id')->on('master_pemeriksaan_fisik')->restrictOnDelete();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('record_pemeriksaan_fisik');
    }
};
