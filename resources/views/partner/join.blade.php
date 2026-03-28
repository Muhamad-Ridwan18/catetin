<x-guest-layout>
    <div class="mb-8">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Undangan pasangan</h1>
        <p class="mt-2 text-sm text-slate-600">
            <strong class="text-slate-900">{{ $invite->fromUser->name ?? 'Seseorang' }}</strong>
            mengajakmu menghubungkan akun di {{ config('app.name') }} supaya bisa nabung bareng lewat goal.
        </p>
    </div>

    @if ($errors->has('join'))
        <div class="mb-6 rounded-2xl border border-rose-100 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            {{ $errors->first('join') }}
        </div>
    @endif

    @if ($isAuthenticated)
        <form method="POST" action="{{ route('partner.join.accept', ['token' => $token]) }}" class="space-y-4">
            @csrf
            <p class="text-sm text-slate-600">Dengan menerima, akunmu akan terhubung dengan pasangan. Ini cukup dilakukan sekali.</p>
            <button type="submit" class="flex w-full items-center justify-center rounded-xl bg-indigo-600 px-4 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 transition hover:bg-indigo-500">
                Terima undangan
            </button>
        </form>
        <p class="mt-6 text-center text-sm text-slate-500">
            Bukan kamu yang dimaksud?
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('join-logout-form').submit();" class="font-semibold text-indigo-600 hover:text-indigo-500">Keluar</a>
        </p>
        <form id="join-logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
            @csrf
        </form>
    @else
        <div class="space-y-3">
            <p class="text-sm text-slate-600">Masuk dulu, atau buat akun baru — setelah itu kamu bisa terima undangan di halaman ini.</p>
            <a href="{{ $registerUrl }}"
                class="flex w-full items-center justify-center rounded-xl bg-indigo-600 px-4 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 transition hover:bg-indigo-500">
                Buat akun baru
            </a>
            <a href="{{ $loginUrl }}"
                class="flex w-full items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm font-semibold text-slate-800 shadow-sm transition hover:bg-slate-50">
                Sudah punya akun — masuk
            </a>
        </div>
    @endif
</x-guest-layout>
