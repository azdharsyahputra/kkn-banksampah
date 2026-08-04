<x-layouts.guest title="Masuk">
    <main class="relative flex min-h-screen flex-col items-center overflow-hidden px-5 py-5 sm:py-8">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_14%_38%,rgba(219,244,226,0.72),transparent_30%),radial-gradient(circle_at_84%_68%,rgba(220,240,227,0.58),transparent_34%)]"></div>

        <div class="relative z-10 flex w-full max-w-[520px] flex-1 flex-col items-center">
            <a href="{{ route('login') }}" class="flex flex-col items-center" aria-label="EcoBank Pro">
                <span class="grid size-16 place-items-center rounded-2xl bg-green-800 text-white shadow-lg shadow-green-900/20">
                    <x-icon name="leaf" class="size-9" />
                </span>
                <span class="mt-5 text-[30px] font-extrabold tracking-tight text-green-800">EcoBank Pro</span>
                <span class="mt-1 text-base font-medium text-slate-600">Sistem Manajemen</span>
            </a>

            <section class="mt-8 w-full max-w-[438px] rounded-2xl border border-white/80 bg-white p-8 shadow-xl shadow-slate-300/25 sm:mt-9 sm:p-10" aria-labelledby="login-title">
                <h1 id="login-title" class="text-[24px] font-extrabold tracking-tight text-slate-900">Selamat Datang Kembali</h1>
                <p class="mt-1 text-sm text-slate-600">Akses dasbor manajemen Anda</p>

                @if ($errors->any())<div class="mt-5 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700">{{ $errors->first() }}</div>@endif
                <form id="login-form" method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-6">
                    @csrf
                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Alamat Email</label>
                        <div class="relative">
                            <x-icon name="mail" class="pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-slate-500" />
                            <input id="email" name="email" type="email" value="{{ old('email', 'admin@ecobankpro.com') }}" autocomplete="email" placeholder="admin@ecobankpro.com" class="h-12 w-full rounded-xl border border-slate-300 bg-white pl-12 pr-4 text-base text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-green-700 focus:ring-4 focus:ring-green-100" required>
                        </div>
                    </div>

                    <div>
                        <div class="mb-2 flex items-center justify-between gap-3">
                            <label for="password" class="block text-sm font-semibold text-slate-700">Kata Sandi</label>
                            <a href="#" class="text-xs font-bold text-green-700 hover:text-green-800">Lupa kata sandi?</a>
                        </div>
                        <div class="relative">
                            <x-icon name="lock" class="pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-slate-500" />
                            <input id="password" name="password" type="password" autocomplete="current-password" class="h-12 w-full rounded-xl border border-slate-300 bg-white pl-12 pr-12 text-base text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-green-700 focus:ring-4 focus:ring-green-100" required>
                            <button type="button" data-toggle-password class="absolute right-3 top-1/2 rounded-md p-1.5 -translate-y-1/2 text-slate-500 hover:bg-slate-100" aria-label="Tampilkan kata sandi">
                                <x-icon name="eye" class="size-5" />
                            </button>
                        </div>
                    </div>

                    <label class="flex items-center gap-3 text-sm font-semibold text-slate-600">
                        <input type="checkbox" name="remember" class="size-4 rounded border-slate-300 text-green-700 focus:ring-green-600">
                        Tetap masuk selama 30 hari
                    </label>

                    <button type="submit" class="inline-flex h-14 w-full items-center justify-center gap-3 rounded-xl bg-green-800 text-lg font-semibold text-white shadow-lg shadow-green-800/20 transition hover:bg-green-900 focus:outline-none focus:ring-4 focus:ring-green-200">
                        Masuk
                        <x-icon name="arrow-right" class="size-6" />
                    </button>
                    <p data-login-feedback class="min-h-4 text-center text-xs font-semibold text-green-700" role="status"></p>
                </form>
            </section>

            <p class="mt-8 text-center text-base text-slate-600">Baru di platform ini? <a href="#" class="font-bold text-green-800 hover:text-green-900">Hubungi Admin Sistem</a></p>
            <nav class="mt-5 flex items-center gap-7 text-xs font-medium text-slate-500" aria-label="Tautan bantuan">
                <a href="#" class="hover:text-slate-800">Kebijakan Privasi</a>
                <a href="#" class="hover:text-slate-800">Syarat Layanan</a>
                <a href="#" class="hover:text-slate-800">Dukungan</a>
            </nav>
        </div>

        <div class="pointer-events-none absolute -bottom-10 left-0 h-32 w-full bg-white/35"></div>
    </main>
</x-layouts.guest>
