<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::create('record_pemeriksaan_penunjang', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('rekam_medis_id');
            $table->unsignedBigInteger('pemeriksaan_penunjang_id');
            $table->decimal('harga_saat_ini', 10, 2)->unsigned();
            $table->integer('jumlah')->default(1)->unsigned();
            $table->decimal('subtotal', 10, 2)->unsigned();
            $table->string('keterangan')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('rekam_medis_id')->references('id')->on('rekam_medis')->cascadeOnDelete();
            $table->foreign('pemeriksaan_penunjang_id')->references('id')->on('master_pemeriksaan_penunjang')->restrictOnDelete();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('record_pemeriksaan_penunjang');
    }
};
