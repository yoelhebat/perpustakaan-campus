<x-layouts.admin title="Pengaturan Beranda">
    <form action="{{ route('admin.settings.update') }}" method="POST" class="max-w-4xl flex flex-col gap-6">
        @csrf
        @method('PUT')

        {{-- Hero --}}
        <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 md:p-6 flex flex-col gap-4">
            <h2 class="font-headline font-semibold text-lg text-on-surface border-b border-outline-variant pb-3">Bagian Hero</h2>

            <div class="flex flex-col gap-1.5">
                <label for="hero_title" class="font-semibold text-xs text-on-surface">Judul Hero <span class="text-error">*</span></label>
                <input id="hero_title" name="hero_title" type="text" required value="{{ old('hero_title', $settings['hero_title'] ?? '') }}" class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="hero_subtitle" class="font-semibold text-xs text-on-surface">Subjudul Hero <span class="text-error">*</span></label>
                <textarea id="hero_subtitle" name="hero_subtitle" rows="2" required class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">{{ old('hero_subtitle', $settings['hero_subtitle'] ?? '') }}</textarea>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="hero_image_url" class="font-semibold text-xs text-on-surface">URL Gambar Hero <span class="text-on-surface-variant font-normal">(opsional)</span></label>
                <input id="hero_image_url" name="hero_image_url" type="text" value="{{ old('hero_image_url', $settings['hero_image_url'] ?? '') }}" placeholder="https://... atau /images/..." class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
            </div>
        </section>

        {{-- Sambutan Kepala Perpustakaan --}}
        <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 md:p-6 flex flex-col gap-4">
            <h2 class="font-headline font-semibold text-lg text-on-surface border-b border-outline-variant pb-3">Sambutan Kepala Perpustakaan</h2>

            <div class="flex flex-col gap-1.5">
                <label for="head_greeting_title" class="font-semibold text-xs text-on-surface">Judul Sambutan <span class="text-error">*</span></label>
                <input id="head_greeting_title" name="head_greeting_title" type="text" required value="{{ old('head_greeting_title', $settings['head_greeting_title'] ?? '') }}" class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="head_greeting_body" class="font-semibold text-xs text-on-surface">Isi Sambutan <span class="text-error">*</span></label>
                <textarea id="head_greeting_body" name="head_greeting_body" rows="4" required class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">{{ old('head_greeting_body', $settings['head_greeting_body'] ?? '') }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label for="head_name" class="font-semibold text-xs text-on-surface">Nama Kepala Perpustakaan <span class="text-error">*</span></label>
                    <input id="head_name" name="head_name" type="text" required value="{{ old('head_name', $settings['head_name'] ?? '') }}" class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="head_role" class="font-semibold text-xs text-on-surface">Jabatan <span class="text-error">*</span></label>
                    <input id="head_role" name="head_role" type="text" required value="{{ old('head_role', $settings['head_role'] ?? '') }}" class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="head_photo_url" class="font-semibold text-xs text-on-surface">URL Foto <span class="text-on-surface-variant font-normal">(opsional)</span></label>
                <input id="head_photo_url" name="head_photo_url" type="text" value="{{ old('head_photo_url', $settings['head_photo_url'] ?? '') }}" placeholder="https://... atau /images/..." class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
            </div>
        </section>

        {{-- Visi & Misi --}}
        <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 md:p-6 flex flex-col gap-4">
            <h2 class="font-headline font-semibold text-lg text-on-surface border-b border-outline-variant pb-3">Visi & Misi</h2>

            <div class="flex flex-col gap-1.5">
                <label for="vision_title" class="font-semibold text-xs text-on-surface">Judul Visi <span class="text-error">*</span></label>
                <input id="vision_title" name="vision_title" type="text" required value="{{ old('vision_title', $settings['vision_title'] ?? '') }}" class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="vision_body" class="font-semibold text-xs text-on-surface">Isi Visi <span class="text-error">*</span></label>
                <textarea id="vision_body" name="vision_body" rows="3" required class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">{{ old('vision_body', $settings['vision_body'] ?? '') }}</textarea>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="mission_items" class="font-semibold text-xs text-on-surface">Poin Misi <span class="text-on-surface-variant font-normal">(satu poin per baris)</span> <span class="text-error">*</span></label>
                <textarea id="mission_items" name="mission_items" rows="5" required class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">{{ old('mission_items', $settings['mission_items'] ?? '') }}</textarea>
            </div>
        </section>

        <div class="flex justify-end">
            <button type="submit" class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center bg-primary hover:bg-primary-dark text-on-primary px-6 py-2.5 rounded-lg font-semibold text-sm transition-colors">
                Simpan Pengaturan
            </button>
        </div>
    </form>
</x-layouts.admin>
