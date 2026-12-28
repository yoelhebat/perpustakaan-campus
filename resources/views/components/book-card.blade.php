@props([
    'book',
    'altTone' => false,
])

@php
    $coverBg = $altTone ? 'bg-primary-dark' : 'bg-primary';
    $shortCategory = match ($book->category) {
        'Ilmu Komputer' => 'TI',
        'Metodologi Riset' => 'RISET',
        'Ekonomi & Bisnis' => 'EKON',
        'Ilmu Hukum' => 'HUKUM',
        default => mb_strtoupper(mb_substr($book->category, 0, 5)),
    };
    $hasCover = $book->cover_url && (str_starts_with($book->cover_url, '/') || str_starts_with($book->cover_url, 'https://') || str_starts_with($book->cover_url, 'http://'));
    $coverSrc = $hasCover && str_starts_with($book->cover_url, '/')
        ? asset(ltrim($book->cover_url, '/'))
        : $book->cover_url;
@endphp

<article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4 flex flex-col justify-between gap-4 h-full">
    {{-- Mobile horizontal card layout --}}
    <div class="flex gap-3.5 md:hidden">
        @if ($hasCover)
            <img src="{{ $coverSrc }}" alt="Sampul {{ $book->title }}" class="w-20 h-28 rounded-lg object-cover border border-outline-variant shrink-0">
        @else
            <div class="w-20 h-28 rounded-lg {{ $coverBg }} text-on-primary p-2 flex flex-col justify-end shrink-0">
                <span class="font-medium text-[11px] text-accent">{{ $shortCategory }}</span>
            </div>
        @endif

        <div class="flex flex-col justify-between flex-1 min-w-0">
            <div class="flex flex-col gap-1">
                <h2 class="font-semibold text-base text-on-surface leading-snug line-clamp-2">{{ $book->title }}</h2>
                <p class="text-xs text-on-surface-variant tabular-nums truncate">{{ $book->author }} • {{ $book->year }}</p>
            </div>
            <div class="flex items-center justify-between gap-2 pt-2">
                <x-stock-badge :stock="$book->stock" />
                <a href="{{ route('books.show', $book) }}" class="min-h-[44px] inline-flex items-center px-3 rounded-lg font-semibold text-xs text-primary hover:bg-surface-container-low shrink-0">
                    Detail
                </a>
            </div>
        </div>
    </div>

    {{-- Desktop / tablet vertical card layout --}}
    <div class="hidden md:flex flex-col gap-3 flex-1">
        @if ($hasCover)
            <div class="w-full h-44 rounded-lg overflow-hidden border border-outline-variant bg-surface-container-low">
                <img src="{{ $coverSrc }}" alt="Sampul {{ $book->title }}" class="w-full h-full object-cover">
            </div>
        @else
            <div class="w-full min-h-44 rounded-lg {{ $coverBg }} text-on-primary p-4 flex flex-col justify-between gap-3">
                <span class="font-medium text-xs bg-accent text-on-accent px-2.5 py-0.5 rounded-full self-start">{{ $book->category }}</span>
                <p class="font-semibold text-base text-on-primary leading-snug line-clamp-3">{{ $book->title }}</p>
            </div>
        @endif

        <header class="flex flex-col gap-1">
            <h2 class="font-semibold text-base text-on-surface leading-snug">{{ $book->title }}</h2>
            <p class="text-xs text-on-surface-variant tabular-nums">{{ $book->author }} • {{ $book->year }}</p>
        </header>
    </div>

    <footer class="hidden md:flex items-center justify-between gap-2 pt-3 border-t border-outline-variant">
        <x-stock-badge :stock="$book->stock" />
        <a href="{{ route('books.show', $book) }}" class="font-semibold text-sm text-primary hover:underline whitespace-nowrap">
            Lihat Detail
        </a>
    </footer>
</article>
