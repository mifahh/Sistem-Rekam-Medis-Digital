<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('master_pemeriksaan_penunjang', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pemeriksaan_penunjang'); // X-Ray, USG, Darah Lengkap, dll
            // $table->string('kode')->unique()->nullable(); // jika butuh unique code
            $table->decimal('harga_dasar', 10, 2)->unsigned()->default(0); // format rupiah
            $table->text('deskripsi')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_pemeriksaan_penunjang');
    }
};
