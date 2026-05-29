<?php

namespace App\Http\Controllers\CharacterPoints;

use App\Http\Controllers\Controller;
use App\Http\Requests\CharacterPoints\StoreCharacterPointTypeRequest;
use App\Http\Requests\CharacterPoints\UpdateCharacterPointTypeRequest;
use App\Models\CharacterPointType;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CharacterPointTypeController extends Controller
{
    public function index(Request $request): Response
    {
        abort_unless($request->user()->can('character-points.manage-types'), 403);

        return Inertia::render('CharacterPoints/Types/Index', [
            'types' => CharacterPointType::query()
                ->when($request->string('category')->toString(), fn ($query, string $category) => $query->where('category', $category))
                ->orderBy('sort_order')
                ->paginate(15)
                ->withQueryString(),
            'filters' => $request->only('category'),
        ]);
    }

    public function create(Request $request): Response
    {
        abort_unless($request->user()->can('character-points.manage-types'), 403);

        return Inertia::render('CharacterPoints/Types/Create');
    }

    public function store(StoreCharacterPointTypeRequest $request, ActivityLogger $logger): RedirectResponse
    {
        $type = CharacterPointType::create($request->validated());
        $logger->log('character-point-types.created', $type, request: $request);

        return redirect()->route('character-point-types.index')->with('success', 'Jenis poin karakter berhasil dibuat.');
    }

    public function edit(Request $request, CharacterPointType $characterPointType): Response
    {
        abort_unless($request->user()->can('character-points.manage-types'), 403);

        return Inertia::render('CharacterPoints/Types/Edit', ['type' => $characterPointType]);
    }

    public function update(UpdateCharacterPointTypeRequest $request, CharacterPointType $characterPointType, ActivityLogger $logger): RedirectResponse
    {
        $characterPointType->update($request->validated());
        $logger->log('character-point-types.updated', $characterPointType, request: $request);

        return redirect()->route('character-point-types.index')->with('success', 'Jenis poin karakter berhasil diperbarui.');
    }

    public function destroy(Request $request, CharacterPointType $characterPointType, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->can('character-points.manage-types'), 403);

        $characterPointType->delete();
        $logger->log('character-point-types.deleted', $characterPointType, request: $request);

        return redirect()->route('character-point-types.index')->with('success', 'Jenis poin karakter berhasil dihapus.');
    }
}
