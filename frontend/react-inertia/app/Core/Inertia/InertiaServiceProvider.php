<?php

declare(strict_types=1);

namespace App\Core\Inertia;

use Illuminate\Support\ServiceProvider;

/**
 * Memasang middleware Inertia ke seluruh route modul lewat config `modules.web_middleware`
 * (dibaca ModuleServiceProvider). Tidak mengubah bootstrap/app.php.
 */
final class InertiaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        config()->set('modules.web_middleware', [
            ...config('modules.web_middleware', []),
            HandleInertiaRequests::class,
        ]);
    }
}
