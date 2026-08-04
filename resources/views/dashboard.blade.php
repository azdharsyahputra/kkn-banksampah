<x-layouts.app title="Dashboard" active-navigation="dashboard">
                <main class="px-4 py-5 md:px-6 md:py-7 xl:px-8">
                    <div class="mx-auto max-w-[1500px]">
                        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                            <div>
                                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 md:text-[28px]">Ikhtisar Desa</h1>
                                <p class="mt-1 text-xs text-slate-500">Metrik performa real-time untuk Desa Sukamaju.</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" class="inline-flex h-9 items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 text-[11px] font-semibold text-slate-600 shadow-sm hover:bg-slate-50">
                                    <x-icon name="calendar" class="size-4" />
                                    30 Hari Terakhir
                                    <x-icon name="chevron-down" class="size-3" />
                                </button>
                                <a href="{{ route('transactions.create') }}" class="inline-flex h-9 items-center gap-2 rounded-lg bg-green-700 px-4 text-[11px] font-bold text-white shadow-sm shadow-green-700/20 hover:bg-green-800">
                                    <x-icon name="plus" class="size-4" />
                                    Transaksi Baru
                                </a>
                            </div>
                        </div>

                        <section class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan statistik">
                            @foreach ($stats as $stat)
                                <article class="rounded-xl border border-slate-100 bg-white p-5 shadow-sm shadow-slate-200/60">
                                    <div class="flex items-start justify-between gap-3">
                                        <span @class([
                                            'grid size-10 place-items-center rounded-xl',
                                            'bg-green-100 text-green-700' => $stat['tone'] === 'green',
                                            'bg-emerald-50 text-emerald-700' => $stat['tone'] === 'emerald',
                                            'bg-amber-100 text-amber-700' => $stat['tone'] === 'amber',
                                            'bg-slate-100 text-slate-600' => $stat['tone'] === 'slate',
                                        ])>
                                            <x-icon :name="$stat['icon']" class="size-5" />
                                        </span>
                                        <span @class([
                                            'rounded-full px-2 py-1 text-[9px] font-bold',
                                            'bg-green-50 text-green-700' => $stat['tone'] !== 'slate',
                                            'bg-slate-50 text-slate-600' => $stat['tone'] === 'slate',
                                        ])>{{ $stat['change'] }}</span>
                                    </div>
                                    <p class="mt-5 min-h-8 text-[10px] font-bold uppercase leading-4 tracking-wide text-slate-500">{{ $stat['label'] }}</p>
                                    <p class="mt-1 text-xl font-extrabold tracking-tight text-slate-900">{{ $stat['value'] }}</p>
                                </article>
                            @endforeach
                        </section>

                        <section class="mt-4 grid gap-4 xl:grid-cols-[minmax(0,2fr)_minmax(260px,1fr)]">
                            <article class="rounded-xl border border-slate-100 bg-white p-5 shadow-sm shadow-slate-200/60">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <h2 class="text-sm font-extrabold text-slate-800">Grafik Pengumpulan Sampah Bulanan</h2>
                                    <div class="flex items-center gap-3 text-[9px] font-semibold text-slate-500">
                                        <span class="flex items-center gap-1.5"><span class="size-2 rounded-full bg-green-700"></span>Target</span>
                                        <span class="flex items-center gap-1.5"><span class="size-2 rounded-full bg-green-300"></span>Aktual</span>
                                    </div>
                                </div>
                                <div class="mt-6 grid h-56 grid-cols-7 items-end gap-3 border-b border-l border-slate-200 px-3 pt-4 sm:gap-6 sm:px-6">
                                    @foreach ($monthlyCollection as $month)
                                        <div class="group relative flex h-full items-end justify-center">
                                            <div class="w-full max-w-12 rounded-t-md bg-green-400/75 transition group-hover:bg-green-500" style="height: {{ max(4, ($month['total'] / $maxMonthlyCollection) * 100) }}%" title="{{ number_format($month['total'], 1, ',', '.') }} Kg"></div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="grid grid-cols-7 px-3 pt-3 text-center text-[9px] font-semibold text-slate-500 sm:px-6">
                                    @foreach ($monthlyCollection as $month)
                                        <span>{{ $month['label'] }}</span>
                                    @endforeach
                                </div>
                            </article>

                            <article class="rounded-xl border border-slate-100 bg-white p-5 shadow-sm shadow-slate-200/60">
                                <h2 class="text-sm font-extrabold text-slate-800">Distribusi Jenis Sampah</h2>
                                <div class="mt-6 flex flex-col gap-5">
                                    @forelse ($distribution as $item)
                                        <div>
                                            <div class="flex items-center justify-between gap-3 text-[10px] font-bold">
                                                <span class="text-slate-700">{{ $item['label'] }}</span>
                                                <span class="text-green-700">{{ $item['percentage'] }}%</span>
                                            </div>
                                            <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-slate-100">
                                                <div class="h-full rounded-full bg-green-500" style="width: {{ $item['percentage'] }}%"></div>
                                            </div>
                                        </div>
                                    @empty
                                        <p class="py-8 text-center text-xs text-slate-500">Belum ada data pengumpulan.</p>
                                    @endforelse
                                </div>
                                <a href="{{ route('prices.index') }}" class="mt-6 block w-full text-center text-[10px] font-bold text-green-700 hover:text-green-800">Lihat Rincian Harga</a>
                            </article>
                        </section>

                        <section class="mt-4 grid gap-4 xl:grid-cols-[minmax(0,3fr)_minmax(235px,1fr)]">
                            <article class="overflow-hidden rounded-xl border border-slate-100 bg-white shadow-sm shadow-slate-200/60">
                                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                                    <h2 class="text-sm font-extrabold text-slate-800">Transaksi Terbaru</h2>
                                    <button type="button" class="text-[10px] font-bold text-green-700 hover:text-green-800">Ekspor CSV</button>
                                </div>
                                <div class="overflow-x-auto">
                                    <table class="w-full min-w-[690px] text-left">
                                        <thead class="bg-slate-50/80 text-[8px] font-bold uppercase tracking-wider text-slate-500">
                                            <tr>
                                                <th class="px-5 py-3">Nasabah</th>
                                                <th class="px-4 py-3">Jenis Sampah</th>
                                                <th class="px-4 py-3 text-right">Berat (Kg)</th>
                                                <th class="px-4 py-3 text-right">Total (Rp)</th>
                                                <th class="px-5 py-3 text-center">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100">
                                            @forelse ($latestTransactions as $transaction)
                                                @php
                                                    $customerName = $transaction->customer?->name ?? 'Nasabah tidak ditemukan';
                                                    $initials = collect(explode(' ', $customerName))->filter()->map(fn (string $part): string => strtoupper(substr($part, 0, 1)))->take(2)->implode('');
                                                    $wasteName = $transaction->items->pluck('wasteType.name')->filter()->unique()->implode(', ');
                                                    $statusLabel = $transaction->status === 'completed' ? 'Selesai' : ucfirst($transaction->status);
                                                @endphp
                                                <tr class="transition-colors hover:bg-slate-50/70">
                                                    <td class="px-5 py-3.5"><div class="flex items-center gap-3"><span class="grid size-8 shrink-0 place-items-center rounded-full bg-green-100 text-[9px] font-extrabold text-green-700">{{ $initials ?: '?' }}</span><span><span class="block text-[11px] font-bold text-slate-800">{{ $customerName }}</span><span class="mt-0.5 block text-[8px] text-slate-400">ID: {{ $transaction->customer?->member_code ?? '-' }}</span></span></div></td>
                                                    <td class="px-4 py-3.5 text-[11px] font-medium text-slate-700">{{ $wasteName ?: '-' }}</td>
                                                    <td class="px-4 py-3.5 text-right text-[11px] font-semibold text-slate-700">{{ number_format((float) $transaction->total_weight, 2, ',', '.') }}</td>
                                                    <td class="px-4 py-3.5 text-right text-[11px] font-bold text-slate-800">{{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
                                                    <td class="px-5 py-3.5 text-center"><span @class(['inline-flex rounded-full px-2 py-1 text-[8px] font-extrabold uppercase', 'bg-green-50 text-green-700' => $transaction->status === 'completed', 'bg-amber-50 text-amber-700' => $transaction->status === 'pending', 'bg-red-50 text-red-600' => $transaction->status === 'cancelled'])>{{ $statusLabel }}</span></td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="5" class="px-5 py-12 text-center text-xs text-slate-500">Belum ada transaksi terbaru.</td></tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </article>

                            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-1">
                                <article class="rounded-xl border border-slate-100 bg-white p-5 shadow-sm shadow-slate-200/60">
                                    <h2 class="text-sm font-extrabold leading-5 text-slate-800">Jadwal Pengumpulan Pos</h2>
                                    <div class="mt-4 flex flex-col gap-4">
                                        @foreach ([['Minggu Pertama', 'Sabtu, 09.00 WIB'], ['Minggu Kedua', 'Sabtu, 09.00 WIB']] as [$title, $time])
                                            <div class="border-l-2 border-green-500 pl-3">
                                                <p class="text-[10px] font-bold text-slate-700">{{ $title }}</p>
                                                <p class="mt-1 text-[9px] text-slate-500">{{ $time }}</p>
                                            </div>
                                        @endforeach
                                        <div>
                                            <p class="text-[9px] font-bold text-slate-600">Lokasi:</p>
                                            <p class="mt-1 text-[9px] leading-4 text-slate-500">Pos Bank Sampah Desa Sukamaju, Jl. Melati No. 5</p>
                                        </div>
                                    </div>
                                </article>

                                <article class="rounded-xl border border-slate-100 bg-white p-5 shadow-sm shadow-slate-200/60">
                                    <h2 class="text-sm font-extrabold text-slate-800">Arus Kas</h2>
                                    @php($maxCash = max(1, $cashChart->max(fn (array $month): int => max($month['income'], $month['expense']))))
                                    <div class="mt-4 flex items-end justify-between gap-3"><div><p class="text-[9px] text-slate-500">Masuk</p><p class="text-xs font-extrabold text-green-700">Rp {{ number_format($cashChart->sum('income'), 0, ',', '.') }}</p></div><div class="text-right"><p class="text-[9px] text-slate-500">Keluar</p><p class="text-xs font-extrabold text-red-600">Rp {{ number_format($cashChart->sum('expense'), 0, ',', '.') }}</p></div></div>
                                    <div class="mt-4 grid h-20 grid-cols-7 items-end gap-1.5" aria-label="Grafik arus kas">
                                        @foreach ($cashChart as $month)
                                            <div class="flex h-full items-end gap-0.5" title="{{ $month['label'] }}"><span class="w-1/2 rounded-t bg-green-400" style="height: {{ max(4, ($month['income'] / $maxCash) * 100) }}%"></span><span class="w-1/2 rounded-t bg-red-400" style="height: {{ max(4, ($month['expense'] / $maxCash) * 100) }}%"></span></div>
                                        @endforeach
                                    </div>
                                </article>
                            </div>
                        </section>
                    </div>
                </main>

</x-layouts.app>
