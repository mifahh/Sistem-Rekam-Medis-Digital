<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('performed_by_user_id')->constrained('users')->onDelete('cascade');
            $table->string('action'); // CREATE_USER, RESET_PASSWORD, CHANGE_ROLE, DEACTIVATE_USER, UPDATE_EMAIL
            $table->foreignId('target_user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('ip_address')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
