<?php

declare(strict_types=1);

namespace App\Core\Console;

use App\Core\Module\ModuleRegistry;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

final class SyncPermissionsCommand extends Command
{
    protected $signature = 'module:sync-permissions {--guard=web : Guard untuk permission}';

    protected $description = 'Sinkronkan abilities semua modul ke tabel permissions (Spatie). Tidak menghapus permission yang ada.';

    public function handle(ModuleRegistry $registry): int
    {
        $guard = (string) $this->option('guard');
        $created = 0;

        DB::transaction(function () use ($registry, $guard, &$created): void {
            foreach ($registry->permissions() as $name) {
                $permission = Permission::findOrCreate($name, $guard);
                $created += $permission->wasRecentlyCreated ? 1 : 0;
            }
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->components->info("Selesai. {$created} permission baru dibuat.");

        return self::SUCCESS;
    }
}
