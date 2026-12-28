@if ($paginator->hasPages())
    <nav aria-label="Navigasi halaman katalog" class="flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-outline-variant pt-6">
        <span class="text-sm text-on-surface-variant tabular-nums">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} buku
        </span>

        {{-- Mobile compact pagination --}}
        <div class="flex sm:hidden items-center justify-between w-full gap-2">
            @if ($paginator->onFirstPage())
                <span class="px-3.5 py-2.5 min-h-[44px] inline-flex items-center rounded-lg border border-outline-variant bg-surface-container text-on-surface-variant opacity-60 font-semibold text-xs">Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="px-3.5 py-2.5 min-h-[44px] inline-flex items-center rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface font-semibold text-xs">Sebelumnya</a>
            @endif

            <span class="font-semibold text-xs text-on-surface tabular-nums">Hal. {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="px-3.5 py-2.5 min-h-[44px] inline-flex items-center rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface font-semibold text-xs">Berikutnya</a>
            @else
                <span class="px-3.5 py-2.5 min-h-[44px] inline-flex items-center rounded-lg border border-outline-variant bg-surface-container text-on-surface-variant opacity-60 font-semibold text-xs">Berikutnya</span>
            @endif
        </div>

        {{-- Desktop pagination --}}
        <div class="hidden sm:flex flex-wrap items-center justify-center gap-2">
            @if ($paginator->onFirstPage())
                <span class="px-3.5 py-2 rounded-lg border border-outline-variant bg-surface-container text-on-surface-variant opacity-60 font-semibold text-xs">Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="px-3.5 py-2 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low font-semibold text-xs transition-colors">Sebelumnya</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 py-2 text-xs text-on-surface-variant">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="px-3.5 py-2 rounded-lg bg-primary text-on-primary font-semibold text-xs tabular-nums">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="px-3.5 py-2 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low font-semibold text-xs tabular-nums transition-colors">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="px-3.5 py-2 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low font-semibold text-xs transition-colors">Berikutnya</a>
            @else
                <span class="px-3.5 py-2 rounded-lg border border-outline-variant bg-surface-container text-on-surface-variant opacity-60 font-semibold text-xs">Berikutnya</span>
            @endif
        </div>
    </nav>
@endif
