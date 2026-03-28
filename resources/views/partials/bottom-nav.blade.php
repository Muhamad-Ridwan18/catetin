@php
    $tabs = [
        ['label' => 'Beranda', 'route' => 'dashboard', 'icon' => 'home'],
        ['label' => 'Transaksi', 'route' => 'transactions.index', 'icon' => 'tx'],
        ['label' => 'Goal', 'route' => 'goals.index', 'icon' => 'flag'],
        ['label' => 'Pasangan', 'route' => 'partner.edit', 'icon' => 'heart'],
    ];
@endphp

<nav class="fixed bottom-0 left-0 right-0 z-40 flex justify-center border-t border-rose-100/90 bg-white/95 pb-[max(0.35rem,env(safe-area-inset-bottom,0px))] pt-1 shadow-[0_-4px_24px_-4px_rgba(15,23,42,0.08)] backdrop-blur-md" aria-label="Menu utama">
    <div class="flex h-[3.25rem] w-full max-w-lg items-stretch justify-around px-1">
        @foreach ($tabs as $item)
            @php $active = request()->routeIs($item['route']); @endphp
            <a href="{{ route($item['route']) }}"
                class="flex min-w-0 flex-1 flex-col items-center justify-center gap-0.5 rounded-xl py-1 text-[10px] font-semibold transition active:scale-95
                    {{ $active ? 'text-indigo-600' : 'text-slate-500' }}">
                @if ($item['icon'] === 'home')
                    <svg class="h-6 w-6 shrink-0 {{ $active ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" /></svg>
                @elseif ($item['icon'] === 'tx')
                    <svg class="h-6 w-6 shrink-0 {{ $active ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" /></svg>
                @elseif ($item['icon'] === 'heart')
                    <svg class="h-6 w-6 shrink-0 {{ $active ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg>
                @else
                    <svg class="h-6 w-6 shrink-0 {{ $active ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3v1.5M3 21v-6m0 0l2.77-.693a9 9 0 016.208.682l.108.054a9 9 0 006.086.71l3.114-.732a48.524 48.524 0 01-.005-10.499l-3.11.732a9 9 0 01-6.085-.711l-.108-.054a9 9 0 00-6.208-.682L3 4.5M3 15V4.5" /></svg>
                @endif
                <span class="truncate px-0.5">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </div>
</nav>
