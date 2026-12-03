<?php

declare(strict_types=1);

namespace App\Modules\Role\Policies;

use App\Modules\Role\Enums\BuiltInRole;
use Illuminate\Contracts\Auth\Authenticatable;
use Spatie\Permission\Models\Role;

final class RolePolicy
{
    public function viewAny(Authenticatable $user): bool
    {
        return $user->can('role.view');
    }

    public function create(Authenticatable $user): bool
    {
        return $user->can('role.create');
    }

    public function update(Authenticatable $user, Role $role): bool
    {
        return $user->can('role.update') && ! $this->isBuiltIn($role);
    }

    public function delete(Authenticatable $user, Role $role): bool
    {
        return $user->can('role.delete') && ! $this->isBuiltIn($role);
    }

    private function isBuiltIn(Role $role): bool
    {
        return BuiltInRole::tryFrom($role->name) !== null;
    }
}
