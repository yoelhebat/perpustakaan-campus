<x-layouts.admin title="Kelola Pengumuman">
    <div class="flex items-center justify-between gap-3">
        <p class="text-sm text-on-surface-variant">Pengumuman terbaru akan tampil di beranda.</p>
        <a href="{{ route('admin.announcements.create') }}" class="min-h-[44px] inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-dark text-on-primary px-4 py-2.5 rounded-lg font-semibold text-sm shrink-0">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            <span>Tambah Pengumuman</span>
        </a>
    </div>

    @if ($announcements->isEmpty())
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-8 text-center text-sm text-on-surface-variant">Belum ada pengumuman.</div>
    @else
        <div class="grid grid-cols-1 gap-3 md:hidden">
            @foreach ($announcements as $item)
                <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
                    <div>
                        <h2 class="font-semibold text-base text-on-surface">{{ $item->title }}</h2>
                        <p class="text-xs text-on-surface-variant">{{ $item->published_at?->translatedFormat('d M Y') ?? 'Draf' }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('admin.announcements.edit', $item) }}" class="min-h-[44px] inline-flex items-center justify-center rounded-lg border border-outline-variant text-primary font-semibold text-xs">Ubah</a>
                        <form action="{{ route('admin.announcements.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full min-h-[44px] rounded-lg bg-error-container text-on-error-container font-semibold text-xs">Hapus</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="hidden md:block w-full overflow-x-auto bg-surface-container-lowest border border-outline-variant rounded-xl">
            <table class="w-full text-left border-collapse">
                <thead class="bg-surface-container-low border-b border-outline-variant">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-semibold text-xs text-on-surface-variant">Judul</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-xs text-on-surface-variant">Ringkasan</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-xs text-on-surface-variant">Publikasi</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-xs text-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @foreach ($announcements as $item)
                        <tr class="hover:bg-surface-container-low/50">
                            <td class="px-4 py-3 font-medium text-sm text-on-surface">{{ $item->title }}</td>
                            <td class="px-4 py-3 text-xs text-on-surface-variant max-w-md">{{ \Illuminate\Support\Str::limit($item->body, 90) }}</td>
                            <td class="px-4 py-3 text-xs text-on-surface-variant whitespace-nowrap">{{ $item->published_at?->translatedFormat('d M Y') ?? 'Draf' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.announcements.edit', $item) }}" class="px-2.5 py-1.5 rounded-lg border border-outline-variant text-primary font-semibold text-xs hover:bg-surface-container-low">Ubah</a>
                                    <form action="{{ route('admin.announcements.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini?')">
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

        {{ $announcements->links('components.pagination') }}
    @endif
</x-layouts.admin>
