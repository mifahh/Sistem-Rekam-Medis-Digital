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
        Schema::create('hewan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pemilik_id');
            $table->unsignedBigInteger('jenis_id');
            $table->string('nama_hewan');
            $table->enum('jenis_kelamin', ['Jantan', 'Betina']);
            $table->unsignedTinyInteger('usia')->nullable();
            $table->string('ciri_fisik')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('pemilik_id')->references('id')->on('pemilik')->cascadeOnDelete();
            $table->foreign('jenis_id')->references('id')->on('master_jenis_hewan')->restrictOnDelete();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('hewan');
    }
};
