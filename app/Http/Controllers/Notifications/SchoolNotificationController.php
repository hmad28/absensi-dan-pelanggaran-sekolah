<?php

namespace App\Http\Controllers\Notifications;

use App\Http\Controllers\Controller;
use App\Models\SchoolNotification;
use App\Services\SchoolNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SchoolNotificationController extends Controller
{
    public function index(Request $request, SchoolNotificationService $notifications): Response
    {
        abort_unless($request->user()->can('notifications.view'), 403);

        return Inertia::render('Notifications/Index', [
            'notifications' => $notifications->visibleFor($request->user())
                ->latest()
                ->paginate(15),
        ]);
    }

    public function read(Request $request, SchoolNotification $schoolNotification, SchoolNotificationService $notifications): RedirectResponse
    {
        abort_unless($request->user()->can('notifications.view'), 403);
        abort_unless($notifications->visibleFor($request->user())->whereKey($schoolNotification->id)->exists(), 403);

        $schoolNotification->update(['read_at' => now()]);

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function readAll(Request $request, SchoolNotificationService $notifications): RedirectResponse
    {
        abort_unless($request->user()->can('notifications.view'), 403);

        $notifications->visibleFor($request->user())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
