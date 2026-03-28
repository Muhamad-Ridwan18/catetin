<div id="modal-goal" class="fixed inset-0 z-[60] hidden" role="dialog" aria-modal="true">
    <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" data-close="modal-goal"></div>
    <div class="relative z-10 flex min-h-full items-center justify-center p-4">
        <div class="w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl ring-1 ring-rose-100/80">
            <div class="mb-4 flex items-start justify-between gap-4">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Goal baru</h3>
                    <p class="mt-1 text-sm text-slate-600">Pribadi hanya untuk kamu. Bareng pasangan pakai pasangan yang sudah dihubungkan di menu <strong>Pasangan</strong>.</p>
                </div>
                <button type="button" class="rounded-xl p-1 text-slate-400 hover:bg-rose-50 hover:text-slate-600" data-close="modal-goal" aria-label="{{ __('Close') }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <form id="form-goal" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600">Nama goal</label>
                    <input type="text" name="name" required maxlength="120"
                        class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50/50 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Misal: Liburan bareng">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600">Target (rupiah)</label>
                    <input type="text" name="target_amount" required inputmode="decimal" autocomplete="off"
                        class="js-money-input mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50/50 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="mis. 10.000.000">
                    <p class="mt-1 text-[11px] text-slate-500">Titik pemisah ribuan; koma untuk desimal jika perlu.</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600">Deadline <span class="font-normal text-slate-400">(opsional)</span></label>
                    <input type="date" name="deadline"
                        class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50/50 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600">Tipe</label>
                    <select name="type" id="goal-type-select" class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50/50 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="personal">Pribadi</option>
                        <option value="shared" @if(!($hasPartner ?? false)) disabled @endif>Bareng pasangan</option>
                    </select>
                </div>
                <div id="goal-shared-hint" class="hidden rounded-2xl border border-indigo-100 bg-indigo-50/80 px-3 py-2.5 text-xs leading-relaxed text-indigo-900">
                    Pasanganmu otomatis ikut di goal ini — tidak perlu ketik email lagi.
                </div>
                @if (!($hasPartner ?? false))
                    <p class="rounded-2xl border border-amber-100 bg-amber-50 px-3 py-2.5 text-xs text-amber-900">
                        Untuk goal bareng, hubungkan dulu pasangan di
                        <a href="{{ route('partner.edit') }}" class="font-semibold text-amber-950 underline">Pasangan</a>.
                    </p>
                @endif
                <p class="hidden text-sm text-red-600" data-goal-error></p>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" class="rounded-xl px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100" data-close="modal-goal">Batal</button>
                    <button type="submit" class="rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 hover:from-indigo-500 hover:to-violet-500">Buat</button>
                </div>
            </form>
        </div>
    </div>
</div>
