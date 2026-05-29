<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('academic_levels')) {
            Schema::create('academic_levels', function (Blueprint $table): void {
                $table->uuid('id')->primary();
                $table->string('name', 50)->unique();
                $table->unsignedSmallInteger('numeric_value')->unique();
                $table->timestamps();
            });
        }

        if (! Schema::hasColumn('classes', 'academic_level_id')) {
            Schema::table('classes', function (Blueprint $table): void {
                $table->uuid('academic_level_id')->nullable()->after('id');
            });
        }

        if (Schema::hasColumn('classes', 'level')) {
            Schema::table('classes', function (Blueprint $table): void {
                $table->dropUnique(['name']);
            });

            $classes = DB::table('classes')->select('id', 'name', 'level')->get();
            $now = now();

            foreach ($classes as $class) {
                $legacyName = trim((string) $class->name);
                $levelValue = trim((string) ($class->level ?? ''));
                $section = $legacyName;

                if (preg_match('/^(\d+)\s*(.+)$/', $legacyName, $matches) === 1) {
                    $levelValue = $levelValue !== '' ? $levelValue : $matches[1];
                    $section = trim($matches[2]);
                }

                if ($levelValue === '' || ! ctype_digit($levelValue)) {
                    $levelValue = '0';
                }

                $numericValue = (int) $levelValue;
                $level = DB::table('academic_levels')->where('numeric_value', $numericValue)->first();

                if (! $level) {
                    $levelId = (string) Str::uuid();
                    DB::table('academic_levels')->insert([
                        'id' => $levelId,
                        'name' => $numericValue > 0 ? "Kelas {$numericValue}" : 'Kelas Tidak Diketahui',
                        'numeric_value' => $numericValue,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                } else {
                    $levelId = $level->id;
                }

                DB::table('classes')
                    ->where('id', $class->id)
                    ->update([
                        'academic_level_id' => $levelId,
                        'name' => $section !== '' ? $section : $legacyName,
                        'updated_at' => $now,
                    ]);
            }

            Schema::table('classes', function (Blueprint $table): void {
                $table->dropColumn('level');
                $table->foreign('academic_level_id')->references('id')->on('academic_levels')->restrictOnDelete();
                $table->unique(['academic_level_id', 'name']);
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('classes', 'level')) {
            Schema::table('classes', function (Blueprint $table): void {
                $table->string('level', 20)->nullable()->after('name')->index();
            });
        }

        if (Schema::hasColumn('classes', 'academic_level_id')) {
            $classes = DB::table('classes')
                ->leftJoin('academic_levels', 'classes.academic_level_id', '=', 'academic_levels.id')
                ->select('classes.id', 'classes.name', 'academic_levels.numeric_value')
                ->get();

            foreach ($classes as $class) {
                $level = $class->numeric_value !== null ? (string) $class->numeric_value : null;
                DB::table('classes')->where('id', $class->id)->update([
                    'level' => $level,
                    'name' => $level ? $level.$class->name : $class->name,
                ]);
            }

            Schema::table('classes', function (Blueprint $table): void {
                $table->dropUnique(['academic_level_id', 'name']);
                $table->dropForeign(['academic_level_id']);
                $table->dropColumn('academic_level_id');
                $table->unique('name');
            });
        }

        Schema::dropIfExists('academic_levels');
    }
};
