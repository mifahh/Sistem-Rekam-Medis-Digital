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
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('invoice_id');
            $table->string('item_name');
            $table->date('item_start_date')->nullable();
            $table->date('item_end_date')->nullable();
            $table->decimal('price_at_that_time', 10, 2)->unsigned();
            $table->unsignedInteger('qty')->default(1);
            $table->decimal('subtotal', 10, 2)->unsigned();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('invoice_id')->references('id')->on('tagihan')->cascadeOnDelete();
            $table->index('invoice_id');
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_items');
    }
};
