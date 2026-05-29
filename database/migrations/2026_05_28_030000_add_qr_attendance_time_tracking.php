<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table): void {
            $table->string('qr_token_hash', 64)->nullable()->unique()->after('photo_path');
        });

        Schema::table('student_attendances', function (Blueprint $table): void {
            $table->timestamp('arrival_time')->nullable()->after('note');
            $table->timestamp('departure_time')->nullable()->after('arrival_time');
            $table->string('arrival_source', 20)->nullable()->after('departure_time');
            $table->string('departure_source', 20)->nullable()->after('arrival_source');
        });

        Schema::table('school_settings', function (Blueprint $table): void {
            $table->time('student_attendance_start_time')->nullable()->after('active_semester_id');
            $table->time('student_attendance_late_after')->nullable()->after('student_attendance_start_time');
            $table->time('student_attendance_departure_time')->nullable()->after('student_attendance_late_after');
        });

        Schema::create('qr_attendance_sessions', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('class_id')->constrained('classes')->cascadeOnDelete();
            $table->date('date');
            $table->string('scan_type', 20);
            $table->string('token_hash', 64)->unique();
            $table->timestamp('expires_at')->index();
            $table->foreignUuid('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->index(['class_id', 'date', 'scan_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qr_attendance_sessions');

        Schema::table('school_settings', function (Blueprint $table): void {
            $table->dropColumn(['student_attendance_start_time', 'student_attendance_late_after', 'student_attendance_departure_time']);
        });

        Schema::table('student_attendances', function (Blueprint $table): void {
            $table->dropColumn(['arrival_time', 'departure_time', 'arrival_source', 'departure_source']);
        });

        Schema::table('students', function (Blueprint $table): void {
            $table->dropUnique(['qr_token_hash']);
            $table->dropColumn('qr_token_hash');
        });
    }
};
