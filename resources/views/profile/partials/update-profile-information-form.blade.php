<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div class="flex flex-col items-center gap-4 rounded-xl border border-slate-200 bg-white p-4 sm:flex-row sm:items-start">
            <div class="shrink-0" id="profile-avatar-preview-wrap">
                @include('partials.user-face', ['face' => \App\Models\User::facePayload($user), 'size' => 'xl', 'fit' => 'contain'])
            </div>
            <div class="w-full min-w-0 flex-1 space-y-3">
                <div>
                    <x-input-label for="avatar" value="Foto profil" />
                    <input id="avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                        class="mt-2 block w-full text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">
                    <p class="mt-1 text-xs text-slate-500">JPG, PNG, GIF, atau WebP. Maks. 2 MB. Foto ini dipakai di menu dan di goal bareng pasangan.</p>
                    <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
                </div>
                @if ($user->avatar_path)
                    <div class="flex items-center gap-2">
                        <input type="hidden" name="remove_avatar" value="0">
                        <input id="remove_avatar" name="remove_avatar" type="checkbox" value="1"
                            class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                        <label for="remove_avatar" class="text-sm text-slate-600">Hapus foto profil</label>
                    </div>
                @endif
            </div>
        </div>

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4">
            <div class="flex items-start gap-3">
                <input type="hidden" name="sync_contributions_to_transactions" value="0">
                <input id="sync_contributions_to_transactions" name="sync_contributions_to_transactions" type="checkbox" value="1"
                    class="mt-1 rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                    @checked((string) old('sync_contributions_to_transactions', $user->sync_contributions_to_transactions ? '1' : '0') === '1')>
                <div class="min-w-0">
                    <x-input-label for="sync_contributions_to_transactions" value="Catat kontribusi goal ke transaksi" class="!text-sm font-semibold text-slate-900" />
                    <p class="mt-1 text-xs leading-relaxed text-slate-600">
                        Jika aktif, setiap nominal yang kamu masukkan ke goal otomatis tercatat sebagai pengeluaran dengan kategori &quot;Simpanan goal&quot;, supaya tidak perlu input dua kali.
                    </p>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var input = document.getElementById('avatar');
            var wrap = document.getElementById('profile-avatar-preview-wrap');
            if (!input || !wrap) return;
            var ring = wrap.firstElementChild;
            if (!ring) return;
            var prevUrl = null;
            input.addEventListener('change', function () {
                if (prevUrl) {
                    URL.revokeObjectURL(prevUrl);
                    prevUrl = null;
                }
                var f = input.files && input.files[0];
                if (!f || !/^image\//.test(f.type)) return;
                prevUrl = URL.createObjectURL(f);
                ring.innerHTML = '<img src="' + prevUrl + '" alt="" class="h-full w-full object-contain bg-slate-100">';
            });
        });
    </script>
@endpush
