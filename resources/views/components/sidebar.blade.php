@props(['activeNavigation'])

@php
    $navigation = [
        ['label' => 'Dashboard', 'icon' => 'dashboard', 'key' => 'dashboard', 'route' => 'dashboard'],
        ['label' => 'Transaksi Sampah', 'icon' => 'recycle', 'key' => 'transactions', 'route' => 'transactions.create'],
        ['label' => 'Manajemen Nasabah', 'icon' => 'users', 'key' => 'customers', 'route' => 'customers.index'],
        ['label' => 'Master Harga Sampah', 'icon' => 'card', 'key' => 'prices', 'route' => 'prices.index'],
        ['label' => 'Manajemen Kas', 'icon' => 'wallet', 'key' => 'cash', 'route' => 'cash.index'],
        ['label' => 'Riwayat Transaksi', 'icon' => 'history', 'key' => 'history', 'route' => 'history.index'],
        ['label' => 'Manajemen Pengguna', 'icon' => 'user-cog', 'key' => 'users', 'route' => 'users.index'],
        ['label' => 'Pengaturan', 'icon' => 'settings', 'key' => 'settings', 'route' => 'settings.index'],
    ];
@endphp

<aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex w-[280px] -translate-x-full flex-col border-r border-slate-200 bg-white transition-transform duration-300 lg:sticky lg:top-0 lg:h-screen lg:w-auto lg:translate-x-0">
    <div class="flex h-[72px] items-center justify-between border-b border-slate-100 px-6">
        <a href="{{ route('dashboard') }}" class="block leading-none">
            <span class="text-xl font-extrabold tracking-tight text-green-700">EcoBank Pro</span>
            <span class="mt-1 block text-[10px] font-medium text-slate-500">Sistem Manajemen</span>
        </a>
        <button type="button" data-sidebar-close class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 lg:hidden" aria-label="Tutup menu">
            <x-icon name="close" class="size-5" />
        </button>
    </div>

    <nav class="flex-1 overflow-y-auto px-4 py-5" aria-label="Navigasi utama">
        <ul class="flex flex-col gap-1.5">
            @foreach ($navigation as $item)
                @php($isActive = $activeNavigation === $item['key'])
                <li>
                    <a href="{{ $item['route'] ? route($item['route']) : '#' }}" @class([
                        'group flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13px] font-semibold transition-colors',
                        'bg-green-50 text-green-700' => $isActive,
                        'text-slate-600 hover:bg-slate-50 hover:text-slate-900' => ! $isActive,
                    ]) @if ($isActive) aria-current="page" @endif>
                        <x-icon :name="$item['icon']" @class(['size-[18px]', 'text-green-700' => $isActive, 'text-slate-500 group-hover:text-slate-700' => ! $isActive]) />
                        <span class="shrink-0 whitespace-nowrap">{{ $item['label'] }}</span>
                        @if ($isActive)
                            <span class="ml-auto h-5 w-1 rounded-full bg-green-600"></span>
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    <div class="border-t border-slate-100 p-4">
        <div class="flex w-full items-center gap-3 rounded-xl border border-slate-200 p-3 text-left">
            <span class="grid size-9 place-items-center rounded-full bg-green-100 text-xs font-bold text-green-800">AS</span>
            <span class="min-w-0 flex-1">
                <span class="block truncate text-xs font-bold text-slate-800">{{ auth()->user()?->name ?? 'Administrator' }}</span>
                <span class="block text-[10px] text-slate-500">Super Admin</span>
            </span>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="mt-2">
            @csrf
            <button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-xs font-semibold text-slate-500 transition hover:bg-red-50 hover:text-red-600">Keluar</button>
        </form>
    </div>
</aside>
