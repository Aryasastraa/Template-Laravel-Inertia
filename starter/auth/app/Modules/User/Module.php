<?php

declare(strict_types=1);

namespace App\Modules\User;

use App\Core\Module\Module as BaseModule;
use App\Models\User;
use App\Modules\User\Policies\UserPolicy;

final class Module extends BaseModule
{
    public function key(): string
    {
        return 'user';
    }

    public function name(): string
    {
        return 'Pengguna';
    }

    public function group(): string
    {
        return 'Pengaturan';
    }

    public function order(): int
    {
        return 80;
    }

    public function navigation(): ?string
    {
        return '/user';
    }

    public function icon(): string
    {
        return 'Users';
    }

    public function abilities(): array
    {
        return [
            'view' => 'Lihat Pengguna',
            'create' => 'Tambah Pengguna',
            'update' => 'Ubah Pengguna',
        ];
    }

    public function policies(): array
    {
        return [User::class => UserPolicy::class];
    }
}
