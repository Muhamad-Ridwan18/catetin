@php
    $fmt = fn ($v) => 'Rp '.number_format((float) $v, 0, ',', '.');
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4">
            <div>
                <h1 class="text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">Catatan uang</h1>
                <p class="mt-1 text-sm text-slate-600">Pemasukan & pengeluaran kamu bulan ini dan sebelumnya.</p>
            </div>
            <button type="button" data-open="modal-transaction"
                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 hover:from-indigo-500 hover:to-violet-500">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                Tambah transaksi
            </button>
        </div>
    </x-slot>

    <div class="overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-sm ring-1 ring-slate-100/80">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                <thead class="bg-gradient-to-r from-slate-50 to-indigo-50/30 text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">{{ __('Date') }}</th>
                        <th class="px-4 py-3">{{ __('Type') }}</th>
                        <th class="px-4 py-3">{{ __('Category') }}</th>
                        <th class="px-4 py-3">{{ __('Note') }}</th>
                        <th class="px-4 py-3 text-right">{{ __('Amount') }}</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody id="transactions-tbody" class="divide-y divide-slate-100">
                    @foreach ($transactions as $t)
                        @php
                            $cats = config('finance.categories', []);
                            $cat = $cats[$t->category] ?? $t->category;
                        @endphp
                        <tr data-tx-id="{{ $t->id }}">
                            <td class="px-4 py-3 text-slate-600">{{ $t->occurred_at->format('M j, Y') }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $t->type === 'income' ? 'bg-emerald-50 text-emerald-800' : 'bg-rose-50 text-rose-800' }}">{{ $t->type === 'income' ? 'Masuk' : 'Keluar' }}</span>
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $cat }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ \Illuminate\Support\Str::limit($t->note ?? '', 40) }}</td>
                            <td class="px-4 py-3 text-right font-medium text-slate-900">{{ $fmt($t->amount) }}</td>
                            <td class="px-4 py-3 text-right">
                                <button type="button" class="text-xs font-medium text-rose-600 hover:text-rose-500 js-delete-tx" data-url="{{ route('transactions.destroy', $t) }}">{{ __('Delete') }}</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-4 py-3">
            {{ $transactions->links() }}
        </div>
    </div>

    @push('modals')
        @include('partials.modals.transaction', ['categories' => $categories, 'formId' => 'form-page-transaction'])
    @endpush

    @push('scripts')
        <script>
            window.__TX_STORE_URL = @json(route('transactions.store'));
            window.__DASH_SUMMARY_URL = @json(route('dashboard.summary'));
            window.__FMT = function (n) {
                var x = Math.round(parseFloat(n) || 0);
                return 'Rp ' + x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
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

                window.jQuery('#form-page-transaction').on('submit', function (e) {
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
                            window.location.reload();
                        })
                        .fail(function (xhr) {
                            var msg = @json(__('Could not save.'));
                            if (xhr.responseJSON && xhr.responseJSON.errors) {
                                msg = Object.values(xhr.responseJSON.errors).flat().join(' ');
                            }
                            $err.removeClass('hidden').text(msg);
                        });
                });

                document.querySelectorAll('.js-delete-tx').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        if (!confirm(@json(__('Delete this transaction?')))) return;
                        window.jQuery.ajax({
                            url: btn.getAttribute('data-url'),
                            type: 'POST',
                            data: {
                                _token: document.querySelector('meta[name="csrf-token"]').content,
                                _method: 'DELETE',
                            },
                        }).done(function () { btn.closest('tr').remove(); })
                          .fail(function () { alert(@json(__('Something went wrong.'))); });
                    });
                });
            });
        </script>
    @endpush
</x-app-layout>
