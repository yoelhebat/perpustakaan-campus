<x-layouts.admin title="Daftar Usulan Buku">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        {{-- Filter Chips --}}
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.book-requests.index') }}" @class([
                'px-3.5 py-2 min-h-[44px] md:min-h-0 inline-flex items-center rounded-full font-semibold text-xs transition-colors',
                'bg-primary text-on-primary' => $activeStatus === '',
                'bg-surface-container-lowest border border-outline-variant text-on-surface-variant hover:bg-surface-container-low' => $activeStatus !== '',
            ])>Semua ({{ $statusCounts['semua'] }})</a>

            <a href="{{ route('admin.book-requests.index', ['status' => 'menunggu']) }}" @class([
                'px-3.5 py-2 min-h-[44px] md:min-h-0 inline-flex items-center rounded-full font-semibold text-xs transition-colors',
                'bg-warning text-on-warning' => $activeStatus === 'menunggu',
                'bg-warning-container text-on-warning-container hover:opacity-90' => $activeStatus !== 'menunggu',
            ])>Menunggu ({{ $statusCounts['menunggu'] }})</a>

            <a href="{{ route('admin.book-requests.index', ['status' => 'disetujui']) }}" @class([
                'px-3.5 py-2 min-h-[44px] md:min-h-0 inline-flex items-center rounded-full font-semibold text-xs transition-colors',
                'bg-success text-on-success' => $activeStatus === 'disetujui',
                'bg-success-container text-on-success-container hover:opacity-90' => $activeStatus !== 'disetujui',
            ])>Disetujui ({{ $statusCounts['disetujui'] }})</a>

            <a href="{{ route('admin.book-requests.index', ['status' => 'ditolak']) }}" @class([
                'px-3.5 py-2 min-h-[44px] md:min-h-0 inline-flex items-center rounded-full font-semibold text-xs transition-colors',
                'bg-error text-on-error' => $activeStatus === 'ditolak',
                'bg-error-container text-on-error-container hover:opacity-90' => $activeStatus !== 'ditolak',
            ])>Ditolak ({{ $statusCounts['ditolak'] }})</a>
        </div>

        <a href="{{ route('admin.book-requests.create') }}" class="min-h-[44px] inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-dark text-on-primary px-4 py-2.5 rounded-lg font-semibold text-sm transition-colors shrink-0">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            <span>Tambah Usulan</span>
        </a>
    </div>

    @if ($bookRequests->isEmpty())
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-8 text-center text-sm text-on-surface-variant">
            Belum ada usulan buku untuk filter ini.
        </div>
    @else
        {{-- Mobile Card List --}}
        <div class="grid grid-cols-1 gap-3 md:hidden">
            @foreach ($bookRequests as $item)
                <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4 flex flex-col gap-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex flex-col gap-0.5 min-w-0">
                            <h2 class="font-semibold text-base text-on-surface leading-snug">{{ $item->title }}</h2>
                            <p class="text-xs text-on-surface-variant">{{ $item->author }}</p>
                            <p class="text-xs text-on-surface-variant tabular-nums">{{ $item->requester_name }}{{ $item->nim ? " • {$item->nim}" : '' }}</p>
                        </div>
                        <x-status-badge :status="$item->status" class="shrink-0" />
                    </div>

                    @if ($item->admin_note)
                        <p class="text-xs bg-surface-container-low rounded-lg px-3 py-2 text-on-surface-variant">
                            <span class="font-semibold">Catatan:</span> {{ $item->admin_note }}
                        </p>
                    @endif

                    @if ($item->status === 'menunggu')
                        <div class="grid grid-cols-2 gap-2">
                            <form action="{{ route('admin.book-requests.update-status', $item) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="disetujui">
                                <button type="submit" class="w-full min-h-[44px] rounded-lg bg-success-container text-on-success-container font-semibold text-xs">Setujui</button>
                            </form>
                            <form action="{{ route('admin.book-requests.update-status', $item) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="ditolak">
                                <button type="submit" class="w-full min-h-[44px] rounded-lg bg-error-container text-on-error-container font-semibold text-xs">Tolak</button>
                            </form>
                        </div>
                    @endif

                    <div class="grid grid-cols-2 gap-2 pt-1 border-t border-outline-variant">
                        <a href="{{ route('admin.book-requests.edit', $item) }}" class="min-h-[44px] inline-flex items-center justify-center rounded-lg border border-outline-variant text-primary font-semibold text-xs">Ubah / Catatan</a>
                        <form action="{{ route('admin.book-requests.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus usulan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full min-h-[44px] rounded-lg bg-error-container text-on-error-container font-semibold text-xs">Hapus</button>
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
                        <th scope="col" class="px-4 py-3 font-semibold text-xs text-on-surface-variant">Pengusul</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-xs text-on-surface-variant">Judul & Penulis Usulan</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-xs text-on-surface-variant">Tanggal</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-xs text-on-surface-variant">Status</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-xs text-on-surface-variant">Catatan</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-xs text-on-surface-variant text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @foreach ($bookRequests as $item)
                        <tr class="hover:bg-surface-container-low/50">
                            <td class="px-4 py-3">
                                <p class="font-medium text-sm text-on-surface">{{ $item->requester_name }}</p>
                                <p class="text-xs text-on-surface-variant tabular-nums">{{ $item->nim ? "NIM: {$item->nim}" : $item->email }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-medium text-sm text-on-surface">{{ $item->title }}</p>
                                <p class="text-xs text-on-surface-variant">{{ $item->author }}</p>
                            </td>
                            <td class="px-4 py-3 text-xs text-on-surface-variant tabular-nums whitespace-nowrap">
                                {{ $item->created_at?->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-4 py-3"><x-status-badge :status="$item->status" /></td>
                            <td class="px-4 py-3 text-xs text-on-surface-variant max-w-xs">{{ $item->admin_note ?: '—' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-1.5 flex-wrap">
                                    @if ($item->status === 'menunggu')
                                        <form action="{{ route('admin.book-requests.update-status', $item) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="disetujui">
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-success text-on-success font-semibold text-xs hover:opacity-90">Setujui</button>
                                        </form>
                                        <form action="{{ route('admin.book-requests.update-status', $item) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="ditolak">
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-error-container text-on-error-container font-semibold text-xs hover:opacity-90">Tolak</button>
                                        </form>
                                    @endif
                                    <a href="{{ route('admin.book-requests.edit', $item) }}" class="px-2.5 py-1.5 rounded-lg border border-outline-variant text-primary font-semibold text-xs hover:bg-surface-container-low">Ubah</a>
                                    <form action="{{ route('admin.book-requests.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus usulan ini?')">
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

        {{ $bookRequests->links('components.pagination') }}
    @endif
</x-layouts.admin>
