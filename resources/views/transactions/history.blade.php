<x-layouts.app title="Riwayat Transaksi" active-navigation="history" search-placeholder="Cari ID transaksi atau nasabah...">
    <main class="px-4 py-7 md:px-6 md:py-8 xl:px-8">
        <div class="mx-auto max-w-[1260px]">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 md:text-[27px]">Riwayat Transaksi</h1>
                    <p class="mt-1 text-sm text-slate-600">Lihat seluruh transaksi setoran sampah yang tersimpan.</p>
                </div>
                <a href="{{ route('transactions.create') }}" class="inline-flex h-10 items-center justify-center gap-2 self-start rounded-lg bg-green-800 px-4 text-xs font-bold text-white shadow-md shadow-green-800/20 transition hover:bg-green-900">
                    <x-icon name="plus" class="size-4" />
                    Transaksi Baru
                </a>
            </div>

            <section class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan transaksi">
                <article class="rounded-xl border border-slate-300 bg-white p-5">
                    <p class="text-xs font-medium text-slate-600">Total Transaksi</p>
                    <p class="mt-3 text-2xl font-extrabold text-slate-900">{{ number_format($totalTransactions, 0, ',', '.') }}</p>
                    <p class="mt-1 text-[10px] text-slate-500">Seluruh transaksi tersimpan</p>
                </article>
                <article class="rounded-xl border border-slate-300 bg-white p-5">
                    <p class="text-xs font-medium text-slate-600">Transaksi Bulan Ini</p>
                    <p class="mt-3 text-2xl font-extrabold text-slate-900">{{ number_format($monthTransactions, 0, ',', '.') }}</p>
                    <p class="mt-1 text-[10px] text-slate-500">Berdasarkan tanggal transaksi</p>
                </article>
                <article class="rounded-xl border border-slate-300 bg-white p-5">
                    <p class="text-xs font-medium text-slate-600">Total Berat Terkumpul</p>
                    <p class="mt-3 text-2xl font-extrabold text-slate-900">{{ number_format($totalWeight, 1, ',', '.') }} Kg</p>
                    <p class="mt-1 text-[10px] text-slate-500">Akumulasi dari semua transaksi</p>
                </article>
                <article class="rounded-xl border border-slate-300 bg-white p-5">
                    <p class="text-xs font-medium text-slate-600">Total Nilai Transaksi</p>
                    <p class="mt-3 text-2xl font-extrabold text-slate-900">Rp {{ number_format($totalAmount, 0, ',', '.') }}</p>
                    <p class="mt-1 text-[10px] text-slate-500">Total kredit ke nasabah</p>
                </article>
            </section>

            <section class="mt-6 overflow-hidden rounded-xl border border-slate-300 bg-white" aria-labelledby="history-table-title">
                <div class="flex flex-col gap-4 border-b border-slate-200 p-5 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h2 id="history-table-title" class="text-base font-bold text-slate-800">Semua Transaksi</h2>
                        <p class="mt-1 text-[11px] text-slate-500">Data terbaru tampil di bagian atas.</p>
                    </div>
                    <form method="GET" action="{{ route('history.index') }}" class="flex flex-col gap-2 sm:flex-row sm:flex-wrap">
                        <label class="relative">
                            <span class="sr-only">Cari transaksi</span>
                            <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" />
                            <input name="search" value="{{ request('search') }}" type="search" placeholder="Cari ID atau nasabah..." class="h-9 w-full rounded-lg border border-slate-200 pl-9 pr-3 text-xs outline-none transition focus:border-green-600 focus:ring-4 focus:ring-green-100 sm:w-56">
                        </label>
                        <select name="category" class="h-9 rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 outline-none focus:border-green-600">
                            <option value="">Semua Jenis Sampah</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                        <select name="status" class="h-9 rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 outline-none focus:border-green-600">
                            <option value="">Semua Status</option>
                            <option value="completed" @selected(request('status') === 'completed')>Selesai</option>
                            <option value="pending" @selected(request('status') === 'pending')>Menunggu</option>
                            <option value="cancelled" @selected(request('status') === 'cancelled')>Dibatalkan</option>
                        </select>
                        <label class="inline-flex h-9 items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-600 focus-within:border-green-600 focus-within:ring-4 focus-within:ring-green-100">
                            <x-icon name="calendar" class="size-4 text-slate-400" />
                            <span class="sr-only">Pilih tanggal</span>
                            <input name="date" value="{{ request('date') }}" type="date" class="border-0 bg-transparent p-0 text-xs text-slate-700 outline-none">
                        </label>
                        <button type="submit" class="h-9 rounded-lg bg-green-800 px-4 text-xs font-bold text-white transition hover:bg-green-900">Terapkan</button>
                        @if (request()->hasAny(['search', 'category', 'status', 'date']))
                            <a href="{{ route('history.index') }}" class="inline-flex h-9 items-center justify-center rounded-lg border border-slate-200 px-3 text-xs font-semibold text-slate-600 hover:bg-slate-50">Reset</a>
                        @endif
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[960px] text-left">
                        <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wide text-slate-600">
                            <tr>
                                <th class="px-5 py-4">ID Transaksi</th>
                                <th class="px-4 py-4">Tanggal</th>
                                <th class="px-4 py-4">Nasabah</th>
                                <th class="px-4 py-4">Jenis Sampah</th>
                                <th class="px-4 py-4 text-right">Berat</th>
                                <th class="px-4 py-4 text-right">Total</th>
                                <th class="px-4 py-4">Status</th>
                                <th class="px-5 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse ($transactions as $transaction)
                                @php
                                    $statusLabel = match ($transaction->status) {
                                        'pending' => 'Menunggu',
                                        'cancelled' => 'Dibatalkan',
                                        default => 'Selesai',
                                    };
                                    $wasteNames = $transaction->items->pluck('wasteType.name')->filter()->unique()->implode(', ');
                                @endphp
                                <tr data-history-row data-status="{{ $transaction->status }}" class="hover:bg-green-50/30">
                                    <td class="px-5 py-4 text-xs font-bold text-green-800">{{ $transaction->transaction_code }}</td>
                                    <td class="px-4 py-4 text-xs leading-4 text-slate-700">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-4 py-4">
                                        <p class="text-sm font-semibold text-slate-800">{{ $transaction->customer?->name ?? '-' }}</p>
                                        <p class="mt-1 text-[10px] text-slate-500">{{ $transaction->customer?->member_code ?? '-' }}</p>
                                    </td>
                                    <td class="max-w-[220px] truncate px-4 py-4 text-xs text-slate-700" title="{{ $wasteNames }}">{{ $wasteNames ?: '-' }}</td>
                                    <td class="px-4 py-4 text-right text-xs font-semibold text-slate-700">{{ number_format((float) $transaction->total_weight, 2, ',', '.') }} Kg</td>
                                    <td class="px-4 py-4 text-right text-sm font-bold text-slate-800">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
                                    <td class="px-4 py-4">
                                        <span @class(['inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold', 'bg-green-100 text-green-800' => $transaction->status === 'completed', 'bg-amber-100 text-amber-800' => $transaction->status === 'pending', 'bg-red-100 text-red-700' => $transaction->status === 'cancelled'])>{{ $statusLabel }}</span>
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        <a href="{{ route('history.index', array_merge(request()->query(), ['detail' => $transaction->id])) }}" class="inline-grid size-8 place-items-center rounded-md text-slate-500 hover:bg-slate-100" aria-label="Lihat {{ $transaction->transaction_code }}">
                                            <x-icon name="eye" class="size-4" />
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-5 py-14 text-center text-sm text-slate-500">Belum ada transaksi yang sesuai dengan filter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="flex flex-col justify-between gap-3 border-t border-slate-200 bg-slate-50/70 px-5 py-4 text-xs text-slate-700 sm:flex-row sm:items-center">
                    <p>Menampilkan {{ $transactions->firstItem() ?? 0 }} sampai {{ $transactions->lastItem() ?? 0 }} dari {{ number_format($transactions->total(), 0, ',', '.') }} transaksi</p>
                    <x-pagination :paginator="$transactions" />
                </div>
            </section>
        </div>
    </main>

    @if ($selectedTransaction)
        <dialog open class="w-[min(92vw,680px)] rounded-2xl border border-slate-200 bg-white p-0 text-slate-800 shadow-2xl backdrop:bg-slate-900/40">
            <div class="flex items-start justify-between border-b border-slate-200 px-6 py-5">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-green-700">Detail transaksi</p>
                    <h2 class="mt-1 text-lg font-extrabold">{{ $selectedTransaction->transaction_code }}</h2>
                    <p class="mt-1 text-xs text-slate-500">{{ $selectedTransaction->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <a href="{{ route('history.index', request()->except('detail')) }}" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100" aria-label="Tutup detail">&times;</a>
            </div>
            <div class="space-y-5 px-6 py-6">
                <div class="rounded-lg bg-slate-50 p-4">
                    <p class="text-xs font-semibold text-slate-500">Nasabah</p>
                    <p class="mt-1 text-sm font-bold text-slate-800">{{ $selectedTransaction->customer?->name ?? '-' }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ $selectedTransaction->customer?->member_code ?? '-' }}</p>
                </div>
                <div class="overflow-hidden rounded-lg border border-slate-200">
                    <div class="grid grid-cols-[minmax(0,1fr)_90px_120px] gap-3 bg-slate-50 px-4 py-3 text-[10px] font-bold uppercase tracking-wide text-slate-500"><span>Jenis Sampah</span><span class="text-right">Berat</span><span class="text-right">Subtotal</span></div>
                    @foreach ($selectedTransaction->items as $item)
                        <div class="grid grid-cols-[minmax(0,1fr)_90px_120px] gap-3 border-t border-slate-200 px-4 py-3 text-sm"><span class="font-semibold">{{ $item->wasteType?->name ?? '-' }}<small class="mt-1 block text-xs font-normal text-slate-500">Rp {{ number_format($item->unit_price, 0, ',', '.') }}/Kg</small></span><span class="text-right">{{ number_format((float) $item->weight, 2, ',', '.') }} Kg</span><span class="text-right font-bold text-green-700">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span></div>
                    @endforeach
                </div>
                <div class="flex items-center justify-between border-t border-slate-200 pt-4"><span class="text-sm font-semibold">Total Keseluruhan</span><strong class="text-2xl font-extrabold text-green-800">Rp {{ number_format($selectedTransaction->total_amount, 0, ',', '.') }}</strong></div>
            </div>
        </dialog>
    @endif
</x-layouts.app>
