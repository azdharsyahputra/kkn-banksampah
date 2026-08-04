<x-layouts.app title="Master Data Sampah" active-navigation="prices" search-placeholder="Cari jenis sampah...">
    <main class="px-4 py-7 md:px-6 md:py-8 xl:px-8">
        <div class="mx-auto max-w-[1260px]">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 md:text-[27px]">Master Data Sampah</h1>
                    <p class="mt-1 text-sm text-slate-600">Kelola jenis sampah dan harga beli yang digunakan dalam transaksi.</p>
                </div>
                <button type="button" data-open-waste-form class="inline-flex h-10 items-center justify-center gap-2 rounded-lg bg-green-800 px-4 text-xs font-bold text-white shadow-md shadow-green-800/20 transition hover:bg-green-900">
                    <x-icon name="plus" class="size-4" />
                    Tambah Jenis Sampah
                </button>
            </div>

            @if (session('success'))
                <div class="mt-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-xs font-semibold text-green-800" role="status">{{ session('success') }}</div>
            @endif

            <section class="mt-6 grid gap-4 sm:grid-cols-3" aria-label="Ringkasan master sampah">
                <article class="rounded-xl border border-slate-300 bg-white p-5"><p class="text-xs font-medium text-slate-600">Total Jenis Sampah</p><p class="mt-3 text-2xl font-extrabold text-slate-900">{{ $totalCount }}</p><p class="mt-1 text-[10px] text-slate-500">Semua kategori terdaftar</p></article>
                <article class="rounded-xl border border-slate-300 bg-white p-5"><p class="text-xs font-medium text-slate-600">Jenis Aktif</p><p class="mt-3 text-2xl font-extrabold text-green-700">{{ $activeCount }}</p><p class="mt-1 text-[10px] font-semibold text-green-700">Dapat dipakai transaksi</p></article>
                <article class="rounded-xl border border-slate-300 bg-white p-5"><p class="text-xs font-medium text-slate-600">Perubahan Harga</p><p class="mt-3 text-2xl font-extrabold text-slate-900">{{ $lastUpdated?->diffForHumans() ?? 'Belum ada data' }}</p><p class="mt-1 text-[10px] text-slate-500">Terakhir diperbarui</p></article>
            </section>

            <section class="mt-6 overflow-hidden rounded-xl border border-slate-300 bg-white" aria-labelledby="waste-table-title">
                <div class="flex flex-col gap-3 border-b border-slate-200 p-4 md:flex-row md:items-center">
                    <div><h2 id="waste-table-title" class="text-base font-bold text-slate-800">Daftar Jenis Sampah</h2><p class="mt-1 text-[11px] text-slate-500">Data yang tersedia di pilihan transaksi.</p></div>
                    <div class="ml-auto flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
                        <label class="relative"><span class="sr-only">Cari jenis sampah</span><x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" /><input data-waste-search type="search" placeholder="Cari nama atau kode..." class="h-9 w-full rounded-lg border border-slate-200 pl-9 pr-3 text-xs outline-none focus:border-green-600 focus:ring-4 focus:ring-green-100 sm:w-56"></label>
                        <select data-waste-status class="h-9 rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 outline-none focus:border-green-600"><option value="">Semua Status</option><option value="1">Aktif</option><option value="0">Nonaktif</option></select>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] text-left">
                        <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wide text-slate-600"><tr><th class="px-5 py-4">Kode</th><th class="px-4 py-4">Nama Jenis Sampah</th><th class="px-4 py-4">Kategori</th><th class="px-4 py-4 text-right">Harga Beli</th><th class="px-4 py-4">Satuan</th><th class="px-4 py-4">Status</th><th class="px-5 py-4 text-center">Aksi</th></tr></thead>
                        <tbody data-waste-list class="divide-y divide-slate-200">
                            @foreach ($wasteTypes as $waste)
                                <tr data-waste-row data-status="{{ $waste->is_active ? '1' : '0' }}" class="hover:bg-green-50/30">
                                    <td class="px-5 py-4 text-xs font-bold text-green-800">{{ $waste->code }}</td>
                                    <td class="px-4 py-4"><p class="text-sm font-bold text-slate-800">{{ $waste->name }}</p><p class="mt-1 text-[10px] text-slate-500">Diperbarui {{ $waste->updated_at->diffForHumans() }}</p></td>
                                    <td class="px-4 py-4"><span class="rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-semibold text-slate-700">{{ $waste->category }}</span></td>
                                    <td class="px-4 py-4 text-right text-sm font-bold text-slate-800">Rp {{ number_format($waste->buying_price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-4 text-xs text-slate-700">{{ $waste->unit }}</td>
                                    <td class="px-4 py-4"><span @class(['rounded-full px-2.5 py-1 text-[10px] font-bold', 'bg-green-100 text-green-800' => $waste->is_active, 'bg-slate-200 text-slate-700' => ! $waste->is_active])>{{ $waste->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                                    <td class="px-5 py-4"><div class="flex justify-center gap-1"><a href="{{ route('prices.index', ['edit' => $waste->id]) }}" class="rounded-md p-2 text-slate-500 hover:bg-green-50 hover:text-green-700" aria-label="Edit {{ $waste->name }}"><x-icon name="edit" class="size-4" /></a><form method="POST" action="{{ route('prices.destroy', $waste) }}" onsubmit="return confirm('Hapus jenis sampah ini?')">@csrf @method('DELETE')<button type="submit" class="rounded-md p-2 text-slate-500 hover:bg-red-50 hover:text-red-600" aria-label="Hapus {{ $waste->name }}"><x-icon name="trash" class="size-4" /></button></form></div></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="flex flex-col justify-between gap-3 border-t border-slate-200 bg-slate-50/70 px-5 py-4 text-xs text-slate-700 sm:flex-row sm:items-center"><p>Menampilkan {{ $wasteTypes->firstItem() ?? 0 }} sampai {{ $wasteTypes->lastItem() ?? 0 }} dari {{ $wasteTypes->total() }} jenis sampah</p><x-pagination :paginator="$wasteTypes" /></div>
            </section>
        </div>
    </main>

    <dialog data-waste-dialog @if ($editingWasteType) open @endif class="fixed left-1/2 top-1/2 m-0 w-[min(92vw,500px)] -translate-x-1/2 -translate-y-1/2 rounded-2xl border border-slate-200 bg-white p-0 text-slate-800 shadow-2xl backdrop:bg-slate-950/40 backdrop:backdrop-blur-sm">
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-5"><div><h2 class="text-lg font-extrabold text-slate-900">{{ $editingWasteType ? 'Edit Jenis Sampah' : 'Tambah Jenis Sampah' }}</h2><p class="mt-1 text-xs text-slate-500">Data ini akan tersedia di form transaksi.</p></div><button type="button" data-close-waste-form class="rounded-lg p-2 text-slate-500 hover:bg-slate-100" aria-label="Tutup form"><x-icon name="close" class="size-5" /></button></div>
        <form method="POST" action="{{ $editingWasteType ? route('prices.update', $editingWasteType) : route('prices.store') }}" data-waste-form class="space-y-5 px-6 py-6">@csrf @if ($editingWasteType) @method('PUT') @endif <div class="grid gap-5 sm:grid-cols-2"><div><label for="waste-code" class="mb-2 block text-xs font-bold text-slate-700">Kode</label><input id="waste-code" name="code" value="{{ old('code', $editingWasteType?->code) }}" required placeholder="PLS-006" class="h-11 w-full rounded-lg border border-slate-300 px-3 text-sm outline-none focus:border-green-600 focus:ring-4 focus:ring-green-100"></div><div><label for="waste-name" class="mb-2 block text-xs font-bold text-slate-700">Nama Jenis Sampah</label><input id="waste-name" name="name" value="{{ old('name', $editingWasteType?->name) }}" required placeholder="Contoh: Minyak Jelantah" class="h-11 w-full rounded-lg border border-slate-300 px-3 text-sm outline-none focus:border-green-600 focus:ring-4 focus:ring-green-100"></div><div><label for="waste-category" class="mb-2 block text-xs font-bold text-slate-700">Kategori</label><select id="waste-category" name="category" class="h-11 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm outline-none focus:border-green-600"><option @selected(old('category', $editingWasteType?->category) === 'Plastik')>Plastik</option><option @selected(old('category', $editingWasteType?->category) === 'Kertas')>Kertas</option><option @selected(old('category', $editingWasteType?->category) === 'Logam')>Logam</option><option @selected(old('category', $editingWasteType?->category) === 'Kaca')>Kaca</option><option @selected(old('category', $editingWasteType?->category) === 'Lainnya')>Lainnya</option></select></div><div><label for="waste-unit" class="mb-2 block text-xs font-bold text-slate-700">Satuan</label><select id="waste-unit" name="unit" class="h-11 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm outline-none focus:border-green-600"><option @selected(old('unit', $editingWasteType?->unit) === 'Kg')>Kg</option><option @selected(old('unit', $editingWasteType?->unit) === 'Liter')>Liter</option><option @selected(old('unit', $editingWasteType?->unit) === 'Buah')>Buah</option></select></div><div class="sm:col-span-2"><label for="waste-price" class="mb-2 block text-xs font-bold text-slate-700">Harga Beli</label><div class="relative"><span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm font-semibold text-slate-500">Rp</span><input id="waste-price" name="buying_price" value="{{ old('buying_price', $editingWasteType?->buying_price) }}" type="number" min="0" required placeholder="0" class="h-11 w-full rounded-lg border border-slate-300 pl-10 pr-3 text-sm outline-none focus:border-green-600 focus:ring-4 focus:ring-green-100"></div></div><label class="flex items-center gap-2 text-xs font-semibold text-slate-700 sm:col-span-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $editingWasteType?->is_active ?? true)) class="size-4 rounded border-slate-300 text-green-700 focus:ring-green-600">Jenis sampah aktif</label></div><p data-waste-feedback class="min-h-4 text-xs font-semibold text-green-700" role="status"></p><div class="flex justify-end gap-3 border-t border-slate-200 pt-5"><a href="{{ route('prices.index') }}" class="h-10 rounded-lg border border-slate-300 px-5 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50">Batal</a><button type="submit" class="h-10 rounded-lg bg-green-800 px-5 text-xs font-bold text-white hover:bg-green-900">{{ $editingWasteType ? 'Perbarui Data' : 'Simpan Data' }}</button></div></form>
    </dialog>
</x-layouts.app>
