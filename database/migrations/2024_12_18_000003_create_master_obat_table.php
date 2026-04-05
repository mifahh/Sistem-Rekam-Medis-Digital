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
        Schema::create('master_obat', function (Blueprint $table) {
            $table->id();
            $table->string('nama_obat');
            $table->decimal('harga_satuan', 10, 2)->unsigned()->default(0); // format rupiah
            $table->string('satuan'); // Tablet, kaplet, Botol, ml, dll
            $table->tinyInteger('stok')->default(0); // tetap bisa deteksi minus
            $table->date('tanggal_expired');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_obat');
    }
};
