<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('whatsapp_messages', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUuid('student_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUuid('student_attendance_id')->nullable()->constrained('student_attendances')->nullOnDelete();
            $table->foreignUuid('student_violation_id')->nullable()->constrained('student_violations')->nullOnDelete();
            $table->string('message_type', 30)->index();
            $table->string('recipient_name', 100)->nullable();
            $table->string('recipient_phone', 30);
            $table->text('message');
            $table->text('handoff_url');
            $table->string('status', 30)->default('prepared')->index();
            $table->timestamps();
            $table->index(['student_id', 'message_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('whatsapp_messages');
    }
};
