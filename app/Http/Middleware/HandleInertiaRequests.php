<?php

namespace App\Http\Middleware;

use App\Services\SchoolNotificationService;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user() ? [
                    'id' => $request->user()->id,
                    'name' => $request->user()->name,
                    'email' => $request->user()->email,
                    'roles' => $request->user()->getRoleNames(),
                    'permissions' => $request->user()->getAllPermissions()->pluck('name'),
                ] : null,
                'unreadNotifications' => fn () => $request->user()?->can('notifications.view') ? app(SchoolNotificationService::class)->unreadCountFor($request->user()) : 0,
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'importErrors' => fn () => $request->session()->get('importErrors'),
                'handoffUrl' => fn () => $request->session()->get('handoffUrl'),
                'handoffUrls' => fn () => $request->session()->get('handoffUrls'),
                'qrSessionToken' => fn () => $request->session()->get('qrSessionToken'),
                'qrSessionExpiresAt' => fn () => $request->session()->get('qrSessionExpiresAt'),
            ],
        ];
    }
}
