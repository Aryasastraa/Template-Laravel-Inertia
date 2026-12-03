<?php

declare(strict_types=1);

namespace App\Modules\User\Http\Controllers;

use App\Models\User;
use App\Modules\Role\Services\RoleService;
use App\Modules\User\Http\Requests\UserRequest;
use App\Modules\User\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

final class UserController
{
    public function __construct(
        private readonly UserService $service,
        private readonly RoleService $roles,
    ) {}

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', User::class);

        return Inertia::render('User/Index', [
            'items' => $this->service->paginate($request->query()),
            'filters' => $request->only(['search', 'sort', 'direction', 'per_page']),
            'can' => ['create' => Gate::allows('create', User::class), 'update' => Gate::allows('update', new User)],
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', User::class);

        return Inertia::render('User/Create', ['roles' => $this->roles->options()]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        Gate::authorize('create', User::class);

        $this->service->create($request->safe()->only(['name', 'email', 'password']), $request->validated('roles', []));

        return to_route('user.index')->with('success', 'Pengguna berhasil dibuat.');
    }

    public function edit(User $user): Response
    {
        Gate::authorize('update', $user);

        return Inertia::render('User/Edit', [
            'user' => ['id' => $user->id, 'name' => $user->name, 'email' => $user->email, 'roles' => $user->roles->pluck('name')->all()],
            'roles' => $this->roles->options(),
        ]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        Gate::authorize('update', $user);

        $this->service->update($user, $request->safe()->only(['name', 'email', 'password']), $request->validated('roles', []));

        return to_route('user.index')->with('success', 'Pengguna berhasil diperbarui.');
    }
}
