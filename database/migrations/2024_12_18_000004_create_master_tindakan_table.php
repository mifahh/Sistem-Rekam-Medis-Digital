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
        Schema::create('master_tindakan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tindakan');
            $table->string('deskripsi')->nullable();
            $table->decimal('harga_dasar', 10, 2)->unsigned()->default(0); // format rupiah
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_tindakan');
    }
};
