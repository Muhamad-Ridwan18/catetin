<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#eef2ff">

        <title>{{ config('app.name') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css'])
    </head>
    <body class="font-sans antialiased text-slate-800">
        <div class="relative min-h-[100dvh] overflow-x-hidden bg-slate-200/90">
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-indigo-50 via-white to-violet-50/90"></div>

            <div class="relative z-10 mx-auto flex min-h-[100dvh] w-full max-w-lg flex-col px-4 py-6 pb-[max(1.5rem,env(safe-area-inset-bottom,0px))] pt-[max(1.5rem,env(safe-area-inset-top,0px))]">
                <header class="mb-6 flex items-center justify-between gap-3">
                    <a href="{{ url('/') }}" class="flex min-w-0 items-center gap-2">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-lg shadow-indigo-600/25">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" />
                            </svg>
                        </span>
                        <span class="truncate text-base font-bold tracking-tight text-slate-900">{{ config('app.name') }}</span>
                    </a>
                    <a href="{{ url('/') }}" class="shrink-0 text-xs font-semibold text-indigo-600">Beranda</a>
                </header>

                <div class="w-full flex-1 rounded-2xl border border-slate-100 bg-white p-6 shadow-xl shadow-slate-900/5 ring-1 ring-slate-100">
                    {{ $slot }}
                </div>

                <p class="mt-6 text-center text-[11px] leading-relaxed text-slate-500">
                    Pencatatan saja — bukan pembayaran atau investasi.
                </p>
            </div>
        </div>
    </body>
</html>
