<?php

declare(strict_types=1);

namespace App\Modules\Dashboard;

use App\Core\Module\Module as BaseModule;

/** Aggregator module: halaman beranda setelah login. */
final class Module extends BaseModule
{
    public function key(): string
    {
        return 'dashboard';
    }

    public function group(): string
    {
        return 'Utama';
    }

    public function order(): int
    {
        return 1;
    }

    public function navigation(): ?string
    {
        return '/dashboard';
    }

    public function icon(): string
    {
        return 'LayoutDashboard';
    }

    public function abilities(): array
    {
        return [];
    }
}
