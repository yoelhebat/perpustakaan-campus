@php
    $resolveUrl = function (?string $url): ?string {
        if (! $url) {
            return null;
        }
        if (str_starts_with($url, '/')) {
            return asset(ltrim($url, '/'));
        }
        if (str_starts_with($url, 'https://') || str_starts_with($url, 'http://')) {
            return $url;
        }
        return null;
    };

    $heroImage = $resolveUrl($siteSettings['hero_image_url'] ?? '/images/hero-ruang-baca.jpg');
    $headPhoto = $resolveUrl($siteSettings['head_photo_url'] ?? '/images/kepala-perpustakaan.jpg');
    $facilityIcons = ['menu_book', 'groups', 'computer', 'wifi', 'local_library', 'science'];
@endphp

<x-layouts.public title="Beranda" :site-settings="$siteSettings">
    {{-- Hero dengan Kotak Pencarian Buku --}}
    <section class="relative bg-primary text-on-primary overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 md:px-6 py-8 lg:py-14 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
            @if ($heroImage)
                <div class="lg:col-span-5 lg:order-2">
                    <img src="{{ $heroImage }}" alt="Suasana ruang baca modern Perpustakaan Kampus" class="w-full h-44 sm:h-64 lg:h-80 object-cover rounded-xl border border-primary-dark">
                </div>
            @endif

            <div class="{{ $heroImage ? 'lg:col-span-7 lg:order-1' : 'lg:col-span-12' }} flex flex-col gap-5 lg:gap-6">
                <h1 class="font-display font-bold text-[30px] leading-[38px] lg:text-[44px] lg:leading-[52px] tracking-[-0.25px] lg:tracking-[-0.5px] text-on-primary text-balance">
                    {{ $siteSettings['hero_title'] ?? 'Temukan Sumber Ilmu & Referensi Akademik Terpercaya' }}
                </h1>
                <p class="text-sm lg:text-base text-primary-container max-w-prose leading-relaxed">
                    {{ $siteSettings['hero_subtitle'] ?? 'Jelajahi koleksi buku cetak, skripsi, dan jurnal ilmiah untuk mendukung perkuliahan.' }}
                </p>

                <form action="{{ route('books.index') }}" method="GET" class="bg-surface-container-lowest p-2 rounded-xl flex flex-col sm:flex-row items-stretch sm:items-center gap-2 max-w-2xl border border-outline-variant">
                    <label for="hero-search" class="sr-only">Cari judul buku, penulis, atau ISBN</label>
                    <div class="flex items-center flex-1 gap-2 px-2">
                        <span class="material-symbols-outlined text-on-surface-variant shrink-0" aria-hidden="true">search</span>
                        <input
                            id="hero-search"
                            name="q"
                            type="search"
                            placeholder="Cari judul buku, penulis, atau ISBN..."
                            class="flex-1 w-full min-h-[44px] border-0 bg-transparent text-sm md:text-base text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:ring-0"
                        >
                    </div>
                    <button type="submit" class="min-h-[44px] inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-dark text-on-primary px-5 py-2.5 rounded-lg font-semibold text-sm transition-colors duration-150 shrink-0">
                        Cari Buku
                    </button>
                </form>

                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('book-requests.create') }}" class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-2 whitespace-nowrap bg-accent hover:bg-accent-container text-on-accent px-5 py-2.5 rounded-lg font-semibold text-sm transition-colors duration-150">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">post_add</span>
                        <span>Usulkan Buku</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Sambutan Kepala Perpustakaan --}}
    <section class="max-w-7xl mx-auto px-4 md:px-6 py-8 lg:py-12">
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 lg:p-8 grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-8 items-center">
            @if ($headPhoto)
                <div class="lg:col-span-3 flex items-center gap-4 lg:block">
                    <img src="{{ $headPhoto }}" alt="{{ $siteSettings['head_name'] ?? 'Kepala Perpustakaan' }}" class="w-16 h-16 lg:w-full lg:h-auto lg:max-w-xs aspect-square object-cover rounded-xl border border-outline-variant shrink-0">
                    <div class="flex flex-col lg:hidden">
                        <h2 class="font-headline font-semibold text-lg text-on-surface leading-snug">{{ $siteSettings['head_greeting_title'] ?? 'Sambutan Kepala Perpustakaan' }}</h2>
                        <span class="text-xs text-on-surface-variant">{{ $siteSettings['head_name'] ?? 'Kepala UPT Perpustakaan' }}</span>
                    </div>
                </div>
            @endif

            <div class="{{ $headPhoto ? 'lg:col-span-9' : 'lg:col-span-12' }} flex flex-col gap-3 lg:gap-4">
                <h2 class="{{ $headPhoto ? 'hidden lg:block' : 'block' }} font-headline font-semibold text-2xl text-on-surface">
                    {{ $siteSettings['head_greeting_title'] ?? 'Sambutan Kepala Perpustakaan' }}
                </h2>
                <p class="text-sm lg:text-base text-on-surface-variant leading-relaxed max-w-prose">
                    {{ $siteSettings['head_greeting_body'] ?? '' }}
                </p>
                <div class="{{ $headPhoto ? 'hidden lg:flex' : 'flex' }} flex-col">
                    <span class="font-semibold text-base text-on-surface">{{ $siteSettings['head_name'] ?? '' }}</span>
                    <span class="text-xs text-on-surface-variant">{{ $siteSettings['head_role'] ?? '' }}</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Berita (3 Kartu) & Pengumuman --}}
    <section class="max-w-7xl mx-auto px-4 md:px-6 pb-8 lg:pb-12 grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-8 flex flex-col gap-5">
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-headline font-semibold text-xl lg:text-2xl text-on-surface">Berita Terkini</h2>
                <a href="{{ route('books.index') }}" class="min-h-[44px] inline-flex items-center font-semibold text-xs lg:text-sm text-primary hover:underline shrink-0">Lihat Koleksi Baru</a>
            </div>

            @if ($news->isEmpty())
                <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 text-sm text-on-surface-variant">
                    Belum ada berita yang dipublikasikan.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 lg:gap-5 items-stretch">
                    @foreach ($news as $item)
                        @php $newsImg = $resolveUrl($item->image_url); @endphp
                        <article class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden flex flex-col h-full">
                            @if ($newsImg)
                                <img src="{{ $newsImg }}" alt="{{ $item->title }}" class="w-full h-36 object-cover">
                            @else
                                <div class="w-full h-36 bg-surface-container flex items-center justify-center text-on-surface-variant">
                                    <span class="material-symbols-outlined text-3xl" aria-hidden="true">article</span>
                                </div>
                            @endif
                            <div class="p-4 flex flex-col gap-1.5 flex-1">
                                @if ($item->published_at)
                                    <time datetime="{{ $item->published_at->toDateString() }}" class="text-xs text-on-surface-variant">
                                        {{ $item->published_at->translatedFormat('d M Y') }}
                                    </time>
                                @endif
                                <h3 class="font-semibold text-base text-on-surface leading-snug">{{ $item->title }}</h3>
                                <p class="text-xs text-on-surface-variant leading-relaxed">{{ \Illuminate\Support\Str::limit($item->body, 110) }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>

        <aside class="lg:col-span-4 flex flex-col gap-5">
            <h2 class="font-headline font-semibold text-xl lg:text-2xl text-on-surface">Pengumuman</h2>

            @if ($announcements->isEmpty())
                <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 text-sm text-on-surface-variant">
                    Belum ada pengumuman aktif.
                </div>
            @else
                <div class="bg-surface-container-lowest border border-outline-variant rounded-xl divide-y divide-outline-variant">
                    @foreach ($announcements as $index => $announcement)
                        <div class="p-4 flex flex-col gap-1">
                            @if ($index === 0)
                                <span class="font-semibold text-xs text-on-accent bg-accent px-2 py-0.5 rounded-full self-start">Terbaru</span>
                            @elseif ($announcement->published_at)
                                <time datetime="{{ $announcement->published_at->toDateString() }}" class="text-xs text-on-surface-variant">
                                    {{ $announcement->published_at->translatedFormat('d M Y') }}
                                </time>
                            @endif
                            <h3 class="font-semibold text-base text-on-surface leading-snug mt-0.5">{{ $announcement->title }}</h3>
                            <p class="text-xs text-on-surface-variant leading-relaxed">{{ $announcement->body }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </aside>
    </section>

    {{-- Visi & Misi --}}
    <section class="bg-surface-container-low border-y border-outline-variant py-8 lg:py-12">
        <div class="max-w-7xl mx-auto px-4 md:px-6 grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-8">
            <div class="lg:col-span-5 bg-primary text-on-primary rounded-xl p-5 lg:p-8 flex flex-col justify-between gap-4">
                <div class="flex flex-col gap-2.5 lg:gap-3">
                    <span class="font-semibold text-xs bg-accent text-on-accent px-2.5 py-1 rounded-full self-start">Visi Kami</span>
                    <h2 class="font-headline font-semibold text-lg lg:text-2xl text-on-primary leading-snug">
                        {{ $siteSettings['vision_title'] ?? 'Pusat Pengetahuan Akademik Unggul & Inklusif' }}
                    </h2>
                    <p class="text-xs lg:text-sm text-primary-container leading-relaxed">
                        {{ $siteSettings['vision_body'] ?? '' }}
                    </p>
                </div>
            </div>

            <div class="lg:col-span-7 bg-surface-container-lowest border border-outline-variant rounded-xl p-5 lg:p-8 flex flex-col gap-4">
                <h2 class="font-headline font-semibold text-lg lg:text-2xl text-on-surface">Misi Perpustakaan</h2>
                <ul class="flex flex-col gap-3 text-xs lg:text-sm text-on-surface-variant leading-relaxed">
                    @foreach ($missions as $mission)
                        <li class="flex items-start gap-2.5 lg:gap-3">
                            <span class="material-symbols-outlined text-primary text-[20px] mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                            <span>{{ $mission }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- Program Studi yang Dilayani --}}
    <section class="max-w-7xl mx-auto px-4 md:px-6 py-8 lg:py-12 flex flex-col gap-5">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-headline font-semibold text-xl lg:text-2xl text-on-surface">Program Studi yang Dilayani</h2>
            <a href="{{ route('books.index') }}" class="font-semibold text-xs lg:text-sm text-primary hover:underline shrink-0">Jelajahi Semua</a>
        </div>

        @if ($studyPrograms->isEmpty())
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 text-sm text-on-surface-variant">
                Data program studi belum tersedia.
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 lg:gap-5 items-stretch">
                @foreach ($studyPrograms as $program)
                    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4 lg:p-5 flex flex-col gap-2">
                        <h3 class="font-semibold text-base text-on-surface">{{ $program->name }}</h3>
                        @if ($program->description)
                            <p class="text-xs lg:text-sm text-on-surface-variant leading-relaxed">{{ $program->description }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Fasilitas Perpustakaan --}}
    <section class="max-w-7xl mx-auto px-4 md:px-6 pb-10 lg:pb-12 flex flex-col gap-5">
        <h2 class="font-headline font-semibold text-xl lg:text-2xl text-on-surface">Fasilitas Perpustakaan</h2>

        @if ($facilities->isEmpty())
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 text-sm text-on-surface-variant">
                Data fasilitas belum tersedia.
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 lg:gap-5 items-stretch">
                @foreach ($facilities as $index => $facility)
                    @php $facilityImg = $resolveUrl($facility->image_url); @endphp
                    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden flex flex-col">
                        @if ($facilityImg)
                            <img src="{{ $facilityImg }}" alt="{{ $facility->name }}" class="w-full h-32 object-cover">
                        @endif
                        <div class="p-4 lg:p-5 flex lg:flex-col items-start gap-3 lg:gap-2">
                            @unless ($facilityImg)
                                <span class="material-symbols-outlined text-primary text-[24px] shrink-0" aria-hidden="true">{{ $facilityIcons[$index % count($facilityIcons)] }}</span>
                            @endunless
                            <div class="flex flex-col gap-0.5 lg:gap-1">
                                <h3 class="font-semibold text-base text-on-surface">{{ $facility->name }}</h3>
                                @if ($facility->description)
                                    <p class="text-xs text-on-surface-variant leading-relaxed">{{ $facility->description }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</x-layouts.public>
