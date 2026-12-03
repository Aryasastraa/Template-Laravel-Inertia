<?php

declare(strict_types=1);

namespace App\Modules\Role;

use App\Core\Module\Module as BaseModule;
use App\Modules\Role\Enums\BuiltInRole;
use App\Modules\Role\Policies\RolePolicy;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Role;

final class Module extends BaseModule
{
    public function key(): string
    {
        return 'role';
    }

    public function group(): string
    {
        return 'Pengaturan';
    }

    public function order(): int
    {
        return 90;
    }

    public function navigation(): ?string
    {
        return '/role';
    }

    public function icon(): string
    {
        return 'ShieldCheck';
    }

    public function abilities(): array
    {
        return [
            'view' => 'Lihat Role',
            'create' => 'Tambah Role',
            'update' => 'Ubah Role',
            'delete' => 'Hapus Role',
        ];
    }

    public function policies(): array
    {
        return [Role::class => RolePolicy::class];
    }

    /** Super Admin melewati seluruh pemeriksaan permission/policy. */
    public function boot(): void
    {
        Gate::before(fn (Authenticatable $user): ?bool => method_exists($user, 'hasRole') && $user->hasRole(BuiltInRole::SuperAdmin->value)
            ? true
            : null);
    }
}
