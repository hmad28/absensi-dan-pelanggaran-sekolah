<?php

namespace Tests\Feature\MasterData;

use App\Models\AcademicLevel;
use App\Models\SchoolClass;
use App\Models\Teacher;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClassCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_class(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin-sekolah');
        $teacher = Teacher::factory()->create();
        $level = AcademicLevel::factory()->create(['name' => 'Kelas 3', 'numeric_value' => 3]);

        $this->actingAs($admin)->post(route('classes.store'), [
            'academic_level_id' => $level->id,
            'name' => 'A',
            'homeroom_teacher_id' => $teacher->id,
            'status' => 'active',
            'sort_order' => 3,
        ])->assertRedirect(route('classes.index'));

        $class = SchoolClass::where('academic_level_id', $level->id)->where('name', 'A')->firstOrFail();
        $this->assertSame('Kelas 3A', $class->display_name);

        $this->actingAs($admin)->put(route('classes.update', $class), [
            'academic_level_id' => $level->id,
            'name' => 'B',
            'homeroom_teacher_id' => $teacher->id,
            'status' => 'inactive',
            'sort_order' => 4,
        ])->assertRedirect(route('classes.index'));

        $this->assertDatabaseHas('classes', ['id' => $class->id, 'academic_level_id' => $level->id, 'name' => 'B', 'status' => 'inactive']);

        $this->actingAs($admin)->delete(route('classes.destroy', $class))->assertRedirect(route('classes.index'));
        $this->assertSoftDeleted('classes', ['id' => $class->id]);
    }
}
