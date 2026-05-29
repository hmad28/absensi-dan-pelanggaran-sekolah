<?php

namespace Database\Seeders;

use App\Models\ViolationThreshold;
use App\Models\ViolationType;
use Illuminate\Database\Seeder;

class ViolationSeeder extends Seeder
{
    public function run(): void
    {
        collect([
            ['category' => 'ringan', 'name' => 'Tidak memakai atribut sekolah', 'points' => 5, 'sort_order' => 1],
            ['category' => 'ringan', 'name' => 'Terlambat masuk kelas', 'points' => 10, 'sort_order' => 2],
            ['category' => 'ringan', 'name' => 'Tidak mengerjakan tugas/PR', 'points' => 10, 'sort_order' => 3],
            ['category' => 'ringan', 'name' => 'Berkata kasar', 'points' => 15, 'sort_order' => 4],
            ['category' => 'sedang', 'name' => 'Membolos pelajaran', 'points' => 25, 'sort_order' => 5],
            ['category' => 'sedang', 'name' => 'Merusak fasilitas sekolah', 'points' => 35, 'sort_order' => 6],
            ['category' => 'berat', 'name' => 'Berkelahi', 'points' => 50, 'sort_order' => 7],
            ['category' => 'berat', 'name' => 'Membawa senjata tajam', 'points' => 75, 'sort_order' => 8],
        ])->each(fn (array $type) => ViolationType::updateOrCreate(
            ['name' => $type['name']],
            $type + ['status' => 'active']
        ));

        collect([
            ['points' => 25, 'label' => 'Peringatan Pertama', 'description' => 'Siswa mendapat peringatan awal.', 'sort_order' => 1],
            ['points' => 50, 'label' => 'Pemanggilan Orang Tua', 'description' => 'Orang tua dipanggil untuk koordinasi.', 'sort_order' => 2],
            ['points' => 75, 'label' => 'Pembinaan Khusus oleh BK', 'description' => 'Siswa mendapat pembinaan khusus.', 'sort_order' => 3],
            ['points' => 100, 'label' => 'Tindakan Lanjutan Sekolah', 'description' => 'Sekolah menentukan tindak lanjut.', 'sort_order' => 4],
        ])->each(fn (array $threshold) => ViolationThreshold::updateOrCreate(
            ['points' => $threshold['points']],
            $threshold
        ));
    }
}
