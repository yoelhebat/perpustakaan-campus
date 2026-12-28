@props(['book' => null, 'categories' => collect()])

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="flex flex-col gap-1.5 md:col-span-2">
        <label for="title" class="font-semibold text-xs text-on-surface">Judul Buku <span class="text-error">*</span></label>
        <input id="title" name="title" type="text" required value="{{ old('title', $book?->title) }}" placeholder="Masukkan judul buku" class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="author" class="font-semibold text-xs text-on-surface">Penulis <span class="text-error">*</span></label>
        <input id="author" name="author" type="text" required value="{{ old('author', $book?->author) }}" placeholder="Nama penulis" class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="publisher" class="font-semibold text-xs text-on-surface">Penerbit <span class="text-error">*</span></label>
        <input id="publisher" name="publisher" type="text" required value="{{ old('publisher', $book?->publisher) }}" placeholder="Nama penerbit" class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="year" class="font-semibold text-xs text-on-surface">Tahun Terbit <span class="text-error">*</span></label>
        <input id="year" name="year" type="number" required min="1900" max="{{ now()->year + 1 }}" value="{{ old('year', $book?->year ?? now()->year) }}" class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface tabular-nums focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="stock" class="font-semibold text-xs text-on-surface">Stok <span class="text-error">*</span></label>
        <input id="stock" name="stock" type="number" required min="0" value="{{ old('stock', $book?->stock ?? 0) }}" class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface tabular-nums focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="category" class="font-semibold text-xs text-on-surface">Kategori <span class="text-error">*</span></label>
        <input id="category" name="category" list="book-categories" type="text" required value="{{ old('category', $book?->category) }}" placeholder="Contoh: Ilmu Komputer" class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
        <datalist id="book-categories">
            @foreach ($categories as $category)
                <option value="{{ $category }}"></option>
            @endforeach
        </datalist>
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="isbn" class="font-semibold text-xs text-on-surface">ISBN <span class="text-on-surface-variant font-normal">(opsional, unik)</span></label>
        <input id="isbn" name="isbn" type="text" value="{{ old('isbn', $book?->isbn) }}" placeholder="Contoh: 978-602-441-218-4" class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface tabular-nums focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
    </div>

    <div class="flex flex-col gap-1.5 md:col-span-2">
        <label for="cover_url" class="font-semibold text-xs text-on-surface">URL Sampul <span class="text-on-surface-variant font-normal">(opsional)</span></label>
        <input id="cover_url" name="cover_url" type="text" value="{{ old('cover_url', $book?->cover_url) }}" placeholder="https://... atau /images/..." class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
    </div>

    <div class="flex flex-col gap-1.5 md:col-span-2">
        <label for="description" class="font-semibold text-xs text-on-surface">Deskripsi / Sinopsis</label>
        <textarea id="description" name="description" rows="4" placeholder="Ringkasan isi buku..." class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">{{ old('description', $book?->description) }}</textarea>
    </div>
</div>
