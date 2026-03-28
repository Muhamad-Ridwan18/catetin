<header class="sticky top-0 z-30 shrink-0 border-b border-rose-100/70 bg-white/90 pt-[env(safe-area-inset-top,0px)] backdrop-blur-md">
    <div class="flex h-12 items-center justify-between gap-3 px-4">
        <a href="{{ route('dashboard') }}" class="min-w-0 flex-1">
            <p class="truncate text-sm font-bold tracking-tight text-slate-900">{{ config('app.name') }}</p>
            <p class="text-[11px] font-medium text-slate-500">{{ now()->translatedFormat('j M Y') }}</p>
        </a>

        <div class="shrink-0">
            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button type="button" class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-full border border-rose-100 bg-gradient-to-br from-indigo-500 to-violet-600 text-xs font-bold text-white shadow-md shadow-indigo-500/25" aria-label="Menu akun">
                        @if (Auth::user()->avatar_url)
                            <img src="{{ Auth::user()->avatar_url }}" alt="" class="h-full w-full object-cover">
                        @else
                            {{ Auth::user()->profileInitial() }}
                        @endif
                    </button>
                </x-slot>
                <x-slot name="content">
                    <div class="border-b border-slate-100 px-4 py-2">
                        <p class="truncate text-sm font-semibold text-slate-900">{{ Auth::user()->name }}</p>
                        <p class="truncate text-xs text-slate-500">{{ Auth::user()->email }}</p>
                    </div>
                    <x-dropdown-link :href="route('partner.edit')">Pasangan</x-dropdown-link>
                    <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>
        </div>
    </div>
</header>
