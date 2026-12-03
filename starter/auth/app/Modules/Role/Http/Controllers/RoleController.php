<?php

declare(strict_types=1);

namespace App\Modules\Role\Http\Controllers;

use App\Modules\Role\Http\Requests\RoleRequest;
use App\Modules\Role\Services\RoleService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

final class RoleController
{
    public function __construct(private readonly RoleService $service) {}

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Role::class);

        return Inertia::render('Role/Index', [
            'items' => $this->service->paginate($request->query()),
            'filters' => $request->only(['search', 'sort', 'direction', 'per_page']),
            'can' => ['create' => Gate::allows('create', Role::class)],
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', Role::class);

        return Inertia::render('Role/Create', ['groups' => $this->service->permissionGroups()]);
    }

    public function store(RoleRequest $request): RedirectResponse
    {
        Gate::authorize('create', Role::class);

        $this->service->create($request->string('name')->toString(), $request->validated('permissions', []));

        return to_route('role.index')->with('success', 'Role berhasil dibuat.');
    }

    public function edit(Role $role): Response
    {
        Gate::authorize('update', $role);

        return Inertia::render('Role/Edit', [
            'role' => ['id' => $role->id, 'name' => $role->name, 'permissions' => $role->permissions->pluck('name')->all()],
            'groups' => $this->service->permissionGroups(),
        ]);
    }

    public function update(RoleRequest $request, Role $role): RedirectResponse
    {
        Gate::authorize('update', $role);

        $this->service->update($role, $request->string('name')->toString(), $request->validated('permissions', []));

        return to_route('role.index')->with('success', 'Role berhasil diperbarui.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        Gate::authorize('delete', $role);

        try {
            $this->service->delete($role);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Role berhasil dihapus.');
    }
}
