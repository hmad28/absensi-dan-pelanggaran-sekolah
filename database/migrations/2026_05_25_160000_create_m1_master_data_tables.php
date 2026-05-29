<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_years', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('name', 20)->unique();
            $table->date('starts_on');
            $table->date('ends_on');
            $table->boolean('is_active')->default(false)->index();
            $table->timestamps();
        });

        Schema::create('semesters', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('academic_year_id')->constrained()->cascadeOnDelete();
            $table->string('name', 20);
            $table->date('starts_on');
            $table->date('ends_on');
            $table->boolean('is_active')->default(false)->index();
            $table->timestamps();
            $table->unique(['academic_year_id', 'name']);
        });

        Schema::create('teachers', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('nip', 30)->nullable()->unique();
            $table->string('full_name', 100);
            $table->string('position', 100);
            $table->string('phone', 20)->nullable();
            $table->string('status', 20)->default('active')->index();
            $table->boolean('can_input_teacher_attendance')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('academic_levels', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('name', 50)->unique();
            $table->unsignedSmallInteger('numeric_value')->unique();
            $table->timestamps();
        });

        Schema::create('classes', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('academic_level_id')->constrained('academic_levels')->restrictOnDelete();
            $table->string('name', 50);
            $table->foreignUuid('homeroom_teacher_id')->nullable()->constrained('teachers')->nullOnDelete();
            $table->string('status', 20)->default('active')->index();
            $table->unsignedSmallInteger('sort_order')->default(0)->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['academic_level_id', 'name']);
        });

        Schema::create('school_settings', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('school_name', 150);
            $table->string('npsn', 30)->nullable();
            $table->text('address')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('website', 150)->nullable();
            $table->string('principal_name', 100)->nullable();
            $table->string('principal_nip', 50)->nullable();
            $table->string('logo_path')->nullable();
            $table->text('letterhead_footer')->nullable();
            $table->foreignUuid('active_semester_id')->nullable()->constrained('semesters')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('students', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('nis', 20)->unique();
            $table->string('nisn', 20)->nullable()->unique();
            $table->string('full_name', 100);
            $table->foreignUuid('class_id')->constrained('classes')->restrictOnDelete();
            $table->string('gender', 20);
            $table->string('guardian_name', 100)->nullable();
            $table->string('guardian_phone', 20)->nullable();
            $table->text('address')->nullable();
            $table->string('photo_path')->nullable();
            $table->string('status', 20)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['class_id', 'status']);
            $table->index('full_name');
        });

        Schema::create('activity_logs', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 100)->index();
            $table->string('subject_type', 150)->nullable();
            $table->string('subject_id', 36)->nullable();
            $table->json('properties')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            $table->index(['subject_type', 'subject_id']);
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->foreign('teacher_id')->references('id')->on('teachers')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropForeign(['teacher_id']);
        });

        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('students');
        Schema::dropIfExists('school_settings');
        Schema::dropIfExists('classes');
        Schema::dropIfExists('academic_levels');
        Schema::dropIfExists('teachers');
        Schema::dropIfExists('semesters');
        Schema::dropIfExists('academic_years');
    }
};
