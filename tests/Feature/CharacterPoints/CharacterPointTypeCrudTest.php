<?php

namespace Tests\Feature\CharacterPoints;

use App\Models\CharacterPointType;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CharacterPointTypeCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_character_point_type(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin-sekolah');

        $this->actingAs($admin)->post(route('character-point-types.store'), [
            'category' => 'akhlak',
            'name' => 'Membantu teman',
            'points' => 10,
            'status' => 'active',
            'sort_order' => 1,
        ])->assertRedirect(route('character-point-types.index'));

        $type = CharacterPointType::query()->firstOrFail();
        $this->assertSame('Membantu teman', $type->name);

        $this->actingAs($admin)->put(route('character-point-types.update', $type), [
            'category' => 'sosial',
            'name' => 'Menolong guru',
            'points' => 15,
            'status' => 'active',
            'sort_order' => 2,
        ])->assertRedirect(route('character-point-types.index'));

        $this->assertDatabaseHas('character_point_types', ['id' => $type->id, 'name' => 'Menolong guru', 'points' => 15]);

        $this->actingAs($admin)->delete(route('character-point-types.destroy', $type))->assertRedirect(route('character-point-types.index'));
        $this->assertSoftDeleted('character_point_types', ['id' => $type->id]);
    }

    public function test_guru_cannot_manage_character_point_types(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $guru = User::factory()->create();
        $guru->assignRole('guru-kelas');

        $this->actingAs($guru)->get(route('character-point-types.index'))->assertForbidden();
    }
}
