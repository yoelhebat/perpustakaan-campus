@php
    $navLinks = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Katalog Buku', 'route' => 'books.index', 'active' => request()->routeIs('books.*')],
        ['label' => 'Usulan Buku', 'route' => 'book-requests.create', 'active' => request()->routeIs('book-requests.*')],
    ];
@endphp

<header x-data="{ open: false }" class="bg-primary text-on-primary sticky top-0 z-30 border-b border-primary-dark">
    <div class="max-w-7xl mx-auto px-4 md:px-6 h-16 flex items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 min-h-[44px] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent rounded">
            <span class="w-8 h-8 md:w-9 md:h-9 rounded bg-accent text-on-accent flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">local_library</span>
            </span>
            <span class="font-headline font-semibold text-base md:text-lg text-on-primary truncate">Perpustakaan Kampus</span>
        </a>

        <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-6">
            @foreach ($navLinks as $link)
                <a
                    href="{{ route($link['route']) }}"
                    @class([
                        'font-label font-semibold text-sm py-1 transition-colors duration-150',
                        'text-accent border-b-2 border-accent' => $link['active'],
                        'text-on-primary hover:text-accent' => ! $link['active'],
                    ])
                >{{ $link['label'] }}</a>
            @endforeach
        </nav>

        <div class="hidden md:flex items-center gap-3">
            @if (Route::has('login'))
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 whitespace-nowrap shrink-0 bg-accent hover:bg-accent-container text-on-accent px-4 py-2 rounded-lg font-semibold text-sm transition-colors duration-150">
                    Login Admin
                </a>
            @endif
        </div>

        <button
            type="button"
            x-on:click="open = !open"
            x-bind:aria-expanded="open.toString()"
            aria-label="Buka menu navigasi"
            aria-controls="mobile-drawer"
            class="md:hidden inline-flex items-center justify-center w-11 h-11 min-w-[44px] min-h-[44px] rounded-lg bg-primary-dark text-on-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent shrink-0"
        >
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true" x-show="!open">menu</span>
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true" x-show="open" x-cloak>close</span>
        </button>
    </div>

    <nav
        id="mobile-drawer"
        x-show="open"
        x-cloak
        x-transition
        aria-label="Menu navigasi mobile"
        class="md:hidden bg-primary-dark border-t border-primary px-4 py-4 flex flex-col gap-2"
    >
        @foreach ($navLinks as $link)
            <a
                href="{{ route($link['route']) }}"
                x-on:click="open = false"
                @class([
                    'px-3 py-2.5 min-h-[44px] flex items-center rounded-lg font-semibold text-sm',
                    'bg-primary text-accent' => $link['active'],
                    'text-on-primary hover:bg-primary' => ! $link['active'],
                ])
            >{{ $link['label'] }}</a>
        @endforeach

        @if (Route::has('login'))
            <a href="{{ route('login') }}" class="mt-2 min-h-[44px] inline-flex items-center justify-center bg-accent hover:bg-accent-container text-on-accent px-4 py-2.5 rounded-lg font-semibold text-sm">
                Login Admin
            </a>
        @endif
    </nav>
</header>
