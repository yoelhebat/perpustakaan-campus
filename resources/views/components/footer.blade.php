@props(['settings' => []])

@php
    $address = $settings['footer_address'] ?? 'Gedung Perpustakaan Pusat Lt. 1–4, Kampus Terpadu.';
    $hoursWeekday = $settings['footer_hours_weekday'] ?? 'Senin – Jumat: 08.00 – 20.00 WIB';
    $hoursSaturday = $settings['footer_hours_saturday'] ?? 'Sabtu: 09.00 – 15.00 WIB';
    $email = $settings['footer_email'] ?? 'perpustakaan@kampus.ac.id';
@endphp

<footer class="bg-primary-dark text-on-primary border-t border-primary">
    <div class="max-w-7xl mx-auto px-4 md:px-6 py-10 grid grid-cols-1 md:grid-cols-12 gap-8">
        <div class="md:col-span-5 flex flex-col gap-3">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded bg-accent text-on-accent flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">local_library</span>
                </span>
                <span class="font-headline font-semibold text-lg text-on-primary">Perpustakaan Kampus</span>
            </div>
            <p class="text-xs md:text-sm text-primary-container max-w-sm leading-relaxed">
                {{ $address }}
            </p>
        </div>

        <div class="md:col-span-4 flex flex-col gap-1.5">
            <h3 class="font-semibold text-sm md:text-base text-accent md:text-on-primary">Jam Layanan</h3>
            <p class="text-xs md:text-sm text-primary-container tabular-nums">{{ $hoursWeekday }}</p>
            <p class="text-xs md:text-sm text-primary-container tabular-nums">{{ $hoursSaturday }}</p>
        </div>

        <div class="md:col-span-3 flex flex-col gap-2">
            <h3 class="font-semibold text-sm md:text-base text-accent md:text-on-primary">Tautan Cepat</h3>
            <a href="{{ route('books.index') }}" class="text-xs md:text-sm text-primary-container hover:text-accent transition-colors">Katalog Buku</a>
            <a href="{{ route('book-requests.create') }}" class="text-xs md:text-sm text-primary-container hover:text-accent transition-colors">Form Usulan Buku</a>
            @if (Route::has('login'))
                <a href="{{ route('login') }}" class="text-xs md:text-sm text-primary-container hover:text-accent transition-colors">Portal Admin</a>
            @endif
        </div>
    </div>

    <div class="border-t border-primary py-4">
        <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 text-xs text-primary-container">
            <span>© {{ now()->year }} Portal Perpustakaan Kampus. Hak Cipta Dilindungi.</span>
            <span class="break-all">{{ $email }}</span>
        </div>
    </div>
</footer>
