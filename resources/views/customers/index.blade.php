<x-layouts.app title="Data Nasabah" active-navigation="customers" search-placeholder="Cari perintah atau data sistem...">
    <main class="px-4 py-7 md:px-6 md:py-8 xl:px-8">
        <div class="mx-auto max-w-[1260px]">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 md:text-[27px]">Data Nasabah</h1>
                    <p class="mt-1 text-sm text-slate-600">Tinjau dan kelola basis nasabah serta status finansial bank sampah Anda.</p>
                </div>
                <button type="button" data-open-customer-form class="inline-flex h-10 items-center justify-center gap-2 rounded-lg bg-green-800 px-4 text-xs font-bold text-white shadow-md shadow-green-800/20 transition hover:bg-green-900">
                    <x-icon name="user-plus" class="size-4" />
                    Daftarkan Nasabah Baru
                </button>
            </div>

            @if (session('success'))
                <div class="mt-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-xs font-semibold text-green-800" role="status">{{ session('success') }}</div>
            @endif

            <section class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan nasabah">
                <article class="rounded-xl border border-slate-300 bg-white p-5">
                    <div class="flex items-center gap-2 text-xs font-medium text-slate-700"><x-icon name="users" class="size-4 text-green-700" /> Total Nasabah</div>
                    <p class="mt-4 text-2xl font-medium text-slate-900">{{ $totalCustomers }}</p>
                    <p class="mt-2 text-[10px] font-bold text-green-700">↗ +12% dari bulan lalu</p>
                </article>
                <article class="rounded-xl border border-slate-300 bg-white p-5">
                    <div class="flex items-center gap-2 text-xs font-medium text-slate-700"><x-icon name="circle-check" class="size-4 text-green-700" /> Akun Aktif</div>
                    <p class="mt-4 text-2xl font-medium text-slate-900">{{ $activeCustomers }}</p>
                    <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-slate-100"><div class="h-full w-[86%] rounded-full bg-green-700"></div></div>
                </article>
                <article class="rounded-xl border border-slate-300 bg-white p-5">
                    <div class="flex items-center gap-2 text-xs font-medium text-slate-700"><x-icon name="bank" class="size-4 text-green-700" /> Total Saldo</div>
                    <p class="mt-4 text-2xl font-medium text-slate-900">Rp {{ number_format($totalBalance, 0, ',', '.') }}</p>
                    <p class="mt-1 text-[10px] italic text-slate-600">Saldo seluruh nasabah</p>
                </article>
                <article class="rounded-xl border border-slate-300 bg-white p-5">
                    <div class="flex items-center gap-2 text-xs font-medium text-slate-700"><x-icon name="map-pin" class="size-4 text-green-700" /> Desa Aktif</div>
                    <p class="mt-4 text-2xl font-medium text-slate-900">14</p>
                    <p class="mt-2 text-[10px] text-slate-600">Berkembang ke 2 desa lagi</p>
                </article>
            </section>

            <section class="mt-6 overflow-hidden rounded-xl border border-slate-300 bg-white" aria-labelledby="customer-table-title">
                <h2 id="customer-table-title" class="sr-only">Daftar nasabah</h2>
                <div class="flex flex-col gap-3 border-b border-slate-200 p-4 md:flex-row md:items-center">
                    <label class="relative flex-1">
                        <span class="sr-only">Cari nama atau ID</span>
                        <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" />
                        <input data-customer-search type="search" placeholder="Cari nama atau ID..." class="h-9 w-full rounded-lg border border-slate-200 bg-white pl-9 pr-3 text-xs outline-none focus:border-green-600 focus:ring-4 focus:ring-green-100">
                    </label>
                    <select data-customer-status class="h-9 rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 outline-none focus:border-green-600"><option value="">Semua Status</option><option value="1">Aktif</option><option value="0">Nonaktif</option></select>
                    <select class="h-9 rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 outline-none focus:border-green-600"><option>Semua Desa</option><option>Desa Hijau</option><option>Desa Sukamaju</option></select>
                    <div class="ml-auto flex gap-2">
                        <button type="button" class="grid size-9 place-items-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50" aria-label="Unduh data"><x-icon name="download" class="size-4" /></button>
                        <button type="button" onclick="window.print()" class="grid size-9 place-items-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50" aria-label="Cetak data"><x-icon name="printer" class="size-4" /></button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[840px] text-left">
                        <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wide text-slate-600">
                            <tr><th class="px-5 py-4">ID Nasabah</th><th class="px-4 py-4">Nama Nasabah</th><th class="px-4 py-4">Alamat</th><th class="px-4 py-4">Nomor Telepon</th><th class="px-4 py-4 text-right">Saldo</th><th class="px-4 py-4">Status</th><th class="px-5 py-4 text-center">Aksi</th></tr>
                        </thead>
                        <tbody data-customer-list class="divide-y divide-slate-200">
                            @foreach ($customers as $customer)
                                <tr data-customer-row data-status="{{ $customer->is_active ? '1' : '0' }}" class="transition-colors hover:bg-green-50/30">
                                    <td class="px-5 py-4 text-sm font-extrabold text-green-800">#{{ $customer->member_code }}</td>
                                    <td class="px-4 py-4"><div class="flex items-center gap-3"><span class="grid size-7 shrink-0 place-items-center rounded-full bg-green-200 text-[9px] font-bold text-green-800">{{ collect(explode(' ', $customer->name))->map(fn ($part) => substr($part, 0, 1))->take(2)->implode('') }}</span><span class="text-sm font-semibold text-slate-800">{{ $customer->name }}</span></div></td>
                                    <td class="max-w-[160px] px-4 py-4 text-xs leading-5 text-slate-700">{{ $customer->address }}</td>
                                    <td class="px-4 py-4 text-xs leading-5 text-slate-700">{{ $customer->phone }}</td>
                                    <td class="px-4 py-4 text-right text-sm font-bold text-slate-800">Rp {{ number_format($customer->balance, 0, ',', '.') }}</td>
                                    <td class="px-4 py-4"><span @class(['inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold', 'bg-green-100 text-green-800' => $customer->is_active, 'bg-slate-200 text-slate-700' => ! $customer->is_active])>{{ $customer->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                                    <td class="px-5 py-4 text-center"><div class="flex justify-center gap-1"><a href="{{ route('customers.index', ['edit' => $customer->id]) }}" class="rounded-md p-2 text-slate-500 hover:bg-green-50 hover:text-green-700" aria-label="Edit {{ $customer->name }}"><x-icon name="edit" class="size-4" /></a><form method="POST" action="{{ route('customers.destroy', $customer) }}" onsubmit="return confirm('Hapus nasabah ini?')">@csrf @method('DELETE')<button type="submit" class="rounded-md p-2 text-slate-500 hover:bg-red-50 hover:text-red-600" aria-label="Hapus {{ $customer->name }}"><x-icon name="trash" class="size-4" /></button></form></div></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex flex-col justify-between gap-3 border-t border-slate-200 bg-slate-50/70 px-5 py-4 text-xs text-slate-700 sm:flex-row sm:items-center">
                    <p>Menampilkan {{ $customers->firstItem() ?? 0 }} sampai {{ $customers->lastItem() ?? 0 }} dari {{ $customers->total() }} data</p>
                    <x-pagination :paginator="$customers" />
                </div>
            </section>
        </div>
    </main>

    <dialog data-customer-dialog @if ($editingCustomer) open @endif class="fixed left-1/2 top-1/2 m-0 w-[min(92vw,560px)] -translate-x-1/2 -translate-y-1/2 rounded-2xl border border-slate-200 bg-white p-0 text-slate-800 shadow-2xl backdrop:bg-slate-950/40 backdrop:backdrop-blur-sm">
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-5">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">{{ $editingCustomer ? 'Edit Nasabah' : 'Daftarkan Nasabah Baru' }}</h2>
                <p class="mt-1 text-xs text-slate-500">Lengkapi data dasar nasabah untuk membuat akun.</p>
            </div>
            <button type="button" data-close-customer-form class="rounded-lg p-2 text-slate-500 hover:bg-slate-100" aria-label="Tutup form"><x-icon name="close" class="size-5" /></button>
        </div>
        <form method="POST" action="{{ $editingCustomer ? route('customers.update', $editingCustomer) : route('customers.store') }}" data-customer-form class="space-y-5 px-6 py-6">@csrf @if ($editingCustomer) @method('PUT') @endif
            <div class="grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="new-customer-name" class="mb-2 block text-xs font-bold text-slate-700">Nama Lengkap</label>
                    <input id="new-customer-name" name="name" value="{{ old('name', $editingCustomer?->name) }}" type="text" placeholder="Contoh: Agus Setiawan" required class="h-11 w-full rounded-lg border border-slate-300 px-3 text-sm outline-none focus:border-green-600 focus:ring-4 focus:ring-green-100">
                </div>
                <div>
                    <label for="new-customer-phone" class="mb-2 block text-xs font-bold text-slate-700">Nomor Telepon</label>
                    <input id="new-customer-phone" name="phone" value="{{ old('phone', $editingCustomer?->phone) }}" type="tel" placeholder="+62 812..." required class="h-11 w-full rounded-lg border border-slate-300 px-3 text-sm outline-none focus:border-green-600 focus:ring-4 focus:ring-green-100">
                </div>
                <div>
                    <label for="new-customer-village" class="mb-2 block text-xs font-bold text-slate-700">Desa</label>
                    <select id="new-customer-village" name="village" class="h-11 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm outline-none focus:border-green-600 focus:ring-4 focus:ring-green-100"><option @selected(old('village', $editingCustomer?->village) === 'Desa Hijau')>Desa Hijau</option><option @selected(old('village', $editingCustomer?->village) === 'Desa Sukamaju')>Desa Sukamaju</option><option @selected(old('village', $editingCustomer?->village) === 'Desa Makmur')>Desa Makmur</option></select>
                </div>
                <div class="sm:col-span-2">
                    <label for="new-customer-address" class="mb-2 block text-xs font-bold text-slate-700">Alamat</label>
                    <textarea id="new-customer-address" name="address" rows="2" placeholder="Alamat lengkap nasabah" class="w-full resize-none rounded-lg border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-green-600 focus:ring-4 focus:ring-green-100">{{ old('address', $editingCustomer?->address) }}</textarea>
                </div>
            </div>
            <p data-customer-form-feedback class="min-h-4 text-xs font-semibold text-green-700" role="status"></p>
            <div class="flex justify-end gap-3 border-t border-slate-200 pt-5">
                <a href="{{ route('customers.index') }}" class="h-10 rounded-lg border border-slate-300 px-5 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50">Batal</a>
                <input type="hidden" name="member_code" value="{{ old('member_code', $editingCustomer?->member_code ?? 'EB-2024-'.str_pad((string) (optional($customers->last())->id + 1), 3, '0', STR_PAD_LEFT)) }}">
                <button type="submit" class="h-10 rounded-lg bg-green-800 px-5 text-xs font-bold text-white hover:bg-green-900">{{ $editingCustomer ? 'Perbarui Nasabah' : 'Simpan Nasabah' }}</button>
            </div>
        </form>
    </dialog>
</x-layouts.app>
