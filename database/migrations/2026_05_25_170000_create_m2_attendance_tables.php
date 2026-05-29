<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_statuses', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('code', 5)->unique();
            $table->string('name', 30);
            $table->string('slug', 30)->unique();
            $table->boolean('requires_note')->default(false);
            $table->string('color', 30)->default('gray');
            $table->unsignedSmallInteger('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('attendance_class_submissions', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('class_id')->constrained('classes')->cascadeOnDelete();
            $table->date('date');
            $table->foreignUuid('submitted_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('submitted_at');
            $table->timestamps();
            $table->unique(['class_id', 'date']);
        });

        Schema::create('student_attendances', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignUuid('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignUuid('attendance_status_id')->constrained('attendance_statuses')->restrictOnDelete();
            $table->date('date');
            $table->text('note')->nullable();
            $table->foreignUuid('submitted_by')->constrained('users')->restrictOnDelete();
            $table->foreignUuid('corrected_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('corrected_at')->nullable();
            $table->timestamp('locked_at')->nullable();
            $table->timestamps();
            $table->unique(['student_id', 'date']);
            $table->index(['class_id', 'date']);
        });

        Schema::create('teacher_attendance_submissions', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->date('date')->unique();
            $table->foreignUuid('submitted_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('submitted_at');
            $table->timestamps();
        });

        Schema::create('teacher_attendances', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->foreignUuid('attendance_status_id')->constrained('attendance_statuses')->restrictOnDelete();
            $table->date('date');
            $table->text('note')->nullable();
            $table->foreignUuid('submitted_by')->constrained('users')->restrictOnDelete();
            $table->foreignUuid('corrected_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('corrected_at')->nullable();
            $table->timestamp('locked_at')->nullable();
            $table->timestamps();
            $table->unique(['teacher_id', 'date']);
            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teacher_attendances');
        Schema::dropIfExists('teacher_attendance_submissions');
        Schema::dropIfExists('student_attendances');
        Schema::dropIfExists('attendance_class_submissions');
        Schema::dropIfExists('attendance_statuses');
    }
};
