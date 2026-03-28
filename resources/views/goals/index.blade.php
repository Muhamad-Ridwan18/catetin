@php
    $fmt = fn ($v) => 'Rp '.number_format((float) $v, 0, ',', '.');
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4">
            <div>
                <h1 class="text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">Goal kalian</h1>
                <p class="mt-1 text-sm text-slate-600">Pribadi untuk satu orang, bareng otomatis untuk pasangan yang sudah dihubungkan.</p>
            </div>
            <button type="button" data-open="modal-goal"
                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 hover:from-indigo-500 hover:to-violet-500">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                Buat goal
            </button>
        </div>
    </x-slot>

    @if ($pendingInvites->isNotEmpty())
        <div class="mb-8 rounded-3xl border border-amber-100 bg-amber-50/80 p-5 shadow-sm">
            <h2 class="text-sm font-bold text-amber-950">{{ __('Pending invitations') }}</h2>
            <p class="mt-1 text-xs text-amber-900/80">Undangan goal lama — goal baru bareng pakai menu Pasangan.</p>
            <ul class="mt-3 space-y-2">
                @foreach ($pendingInvites as $inv)
                    <li class="flex flex-col gap-2 rounded-2xl bg-white/90 p-3 ring-1 ring-amber-100">
                        <div>
                            <p class="font-medium text-slate-900">{{ $inv->goal->name }}</p>
                            <p class="text-xs text-slate-500">{{ __('From') }} {{ $inv->goal->owner->name ?? '—' }}</p>
                        </div>
                        <div class="flex gap-2">
                            <button type="button" class="rounded-xl bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-500 js-invite-accept" data-url="{{ route('goal-members.accept', $inv) }}">{{ __('Accept') }}</button>
                            <button type="button" class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 js-invite-reject" data-url="{{ route('goal-members.reject', $inv) }}">{{ __('Reject') }}</button>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-4">
        @forelse ($goals as $g)
            <a href="{{ route('goals.show', $g) }}" class="group block rounded-3xl border border-slate-100 bg-white p-5 shadow-sm ring-1 ring-slate-100/80 transition hover:border-rose-100 hover:shadow-md hover:ring-rose-100/40">
                <div class="mb-3 flex justify-center">
                    @include('partials.goal-faces', ['faces' => $g->displayProfiles(), 'size' => 'md'])
                </div>
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <h2 class="font-bold text-slate-900 group-hover:text-indigo-600">{{ $g->name }}</h2>
                        <p class="mt-1 text-xs text-slate-500">{{ $g->type === 'shared' ? 'Bareng pasangan' : 'Pribadi' }} · {{ $g->owner->name }}</p>
                    </div>
                    <span class="text-sm font-bold text-indigo-600">{{ $g->progressPercent() }}%</span>
                </div>
                <div class="mt-4 h-2 overflow-hidden rounded-full bg-slate-200/80">
                    <div class="h-full rounded-full bg-gradient-to-r from-indigo-500 to-violet-500 transition-all duration-500" style="width: {{ $g->progressPercent() }}%"></div>
                </div>
                <p class="mt-3 text-sm font-medium text-slate-600">{{ $fmt($g->current_amount) }} <span class="text-slate-400">/</span> {{ $fmt($g->target_amount) }}</p>
            </a>
        @empty
            <div class="col-span-full rounded-3xl border border-dashed border-slate-200 bg-white/80 p-12 text-center text-slate-600">
                Belum ada goal. Buat yang pertama — bareng pasangan sudah tidak perlu ketik email lagi.
            </div>
        @endforelse
    </div>

    @push('modals')
        @include('partials.modals.goal', ['hasPartner' => $hasPartner])
    @endpush

    @push('scripts')
        <script>
            window.__GOAL_STORE_URL = @json(route('goals.store'));
        </script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
                function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
                document.querySelectorAll('[data-open]').forEach(function (btn) {
                    btn.addEventListener('click', function () { openModal(btn.getAttribute('data-open')); });
                });
                document.querySelectorAll('[data-close]').forEach(function (el) {
                    el.addEventListener('click', function () { closeModal(el.getAttribute('data-close')); });
                });

                var typeSel = document.getElementById('goal-type-select');
                var hint = document.getElementById('goal-shared-hint');
                function syncGoalSharedHint() {
                    if (!typeSel || !hint) return;
                    if (typeSel.value === 'shared') hint.classList.remove('hidden');
                    else hint.classList.add('hidden');
                }
                if (typeSel) typeSel.addEventListener('change', syncGoalSharedHint);
                syncGoalSharedHint();

                window.jQuery('#form-goal').on('submit', function (e) {
                    e.preventDefault();
                    if (window.normalizeMoneyInputsInForm) window.normalizeMoneyInputsInForm(this);
                    var $form = window.jQuery(this);
                    var $err = window.jQuery('[data-goal-error]');
                    $err.addClass('hidden').text('');
                    window.jQuery.post(window.__GOAL_STORE_URL, $form.serialize())
                        .done(function () { window.location.reload(); })
                        .fail(function (xhr) {
                            var msg = @json(__('Could not save.'));
                            if (xhr.responseJSON && xhr.responseJSON.errors) {
                                msg = Object.values(xhr.responseJSON.errors).flat().join(' ');
                            }
                            $err.removeClass('hidden').text(msg);
                        });
                });

                function postMemberAction(url, btn) {
                    window.jQuery.post(url, { _token: document.querySelector('meta[name="csrf-token"]').content })
                        .done(function () {
                            var li = btn.closest('li');
                            var ul = btn.closest('ul');
                            if (li) li.remove();
                            if (ul && ul.children.length === 0 && ul.parentElement) ul.parentElement.remove();
                        })
                        .fail(function () { alert(@json(__('Something went wrong.'))); });
                }
                document.querySelectorAll('.js-invite-accept').forEach(function (btn) {
                    btn.addEventListener('click', function () { postMemberAction(btn.getAttribute('data-url'), btn); });
                });
                document.querySelectorAll('.js-invite-reject').forEach(function (btn) {
                    btn.addEventListener('click', function () { postMemberAction(btn.getAttribute('data-url'), btn); });
                });
            });
        </script>
    @endpush
</x-app-layout>
