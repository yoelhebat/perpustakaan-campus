@props(['facility' => null])

<div class="flex flex-col gap-4">
    <div class="flex flex-col gap-1.5">
        <label for="name" class="font-semibold text-xs text-on-surface">Nama Fasilitas <span class="text-error">*</span></label>
        <input id="name" name="name" type="text" required value="{{ old('name', $facility?->name) }}" class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="image_url" class="font-semibold text-xs text-on-surface">URL Gambar <span class="text-on-surface-variant font-normal">(opsional)</span></label>
        <input id="image_url" name="image_url" type="text" value="{{ old('image_url', $facility?->image_url) }}" placeholder="https://... atau /images/..." class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="description" class="font-semibold text-xs text-on-surface">Deskripsi <span class="text-on-surface-variant font-normal">(opsional)</span></label>
        <textarea id="description" name="description" rows="4" class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">{{ old('description', $facility?->description) }}</textarea>
    </div>
</div>
