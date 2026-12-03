<?php

declare(strict_types=1);

namespace App\Core\Console;

use App\Core\Module\Module;
use App\Core\Module\ModuleRegistry;
use Illuminate\Console\Command;

final class ListModulesCommand extends Command
{
    protected $signature = 'module:list {--permissions : Tampilkan detail permission setiap modul}';

    protected $description = 'Menampilkan semua modul yang terdaftar beserta statusnya';

    public function handle(ModuleRegistry $registry): int
    {
        $modules = $registry->all();

        if ($modules->isEmpty()) {
            $this->components->warn('Belum ada modul di app/Modules. Buat dengan: php artisan make:module {Name}');

            return self::SUCCESS;
        }

        if (! $this->option('permissions')) {
            $this->table(
                ['Key', 'Name', 'Group', 'Navigation', 'Abilities', 'Enabled'],
                $modules->map(fn (Module $m): array => [
                    $m->key(),
                    $m->name(),
                    $m->group(),
                    $m->navigation() ?? '-',
                    count($m->permissions()),
                    $m->enabled() ? 'Ya' : 'Tidak',
                ])->all(),
            );

            return self::SUCCESS;
        }

        foreach ($registry->grouped() as $group => $groupModules) {
            $this->line("<options=bold>{$group}</>");

            foreach ($groupModules as $module) {
                $this->line("  <fg=cyan>{$module->key()}</> <fg=gray>{$module->name()}</>");

                foreach ($module->abilities() as $ability => $label) {
                    $this->line(sprintf('    <fg=gray>%-30s</> %s', $module->permission($ability), $label));
                }
            }
        }

        return self::SUCCESS;
    }
}
