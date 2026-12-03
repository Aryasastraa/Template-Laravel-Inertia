<?php

declare(strict_types=1);

namespace App\Core\Module;

use App\Core\Console\ListModulesCommand;
use App\Core\Console\MakeModuleCommand;
use App\Core\Console\SyncPermissionsCommand;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use ReflectionClass;
use SplFileInfo;
use Symfony\Component\Finder\Finder;

final class ModuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ModuleRegistry::class, function (): ModuleRegistry {
            $registry = new ModuleRegistry;

            foreach ($this->discover() as $module) {
                $registry->register($module);
            }

            return $registry;
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                MakeModuleCommand::class,
                ListModulesCommand::class,
                SyncPermissionsCommand::class,
                ...$this->discoverCommands(),
            ]);
        }

        foreach ($this->app->make(ModuleRegistry::class)->enabled() as $module) {
            $this->bootModule($module);
        }
    }

    /** @return list<Module> */
    private function discover(): array
    {
        $path = app_path('Modules');

        if (! is_dir($path)) {
            return [];
        }

        $modules = [];

        foreach (Finder::create()->files()->in($path)->depth(1)->name('Module.php') as $file) {
            $class = $this->classFromPath($file);

            if (is_subclass_of($class, Module::class)) {
                $modules[] = new $class;
            }
        }

        return $modules;
    }

    private function bootModule(Module $module): void
    {
        $directory = dirname((string) (new ReflectionClass($module))->getFileName());

        $this->loadRoutes($directory);

        foreach ($module->listeners() as $event => $listeners) {
            foreach ($listeners as $listener) {
                Event::listen($event, $listener);
            }
        }

        foreach ($module->policies() as $model => $policy) {
            Gate::policy($model, $policy);
        }

        if (is_dir($migrations = $directory.'/Database/Migrations')) {
            $this->loadMigrationsFrom($migrations);
        }

        $module->boot();
    }

    private function loadRoutes(string $directory): void
    {
        // 'modules.web_middleware' diisi add-on frontend (mis. middleware Inertia) agar urutannya terjamin setelah grup 'web'.
        $web = ['web', ...config('modules.web_middleware', [])];

        foreach (['web', 'guest'] as $file) {
            if (is_file($path = "{$directory}/Routes/{$file}.php")) {
                Route::middleware($web)->group($path);
            }
        }

        if (is_file($api = "{$directory}/Routes/api.php")) {
            Route::middleware('api')->prefix('api')->group($api);
        }
    }

    /** @return list<class-string> */
    private function discoverCommands(): array
    {
        $path = app_path('Modules');

        if (! is_dir($path)) {
            return [];
        }

        $commands = [];

        foreach (Finder::create()->files()->in($path)->path('/Console\//')->name('*Command.php') as $file) {
            $class = $this->classFromPath($file);

            if (is_subclass_of($class, Command::class) && ! (new ReflectionClass($class))->isAbstract()) {
                $commands[] = $class;
            }
        }

        return $commands;
    }

    private function classFromPath(SplFileInfo $file): string
    {
        $relative = str_replace(
            [app_path().DIRECTORY_SEPARATOR, '.php'],
            '',
            $file->getRealPath(),
        );

        return 'App\\'.str_replace(DIRECTORY_SEPARATOR, '\\', $relative);
    }
}
