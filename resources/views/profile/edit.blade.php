<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold tracking-tight text-slate-900">{{ __('Profile') }}</h1>
        <p class="mt-1 text-sm text-slate-600">Data akun dan keamanan</p>
    </x-slot>

    <div class="space-y-4">
        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm ring-1 ring-slate-100">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm ring-1 ring-slate-100">
            @include('profile.partials.update-password-form')
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm ring-1 ring-slate-100">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-app-layout>
