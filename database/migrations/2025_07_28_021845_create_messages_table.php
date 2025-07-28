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
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // user gửi
            $table->text('content')->nullable();     // nội dung text
            $table->string('type')->default('text'); // text, image, file, system
            $table->string('status')->default('sent'); // sent, delivered, seen, failed
            $table->json('metadata')->nullable();    // lưu dữ liệu phụ (VD: tên file, url)
            $table->timestamp('sent_at')->nullable(); // có thể dùng để sắp xếp
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
