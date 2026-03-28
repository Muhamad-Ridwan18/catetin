@php
    $g = $initial['goal'];
    $gid = $g['id'];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4">
            <div class="min-w-0">
                <a href="{{ route('goals.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">{{ __('Back to goals') }}</a>
                <h1 id="goal-title" class="mt-2 text-xl font-bold text-slate-900 sm:text-2xl">{{ $g['name'] }}</h1>
                <p class="mt-1 text-sm text-slate-500">
                    <span id="goal-type-label">{{ $g['type'] === 'shared' ? __('Shared goal') : __('Personal goal') }}</span>
                    · {{ __('Owner') }}: <span id="goal-owner-label">{{ $g['owner_name'] }}</span>
                </p>
            </div>
            <div id="goal-faces-row" class="flex justify-center sm:justify-start">
                @include('partials.goal-faces', ['faces' => $g['faces'] ?? ['show_love' => false, 'left' => [], 'right' => null], 'size' => 'lg'])
            </div>
            <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap" id="goal-actions">
                <button type="button" data-open="modal-contribution" class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-indigo-600 px-3 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-indigo-500 sm:text-sm">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    {{ __('Add contribution') }}
                </button>
                <button type="button" data-open="modal-expense" class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-200/80 bg-white px-3 py-2.5 text-xs font-semibold text-slate-700 shadow-sm hover:bg-rose-50/50 sm:text-sm">
                    {{ __('Add expense') }}
                </button>
            </div>
        </div>
    </x-slot>

    <div class="space-y-8">
        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm ring-1 ring-slate-100">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-sm text-slate-500">{{ __('Progress') }}</p>
                    <p class="mt-1 text-2xl font-semibold text-slate-900">
                        <span id="goal-current">{{ 'Rp '.number_format((float) $g['current_amount'], 0, ',', '.') }}</span>
                        <span class="text-slate-400 font-normal">/</span>
                        <span id="goal-target">{{ 'Rp '.number_format((float) $g['target_amount'], 0, ',', '.') }}</span>
                    </p>
                    <p class="mt-1 text-xs text-slate-500 {{ empty($g['deadline_label']) ? 'hidden' : '' }}" id="goal-deadline-row">
                        {{ __('Deadline') }}: <span id="goal-deadline">{{ $g['deadline_label'] ?? '' }}</span>
                    </p>
                </div>
                <div class="text-right">
                    <p id="goal-percent" class="text-3xl font-bold text-indigo-600">{{ $g['progress_percent'] }}%</p>
                </div>
            </div>
            <div class="mt-4 h-3 overflow-hidden rounded-full bg-slate-100">
                <div id="goal-progress-bar" class="h-full rounded-full bg-indigo-500 transition-all duration-700 ease-out" style="width: {{ $g['progress_percent'] }}%"></div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6">
            <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm ring-1 ring-slate-100">
                <h2 class="text-lg font-semibold text-slate-900">{{ __('Members') }}</h2>
                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="text-xs uppercase text-slate-400">
                            <tr>
                                <th class="pb-2 pr-4">{{ __('Name') }}</th>
                                <th class="pb-2 pr-4">{{ __('Email') }}</th>
                                <th class="pb-2 pr-4">{{ __('Status') }}</th>
                                <th class="pb-2"></th>
                            </tr>
                        </thead>
                        <tbody id="members-tbody"></tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm ring-1 ring-slate-100">
                <h2 class="text-lg font-semibold text-slate-900">{{ __('Activity') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('Latest contributions') }}</p>
                <ul id="contributions-list" class="mt-4 max-h-72 space-y-3 overflow-y-auto text-sm"></ul>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm ring-1 ring-slate-100">
            <h2 class="text-lg font-semibold text-slate-900">{{ __('Shared expenses') }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ __('Simple list — no split math in this version.') }}</p>
            <ul id="expenses-list" class="mt-4 divide-y divide-slate-100 text-sm"></ul>
        </div>
    </div>

    @push('modals')
        <div id="modal-contribution" class="fixed inset-0 z-[60] hidden" role="dialog" aria-modal="true">
            <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" data-close="modal-contribution"></div>
            <div class="relative z-10 flex min-h-full items-center justify-center p-4">
                <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl ring-1 ring-slate-200">
                    <div class="mb-4 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-slate-900">{{ __('Add contribution') }}</h3>
                        <button type="button" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100" data-close="modal-contribution" aria-label="{{ __('Close') }}">×</button>
                    </div>
                    <form id="form-contribution" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-medium text-slate-600">{{ __('Amount') }}</label>
                            <input type="text" name="amount" required inputmode="decimal" autocomplete="off" placeholder="mis. 500.000"
                                class="js-money-input mt-1 w-full rounded-lg border-slate-200 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <p class="mt-1 text-[11px] text-slate-500">Titik ribuan, koma untuk desimal.</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-600">{{ __('Note') }} <span class="text-slate-400">({{ __('optional') }})</span></label>
                            <input type="text" name="note" class="mt-1 w-full rounded-lg border-slate-200 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <p class="hidden text-sm text-red-600" data-con-error></p>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" class="rounded-lg px-4 py-2 text-sm text-slate-600 hover:bg-slate-50" data-close="modal-contribution">{{ __('Cancel') }}</button>
                            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">{{ __('Save') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div id="modal-expense" class="fixed inset-0 z-[60] hidden" role="dialog" aria-modal="true">
            <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" data-close="modal-expense"></div>
            <div class="relative z-10 flex min-h-full items-center justify-center p-4">
                <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl ring-1 ring-slate-200">
                    <div class="mb-4 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-slate-900">{{ __('Add expense') }}</h3>
                        <button type="button" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100" data-close="modal-expense" aria-label="{{ __('Close') }}">×</button>
                    </div>
                    <form id="form-expense" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-medium text-slate-600">{{ __('Amount') }}</label>
                            <input type="text" name="amount" required inputmode="decimal" autocomplete="off" placeholder="mis. 250.000"
                                class="js-money-input mt-1 w-full rounded-lg border-slate-200 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <p class="mt-1 text-[11px] text-slate-500">Titik ribuan, koma untuk desimal.</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-600">{{ __('Description') }}</label>
                            <input type="text" name="description" required maxlength="255" class="mt-1 w-full rounded-lg border-slate-200 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-600">{{ __('Paid by') }}</label>
                            <select name="paid_by" id="expense-paid-by" required class="mt-1 w-full rounded-lg border-slate-200 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></select>
                        </div>
                        <p class="hidden text-sm text-red-600" data-ex-error></p>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" class="rounded-lg px-4 py-2 text-sm text-slate-600 hover:bg-slate-50" data-close="modal-expense">{{ __('Cancel') }}</button>
                            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">{{ __('Save') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    @endpush

    @push('scripts')
        <script>
            window.__GOAL_DATA_URL = @json(route('goals.data', $gid));
            window.__GOAL_CONTRIBUTION_URL = @json(route('goals.contributions.store', $gid));
            window.__GOAL_EXPENSE_URL = @json(route('goals.expenses.store', $gid));
            window.__ME_ID = {{ (int) auth()->id() }};
            window.__LABELS = {
                pending: @json(__('Pending')),
                accepted: @json(__('Accepted')),
                rejected: @json(__('Rejected')),
            };
            window.__FMT = function (n) {
                var x = Math.round(parseFloat(n) || 0);
                return 'Rp ' + x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            };
            window.__INITIAL_GOAL = @json($initial);
        </script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var $ = window.jQuery;
                function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
                function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
                document.querySelectorAll('[data-open]').forEach(function (btn) {
                    btn.addEventListener('click', function () { openModal(btn.getAttribute('data-open')); });
                });
                document.querySelectorAll('[data-close]').forEach(function (el) {
                    el.addEventListener('click', function () { closeModal(el.getAttribute('data-close')); });
                });

                function renderGoalFacesHtml(faces, size) {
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
                        html += '<span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-rose-50 text-rose-500 shadow-sm ring-1 ring-rose-100" title="Bareng pasangan" aria-hidden="true"><svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 01-.383-.218 25.18 25.18 0 01-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0112 5.052 5.5 5.5 0 0116.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 01-4.244 3.17l-.022.012-.007.003-.003.001a.75.75 0 01-.686 0l-.003-.001z" /></svg></span>' + faceDiv(faces.right);
                    }
                    html += '</div>';
                    return html;
                }

                function renderBundle(d) {
                    var g = d.goal;
                    document.getElementById('goal-title').textContent = g.name;
                    document.getElementById('goal-type-label').textContent = g.type === 'shared' ? @json(__('Shared goal')) : @json(__('Personal goal'));
                    document.getElementById('goal-owner-label').textContent = g.owner_name || '';
                    var fr = document.getElementById('goal-faces-row');
                    if (fr) fr.innerHTML = renderGoalFacesHtml(g.faces, 'lg');
                    document.getElementById('goal-current').textContent = window.__FMT(g.current_amount);
                    document.getElementById('goal-target').textContent = window.__FMT(g.target_amount);
                    document.getElementById('goal-percent').textContent = g.progress_percent + '%';
                    var bar = document.getElementById('goal-progress-bar');
                    bar.style.width = g.progress_percent + '%';
                    var dl = document.getElementById('goal-deadline');
                    var dlr = document.getElementById('goal-deadline-row');
                    if (dl) dl.textContent = g.deadline_label || '';
                    if (dlr) {
                        if (g.deadline_label) dlr.classList.remove('hidden');
                        else dlr.classList.add('hidden');
                    }

                    var mt = document.getElementById('members-tbody');
                    mt.innerHTML = '';
                    (d.members || []).forEach(function (m) {
                        var tr = document.createElement('tr');
                        tr.className = 'border-t border-slate-100';
                        var actions = '';
                        if (m.accept_url && m.reject_url) {
                            actions = '<button type="button" class="text-xs font-semibold text-emerald-600 hover:text-emerald-500 js-m-accept" data-url="' + m.accept_url + '">' + @json(__('Accept')) + '</button> ' +
                                '<button type="button" class="text-xs font-semibold text-slate-500 hover:text-slate-700 js-m-reject" data-url="' + m.reject_url + '">' + @json(__('Reject')) + '</button>';
                        }
                        tr.innerHTML = '<td class="py-2 pr-4 font-medium text-slate-800"></td><td class="py-2 pr-4 text-slate-600"></td><td class="py-2 pr-4"><span class="status-pill"></span></td><td class="py-2 text-right">' + actions + '</td>';
                        tr.cells[0].textContent = m.name || '';
                        tr.cells[1].textContent = m.email || '';
                        var pill = tr.querySelector('.status-pill');
                        var st = (m.status || '').toLowerCase();
                        pill.textContent = window.__LABELS[st] || m.status;
                        pill.className = 'inline-flex rounded-full px-2 py-0.5 text-xs font-medium ' +
                            (st === 'accepted' ? 'bg-emerald-50 text-emerald-700' : st === 'pending' ? 'bg-amber-50 text-amber-800' : 'bg-slate-100 text-slate-600');
                        mt.appendChild(tr);
                    });

                    mt.querySelectorAll('.js-m-accept').forEach(function (btn) {
                        btn.addEventListener('click', function () {
                            $.post(btn.getAttribute('data-url'), { _token: $('meta[name="csrf-token"]').attr('content') })
                                .done(function () { reloadGoalData(); })
                                .fail(function () { alert(@json(__('Something went wrong.'))); });
                        });
                    });
                    mt.querySelectorAll('.js-m-reject').forEach(function (btn) {
                        btn.addEventListener('click', function () {
                            $.post(btn.getAttribute('data-url'), { _token: $('meta[name="csrf-token"]').attr('content') })
                                .done(function () { reloadGoalData(); })
                                .fail(function () { alert(@json(__('Something went wrong.'))); });
                        });
                    });

                    var cl = document.getElementById('contributions-list');
                    cl.innerHTML = '';
                    (d.contributions || []).forEach(function (c) {
                        var li = document.createElement('li');
                        li.className = 'flex items-start justify-between gap-2 rounded-lg bg-slate-50 px-3 py-2';
                        li.innerHTML = '<div><p class="font-medium text-slate-800"></p><p class="text-xs text-slate-500"></p></div><p class="shrink-0 font-semibold text-indigo-600"></p>';
                        li.querySelector('p.font-medium').textContent = c.user_name;
                        li.querySelector('p.text-xs').textContent = c.created_at_label + (c.note ? ' · ' + c.note : '');
                        li.querySelector('p.text-indigo-600').textContent = window.__FMT(c.amount);
                        cl.appendChild(li);
                    });

                    var el = document.getElementById('expenses-list');
                    el.innerHTML = '';
                    (d.expenses || []).forEach(function (ex) {
                        var li = document.createElement('li');
                        li.className = 'flex flex-wrap items-center justify-between gap-2 py-3';
                        li.innerHTML = '<div><p class="font-medium text-slate-800"></p><p class="text-xs text-slate-500"></p></div><p class="font-semibold text-slate-900"></p>';
                        li.querySelector('p.font-medium').textContent = ex.description;
                        li.querySelector('p.text-xs').textContent = @json(__('Paid by')) + ' ' + ex.paid_by_name;
                        li.querySelector('p.text-slate-900').textContent = window.__FMT(ex.amount);
                        el.appendChild(li);
                    });

                    var sel = document.getElementById('expense-paid-by');
                    sel.innerHTML = '';
                    (d.payers || []).forEach(function (p) {
                        var o = document.createElement('option');
                        o.value = p.id;
                        o.textContent = p.name;
                        sel.appendChild(o);
                    });
                }

                function reloadGoalData() {
                    $.getJSON(window.__GOAL_DATA_URL, function (res) {
                        if (res.success && res.data) renderBundle(res.data);
                    });
                }

                window.reloadGoalData = reloadGoalData;
                renderBundle(window.__INITIAL_GOAL);

                setInterval(reloadGoalData, 5000);

                $('#form-contribution').on('submit', function (e) {
                    e.preventDefault();
                    if (window.normalizeMoneyInputsInForm) window.normalizeMoneyInputsInForm(this);
                    var $err = $('[data-con-error]');
                    $err.addClass('hidden').text('');
                    $.post(window.__GOAL_CONTRIBUTION_URL, $(this).serialize())
                        .done(function (res) {
                            if (!res.success) return;
                            closeModal('modal-contribution');
                            document.getElementById('form-contribution').reset();
                            var g = res.data.goal;
                            document.getElementById('goal-current').textContent = window.__FMT(g.current_amount);
                            document.getElementById('goal-percent').textContent = g.progress_percent + '%';
                            document.getElementById('goal-progress-bar').style.width = g.progress_percent + '%';
                            var cl = document.getElementById('contributions-list');
                            var c = res.data.contribution;
                            var li = document.createElement('li');
                            li.className = 'flex items-start justify-between gap-2 rounded-lg bg-slate-50 px-3 py-2';
                            li.innerHTML = '<div><p class="font-medium text-slate-800"></p><p class="text-xs text-slate-500"></p></div><p class="shrink-0 font-semibold text-indigo-600"></p>';
                            li.querySelector('p.font-medium').textContent = c.user_name;
                            li.querySelector('p.text-xs').textContent = c.created_at_label + (c.note ? ' · ' + c.note : '');
                            li.querySelector('p.text-indigo-600').textContent = window.__FMT(c.amount);
                            cl.insertBefore(li, cl.firstChild);
                        })
                        .fail(function (xhr) {
                            var msg = @json(__('Could not save.'));
                            if (xhr.responseJSON && xhr.responseJSON.errors) msg = Object.values(xhr.responseJSON.errors).flat().join(' ');
                            $err.removeClass('hidden').text(msg);
                        });
                });

                $('#form-expense').on('submit', function (e) {
                    e.preventDefault();
                    if (window.normalizeMoneyInputsInForm) window.normalizeMoneyInputsInForm(this);
                    var $err = $('[data-ex-error]');
                    $err.addClass('hidden').text('');
                    $.post(window.__GOAL_EXPENSE_URL, $(this).serialize())
                        .done(function (res) {
                            if (!res.success) return;
                            closeModal('modal-expense');
                            document.getElementById('form-expense').reset();
                            var el = document.getElementById('expenses-list');
                            var ex = res.data;
                            var li = document.createElement('li');
                            li.className = 'flex flex-wrap items-center justify-between gap-2 py-3';
                            li.innerHTML = '<div><p class="font-medium text-slate-800"></p><p class="text-xs text-slate-500"></p></div><p class="font-semibold text-slate-900"></p>';
                            li.querySelector('p.font-medium').textContent = ex.description;
                            li.querySelector('p.text-xs').textContent = @json(__('Paid by')) + ' ' + ex.paid_by_name;
                            li.querySelector('p.text-slate-900').textContent = window.__FMT(ex.amount);
                            el.insertBefore(li, el.firstChild);
                        })
                        .fail(function (xhr) {
                            var msg = @json(__('Could not save.'));
                            if (xhr.responseJSON && xhr.responseJSON.errors) msg = Object.values(xhr.responseJSON.errors).flat().join(' ');
                            $err.removeClass('hidden').text(msg);
                        });
                });

            });
        </script>
    @endpush
</x-app-layout>
