<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_notifications', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('type', 50)->index();
            $table->string('title');
            $table->text('message');
            $table->foreignUuid('student_id')->nullable()->constrained('students')->cascadeOnDelete();
            $table->foreignUuid('class_id')->nullable()->constrained('classes')->nullOnDelete();
            $table->string('target_role', 50)->nullable();
            $table->foreignUuid('target_user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->timestamp('read_at')->nullable();
            $table->foreignUuid('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['target_user_id', 'read_at']);
            $table->index(['target_role', 'read_at']);
            $table->index('student_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_notifications');
    }
};
