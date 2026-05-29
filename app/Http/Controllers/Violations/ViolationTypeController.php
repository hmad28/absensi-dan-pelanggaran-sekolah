<?php

namespace App\Http\Controllers\Violations;

use App\Http\Controllers\Controller;
use App\Http\Requests\Violations\StoreViolationTypeRequest;
use App\Http\Requests\Violations\UpdateViolationTypeRequest;
use App\Models\ViolationType;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ViolationTypeController extends Controller
{
    public function index(Request $request): Response
    {
        abort_unless($request->user()->can('violations.manage-types'), 403);

        return Inertia::render('Violations/Types/Index', [
            'types' => ViolationType::query()
                ->when($request->string('category')->toString(), fn ($query, string $category) => $query->where('category', $category))
                ->orderBy('sort_order')
                ->paginate(15)
                ->withQueryString(),
            'filters' => $request->only('category'),
        ]);
    }

    public function create(Request $request): Response
    {
        abort_unless($request->user()->can('violations.manage-types'), 403);

        return Inertia::render('Violations/Types/Create');
    }

    public function store(StoreViolationTypeRequest $request, ActivityLogger $logger): RedirectResponse
    {
        $type = ViolationType::create($request->validated());
        $logger->log('violation-types.created', $type, request: $request);

        return redirect()->route('violation-types.index')->with('success', 'Jenis pelanggaran berhasil dibuat.');
    }

    public function edit(Request $request, ViolationType $violationType): Response
    {
        abort_unless($request->user()->can('violations.manage-types'), 403);

        return Inertia::render('Violations/Types/Edit', ['type' => $violationType]);
    }

    public function update(UpdateViolationTypeRequest $request, ViolationType $violationType, ActivityLogger $logger): RedirectResponse
    {
        $violationType->update($request->validated());
        $logger->log('violation-types.updated', $violationType, request: $request);

        return redirect()->route('violation-types.index')->with('success', 'Jenis pelanggaran berhasil diperbarui.');
    }

    public function destroy(Request $request, ViolationType $violationType, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->can('violations.manage-types'), 403);

        $violationType->delete();
        $logger->log('violation-types.deleted', $violationType, request: $request);

        return redirect()->route('violation-types.index')->with('success', 'Jenis pelanggaran berhasil dihapus.');
    }
}
