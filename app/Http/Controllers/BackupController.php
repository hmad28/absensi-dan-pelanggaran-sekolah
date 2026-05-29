<?php

namespace App\Http\Controllers;

use App\Actions\Backup\CreateDatabaseBackupAction;
use App\Models\BackupLog;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class BackupController extends Controller
{
    public function index(Request $request): Response
    {
        abort_unless($request->user()->can('backup.download'), 403);

        return Inertia::render('Backup/Index', [
            'logs' => BackupLog::query()->with('user:id,name')->latest()->paginate(10),
        ]);
    }

    public function store(Request $request, CreateDatabaseBackupAction $action, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->can('backup.download'), 403);

        $log = $action->execute($request->user());
        $logger->log('backup.downloaded', $log, request: $request);

        return redirect()->route('backup.download', $log)->with('success', 'Backup berhasil dibuat.');
    }

    public function download(Request $request, BackupLog $backupLog)
    {
        abort_unless($request->user()->can('backup.download'), 403);

        return Storage::disk($backupLog->disk)->download($backupLog->path, $backupLog->filename);
    }
}
