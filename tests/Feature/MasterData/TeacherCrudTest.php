<?php

namespace Tests\Feature\MasterData;

use App\Models\Teacher;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_teacher(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin-sekolah');

        $this->actingAs($admin)->post(route('teachers.store'), [
            'nip' => '198001012006041001',
            'full_name' => 'Guru Baru',
            'position' => 'Guru Kelas',
            'phone' => '081234567890',
            'status' => 'active',
            'can_input_teacher_attendance' => true,
        ])->assertRedirect(route('teachers.index'));

        $teacher = Teacher::where('full_name', 'Guru Baru')->firstOrFail();

        $this->actingAs($admin)->put(route('teachers.update', $teacher), [
            'nip' => '198001012006041001',
            'full_name' => 'Guru Update',
            'position' => 'BK',
            'phone' => '081234567890',
            'status' => 'inactive',
            'can_input_teacher_attendance' => false,
        ])->assertRedirect(route('teachers.index'));

        $this->assertDatabaseHas('teachers', ['id' => $teacher->id, 'full_name' => 'Guru Update']);

        $this->actingAs($admin)->delete(route('teachers.destroy', $teacher))->assertRedirect(route('teachers.index'));
        $this->assertSoftDeleted('teachers', ['id' => $teacher->id]);
    }
}
