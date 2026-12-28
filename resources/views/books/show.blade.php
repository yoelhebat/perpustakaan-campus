@php
    $hasCover = $book->cover_url && (str_starts_with($book->cover_url, '/') || str_starts_with($book->cover_url, 'https://') || str_starts_with($book->cover_url, 'http://'));
    $coverSrc = $hasCover && str_starts_with($book->cover_url, '/')
        ? asset(ltrim($book->cover_url, '/'))
        : $book->cover_url;
@endphp

<x-layouts.public :title="$book->title">
    <div class="max-w-7xl w-full mx-auto px-4 md:px-6 py-6 md:py-10 flex flex-col gap-5 md:gap-6">
        <div>
            <a href="{{ route('books.index') }}" class="min-h-[44px] inline-flex items-center gap-2 font-semibold text-sm text-primary hover:underline">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Katalog Buku</span>
            </a>
        </div>

        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 md:p-8 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
            {{-- Sampul Buku --}}
            <div class="lg:col-span-4">
                @if ($hasCover)
                    <img src="{{ $coverSrc }}" alt="Sampul {{ $book->title }}" class="w-44 mx-auto lg:w-full aspect-[3/4] object-cover rounded-xl border border-outline-variant">
                @else
                    <div class="w-44 mx-auto lg:w-full min-h-56 lg:aspect-[3/4] rounded-xl bg-primary text-on-primary p-4 lg:p-6 flex flex-col justify-between gap-4 border border-primary-dark">
                        <span class="font-semibold text-xs bg-accent text-on-accent px-2.5 py-1 rounded-full self-start">{{ $book->category }}</span>
                        <div class="flex flex-col gap-1.5">
                            <h2 class="font-headline font-semibold text-base lg:text-2xl text-on-primary leading-snug">{{ $book->title }}</h2>
                            <p class="text-xs lg:text-sm text-primary-container">{{ $book->author }}</p>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Informasi Detail --}}
            <div class="lg:col-span-8 flex flex-col gap-5 lg:gap-6">
                <div class="flex flex-col gap-2 border-b border-outline-variant pb-5">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <x-stock-badge :stock="$book->stock" :detailed="true" />
                        <span class="text-xs font-medium text-on-surface-variant bg-surface-container-low px-2.5 py-1 rounded-full">{{ $book->category }}</span>
                    </div>
                    <h1 class="font-headline font-bold text-xl md:text-[32px] md:leading-[40px] text-on-surface">
                        {{ $book->title }}
                    </h1>
                    <p class="text-sm md:text-base text-on-surface-variant">Oleh {{ $book->author }}</p>
                </div>

                <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4 bg-surface-container-low rounded-xl p-4 border border-outline-variant">
                    <div class="flex flex-col gap-1">
                        <dt class="font-semibold text-xs text-on-surface-variant">Tahun Terbit</dt>
                        <dd class="font-semibold text-base text-on-surface tabular-nums">{{ $book->year }}</dd>
                    </div>
                    <div class="flex flex-col gap-1">
                        <dt class="font-semibold text-xs text-on-surface-variant">Penerbit</dt>
                        <dd class="font-semibold text-base text-on-surface">{{ $book->publisher }}</dd>
                    </div>
                    <div class="flex flex-col gap-1">
                        <dt class="font-semibold text-xs text-on-surface-variant">ISBN</dt>
                        <dd class="font-semibold text-base text-on-surface tabular-nums">{{ $book->isbn ?? '—' }}</dd>
                    </div>
                </dl>

                <div class="flex flex-col gap-2">
                    <h2 class="font-semibold text-base md:text-lg text-on-surface">Sinopsis Buku</h2>
                    <p class="text-sm md:text-base text-on-surface-variant leading-relaxed max-w-prose">
                        {{ $book->description ?: 'Sinopsis untuk buku ini belum tersedia.' }}
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-2">
                    <a href="{{ route('books.index') }}" class="min-h-[44px] inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-dark text-on-primary px-6 py-3 rounded-lg font-semibold text-sm transition-colors">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">menu_book</span>
                        <span>Lihat Koleksi Lainnya</span>
                    </a>
                    <a href="{{ route('book-requests.create') }}" class="min-h-[44px] inline-flex items-center justify-center gap-2 bg-surface-container-lowest hover:bg-surface-container-low text-primary border border-outline-variant px-6 py-3 rounded-lg font-semibold text-sm transition-colors">
                        Usulkan Edisi Terbaru
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layouts.public>
