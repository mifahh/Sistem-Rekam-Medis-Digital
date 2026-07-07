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
        Schema::create('tagihan', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->unsignedBigInteger('pemilik_id')->nullable();
            $table->string('nama_penerima');
            $table->unsignedBigInteger('hewan_id')->nullable();
            $table->text('alamat')->nullable();
            $table->string('nomor_telepon')->nullable();
            $table->unsignedBigInteger('harga_jasa_dokter')->unsigned()->default(0)->nullable();
            // $table->unsignedBigInteger('rekam_medis_id')->nullable();
            $table->decimal('jumlah_total', 10, 2)->unsigned()->default(0); // format rupiah
            $table->enum('status', ['Belum Bayar', 'Sudah Bayar'])->default('Belum Bayar');
            $table->enum('metode_pembayaran', ['Tunai', 'Transfer', 'EDC', 'QRIS'])->nullable();
            $table->date('tanggal_pembayaran');
            $table->timestamps();
            $table->softDeletes();

            // $table->foreign('rekam_medis_id')->references('id')->on('rekam_medis')->restrictOnDelete();
            $table->foreign('pemilik_id')->references('id')->on('pemilik')->restrictOnDelete();
            $table->foreign('hewan_id')->references('id')->on('hewan')->restrictOnDelete();
            // $table->unique('rekam_medis_id');
            $table->index('status');
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('tagihan');
    }
};
