<x-layouts.public title="Katalog Buku">
    <div class="max-w-7xl w-full mx-auto px-4 md:px-6 py-6 md:py-10 flex flex-col gap-6 md:gap-8">
        {{-- Header Katalog & Form Pencarian --}}
        <div class="flex flex-col gap-4">
            <h1 class="font-headline font-bold text-2xl md:text-[32px] md:leading-[40px] text-on-surface">
                Katalog Koleksi Buku
            </h1>

            <form action="{{ route('books.index') }}" method="GET" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4 flex flex-col md:flex-row items-stretch md:items-center gap-3 md:gap-4">
                <div class="relative flex-1 flex items-center">
                    <span class="material-symbols-outlined absolute left-3 text-on-surface-variant pointer-events-none" aria-hidden="true">search</span>
                    <label for="catalog-search" class="sr-only">Cari judul buku, penulis, atau ISBN</label>
                    <input
                        id="catalog-search"
                        name="q"
                        type="search"
                        value="{{ $search }}"
                        placeholder="Cari judul buku, penulis, atau ISBN..."
                        class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface-container-lowest pl-10 pr-4 py-2.5 text-sm md:text-base text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                    >
                </div>

                <div class="flex items-center gap-2">
                    <label for="category-filter" class="font-semibold text-xs text-on-surface-variant shrink-0">Kategori:</label>
                    <select
                        id="category-filter"
                        name="kategori"
                        class="flex-1 md:flex-none min-h-[44px] rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                    >
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" @selected($selectedCategory === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="min-h-[44px] inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-dark text-on-primary px-5 py-2.5 rounded-lg font-semibold text-sm transition-colors duration-150 shrink-0">
                    Terapkan
                </button>
            </form>

            {{-- Filter Chips --}}
            <div class="flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('books.index', $search !== '' ? ['q' => $search] : []) }}"
                    @class([
                        'px-3.5 py-2 min-h-[44px] md:min-h-0 inline-flex items-center rounded-full font-semibold text-xs transition-colors',
                        'bg-primary text-on-primary' => $selectedCategory === '',
                        'bg-surface-container-lowest border border-outline-variant text-on-surface-variant hover:bg-surface-container-low' => $selectedCategory !== '',
                    ])
                >Semua ({{ $totalBooks }})</a>

                @foreach ($categories as $category)
                    @php
                        $chipParams = array_filter(['q' => $search, 'kategori' => $category], fn ($v) => $v !== '');
                    @endphp
                    <a
                        href="{{ route('books.index', $chipParams) }}"
                        @class([
                            'px-3.5 py-2 min-h-[44px] md:min-h-0 inline-flex items-center rounded-full font-semibold text-xs transition-colors',
                            'bg-primary text-on-primary' => $selectedCategory === $category,
                            'bg-surface-container-lowest border border-outline-variant text-on-surface-variant hover:bg-surface-container-low' => $selectedCategory !== $category,
                        ])
                    >{{ $category }}</a>
                @endforeach
            </div>
        </div>

        @if ($books->isEmpty())
            {{-- Empty State --}}
            <section aria-live="polite" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 md:p-10 flex flex-col items-center justify-center text-center gap-4">
                <span class="w-12 h-12 md:w-14 md:h-14 rounded-full bg-surface-container-low text-on-surface-variant flex items-center justify-center">
                    <span class="material-symbols-outlined text-2xl" aria-hidden="true">search_off</span>
                </span>
                <div class="flex flex-col gap-1 max-w-md">
                    <h2 class="font-headline font-semibold text-lg text-on-surface">Buku tidak ditemukan</h2>
                    <p class="text-sm text-on-surface-variant leading-relaxed">
                        Tidak ada koleksi yang sesuai dengan kata kunci atau kategori yang dipilih. Coba kata kunci lain atau ajukan pengadaan buku baru.
                    </p>
                </div>
                <div class="w-full sm:w-auto flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-2.5 pt-1">
                    <a href="{{ route('books.index') }}" class="min-h-[44px] inline-flex items-center justify-center bg-primary hover:bg-primary-dark text-on-primary px-5 py-2.5 rounded-lg font-semibold text-sm transition-colors">
                        Tampilkan Semua Buku
                    </a>
                    <a href="{{ route('book-requests.create') }}" class="min-h-[44px] inline-flex items-center justify-center bg-accent hover:bg-accent-container text-on-accent px-5 py-2.5 rounded-lg font-semibold text-sm transition-colors">
                        Usulkan Buku Baru
                    </a>
                </div>
            </section>
        @else
            {{-- Grid Kartu Buku --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6 items-stretch">
                @foreach ($books as $book)
                    <x-book-card :book="$book" :alt-tone="$loop->even" />
                @endforeach
            </div>

            {{ $books->links('components.pagination') }}
        @endif
    </div>
</x-layouts.public>
