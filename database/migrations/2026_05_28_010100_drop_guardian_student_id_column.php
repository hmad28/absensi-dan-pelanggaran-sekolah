<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('guardian_student', 'id')) {
            DB::statement('ALTER TABLE guardian_student DROP PRIMARY KEY, DROP COLUMN id');
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('guardian_student', 'id')) {
            DB::statement('ALTER TABLE guardian_student ADD id CHAR(36) NOT NULL PRIMARY KEY FIRST');
        }
    }
};
