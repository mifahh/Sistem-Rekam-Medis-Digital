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
        Schema::create('rekam_medis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('nomor_ambulator')->unique();
            $table->unsignedBigInteger('pemilik_id');
            $table->unsignedBigInteger('hewan_id');
            $table->unsignedTinyInteger('usia')->nullable();
            $table->string('ciri_fisik')->nullable();
            $table->string('nama_dokter_hewan');
            $table->date('tanggal');
            $table->text('tujuan')->nullable();
            $table->text('anamnesis');
            $table->unsignedTinyInteger('suhu');
            $table->decimal('berat_badan', 8, 2)->unsigned(); //format: kg
            $table->text('catatan')->nullable();
            $table->enum('status', ['draft', 'final'])->default('draft');
            $table->unsignedTinyInteger('current_step')->default(1);
            $table->boolean('is_locked')->default(false);
            $table->date('finalized_at')->nullable();
            $table->timestamps();

            $table->foreign('hewan_id')->references('id')->on('hewan')->restrictOnDelete();
            $table->foreign('pemilik_id')->references('id')->on('pemilik')->restrictOnDelete();
            $table->index('nomor_ambulator');
            $table->index('pemilik_id');
            $table->index('hewan_id');
            $table->index('tanggal');
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekam_medis');
    }
};
