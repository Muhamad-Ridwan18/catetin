<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#fdf2f8">

        <title>{{ $title ?? config('app.name', 'CatetIn') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-300/80 text-slate-800">
        <div class="mx-auto flex min-h-[100dvh] w-full max-w-lg flex-col bg-gradient-to-b from-rose-50/90 via-slate-50 to-indigo-50/40 shadow-2xl shadow-slate-900/10">
            @include('partials.topbar')

            <main class="w-full flex-1 px-4 pb-[calc(5.5rem+env(safe-area-inset-bottom,0px))] pt-3">
                @isset($header)
                    <div class="mb-4">
                        {{ $header }}
                    </div>
                @endisset

                {{ $slot }}
            </main>
        </div>

        @include('partials.bottom-nav')

        @stack('modals')
        @stack('scripts')
    </body>
</html>
