<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AcademicCalendar\StoreAcademicCalendarHolidayRequest;
use App\Http\Requests\AcademicCalendar\UpdateAcademicCalendarHolidayRequest;
use App\Models\AcademicCalendarHoliday;
use App\Support\ActivityLogger;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AcademicCalendarHolidayController extends Controller
{
    public function index(Request $request): Response
    {
        abort_unless($request->user()->can('academic-calendar.manage'), 403);

        $month = $request->string('month')->toString();
        $startsAt = filled($month)
            ? CarbonImmutable::createFromFormat('Y-m', $month)->startOfMonth()
            : now()->toImmutable()->startOfMonth();
        $calendarStart = $startsAt->startOfWeek();
        $calendarEnd = $startsAt->endOfMonth()->endOfWeek();

        return Inertia::render('AcademicCalendar/Holidays/Index', [
            'holidays' => AcademicCalendarHoliday::query()
                ->whereBetween('date', [$calendarStart->toDateString(), $calendarEnd->toDateString()])
                ->orderBy('date')
                ->get(),
            'month' => $startsAt->format('Y-m'),
            'monthLabel' => $startsAt->translatedFormat('F Y'),
            'previousMonth' => $startsAt->subMonth()->format('Y-m'),
            'nextMonth' => $startsAt->addMonth()->format('Y-m'),
            'calendarStart' => $calendarStart->toDateString(),
            'calendarEnd' => $calendarEnd->toDateString(),
        ]);
    }

    public function create(Request $request): Response
    {
        abort_unless($request->user()->can('academic-calendar.manage'), 403);

        return Inertia::render('AcademicCalendar/Holidays/Create');
    }

    public function store(StoreAcademicCalendarHolidayRequest $request, ActivityLogger $logger): RedirectResponse
    {
        $holiday = AcademicCalendarHoliday::create($request->validated());
        $logger->log('academic-calendar-holidays.created', $holiday, request: $request);

        return redirect()->route('academic-calendar.holidays.index')->with('success', 'Hari libur berhasil dibuat.');
    }

    public function edit(Request $request, AcademicCalendarHoliday $holiday): Response
    {
        abort_unless($request->user()->can('academic-calendar.manage'), 403);

        return Inertia::render('AcademicCalendar/Holidays/Edit', ['holiday' => $holiday]);
    }

    public function update(UpdateAcademicCalendarHolidayRequest $request, AcademicCalendarHoliday $holiday, ActivityLogger $logger): RedirectResponse
    {
        $holiday->update($request->validated());
        $logger->log('academic-calendar-holidays.updated', $holiday, request: $request);

        return redirect()->route('academic-calendar.holidays.index')->with('success', 'Hari libur berhasil diperbarui.');
    }

    public function destroy(Request $request, AcademicCalendarHoliday $holiday, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->can('academic-calendar.manage'), 403);

        $holiday->delete();
        $logger->log('academic-calendar-holidays.deleted', $holiday, request: $request);

        return redirect()->route('academic-calendar.holidays.index')->with('success', 'Hari libur berhasil dihapus.');
    }
}
