<?php

declare(strict_types=1);

namespace App\Core\Module;

use Illuminate\Support\Str;

/**
 * Base class untuk setiap modul. Satu modul = satu Bounded Context di app/Modules/{Name}.
 */
abstract class Module
{
    /** Machine key modul (kebab-case), misal: 'order', 'customer'. */
    abstract public function key(): string;

    /**
     * Hak akses modul. Format: ['view' => 'Lihat Order', 'create' => 'Tambah Order'].
     *
     * @return array<string, string>
     */
    abstract public function abilities(): array;

    public function name(): string
    {
        return Str::headline($this->key());
    }

    public function description(): string
    {
        return '';
    }

    /** Pengelompokan modul (menu/dokumentasi). */
    public function group(): string
    {
        return 'General';
    }

    /** Urutan tampil; angka lebih kecil lebih dulu. */
    public function order(): int
    {
        return 100;
    }

    /** URL halaman utama modul, null jika tidak punya halaman mandiri. */
    public function navigation(): ?string
    {
        return null;
    }

    /** Nama icon untuk menu (bergantung pada library icon frontend). */
    public function icon(): string
    {
        return 'Boxes';
    }

    /**
     * Listener event milik modul. Format: [EventClass::class => [ListenerClass::class]].
     *
     * @return array<class-string, list<class-string>>
     */
    public function listeners(): array
    {
        return [];
    }

    /**
     * Pemetaan Model => Policy milik modul (didaftarkan otomatis ke Gate).
     *
     * @return array<class-string, class-string>
     */
    public function policies(): array
    {
        return [];
    }

    /** Dipanggil saat aplikasi boot (mis. `Gate::before`). Pakai seperlunya; mayoritas modul tidak perlu. */
    public function boot(): void {}

    public function enabled(): bool
    {
        return true;
    }

    /**
     * Nama permission lengkap: '{module_key}.{ability}'.
     *
     * @return list<string>
     */
    public function permissions(): array
    {
        return array_map(
            fn (string $ability): string => $this->permission($ability),
            array_keys($this->abilities()),
        );
    }

    public function permission(string $ability): string
    {
        return "{$this->key()}.{$ability}";
    }
}
