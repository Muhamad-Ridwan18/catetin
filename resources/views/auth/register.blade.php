<x-guest-layout>
    <div class="mb-8">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Buat akun</h1>
        <p class="mt-2 text-sm text-slate-600">Gratis untuk mulai. Catat keuangan dengan {{ config('app.name') }} dalam hitungan menit.</p>
        @if (!empty($partnerToken))
            <p class="mt-3 rounded-xl border border-indigo-100 bg-indigo-50/80 px-3 py-2 text-sm text-indigo-900">
                Kamu dibawa dari undangan pasangan. Setelah daftar, kamu bisa langsung terima undangan.
            </p>
        @endif
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf
        @if (!empty($partnerToken))
            <input type="hidden" name="partner_token" value="{{ $partnerToken }}">
        @endif

        <div>
            <x-input-label for="name" :value="__('Name')" class="text-slate-700" />
            <x-text-input id="name" class="mt-2 block w-full rounded-xl border-slate-200 bg-slate-50/50 text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" class="text-slate-700" />
            <x-text-input id="email" class="mt-2 block w-full rounded-xl border-slate-200 bg-slate-50/50 text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" class="text-slate-700" />
            <x-text-input id="password" class="mt-2 block w-full rounded-xl border-slate-200 bg-slate-50/50 text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-slate-700" />
            <x-text-input id="password_confirmation" class="mt-2 block w-full rounded-xl border-slate-200 bg-slate-50/50 text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" class="flex w-full items-center justify-center rounded-xl bg-indigo-600 px-4 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 transition hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
            {{ __('Register') }}
        </button>
    </form>

    <p class="mt-8 border-t border-slate-100 pt-8 text-center text-sm text-slate-600">
        Sudah terdaftar?
        <a href="{{ route('login', array_filter(['partner_token' => $partnerToken ?? null])) }}" class="font-semibold text-indigo-600 hover:text-indigo-500">Masuk</a>
    </p>
</x-guest-layout>
