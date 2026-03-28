@php
    $faces = $faces ?? ['show_love' => false, 'left' => [], 'right' => null];
    $size = $size ?? 'md';
@endphp
<div class="{{ $wrapperClass ?? 'flex items-center justify-center gap-2' }}">
    @include('partials.user-face', ['face' => $faces['left'] ?? [], 'size' => $size])
    @if (! empty($faces['show_love']) && ! empty($faces['right']))
        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-rose-50 text-rose-500 shadow-sm ring-1 ring-rose-100" title="Bareng pasangan" aria-hidden="true">
            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 01-.383-.218 25.18 25.18 0 01-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0112 5.052 5.5 5.5 0 0116.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 01-4.244 3.17l-.022.012-.007.003-.003.001a.75.75 0 01-.686 0l-.003-.001z" />
            </svg>
        </span>
        @include('partials.user-face', ['face' => $faces['right'], 'size' => $size])
    @endif
</div>
