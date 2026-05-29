<?php

namespace Tests\Feature\MasterData;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_student(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin-sekolah');
        $class = SchoolClass::factory()->create(['name' => 'A']);

        $this->actingAs($admin)->post(route('students.store'), [
            'nis' => '123456',
            'nisn' => '1234567890',
            'full_name' => 'Siswa Baru',
            'class_id' => $class->id,
            'gender' => 'male',
            'guardian_name' => 'Wali',
            'guardian_phone' => '081234567890',
            'address' => 'Alamat',
            'status' => 'active',
        ])->assertRedirect(route('students.index'));

        $student = Student::where('nis', '123456')->firstOrFail();

        $this->actingAs($admin)->put(route('students.update', $student), [
            'nis' => '123456',
            'nisn' => '1234567890',
            'full_name' => 'Siswa Update',
            'class_id' => $class->id,
            'gender' => 'female',
            'guardian_name' => 'Wali',
            'guardian_phone' => '081234567890',
            'address' => 'Alamat',
            'status' => 'inactive',
        ])->assertRedirect(route('students.index'));

        $this->assertDatabaseHas('students', ['id' => $student->id, 'full_name' => 'Siswa Update']);

        $this->actingAs($admin)->delete(route('students.destroy', $student))->assertRedirect(route('students.index'));
        $this->assertSoftDeleted('students', ['id' => $student->id]);
    }
}
