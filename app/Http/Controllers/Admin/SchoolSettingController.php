<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\UpdateSchoolSettingRequest;
use App\Models\SchoolSetting;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class SchoolSettingController extends Controller
{
    public function edit(): Response
    {
        $this->authorize('update', SchoolSetting::class);

        return Inertia::render('Settings/Edit', [
            'setting' => SchoolSetting::query()->firstOrFail(),
        ]);
    }

    public function update(UpdateSchoolSettingRequest $request, ActivityLogger $logger): RedirectResponse
    {
        $setting = SchoolSetting::query()->firstOrFail();
        $setting->update($request->validated());
        $logger->log('settings.updated', $setting, request: $request);

        return redirect()->route('settings.edit')->with('success', 'Pengaturan sekolah berhasil disimpan.');
    }
}
