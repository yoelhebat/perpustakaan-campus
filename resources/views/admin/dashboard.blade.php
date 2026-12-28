<x-layouts.admin title="Dashboard Ringkasan">
    {{-- Ringkasan Jumlah Buku & Usulan --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 lg:gap-5">
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4 lg:p-5 flex lg:flex-col items-center lg:items-start justify-between gap-2">
            <span class="font-semibold text-xs text-on-surface-variant">Total Judul Buku</span>
            <span class="font-headline font-bold text-2xl lg:text-[32px] lg:leading-[40px] text-primary tabular-nums">{{ number_format($totalBooks, 0, ',', '.') }}</span>
            <a href="{{ route('admin.books.index') }}" class="hidden lg:inline text-xs font-semibold text-primary hover:underline">Kelola Buku</a>
        </div>

        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4 lg:p-5 flex lg:flex-col items-center lg:items-start justify-between gap-2">
            <span class="font-semibold text-xs text-on-surface-variant">Total Eksemplar</span>
            <span class="font-headline font-bold text-2xl lg:text-[32px] lg:leading-[40px] text-on-surface tabular-nums">{{ number_format($totalCopies, 0, ',', '.') }}</span>
            <span class="hidden lg:inline text-xs text-on-surface-variant">Akumulasi stok koleksi</span>
        </div>

        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4 lg:p-5 flex lg:flex-col items-center lg:items-start justify-between gap-2">
            <span class="font-semibold text-xs text-on-surface-variant">Total Usulan Buku</span>
            <span class="font-headline font-bold text-2xl lg:text-[32px] lg:leading-[40px] text-on-surface tabular-nums">{{ number_format($totalRequests, 0, ',', '.') }}</span>
            <span class="hidden lg:inline text-xs text-on-surface-variant">Seluruh status usulan</span>
        </div>

        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4 lg:p-5 flex lg:flex-col items-center lg:items-start justify-between gap-2">
            <span class="font-semibold text-xs text-on-surface-variant">Menunggu Tinjauan</span>
            <span class="font-headline font-bold text-2xl lg:text-[32px] lg:leading-[40px] text-warning tabular-nums">{{ number_format($pendingCount, 0, ',', '.') }}</span>
            <a href="{{ route('admin.book-requests.index', ['status' => 'menunggu']) }}" class="hidden lg:inline text-xs font-semibold text-primary hover:underline">Tinjau Sekarang</a>
        </div>
    </section>

    {{-- Rincian Status Usulan & Usulan Terbaru --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-6">
        <div class="lg:col-span-5 bg-surface-container-lowest border border-outline-variant rounded-xl p-5 lg:p-6 flex flex-col gap-4">
            <h2 class="font-headline font-semibold text-lg text-on-surface">Status Usulan Buku</h2>
            <div class="flex flex-col gap-3">
                <a href="{{ route('admin.book-requests.index', ['status' => 'menunggu']) }}" class="flex items-center justify-between p-3.5 rounded-lg bg-surface-container-low hover:bg-surface-container transition-colors">
                    <x-status-badge status="menunggu" />
                    <span class="font-semibold text-base text-on-surface tabular-nums">{{ $pendingCount }} usulan</span>
                </a>
                <a href="{{ route('admin.book-requests.index', ['status' => 'disetujui']) }}" class="flex items-center justify-between p-3.5 rounded-lg bg-surface-container-low hover:bg-surface-container transition-colors">
                    <x-status-badge status="disetujui" />
                    <span class="font-semibold text-base text-on-surface tabular-nums">{{ $approvedCount }} usulan</span>
                </a>
                <a href="{{ route('admin.book-requests.index', ['status' => 'ditolak']) }}" class="flex items-center justify-between p-3.5 rounded-lg bg-surface-container-low hover:bg-surface-container transition-colors">
                    <x-status-badge status="ditolak" />
                    <span class="font-semibold text-base text-on-surface tabular-nums">{{ $rejectedCount }} usulan</span>
                </a>
            </div>
        </div>

        <div class="lg:col-span-7 bg-surface-container-lowest border border-outline-variant rounded-xl p-5 lg:p-6 flex flex-col gap-4">
            <div class="flex items-center justify-between gap-2">
                <h2 class="font-headline font-semibold text-lg text-on-surface">Usulan Terbaru Masuk</h2>
                <a href="{{ route('admin.book-requests.index') }}" class="font-semibold text-xs text-primary hover:underline shrink-0">Lihat Semua</a>
            </div>

            @if ($latestRequests->isEmpty())
                <p class="text-sm text-on-surface-variant py-4">Belum ada usulan buku yang masuk.</p>
            @else
                <div class="divide-y divide-outline-variant">
                    @foreach ($latestRequests as $item)
                        <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div class="min-w-0">
                                <p class="font-semibold text-sm md:text-base text-on-surface truncate">{{ $item->title }}</p>
                                <p class="text-xs text-on-surface-variant truncate">
                                    Pengusul: {{ $item->requester_name }}{{ $item->nim ? " ({$item->nim})" : '' }}
                                </p>
                            </div>
                            <x-status-badge :status="$item->status" class="self-start sm:self-auto shrink-0" />
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layouts.admin>
