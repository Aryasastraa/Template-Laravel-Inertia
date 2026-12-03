<?php

declare(strict_types=1);

namespace App\Modules\User\Services;

use App\Models\User;
use App\Modules\Role\Services\RoleService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

final class UserService
{
    private const SORTABLE = ['id', 'name', 'email', 'created_at'];

    public function __construct(private readonly RoleService $roles) {}

    /**
     * Query: daftar pengguna beserta nama role. Filter: search, sort, direction, per_page.
     *
     * @param  array<string, mixed>  $filters
     */
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        $sort = in_array($filters['sort'] ?? null, self::SORTABLE, true) ? $filters['sort'] : 'id';
        $direction = ($filters['direction'] ?? 'asc') === 'desc' ? 'desc' : 'asc';
        $perPage = min(max((int) ($filters['per_page'] ?? 10), 1), 100);

        return User::query()
            ->with('roles:id,name')
            ->when($filters['search'] ?? null, fn ($query, $search) => $query
                ->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")))
            ->orderBy($sort, $direction)
            ->paginate($perPage)
            ->through(fn (User $user): array => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'roles' => $user->roles->pluck('name')->all(),
            ])
            ->withQueryString();
    }

    /**
     * @param  array{name: string, email: string, password: string}  $data
     * @param  list<string>  $roles
     */
    public function create(array $data, array $roles = []): User
    {
        return DB::transaction(function () use ($data, $roles): User {
            $user = User::query()->create($data);
            $user->syncRoles($roles);

            return $user;
        });
    }

    /**
     * @param  array{name: string, email: string, password?: string|null}  $data
     * @param  list<string>  $roles
     */
    public function update(User $user, array $data, array $roles = []): User
    {
        return DB::transaction(function () use ($user, $data, $roles): User {
            $user->update(array_filter($data, fn ($value): bool => $value !== null && $value !== ''));
            $user->syncRoles($roles);

            return $user;
        });
    }

    /** Command: buat/ubah akun Super Admin (dipakai perintah `user:create-admin`). */
    public function createSuperAdmin(string $name, string $email, string $password): User
    {
        $role = $this->roles->ensureSuperAdmin();

        return $this->create(['name' => $name, 'email' => $email, 'password' => $password], [$role->name]);
    }
}
