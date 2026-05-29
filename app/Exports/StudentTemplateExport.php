<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StudentTemplateExport implements FromArray, ShouldAutoSize, WithHeadings
{
    public function headings(): array
    {
        return ['nis', 'nisn', 'nama_lengkap', 'kelas', 'jenis_kelamin', 'nama_wali', 'no_hp_wali', 'alamat', 'status'];
    }

    public function array(): array
    {
        return [
            ['000001', '1000000001', 'Nama Siswa', '1A', 'L', 'Nama Wali', '081234567890', 'Alamat siswa', 'aktif'],
        ];
    }
}
