<?php

declare(strict_types=1);

namespace App\Modules\Auth;

use App\Core\Module\Module as BaseModule;

/** Flow module: login & logout. Tidak punya tabel/model sendiri (memakai tabel `users` di core). */
final class Module extends BaseModule
{
    public function key(): string
    {
        return 'auth';
    }

    public function name(): string
    {
        return 'Autentikasi';
    }

    public function abilities(): array
    {
        return [];
    }
}
