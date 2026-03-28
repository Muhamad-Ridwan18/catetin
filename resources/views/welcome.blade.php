<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="description" content="CatetIn — catat keuangan pribadi dan bareng pasangan. Cepat, ringkas, tanpa integrasi pembayaran.">

        <title>{{ config('app.name') }} — Catat keuangan &amp; goal</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css'])
    </head>
    <body class="font-sans antialiased text-slate-800">
        <div class="relative min-h-[100dvh] overflow-x-hidden bg-slate-200/90">
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-indigo-50 via-white to-violet-50"></div>

            <header class="relative z-10 border-b border-slate-200/60 bg-white/80 backdrop-blur-md">
                <div class="mx-auto flex h-14 max-w-lg items-center justify-between px-4">
                    <span class="flex items-center gap-2">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-md shadow-indigo-600/20">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" />
                            </svg>
                        </span>
                        <span class="text-sm font-bold tracking-tight text-slate-900">{{ config('app.name') }}</span>
                    </span>
                    <nav class="flex items-center gap-2">
                        @auth
                            <a href="{{ route('dashboard') }}" class="rounded-xl bg-indigo-600 px-3 py-2 text-xs font-semibold text-white shadow-sm">Buka app</a>
                        @else
                            @if (Route::has('login'))
                                <a href="{{ route('login') }}" class="rounded-xl px-3 py-2 text-xs font-semibold text-slate-600">Masuk</a>
                            @endif
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="rounded-xl bg-indigo-600 px-3 py-2 text-xs font-semibold text-white shadow-sm">Daftar</a>
                            @endif
                        @endauth
                    </nav>
                </div>
            </header>

            <main class="relative z-10 mx-auto max-w-lg px-4 pb-12 pt-8">
                <div class="text-center">
                    <p class="mb-3 inline-flex rounded-full border border-indigo-100 bg-indigo-50/90 px-3 py-1 text-[10px] font-bold uppercase tracking-wide text-indigo-700">
                        Fokus pencatatan — bukan pembayaran
                    </p>
                    <h1 class="text-[1.65rem] font-bold leading-snug tracking-tight text-slate-900">
                        Uang pribadi &amp; goal bareng pasangan, <span class="text-indigo-600">dari HP</span>
                    </h1>
                    <p class="mt-4 text-sm leading-relaxed text-slate-600">
                        Catat pemasukan &amp; pengeluaran, pantau goal, hubungkan pasangan lewat link undangan.
                    </p>
                    <div class="mt-8 flex flex-col gap-3">
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-indigo-600 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25">
                                Mulai gratis
                            </a>
                        @endif
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="inline-flex w-full items-center justify-center rounded-2xl border border-slate-200 bg-white py-3.5 text-sm font-semibold text-slate-700">
                                Sudah punya akun
                            </a>
                        @endif
                    </div>
                    <p class="mt-6 text-xs text-slate-500">Dioptimalkan untuk layar HP · data untuk catatanmu sendiri</p>
                </div>

                <ul class="mt-12 space-y-3">
                    <li class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm ring-1 ring-slate-100">
                        <div class="flex gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75z" /></svg>
                            </span>
                            <div>
                                <h2 class="text-sm font-bold text-slate-900">Ringkasan cepat</h2>
                                <p class="mt-1 text-xs leading-relaxed text-slate-600">Pemasukan, pengeluaran, dan sisa bulan ini.</p>
                            </div>
                        </div>
                    </li>
                    <li class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm ring-1 ring-slate-100">
                        <div class="flex gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" /></svg>
                            </span>
                            <div>
                                <h2 class="text-sm font-bold text-slate-900">Transaksi</h2>
                                <p class="mt-1 text-xs leading-relaxed text-slate-600">Tambah pemasukan atau pengeluaran lewat form ringkas.</p>
                            </div>
                        </div>
                    </li>
                    <li class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm ring-1 ring-slate-100">
                        <div class="flex gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg>
                            </span>
                            <div>
                                <h2 class="text-sm font-bold text-slate-900">Goal bareng pasangan</h2>
                                <p class="mt-1 text-xs leading-relaxed text-slate-600">Hubungkan pasangan sekali, lalu nabung bareng tanpa ribet.</p>
                            </div>
                        </div>
                    </li>
                </ul>

                <footer class="mt-14 border-t border-slate-200/80 pt-8 text-center text-xs text-slate-500">
                    <p>&copy; {{ date('Y') }} {{ config('app.name') }}</p>
                    @guest
                        <div class="mt-3 flex flex-wrap justify-center gap-4">
                            @if (Route::has('login'))
                                <a href="{{ route('login') }}" class="font-medium text-indigo-600">Masuk</a>
                            @endif
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="font-medium text-indigo-600">Daftar</a>
                            @endif
                        </div>
                    @endguest
                </footer>
            </main>
        </div>
    </body>
</html>
