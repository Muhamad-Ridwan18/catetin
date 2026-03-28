@php
    $face = $face ?? ['avatar_url' => null, 'initial' => '?', 'name' => ''];
    $size = $size ?? 'md';
    $fit = $fit ?? 'cover';
    $sizeClass = match ($size) {
        'sm' => 'h-8 w-8 text-[10px]',
        'lg' => 'h-14 w-14 text-base',
        'xl' => 'h-36 w-36 text-3xl sm:h-40 sm:w-40',
        default => 'h-11 w-11 text-sm',
    };
    $imgFitClass = $fit === 'contain'
        ? 'object-contain bg-slate-100'
        : 'object-cover';
@endphp
<div class="relative shrink-0 overflow-hidden rounded-full border-2 border-white shadow-md ring-1 ring-slate-100 {{ $sizeClass }}">
    @if (! empty($face['avatar_url']))
        <img src="{{ $face['avatar_url'] }}" alt="{{ $face['name'] ?? '' }}" class="h-full w-full {{ $imgFitClass }}" loading="lazy">
    @else
        <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-indigo-500 to-violet-600 font-bold text-white">
            {{ $face['initial'] ?? '?' }}
        </div>
    @endif
</div>
