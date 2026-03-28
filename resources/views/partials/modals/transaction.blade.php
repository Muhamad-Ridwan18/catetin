@props(['categories', 'formId' => 'form-transaction'])

<div id="modal-transaction" class="fixed inset-0 z-[60] hidden" role="dialog" aria-modal="true">
    <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" data-close="modal-transaction"></div>
    <div class="relative z-10 flex min-h-full items-center justify-center p-4">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl ring-1 ring-slate-200">
            <div class="mb-4 flex items-start justify-between gap-4">
                <div>
                    <h3 class="text-lg font-semibold text-slate-900">{{ __('Add transaction') }}</h3>
                    <p class="mt-1 text-sm text-slate-500">{{ __('Takes a few seconds.') }}</p>
                </div>
                <button type="button" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600" data-close="modal-transaction" aria-label="{{ __('Close') }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <form id="{{ $formId }}" class="space-y-4">
                <div>
                    <label class="block text-xs font-medium text-slate-600">{{ __('Type') }}</label>
                    <select name="type" class="mt-1 w-full rounded-lg border-slate-200 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="expense">{{ __('Expense') }}</option>
                        <option value="income">{{ __('Income') }}</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">{{ __('Amount') }}</label>
                    <input type="text" name="amount" required inputmode="decimal" autocomplete="off"
                        class="js-money-input mt-1 w-full rounded-lg border-slate-200 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="mis. 1.500.000 atau 50.000,50">
                    <p class="mt-1 text-[11px] text-slate-500">Titik untuk ribuan, koma untuk sen (opsional).</p>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">{{ __('Category') }}</label>
                    <select name="category" class="mt-1 w-full rounded-lg border-slate-200 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach ($categories as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">{{ __('Date') }}</label>
                    <input type="date" name="occurred_at" value="{{ now()->format('Y-m-d') }}" required
                        class="mt-1 w-full rounded-lg border-slate-200 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">{{ __('Note') }} <span class="text-slate-400">({{ __('optional') }})</span></label>
                    <input type="text" name="note" maxlength="500"
                        class="mt-1 w-full rounded-lg border-slate-200 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="{{ __('Short note') }}">
                </div>
                <p class="hidden text-sm text-red-600" data-tx-error></p>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" class="rounded-lg px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50" data-close="modal-transaction">{{ __('Cancel') }}</button>
                    <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-indigo-500">{{ __('Save') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
