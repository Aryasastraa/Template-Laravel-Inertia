<?php

declare(strict_types=1);

namespace App\Core\Inertia;

use App\Core\Module\Module;
use App\Core\Module\ModuleRegistry;
use Illuminate\Http\Request;
use Inertia\Middleware;

/**
 * Data yang dibagikan ke semua halaman Inertia: identitas aplikasi, pengguna + permission, flash, dan menu dari modul.
 */
final class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    /** @return array<string, mixed> */
    public function share(Request $request): array
    {
        $user = $request->user();

        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'locale' => app()->getLocale(),
            'auth' => [
                'user' => $user,
                'permissions' => match (true) {
                    $user === null => [],
                    // Super Admin melewati Gate::before; di UI tampilkan semua permission modul.
                    method_exists($user, 'hasRole') && $user->hasRole('super-admin') => app(ModuleRegistry::class)->permissions(),
                    default => $user->getAllPermissions()->pluck('name')->values()->all(),
                },
            ],
            'flash' => [
                'success' => fn (): ?string => $request->session()->get('success'),
                'error' => fn (): ?string => $request->session()->get('error'),
                'warning' => fn (): ?string => $request->session()->get('warning'),
                'info' => fn (): ?string => $request->session()->get('info'),
            ],
            'navigation' => fn (): array => $this->navigation($request),
        ];
    }

    /**
     * Menu sidebar: modul aktif yang punya halaman dan boleh dilihat pengguna.
     *
     * @return list<array{key: string, title: string, url: string, icon: string, group: string}>
     */
    private function navigation(Request $request): array
    {
        $user = $request->user();

        return app(ModuleRegistry::class)->enabled()
            ->filter(fn (Module $module): bool => $module->navigation() !== null
                && (! array_key_exists('view', $module->abilities())
                    || $user?->can($module->permission('view')) === true))
            ->sortBy(fn (Module $module): int => $module->order())
            ->map(fn (Module $module): array => [
                'key' => $module->key(),
                'title' => $module->name(),
                'url' => (string) $module->navigation(),
                'icon' => $module->icon(),
                'group' => $module->group(),
            ])
            ->values()
            ->all();
    }
}
