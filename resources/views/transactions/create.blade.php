<x-layouts.app title="Transaksi Baru" active-navigation="transactions">
    <main class="px-4 py-7 md:px-8 md:py-9 xl:px-10">
        <div class="mx-auto max-w-[1180px]">
            <div class="mb-8">
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 md:text-[27px]">Transaksi Baru</h1>
                <p class="mt-1 text-sm text-slate-600">Proses setoran sampah nasabah dan hitung pembayaran secara real-time.</p>
            </div>

            @if (session('success'))
                <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-semibold text-green-800" role="status">
                    {{ session('success') }}
                </div>
            @endif

            <form id="transaction-form" method="POST" action="{{ route('transactions.store') }}" class="grid items-start gap-6 lg:grid-cols-[minmax(0,1.45fr)_minmax(320px,0.86fr)] xl:gap-8">
                @csrf
                <input id="transaction-customer-id" type="hidden" name="customer_id" value="{{ $selectedCustomer?->id }}">
                <div data-transaction-items class="hidden"></div>
                <section class="rounded-xl border border-slate-300 bg-white p-6 shadow-sm shadow-slate-200/60 md:p-7" aria-labelledby="transaction-form-title">
                    <h2 id="transaction-form-title" class="flex items-center gap-2 text-sm font-bold text-slate-800">
                        <x-icon name="user-search" class="size-5 text-green-700" />
                        Cari Nasabah
                    </h2>

                    <div class="relative mt-4">
                        <label for="customer-search" class="sr-only">ID Nasabah atau nomor telepon</label>
                        <input id="customer-search" list="transaction-customers" type="search" value="{{ $selectedCustomer?->member_code }}" placeholder="Masukkan ID Nasabah atau Nomor Telepon..." class="h-12 w-full rounded-lg border border-slate-300 bg-white px-3 pr-12 text-sm text-slate-800 outline-none transition placeholder:text-slate-500 focus:border-green-600 focus:ring-4 focus:ring-green-100">
                        <datalist id="transaction-customers">
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->member_code }}" data-customer-id="{{ $customer->id }}" data-customer-name="{{ $customer->name }}" data-customer-balance="{{ $customer->balance }}"></option>
                            @endforeach
                        </datalist>
                    </div>

                    <div class="mt-4 flex items-center gap-4 rounded-lg border border-slate-200 bg-slate-50 p-4">
                        <span class="grid size-12 shrink-0 place-items-center rounded-full bg-green-100 text-green-700">
                            <x-icon name="user" class="size-6" />
                        </span>
                        <div class="min-w-0 flex-1">
                            <p data-selected-customer-name class="text-sm font-bold text-green-800">{{ $selectedCustomer?->name ?? 'Belum ada nasabah aktif' }}</p>
                            <p class="mt-1 text-[11px] font-medium text-slate-600">ID: <span data-selected-customer-code>{{ $selectedCustomer?->member_code ?? '-' }}</span> <span class="mx-1 text-slate-300">•</span> Nasabah Aktif</p>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] font-medium uppercase tracking-wide text-slate-600">Saldo Saat Ini</p>
                            <p data-selected-customer-balance class="mt-1 text-sm font-bold text-green-700">Rp {{ number_format($selectedCustomer?->balance ?? 0, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <div class="my-8 border-t border-slate-300"></div>

                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label for="waste-category" class="mb-2 block text-sm font-semibold text-slate-800">Jenis Sampah</label>
                            <div class="relative">
                                <select id="waste-category" class="h-12 w-full appearance-none rounded-lg border border-slate-300 bg-white px-3 pr-10 text-sm text-slate-800 outline-none transition focus:border-green-600 focus:ring-4 focus:ring-green-100">
                                    <option value="">Pilih Kategori</option>
                                    @foreach ($wasteTypes as $wasteType)
                                        <option value="{{ $wasteType->id }}" data-price="{{ $wasteType->buying_price }}" data-label="{{ $wasteType->name }}">{{ $wasteType->name }}</option>
                                    @endforeach
                                </select>
                                <x-icon name="chevron-down" class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2 text-slate-500" />
                            </div>
                        </div>

                        <div>
                            <label for="waste-weight" class="mb-2 block text-sm font-semibold text-slate-800">Berat (Kg)</label>
                            <div class="relative">
                                <input id="waste-weight" type="number" min="0" step="0.1" value="0" class="h-12 w-full rounded-lg border border-slate-300 bg-white px-3 pr-12 text-sm text-slate-800 outline-none transition focus:border-green-600 focus:ring-4 focus:ring-green-100">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-sm font-bold text-slate-700">Kg</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex items-center justify-between rounded-lg bg-slate-100 px-4 py-4">
                        <div>
                            <p class="text-xs font-semibold text-slate-600">Harga per Kg</p>
                            <p id="price-per-kg" class="mt-1 text-sm text-slate-800">Rp 0 /Kg</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-semibold text-slate-600">Estimasi Sub-Total</p>
                            <p id="line-subtotal" class="mt-1 text-sm font-semibold text-green-700">Rp 0</p>
                        </div>
                    </div>

                    <div class="mt-12 flex flex-col gap-3 sm:flex-row">
                        <button type="button" data-add-transaction class="inline-flex h-12 flex-1 items-center justify-center gap-2 rounded-lg bg-green-700 px-5 text-base font-bold text-white shadow-lg shadow-green-700/20 transition hover:bg-green-800 disabled:cursor-not-allowed disabled:bg-slate-300 disabled:shadow-none">
                            <x-icon name="circle-plus" class="size-5" />
                            Tambahkan ke Transaksi
                        </button>
                        <button type="button" data-reset-transaction class="inline-flex h-12 items-center justify-center rounded-lg border border-slate-400 px-7 text-base font-bold text-slate-800 transition hover:bg-slate-50">Reset</button>
                    </div>
                    <p data-form-feedback class="mt-3 min-h-4 text-center text-xs font-semibold text-red-600" role="status"></p>
                </section>

                <aside class="overflow-hidden rounded-xl border border-slate-300 bg-white shadow-sm shadow-slate-200/60" aria-labelledby="summary-title">
                    <div class="flex items-center justify-between bg-green-800 px-6 py-5 text-white">
                        <h2 id="summary-title" class="text-base font-bold">Ringkasan Transaksi</h2>
                        <span class="rounded bg-white/15 px-2 py-1 text-[10px] font-bold uppercase">Draft Langsung</span>
                    </div>

                    <div class="p-6 md:p-7">
                        <div data-empty-summary class="flex min-h-[215px] flex-col items-center justify-center text-center text-slate-400">
                            <x-icon name="basket" class="size-10 text-slate-400" />
                            <p class="mt-4 text-sm">Belum ada item yang ditambahkan</p>
                        </div>

                        <div data-summary-list class="hidden min-h-[215px] space-y-3"></div>

                        <div class="border-t border-slate-300 pt-6">
                            <div class="flex items-center justify-between text-sm text-slate-700">
                                <span>Total Berat</span>
                                <strong data-total-weight class="font-medium">0.0 Kg</strong>
                            </div>
                            <div class="mt-3 flex items-center justify-between text-sm text-slate-700">
                                <span>Biaya Layanan (0%)</span>
                                <strong class="font-medium">Rp 0</strong>
                            </div>
                            <div class="my-3 border-t border-dashed border-slate-300"></div>
                            <div class="flex items-end justify-between gap-3">
                                <span class="text-base font-bold text-slate-800">Total Keseluruhan</span>
                                <strong data-grand-total class="text-4xl font-extrabold tracking-tight text-green-800">Rp 0</strong>
                            </div>
                            <p class="mt-1 text-right text-[10px] text-slate-600">Jumlah yang akan dikreditkan ke nasabah</p>
                        </div>

                        <button type="submit" data-save-transaction class="mt-6 inline-flex h-14 w-full items-center justify-center gap-3 rounded-lg bg-green-700 text-lg font-bold text-white shadow-lg shadow-green-700/20 transition hover:bg-green-800 disabled:cursor-not-allowed disabled:bg-slate-300 disabled:shadow-none" disabled>
                            <x-icon name="circle-check" class="size-6" />
                            Simpan Transaksi
                        </button>
                    </div>
                </aside>
            </form>
        </div>
    </main>
</x-layouts.app>
