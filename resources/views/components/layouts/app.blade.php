@props([
    'title',
    'activeNavigation',
    'searchPlaceholder' => 'Cari transaksi, nasabah...',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#15803d">

        <title>{{ $title }} — EcoBank Pro</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-100 font-sans text-slate-800 antialiased">
        <div class="min-h-screen lg:grid lg:grid-cols-[240px_minmax(0,1fr)]">
            <x-sidebar :active-navigation="$activeNavigation" />

            <div id="sidebar-backdrop" class="fixed inset-0 z-40 hidden bg-slate-950/35 backdrop-blur-sm lg:hidden"></div>

            <div class="flex min-w-0 min-h-screen flex-col">
                <x-topbar :search-placeholder="$searchPlaceholder" />

                <div class="flex-1">
                    {{ $slot }}
                </div>

                <x-app-footer />
            </div>
        </div>
        <div data-ui-toast class="pointer-events-none fixed bottom-5 right-5 z-[100] translate-y-3 rounded-lg bg-slate-900 px-4 py-3 text-xs font-semibold text-white opacity-0 shadow-xl transition-all duration-200" role="status"></div>
    </body>
</html>
