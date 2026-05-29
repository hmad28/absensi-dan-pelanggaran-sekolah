<?php

namespace App\Imports;

use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StudentsImport implements ToCollection, WithHeadingRow
{
    public int $createdCount = 0;

    public array $rowErrors = [];

    public function collection(Collection $rows): void
    {
        $classes = SchoolClass::query()->with('academicLevel:id,name,numeric_value')->get()
            ->flatMap(fn (SchoolClass $class) => collect([
                $class->display_name => $class->id,
                str_replace('Kelas ', '', $class->display_name) => $class->id,
            ]))->all();
        $payload = [];
        $seenNis = [];
        $seenNisn = [];

        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2;
            $data = [
                'nis' => trim((string) $row->get('nis')),
                'nisn' => trim((string) $row->get('nisn')) ?: null,
                'full_name' => trim((string) $row->get('nama_lengkap')),
                'class_name' => trim((string) $row->get('kelas')),
                'gender' => $this->normalizeGender($row->get('jenis_kelamin')),
                'guardian_name' => trim((string) $row->get('nama_wali')) ?: null,
                'guardian_phone' => trim((string) $row->get('no_hp_wali')) ?: null,
                'address' => trim((string) $row->get('alamat')) ?: null,
                'status' => $this->normalizeStatus($row->get('status')),
            ];

            $validator = Validator::make($data, [
                'nis' => ['required', 'string', 'max:20', Rule::unique('students', 'nis')],
                'nisn' => ['nullable', 'string', 'max:20', Rule::unique('students', 'nisn')],
                'full_name' => ['required', 'string', 'max:100'],
                'class_name' => ['required', Rule::in(array_keys($classes))],
                'gender' => ['required', Rule::in(['male', 'female'])],
                'guardian_name' => ['nullable', 'string', 'max:100'],
                'guardian_phone' => ['nullable', 'string', 'max:20'],
                'address' => ['nullable', 'string', 'max:2000'],
                'status' => ['required', Rule::in(['active', 'inactive'])],
            ]);

            if (in_array($data['nis'], $seenNis, true)) {
                $validator->after(fn ($validator) => $validator->errors()->add('nis', 'NIS duplikat di file.'));
            }

            if ($data['nisn'] && in_array($data['nisn'], $seenNisn, true)) {
                $validator->after(fn ($validator) => $validator->errors()->add('nisn', 'NISN duplikat di file.'));
            }

            if ($validator->fails()) {
                $this->rowErrors[] = [
                    'row' => $rowNumber,
                    'errors' => $validator->errors()->all(),
                ];

                continue;
            }

            $seenNis[] = $data['nis'];
            if ($data['nisn']) {
                $seenNisn[] = $data['nisn'];
            }

            $payload[] = [
                ...Arr::except($data, ['class_name']),
                'class_id' => $classes[$data['class_name']],
            ];
        }

        if ($this->rowErrors !== []) {
            return;
        }

        DB::transaction(function () use ($payload): void {
            foreach ($payload as $student) {
                Student::create($student);
                $this->createdCount++;
            }
        });
    }

    private function normalizeGender(mixed $value): ?string
    {
        return match (strtolower(trim((string) $value))) {
            'l', 'male', 'laki-laki', 'laki laki' => 'male',
            'p', 'female', 'perempuan' => 'female',
            default => null,
        };
    }

    private function normalizeStatus(mixed $value): ?string
    {
        return match (strtolower(trim((string) $value))) {
            'aktif', 'active', '' => 'active',
            'nonaktif', 'non-aktif', 'inactive' => 'inactive',
            default => null,
        };
    }
}
