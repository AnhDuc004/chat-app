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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('first_name', 100)->nullable();
            $table->string('last_name', 100)->nullable();
            $table->string('username', 50)->unique();
            $table->string('email')->unique();
            $table->string('phone', 20)->nullable();

            $table->timestamp('email_verified_at')->nullable();
            $table->string('password'); // Dùng tên chuẩn Laravel
            $table->string('avatar')->nullable(); // Link ảnh đại diện
            $table->text('bio')->nullable(); // Mô tả ngắn

            $table->enum('status', ['active', 'inactive', 'pending', 'banned'])->default('pending');

            $table->rememberToken();
            $table->timestamps();

            // Index
            $table->index('email', 'idx_users_email');
            $table->index('username', 'idx_users_username');
            $table->index('status', 'idx_users_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
