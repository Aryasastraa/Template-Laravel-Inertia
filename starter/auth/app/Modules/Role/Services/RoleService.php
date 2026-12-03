<?php

declare(strict_types=1);

namespace App\Modules\Role\Services;

use App\Core\Module\ModuleRegistry;
use App\Modules\Role\Enums\BuiltInRole;
use DomainException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

final class RoleService
{
    private const GUARD = 'web';

    private const SORTABLE = ['id', 'name', 'users_count', 'permissions_count'];

    public function __construct(private readonly ModuleRegistry $registry) {}

    /**
     * Query: daftar role + jumlah pengguna/permission. Filter: search, sort, direction, per_page.
     *
     * @param  array<string, mixed>  $filters
     */
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        $sort = in_array($filters['sort'] ?? null, self::SORTABLE, true) ? $filters['sort'] : 'id';
        $direction = ($filters['direction'] ?? 'asc') === 'desc' ? 'desc' : 'asc';
        $perPage = min(max((int) ($filters['per_page'] ?? 10), 1), 100);

        return Role::query()
            ->withCount(['users', 'permissions'])
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->where('name', 'like', "%{$search}%"))
            ->orderBy($sort, $direction)
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Query: seluruh permission modul, dikelompokkan per modul (untuk checkbox di form).
     *
     * @return list<array{module: string, permissions: list<array{name: string, label: string}>}>
     */
    public function permissionGroups(): array
    {
        return $this->registry->enabled()
            ->filter(fn ($module): bool => $module->abilities() !== [])
            ->map(fn ($module): array => [
                'module' => $module->name(),
                'permissions' => collect($module->abilities())
                    ->map(fn (string $label, string $ability): array => ['name' => $module->permission($ability), 'label' => $label])
                    ->values()
                    ->all(),
            ])
            ->values()
            ->all();
    }

    /** Query: nama semua role (untuk pilihan di form pengguna). */
    public function options(): array
    {
        return Role::query()->orderBy('name')->pluck('name')->all();
    }

    /** Command: pastikan role Super Admin ada. */
    public function ensureSuperAdmin(): Role
    {
        return Role::findOrCreate(BuiltInRole::SuperAdmin->value, self::GUARD);
    }

    /** @param  list<string>  $permissions */
    public function create(string $name, array $permissions): Role
    {
        return DB::transaction(function () use ($name, $permissions): Role {
            $role = Role::create(['name' => $name, 'guard_name' => self::GUARD]);

            return $this->syncPermissions($role, $permissions);
        });
    }

    /** @param  list<string>  $permissions */
    public function update(Role $role, string $name, array $permissions): Role
    {
        return DB::transaction(function () use ($role, $name, $permissions): Role {
            $role->update(['name' => $name]);

            return $this->syncPermissions($role, $permissions);
        });
    }

    /** @throws DomainException bila role masih dipakai pengguna */
    public function delete(Role $role): void
    {
        throw_if($role->users()->exists(), DomainException::class, 'Role masih dipakai pengguna, lepaskan dulu dari pengguna.');

        DB::transaction(fn () => $role->delete());
    }

    /** @param  list<string>  $permissions */
    private function syncPermissions(Role $role, array $permissions): Role
    {
        $models = array_map(fn (string $name): Permission => Permission::findOrCreate($name, self::GUARD), $permissions);

        return $role->syncPermissions($models);
    }
}
