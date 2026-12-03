<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script>
        // Terapkan setting tampilan tersimpan sebelum render (cegah kedipan). Kunci & nilai: core/hooks/use-appearance.ts
        (function () {
            try {
                var s = JSON.parse(localStorage.getItem('appearance') || '{}');
                var r = document.documentElement;
                if (s.color && s.color !== 'default') r.dataset.theme = s.color;
                if (s.radius && s.radius !== 'default') r.dataset.radius = s.radius;
                if (s.textSize && s.textSize !== 'default') r.dataset.textSize = s.textSize;
                var dark = s.mode === 'dark' || (s.mode === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
                r.classList.toggle('dark', dark);
                // Awal sidebar: terapkan sekali per sesi browser; setelah itu status buka/tutup mengikuti klik pengguna.
                if ((s.sidebar === 'open' || s.sidebar === 'closed') && !sessionStorage.getItem('sidebar_init')) {
                    localStorage.setItem('sidebar_state', String(s.sidebar === 'open'));
                    sessionStorage.setItem('sidebar_init', '1');
                }
            } catch (e) {}
        })();
    </script>
    @viteReactRefresh
    @php
        // Resolver halaman: 'Order/Index' -> resources/js/modules/order/pages/Index.tsx; 'Welcome' -> core/pages/Welcome.tsx
        $component = $page['component'];
        $module = \Illuminate\Support\Str::kebab(\Illuminate\Support\Str::before($component, '/'));
        $pagePath = \Illuminate\Support\Str::after($component, '/');
        $pageEntry = str_contains($component, '/')
            ? "resources/js/modules/{$module}/pages/{$pagePath}.tsx"
            : "resources/js/core/pages/{$component}.tsx";
    @endphp
    @vite(['resources/css/app.css', 'resources/js/app.tsx', $pageEntry])
    <x-inertia::head>
        <title>{{ config('app.name', 'Laravel') }}</title>
    </x-inertia::head>
</head>

<body class="font-sans antialiased">
    <x-inertia::app />
</body>

</html>
