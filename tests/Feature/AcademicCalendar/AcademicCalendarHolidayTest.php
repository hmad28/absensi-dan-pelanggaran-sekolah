<?php

namespace Tests\Feature\AcademicCalendar;

use App\Models\AcademicCalendarHoliday;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicCalendarHolidayTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_holiday_dates(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin-sekolah');

        $this->actingAs($admin)->get(route('academic-calendar.holidays.index'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page->component('AcademicCalendar/Holidays/Index'));

        $this->actingAs($admin)->post(route('academic-calendar.holidays.store'), [
            'date' => '2026-06-01',
            'name' => 'Libur sekolah',
            'description' => 'Rapat guru',
            'status' => 'active',
        ])->assertRedirect(route('academic-calendar.holidays.index'));

        $holiday = AcademicCalendarHoliday::query()->firstOrFail();
        $this->assertSame('Libur sekolah', $holiday->name);

        $this->actingAs($admin)->put(route('academic-calendar.holidays.update', $holiday), [
            'date' => '2026-06-02',
            'name' => 'Libur nasional',
            'description' => null,
            'status' => 'inactive',
        ])->assertRedirect(route('academic-calendar.holidays.index'));

        $this->assertDatabaseHas('academic_calendar_holidays', [
            'id' => $holiday->id,
            'date' => '2026-06-02 00:00:00',
            'name' => 'Libur nasional',
            'status' => 'inactive',
        ]);
    }

    public function test_user_without_calendar_permission_cannot_access_holiday_crud(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $guru = User::factory()->create();
        $guru->assignRole('guru-kelas');

        $this->actingAs($guru)->get(route('academic-calendar.holidays.index'))->assertForbidden();
    }
}
