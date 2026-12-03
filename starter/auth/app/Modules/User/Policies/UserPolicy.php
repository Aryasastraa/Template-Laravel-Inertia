<?php

declare(strict_types=1);

namespace App\Modules\User\Policies;

use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;

final class UserPolicy
{
    public function viewAny(Authenticatable $user): bool
    {
        return $user->can('user.view');
    }

    public function create(Authenticatable $user): bool
    {
        return $user->can('user.create');
    }

    public function update(Authenticatable $user, User $model): bool
    {
        return $user->can('user.update');
    }
}
