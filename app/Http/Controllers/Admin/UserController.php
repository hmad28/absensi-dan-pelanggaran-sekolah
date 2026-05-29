<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MasterData\StoreUserRequest;
use App\Http\Requests\MasterData\UpdateUserRequest;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', User::class);

        $users = User::query()
            ->with('teacher:id,full_name')
            ->when($request->string('search')->toString(), function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->through(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'status' => $user->status,
                'teacher' => $user->teacher,
                'roles' => $user->getRoleNames(),
            ])
            ->withQueryString();

        return Inertia::render('Users/Index', [
            'users' => $users,
            'filters' => $request->only('search'),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', User::class);

        return Inertia::render('Users/Create', $this->formProps());
    }

    public function store(StoreUserRequest $request, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validated();
        $this->normalizeRoleData($data);
        $user = User::create(Arr::except($data, ['role', 'guardian_student_ids']));
        $user->assignRole($data['role']);
        $this->syncGuardianStudents($user, $data);
        $logger->log('users.created', $user, request: $request);

        return redirect()->route('users.index')->with('success', 'User berhasil dibuat.');
    }

    public function edit(User $user): Response
    {
        $this->authorize('update', $user);

        return Inertia::render('Users/Edit', $this->formProps() + [
            'userItem' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'teacher_id' => $user->teacher_id,
                'status' => $user->status,
                'role' => $user->getRoleNames()->first(),
                'guardian_student_ids' => $user->guardianStudents()->pluck('students.id'),
            ],
        ]);
    }

    public function update(UpdateUserRequest $request, User $user, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validated();
        $this->normalizeRoleData($data);
        if (blank($data['password'])) {
            unset($data['password']);
        }

        $user->update(Arr::except($data, ['role', 'guardian_student_ids']));
        $user->syncRoles([$data['role']]);
        $this->syncGuardianStudents($user, $data);
        $logger->log('users.updated', $user, request: $request);

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user, ActivityLogger $logger): RedirectResponse
    {
        $this->authorize('delete', $user);

        abort_if($request->user()->is($user), 422, 'Tidak bisa menghapus user sendiri.');

        $user->delete();
        $logger->log('users.deleted', $user, request: $request);

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }

    private function formProps(): array
    {
        return [
            'teachers' => Teacher::query()->where('status', 'active')->orderBy('full_name')->get(['id', 'full_name']),
            'students' => Student::query()->with('schoolClass.academicLevel')->where('status', 'active')->orderBy('full_name')->get(['id', 'nis', 'full_name', 'class_id']),
            'roles' => Role::query()->orderBy('name')->get(['name']),
        ];
    }

    private function normalizeRoleData(array &$data): void
    {
        if ($data['role'] === 'wali-murid') {
            $data['teacher_id'] = null;
        }
    }

    private function syncGuardianStudents(User $user, array $data): void
    {
        if ($data['role'] !== 'wali-murid') {
            $user->guardianStudents()->sync([]);

            return;
        }

        $user->guardianStudents()->sync($data['guardian_student_ids'] ?? []);
    }
}
