<x-layouts.admin title="Kelola Koleksi Buku">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <form action="{{ route('admin.books.index') }}" method="GET" class="flex-1 flex flex-col sm:flex-row items-stretch sm:items-center gap-2 max-w-2xl">
            <div class="relative flex-1 flex items-center">
                <span class="material-symbols-outlined absolute left-3 text-on-surface-variant text-[18px] pointer-events-none" aria-hidden="true">search</span>
                <label for="admin-book-search" class="sr-only">Cari buku</label>
                <input
                    id="admin-book-search"
                    name="q"
                    type="search"
                    value="{{ $search }}"
                    placeholder="Cari judul, penulis, atau ISBN..."
                    class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface-container-lowest pl-9 pr-3 py-2 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                >
            </div>
            <select
                name="kategori"
                aria-label="Filter kategori"
                class="min-h-[44px] rounded-lg border border-outline-variant bg-surface-container-lowest px-3 py-2 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
            >
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}" @selected($selectedCategory === $category)>{{ $category }}</option>
                @endforeach
            </select>
            <button type="submit" class="min-h-[44px] px-4 py-2 rounded-lg border border-outline-variant bg-surface-container-lowest hover:bg-surface-container-low font-semibold text-sm text-primary shrink-0">
                Filter
            </button>
        </form>

        <a href="{{ route('admin.books.create') }}" class="min-h-[44px] inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-dark text-on-primary px-4 py-2.5 rounded-lg font-semibold text-sm transition-colors shrink-0">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            <span>Tambah Buku</span>
        </a>
    </div>

    @if ($books->isEmpty())
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-8 text-center text-sm text-on-surface-variant">
            Tidak ada data buku yang ditemukan.
        </div>
    @else
        {{-- Mobile Card List --}}
        <div class="grid grid-cols-1 gap-3 md:hidden">
            @foreach ($books as $book)
                <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex flex-col gap-0.5 min-w-0">
                            <h2 class="font-semibold text-base text-on-surface leading-snug">{{ $book->title }}</h2>
                            <p class="text-xs text-on-surface-variant tabular-nums">{{ $book->author }} • {{ $book->year }}</p>
                            <p class="text-xs text-on-surface-variant">{{ $book->category }}</p>
                        </div>
                        <x-stock-badge :stock="$book->stock" class="shrink-0" />
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-1">
                        <a href="{{ route('admin.books.edit', $book) }}" class="min-h-[44px] inline-flex items-center justify-center px-3 py-2 rounded-lg border border-outline-variant text-primary font-semibold text-xs">Ubah</a>
                        <form action="{{ route('admin.books.destroy', $book) }}" method="POST" onsubmit="return confirm('Hapus buku ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full min-h-[44px] inline-flex items-center justify-center px-3 py-2 rounded-lg bg-error-container text-on-error-container font-semibold text-xs">Hapus</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Desktop Table --}}
        <div class="hidden md:block w-full overflow-x-auto bg-surface-container-lowest border border-outline-variant rounded-xl">
            <table class="w-full text-left border-collapse">
                <thead class="bg-surface-container-low border-b border-outline-variant">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-semibold text-xs text-on-surface-variant">Judul Buku</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-xs text-on-surface-variant">Penulis</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-xs text-on-surface-variant">Kategori</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-xs text-on-surface-variant">Tahun</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-xs text-on-surface-variant">Stok</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-xs text-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @foreach ($books as $book)
                        <tr class="hover:bg-surface-container-low/50">
                            <td class="px-4 py-3">
                                <p class="font-medium text-sm text-on-surface">{{ $book->title }}</p>
                                @if ($book->isbn)
                                    <p class="text-xs text-on-surface-variant tabular-nums">ISBN: {{ $book->isbn }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-on-surface-variant">{{ $book->author }}</td>
                            <td class="px-4 py-3 text-sm text-on-surface-variant">{{ $book->category }}</td>
                            <td class="px-4 py-3 text-sm text-on-surface-variant tabular-nums">{{ $book->year }}</td>
                            <td class="px-4 py-3"><x-stock-badge :stock="$book->stock" /></td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.books.edit', $book) }}" class="px-2.5 py-1.5 rounded-lg border border-outline-variant text-primary font-semibold text-xs hover:bg-surface-container-low">Ubah</a>
                                    <form action="{{ route('admin.books.destroy', $book) }}" method="POST" onsubmit="return confirm('Hapus buku ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-error-container text-on-error-container font-semibold text-xs hover:opacity-90">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $books->links('components.pagination') }}
    @endif
</x-layouts.admin>
