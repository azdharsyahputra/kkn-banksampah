@props(['searchPlaceholder' => 'Cari transaksi, nasabah...'])

<header class="sticky top-0 z-30 flex h-[72px] items-center gap-3 border-b border-slate-200 bg-white/95 px-4 backdrop-blur md:px-6 xl:px-8">
    <button type="button" data-sidebar-open class="rounded-lg border border-slate-200 p-2 text-slate-600 hover:bg-slate-50 lg:hidden" aria-label="Buka menu">
        <x-icon name="menu" class="size-5" />
    </button>

    <label class="relative hidden w-full max-w-md sm:block">
        <span class="sr-only">Cari transaksi atau nasabah</span>
        <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" />
        <input type="search" placeholder="{{ $searchPlaceholder }}" class="h-9 w-full rounded-full border border-slate-200 bg-slate-50 pl-10 pr-4 text-xs outline-none transition placeholder:text-slate-400 focus:border-green-500 focus:bg-white focus:ring-4 focus:ring-green-100">
    </label>

    <div class="ml-auto flex items-center gap-2 sm:gap-4">
        <span class="hidden h-7 w-px bg-slate-200 sm:block"></span>
        <p class="hidden text-[10px] font-semibold text-slate-600 sm:block">Status Sistem: <strong class="text-green-700">Operasional</strong></p>
    </div>
</header>
