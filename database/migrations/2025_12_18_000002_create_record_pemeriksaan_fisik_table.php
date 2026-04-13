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

            $table->foreignId('rekam_medis_id')
                ->constrained('rekam_medis')
                ->cascadeOnDelete();

            $table->foreignId('pemeriksaan_fisik_id')
                ->constrained('master_pemeriksaan_fisik')
                ->restrictOnDelete();

            $table->enum('hasil', ['Normal', 'Abnormal'])->nullable(); // bisa belum diisi
            $table->text('keterangan')->nullable();                    // detail temuan
            $table->timestamps();
            $table->softDeletes();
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
