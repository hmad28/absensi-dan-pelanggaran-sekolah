<?php

namespace Database\Seeders;

use App\Models\AttendanceStatus;
use Illuminate\Database\Seeder;

class AttendanceStatusSeeder extends Seeder
{
    public function run(): void
    {
        collect([
            ['code' => 'H', 'name' => 'Hadir', 'slug' => 'present', 'requires_note' => false, 'color' => 'green', 'sort_order' => 1],
            ['code' => 'T', 'name' => 'Terlambat', 'slug' => 'late', 'requires_note' => false, 'color' => 'yellow', 'sort_order' => 2],
            ['code' => 'I', 'name' => 'Izin', 'slug' => 'permit', 'requires_note' => false, 'color' => 'blue', 'sort_order' => 3],
            ['code' => 'S', 'name' => 'Sakit', 'slug' => 'sick', 'requires_note' => false, 'color' => 'purple', 'sort_order' => 4],
            ['code' => 'A', 'name' => 'Alpha', 'slug' => 'absent', 'requires_note' => false, 'color' => 'red', 'sort_order' => 5],
        ])->each(fn (array $status) => AttendanceStatus::updateOrCreate(
            ['code' => $status['code']],
            $status + ['is_active' => true]
        ));
    }
}
