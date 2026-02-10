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
        Schema::create('record_tindakan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('rekam_medis_id');
            $table->unsignedBigInteger('tindakan_id');
            $table->decimal('harga_saat_ini', 10, 2)->unsigned();
            $table->integer('jumlah')->default(1)->unsigned();
            $table->decimal('subtotal', 10, 2)->unsigned();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('rekam_medis_id')->references('id')->on('rekam_medis')->onDelete('cascade');
            $table->foreign('tindakan_id')->references('id')->on('master_tindakan')->onDelete('restrict');
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('record_tindakan');
    }
};
