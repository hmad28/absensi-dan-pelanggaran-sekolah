<?php

namespace Tests\Feature\CharacterPoints;

use App\Models\CharacterPointType;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CharacterPointAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_wali_murid_cannot_access_staff_character_point_routes(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $guardian = User::factory()->create();
        $guardian->assignRole('wali-murid');

        $this->actingAs($guardian)->get(route('student-character-points.index'))->assertForbidden();
    }

    public function test_kepala_sekolah_can_view_but_cannot_input_or_manage_character_points(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $kepsek = User::factory()->create();
        $kepsek->assignRole('kepala-sekolah');
        $type = CharacterPointType::factory()->create();

        $this->actingAs($kepsek)->get(route('student-character-points.index'))->assertOk();
        $this->actingAs($kepsek)->get(route('student-character-points.create'))->assertForbidden();
        $this->actingAs($kepsek)->get(route('character-point-types.index'))->assertForbidden();
        $this->actingAs($kepsek)->put(route('character-point-types.update', $type), [
            'category' => 'akhlak',
            'name' => 'Test',
            'points' => 10,
            'status' => 'active',
            'sort_order' => 1,
        ])->assertForbidden();
    }
}
