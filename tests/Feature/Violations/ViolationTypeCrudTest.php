<?php

namespace Tests\Feature\Violations;

use App\Models\User;
use App\Models\ViolationType;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ViolationTypeCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_violation_types(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin-sekolah');

        $this->actingAs($admin)->post(route('violation-types.store'), [
            'category' => 'ringan',
            'name' => 'Tidak membawa buku',
            'points' => 5,
            'status' => 'active',
            'sort_order' => 1,
        ])->assertRedirect(route('violation-types.index'));

        $type = ViolationType::where('name', 'Tidak membawa buku')->firstOrFail();

        $this->actingAs($admin)->put(route('violation-types.update', $type), [
            'category' => 'sedang',
            'name' => 'Tidak membawa buku pelajaran',
            'points' => 10,
            'status' => 'active',
            'sort_order' => 2,
        ])->assertRedirect(route('violation-types.index'));

        $this->assertDatabaseHas('violation_types', ['id' => $type->id, 'points' => 10]);

        $this->actingAs($admin)->delete(route('violation-types.destroy', $type))->assertRedirect(route('violation-types.index'));
        $this->assertSoftDeleted('violation_types', ['id' => $type->id]);
    }
}
