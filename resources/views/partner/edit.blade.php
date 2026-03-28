<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">Pasangan</h1>
            <p class="mt-1 text-sm text-slate-600">Hubungkan sekali — goal “bareng” otomatis untuk kalian berdua, tanpa ketik email tiap kali.</p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-xl space-y-8">
        @if (session('status'))
            <div class="rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->has('invite'))
            <div class="rounded-2xl border border-rose-100 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                {{ $errors->first('invite') }}
            </div>
        @endif

        @if ($errors->has('link'))
            <div class="rounded-2xl border border-rose-100 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                {{ $errors->first('link') }}
            </div>
        @endif

        @if ($user->hasLinkedPartner() && $user->partner)
            <div class="rounded-3xl border border-indigo-100 bg-gradient-to-br from-white to-indigo-50/60 p-8 shadow-sm ring-1 ring-indigo-100">
                <div class="flex items-center gap-4">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-600 text-xl font-bold text-white shadow-lg shadow-indigo-600/20">
                        {{ mb_substr($user->partner->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="text-sm font-medium text-slate-500">Pasanganmu</p>
                        <p class="text-lg font-semibold text-slate-900">{{ $user->partner->name }}</p>
                        <p class="text-sm text-slate-600">{{ $user->partner->email }}</p>
                    </div>
                </div>
                <p class="mt-6 text-sm leading-relaxed text-slate-600">
                    Goal bertipe <strong>bareng pasangan</strong> akan otomatis melibatkan akun ini. Tidak perlu undang lewat link lagi.
                </p>
            </div>
        @else
            @foreach ($incoming as $inv)
                <div class="rounded-3xl border border-amber-100 bg-amber-50/80 p-6 ring-1 ring-amber-100">
                    <p class="font-semibold text-amber-950">{{ $inv->fromUser->name ?? 'Seseorang' }} ingin menghubungkan akun sebagai pasangan</p>
                    <p class="mt-1 text-sm text-amber-900/80">{{ $inv->fromUser->email ?? '' }}</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <form method="POST" action="{{ route('partner.invites.accept', $inv) }}">
                            @csrf
                            <button type="submit" class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-emerald-500">Terima</button>
                        </form>
                        <form method="POST" action="{{ route('partner.invites.reject', $inv) }}">
                            @csrf
                            <button type="submit" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Tolak</button>
                        </form>
                    </div>
                </div>
            @endforeach

            @if ($outgoing)
                <div class="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm ring-1 ring-slate-100">
                    @if ($inviteUrl)
                        <h2 class="text-sm font-semibold text-slate-900">Link undangan</h2>
                        <p class="mt-2 text-sm text-slate-600">Kirim link ini ke pasangan (chat, WA, dll). Mereka buka link, lalu daftar atau masuk dan terima undangan.</p>
                        <div class="mt-4 flex flex-col gap-2 sm:flex-row sm:items-stretch">
                            <input type="text" readonly id="partner-invite-url" value="{{ $inviteUrl }}"
                                class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-800" />
                            <button type="button" id="partner-invite-copy"
                                class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-500">
                                Salin
                            </button>
                        </div>
                    @else
                        <p class="text-sm text-slate-600">Menunggu <strong class="text-slate-900">{{ $outgoing->toUser?->name ?? '—' }}</strong> menerima undangan.</p>
                    @endif
                    <form method="POST" action="{{ route('partner.invite.cancel') }}" class="mt-4">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm font-semibold text-rose-600 hover:text-rose-500">Batalkan undangan</button>
                    </form>
                </div>
            @else
                <div class="rounded-3xl border border-slate-100 bg-white p-8 shadow-sm ring-1 ring-slate-100">
                    <h2 class="text-lg font-semibold text-slate-900">Undang pasangan</h2>
                    <p class="mt-2 text-sm text-slate-600">Buat link undangan sekali, bagikan ke pasangan. Mereka tidak perlu memasukkan email kamu — cukup buka link.</p>

                    <form method="POST" action="{{ route('partner.invite.store') }}" class="mt-6">
                        @csrf
                        <button type="submit" class="w-full rounded-xl bg-indigo-600 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 hover:bg-indigo-500">
                            Buat link undangan
                        </button>
                    </form>
                </div>
            @endif
        @endif
    </div>

    @if ($inviteUrl ?? null)
        @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    var btn = document.getElementById('partner-invite-copy');
                    var input = document.getElementById('partner-invite-url');
                    if (!btn || !input) return;
                    btn.addEventListener('click', function () {
                        input.select();
                        input.setSelectionRange(0, 99999);
                        navigator.clipboard.writeText(input.value).then(function () {
                            var t = btn.textContent;
                            btn.textContent = 'Tersalin';
                            setTimeout(function () { btn.textContent = t; }, 2000);
                        });
                    });
                });
            </script>
        @endpush
    @endif
</x-app-layout>
