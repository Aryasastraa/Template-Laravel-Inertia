<?php

declare(strict_types=1);

namespace App\Modules\Setting;

use App\Core\Module\Module as BaseModule;

/** Aggregator module: pengaturan tampilan per pengguna (disimpan di browser, tanpa tabel). */
final class Module extends BaseModule
{
    public function key(): string
    {
        return 'setting';
    }

    public function name(): string
    {
        return 'Tampilan';
    }

    public function group(): string
    {
        return 'Pengaturan';
    }

    public function order(): int
    {
        return 100;
    }

    public function navigation(): ?string
    {
        return '/setting';
    }

    public function icon(): string
    {
        return 'Settings';
    }

    /** Tanpa hak akses khusus: setiap pengguna yang login boleh mengatur tampilannya sendiri. */
    public function abilities(): array
    {
        return [];
    }
}
