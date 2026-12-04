<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark' => ($appearance ?? 'system') === 'dark'])>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <script>
        (() => {
            const appearance = @js($appearance ?? 'system');
            const dark = appearance === 'dark'
                || (appearance === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
            const palette = document.cookie.match(/(?:^|; )color-palette=([^;]*)/)?.[1];

            document.documentElement.classList.toggle('dark', dark);
            if (palette && /^[a-z-]+$/.test(palette)) {
                document.documentElement.dataset.palette = palette;
            }
        })();
    </script>

    <style>
        html { background-color: var(--background, oklch(0.985 0.008 75)); }
        html.dark { background-color: var(--background, oklch(0.18 0.008 65)); }
    </style>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-inertia::head>
        <title>{{ config('app.name', 'POS') }}</title>
    </x-inertia::head>
</head>
<body class="font-sans antialiased">
    <x-inertia::app />
</body>
</html>
