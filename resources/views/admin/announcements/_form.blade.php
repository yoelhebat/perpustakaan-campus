@props(['announcement' => null])

<div class="flex flex-col gap-4">
    <div class="flex flex-col gap-1.5">
        <label for="title" class="font-semibold text-xs text-on-surface">Judul Pengumuman <span class="text-error">*</span></label>
        <input id="title" name="title" type="text" required value="{{ old('title', $announcement?->title) }}" class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="published_at" class="font-semibold text-xs text-on-surface">Tanggal Publikasi <span class="text-on-surface-variant font-normal">(kosongkan untuk draf)</span></label>
        <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $announcement?->published_at?->format('Y-m-d\TH:i') ?? now()->format('Y-m-d\TH:i')) }}" class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="body" class="font-semibold text-xs text-on-surface">Isi Pengumuman <span class="text-error">*</span></label>
        <textarea id="body" name="body" rows="5" required class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">{{ old('body', $announcement?->body) }}</textarea>
    </div>
</div>
