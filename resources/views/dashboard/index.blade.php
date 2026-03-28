@php
    $fmt = fn ($v) => 'Rp '.number_format((float) $v, 0, ',', '.');
    $greet = trim((string) auth()->user()->name);
    $greet = $greet !== '' ? explode(' ', $greet)[0] : '';
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4">
            <div>
                <h1 class="text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">
                    @if ($greet !== '')
                        Hai, {{ $greet }}
                    @else
                        {{ __('Dashboard') }}
                    @endif
                </h1>
                <p class="mt-1 text-sm text-slate-600">Ringkasan bulan ini — uang pribadi & goal kalian.</p>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <button type="button" data-open="modal-transaction"
                    class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-3 py-2.5 text-xs font-semibold text-white shadow-lg shadow-indigo-600/25 sm:text-sm">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    Catat transaksi
                </button>
                <button type="button" data-open="modal-goal"
                    class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-rose-200/80 bg-white px-3 py-2.5 text-xs font-semibold text-slate-800 shadow-sm hover:bg-rose-50/60 sm:text-sm">
                    <svg class="h-4 w-4 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3v1.5M3 21v-6m0 0l2.77-.693a9 9 0 016.208.682l.108.054a9 9 0 006.086.71l3.114-.732a48.524 48.524 0 01-.005-10.499l-3.11.732a9 9 0 01-6.085-.711l-.108-.054a9 9 0 00-6.208-.682L3 4.5M3 15V4.5" /></svg>
                    Buat goal
                </button>
            </div>
        </div>
    </x-slot>

    <div class="space-y-8">
        <div class="grid grid-cols-1 gap-3">
            <div class="rounded-3xl border border-emerald-100/80 bg-gradient-to-br from-emerald-50/90 to-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700/90">Pemasukan (bulan ini)</p>
                <p id="dash-income" class="mt-2 text-2xl font-bold text-slate-900">{{ $fmt($summary['income']) }}</p>
            </div>
            <div class="rounded-3xl border border-rose-100/80 bg-gradient-to-br from-rose-50/90 to-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-rose-700/90">Pengeluaran (bulan ini)</p>
                <p id="dash-expense" class="mt-2 text-2xl font-bold text-slate-900">{{ $fmt($summary['expense']) }}</p>
            </div>
            <div class="rounded-3xl border border-indigo-100/80 bg-gradient-to-br from-indigo-50/90 to-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-indigo-700/90">Sisa bulan ini</p>
                <p id="dash-balance" class="mt-2 text-2xl font-bold text-slate-900">{{ $fmt($summary['balance']) }}</p>
            </div>
        </div>

        @if ($partnerInvitesIncoming->isNotEmpty())
            <div class="rounded-3xl border border-fuchsia-100 bg-gradient-to-br from-fuchsia-50/70 to-white p-5 shadow-sm ring-1 ring-fuchsia-100/60">
                <h2 class="text-sm font-bold text-fuchsia-950">Undangan jadi pasangan</h2>
                <p class="mt-1 text-xs text-fuchsia-900/80">Satu kali hubung — goal bareng nanti otomatis tanpa ketik email lagi.</p>
                <ul class="mt-4 space-y-3">
                    @foreach ($partnerInvitesIncoming as $pi)
                        <li class="flex flex-col gap-3 rounded-2xl border border-fuchsia-100/80 bg-white/90 p-4">
                            <div>
                                <p class="font-semibold text-slate-900">{{ $pi->fromUser->name ?? '—' }}</p>
                                <p class="text-xs text-slate-500">mengajak kamu jadi pasangan di app ini</p>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <form method="POST" action="{{ route('partner.invites.accept', $pi) }}">
                                    @csrf
                                    <button type="submit" class="rounded-xl bg-fuchsia-600 px-4 py-2 text-xs font-semibold text-white hover:bg-fuchsia-500">Terima</button>
                                </form>
                                <form method="POST" action="{{ route('partner.invites.reject', $pi) }}">
                                    @csrf
                                    <button type="submit" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Tolak</button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (! $hasPartner && $partnerInvitesIncoming->isEmpty())
            <div class="rounded-3xl border border-slate-200/80 bg-white/80 p-4 text-sm text-slate-700 shadow-sm ring-1 ring-slate-100">
                Belum ada pasangan terhubung.
                <a href="{{ route('partner.edit') }}" class="font-semibold text-indigo-600 hover:text-indigo-500">Atur di halaman Pasangan</a>
                supaya goal “bareng” langsung untuk kalian berdua.
            </div>
        @endif

        @if ($pendingInvites->isNotEmpty())
            <div class="rounded-3xl border border-amber-100 bg-amber-50/80 p-5 shadow-sm">
                <h2 class="text-sm font-bold text-amber-950">{{ __('Pending invitations') }}</h2>
                <p class="mt-1 text-xs text-amber-900/80">Undangan goal lama (sebelum sistem pasangan).</p>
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

        <div class="grid grid-cols-1 gap-6">
            <div class="rounded-3xl border border-slate-100 bg-white p-5 shadow-sm ring-1 ring-slate-100/80">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900">Transaksi terbaru</h2>
                    <a href="{{ route('transactions.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-500">Lihat semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            <tr>
                                <th class="pb-2 pr-4">{{ __('Date') }}</th>
                                <th class="pb-2 pr-4">{{ __('Type') }}</th>
                                <th class="pb-2 pr-4">{{ __('Category') }}</th>
                                <th class="pb-2 text-right">{{ __('Amount') }}</th>
                            </tr>
                        </thead>
                        <tbody id="dashboard-recent-tx" class="divide-y divide-slate-100">
                            @forelse ($recentTransactions as $t)
                                @php
                                    $cats = config('finance.categories', []);
                                    $cat = $cats[$t->category] ?? $t->category;
                                @endphp
                                <tr data-tx-id="{{ $t->id }}">
                                    <td class="py-2.5 pr-4 text-slate-600">{{ $t->occurred_at->translatedFormat('j M') }}</td>
                                    <td class="py-2.5 pr-4">
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $t->type === 'income' ? 'bg-emerald-50 text-emerald-800' : 'bg-rose-50 text-rose-800' }}">{{ $t->type === 'income' ? 'Masuk' : 'Keluar' }}</span>
                                    </td>
                                    <td class="py-2.5 pr-4 text-slate-600">{{ $cat }}</td>
                                    <td class="py-2.5 text-right font-semibold text-slate-900">{{ $fmt($t->amount) }}</td>
                                </tr>
                            @empty
                                <tr id="dashboard-recent-empty">
                                    <td colspan="4" class="py-10 text-center text-slate-500">Belum ada transaksi. Yuk catat yang pertama.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-100 bg-white p-5 shadow-sm ring-1 ring-slate-100/80">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900">Progress goal</h2>
                    <a href="{{ route('goals.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-500">Kelola</a>
                </div>
                <ul id="dashboard-goals-list" class="space-y-4">
                    @forelse ($goals as $g)
                        <li class="rounded-2xl border border-slate-100 bg-slate-50/40 p-4" data-goal-card-id="{{ $g->id }}">
                            <div class="mb-3 flex justify-center">
                                @include('partials.goal-faces', ['faces' => $g->displayProfiles(), 'size' => 'md'])
                            </div>
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <a href="{{ route('goals.show', $g) }}" class="font-semibold text-slate-900 hover:text-indigo-600">{{ $g->name }}</a>
                                    <p class="text-xs text-slate-500">{{ $g->type === 'shared' ? 'Bareng pasangan' : 'Pribadi' }}</p>
                                </div>
                                <span class="text-xs font-bold text-indigo-600">{{ $g->progressPercent() }}%</span>
                            </div>
                            <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-200/80">
                                <div class="h-full rounded-full bg-gradient-to-r from-indigo-500 to-violet-500 transition-all duration-500" style="width: {{ $g->progressPercent() }}%"></div>
                            </div>
                            <p class="mt-2 text-xs text-slate-600">{{ $fmt($g->current_amount) }} / {{ $fmt($g->target_amount) }}</p>
                        </li>
                    @empty
                        <li id="dashboard-goals-empty" class="rounded-2xl border border-dashed border-slate-200 p-8 text-center text-sm text-slate-500">
                            Belum ada goal. Buat lewat tombol di atas — goal bareng pakai pasangan yang sudah dihubungkan.
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    @push('modals')
        @include('partials.modals.transaction', ['categories' => $categories, 'formId' => 'form-dashboard-transaction'])
        @include('partials.modals.goal', ['hasPartner' => $hasPartner])
    @endpush

    @push('scripts')
        <script>
            window.__DASH_SUMMARY_URL = @json(route('dashboard.summary'));
            window.__TX_STORE_URL = @json(route('transactions.store'));
            window.__GOAL_STORE_URL = @json(route('goals.store'));
            window.__FMT = function (n) {
                var x = Math.round(parseFloat(n) || 0);
                return 'Rp ' + x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            };
            window.__goalFacesHtml = function (faces, size) {
                faces = faces || {};
                var left = faces.left || {};
                var sizeClass = size === 'lg' ? 'h-14 w-14 text-base' : size === 'sm' ? 'h-8 w-8 text-[10px]' : 'h-11 w-11 text-sm';
                function esc(s) {
                    if (s == null || s === '') return '';
                    return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/"/g, '&quot;');
                }
                function faceDiv(face) {
                    var url = face.avatar_url;
                    var inner = url
                        ? '<img src="' + esc(url) + '" alt="' + esc(face.name || '') + '" class="h-full w-full object-cover" loading="lazy">'
                        : '<div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-indigo-500 to-violet-600 font-bold text-white">' + esc(face.initial || '?') + '</div>';
                    return '<div class="relative shrink-0 overflow-hidden rounded-full border-2 border-white shadow-md ring-1 ring-slate-100 ' + sizeClass + '">' + inner + '</div>';
                }
                var html = '<div class="flex items-center justify-center gap-2">' + faceDiv(left);
                if (faces.show_love && faces.right) {
                    html += '<span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-rose-50 text-rose-500 shadow-sm ring-1 ring-rose-100" aria-hidden="true"><svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 01-.383-.218 25.18 25.18 0 01-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0112 5.052 5.5 5.5 0 0116.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 01-4.244 3.17l-.022.012-.007.003-.003.001a.75.75 0 01-.686 0l-.003-.001z" /></svg></span>' + faceDiv(faces.right);
                }
                html += '</div>';
                return html;
            };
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

                function refreshSummary() {
                    window.jQuery.getJSON(window.__DASH_SUMMARY_URL, function (res) {
                        if (!res.success || !res.data) return;
                        document.getElementById('dash-income').textContent = window.__FMT(res.data.income);
                        document.getElementById('dash-expense').textContent = window.__FMT(res.data.expense);
                        document.getElementById('dash-balance').textContent = window.__FMT(res.data.balance);
                    });
                }

                window.jQuery('#form-dashboard-transaction').on('submit', function (e) {
                    e.preventDefault();
                    if (window.normalizeMoneyInputsInForm) window.normalizeMoneyInputsInForm(this);
                    var $form = window.jQuery(this);
                    var $err = window.jQuery('[data-tx-error]');
                    $err.addClass('hidden').text('');
                    window.jQuery.post(window.__TX_STORE_URL, $form.serialize())
                        .done(function (res) {
                            if (!res.success) return;
                            closeModal('modal-transaction');
                            $form[0].reset();
                            var d = res.data;
                            var empty = document.getElementById('dashboard-recent-empty');
                            if (empty) empty.remove();
                            var tbody = document.getElementById('dashboard-recent-tx');
                            var tr = document.createElement('tr');
                            tr.setAttribute('data-tx-id', d.id);
                            var typeLabel = d.type === 'income' ? 'Masuk' : 'Keluar';
                            tr.innerHTML = '<td class="py-2.5 pr-4 text-slate-600">' + d.occurred_at_label + '</td>' +
                                '<td class="py-2.5 pr-4"><span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium ' +
                                (d.type === 'income' ? 'bg-emerald-50 text-emerald-800' : 'bg-rose-50 text-rose-800') + '">' + typeLabel + '</span></td>' +
                                '<td class="py-2.5 pr-4 text-slate-600">' + (d.category_label || '') + '</td>' +
                                '<td class="py-2.5 text-right font-semibold text-slate-900">' + window.__FMT(d.amount) + '</td>';
                            tbody.insertBefore(tr, tbody.firstChild);
                            while (tbody.rows.length > 5) tbody.removeChild(tbody.lastChild);
                            refreshSummary();
                        })
                        .fail(function (xhr) {
                            var msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : @json(__('Could not save.'));
                            if (xhr.responseJSON && xhr.responseJSON.errors) {
                                msg = Object.values(xhr.responseJSON.errors).flat().join(' ');
                            }
                            $err.removeClass('hidden').text(msg);
                        });
                });

                window.jQuery('#form-goal').on('submit', function (e) {
                    e.preventDefault();
                    if (window.normalizeMoneyInputsInForm) window.normalizeMoneyInputsInForm(this);
                    var $form = window.jQuery(this);
                    var $err = window.jQuery('[data-goal-error]');
                    $err.addClass('hidden').text('');
                    window.jQuery.post(window.__GOAL_STORE_URL, $form.serialize())
                        .done(function (res) {
                            if (!res.success) return;
                            closeModal('modal-goal');
                            $form[0].reset();
                            syncGoalSharedHint();
                            var g = res.data;
                            var list = document.getElementById('dashboard-goals-list');
                            var emptyG = document.getElementById('dashboard-goals-empty');
                            if (emptyG) emptyG.remove();
                            var li = document.createElement('li');
                            li.className = 'rounded-2xl border border-slate-100 bg-slate-50/40 p-4';
                            li.setAttribute('data-goal-card-id', g.id);
                            var typeLine = g.type === 'shared' ? 'Bareng pasangan' : 'Pribadi';
                            var facesBlock = '<div class="mb-3 flex justify-center">' + window.__goalFacesHtml(g.faces, 'md') + '</div>';
                            li.innerHTML = facesBlock + '<div class="flex items-start justify-between gap-2"><div><a href="' + g.show_url + '" class="font-semibold text-slate-900 hover:text-indigo-600"></a><p class="text-xs text-slate-500">' + typeLine + '</p></div>' +
                                '<span class="text-xs font-bold text-indigo-600">' + g.progress_percent + '%</span></div>' +
                                '<div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-200/80"><div class="h-full rounded-full bg-gradient-to-r from-indigo-500 to-violet-500 transition-all duration-500" style="width:' + g.progress_percent + '%"></div></div>' +
                                '<p class="mt-2 text-xs text-slate-600">' + window.__FMT(g.current_amount) + ' / ' + window.__FMT(g.target_amount) + '</p>';
                            li.querySelector('a').textContent = g.name || '';
                            list.insertBefore(li, list.firstChild);
                            while (list.children.length > 5) list.removeChild(list.lastChild);
                        })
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
