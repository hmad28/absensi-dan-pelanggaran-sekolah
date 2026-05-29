<?php

namespace Tests\Feature\Violations;

use App\Models\StudentViolation;
use App\Models\User;
use App\Models\ViolationType;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentViolationAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guru_cannot_validate_violation(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $guru = User::factory()->create();
        $guru->assignRole('guru-kelas');
        $violation = StudentViolation::factory()->create(['status' => 'pending']);

        $this->actingAs($guru)->patch(route('student-violations.validate', $violation))->assertForbidden();
    }

    public function test_guru_cannot_manage_violation_types(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $guru = User::factory()->create();
        $guru->assignRole('guru-kelas');
        $type = ViolationType::factory()->create();

        $this->actingAs($guru)->put(route('violation-types.update', $type), [
            'category' => 'ringan',
            'name' => 'Update',
            'points' => 5,
            'status' => 'active',
            'sort_order' => 1,
        ])->assertForbidden();
    }
}
