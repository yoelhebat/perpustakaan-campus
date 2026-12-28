@props(['title' => 'Panel Admin'])

@php
    $navItems = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'dashboard', 'active' => request()->routeIs('admin.dashboard')],
        ['label' => 'Kelola Buku', 'route' => 'admin.books.index', 'icon' => 'menu_book', 'active' => request()->routeIs('admin.books.*')],
        ['label' => 'Usulan Buku', 'route' => 'admin.book-requests.index', 'icon' => 'inbox', 'active' => request()->routeIs('admin.book-requests.*')],
        ['label' => 'Berita', 'route' => 'admin.news.index', 'icon' => 'article', 'active' => request()->routeIs('admin.news.*')],
        ['label' => 'Pengumuman', 'route' => 'admin.announcements.index', 'icon' => 'campaign', 'active' => request()->routeIs('admin.announcements.*')],
        ['label' => 'Program Studi', 'route' => 'admin.study-programs.index', 'icon' => 'school', 'active' => request()->routeIs('admin.study-programs.*')],
        ['label' => 'Fasilitas', 'route' => 'admin.facilities.index', 'icon' => 'meeting_room', 'active' => request()->routeIs('admin.facilities.*')],
        ['label' => 'Pengaturan Beranda', 'route' => 'admin.settings.edit', 'icon' => 'settings', 'active' => request()->routeIs('admin.settings.*')],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} — Admin Portal Perpustakaan Kampus</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-on-background font-body antialiased min-h-screen flex flex-col lg:flex-row overflow-x-hidden">
    {{-- Desktop Sidebar --}}
    <aside class="hidden lg:flex w-64 min-h-screen bg-primary text-on-primary flex-col justify-between shrink-0 border-r border-primary-dark">
        <div class="p-6 flex flex-col gap-7">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent">
                <span class="w-9 h-9 rounded-lg bg-accent text-on-accent flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">local_library</span>
                </span>
                <div class="flex flex-col min-w-0">
                    <span class="font-headline font-semibold text-base text-on-primary truncate">Admin Pustaka</span>
                    <span class="text-xs text-primary-container truncate">Portal Kampus</span>
                </div>
            </a>

            <nav aria-label="Navigasi admin" class="flex flex-col gap-1">
                @foreach ($navItems as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        @class([
                            'flex items-center gap-3 px-3.5 py-2.5 rounded-lg font-semibold text-sm transition-colors duration-150',
                            'bg-primary-dark text-accent' => $item['active'],
                            'text-on-primary hover:bg-primary-dark' => ! $item['active'],
                        ])
                    >
                        <span class="material-symbols-outlined text-[19px] shrink-0" aria-hidden="true">{{ $item['icon'] }}</span>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="p-6 border-t border-primary-dark flex flex-col gap-2">
            <a href="{{ route('home') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-lg text-primary-container hover:text-on-primary hover:bg-primary-dark font-semibold text-xs transition-colors">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_new</span>
                <span>Lihat Portal Publik</span>
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3.5 py-2 rounded-lg text-primary-container hover:text-on-primary hover:bg-primary-dark font-semibold text-xs transition-colors">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Mobile Navbar with Alpine.js Hamburger Drawer --}}
    <header x-data="{ open: false }" class="lg:hidden bg-primary text-on-primary sticky top-0 z-30 border-b border-primary-dark">
        <div class="px-4 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 min-h-[44px]">
                <span class="w-8 h-8 rounded-lg bg-accent text-on-accent flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">local_library</span>
                </span>
                <span class="font-headline font-semibold text-base text-on-primary">Admin Pustaka</span>
            </a>
            <button
                type="button"
                x-on:click="open = !open"
                x-bind:aria-expanded="open.toString()"
                aria-label="Buka menu admin"
                aria-controls="admin-mobile-drawer"
                class="inline-flex items-center justify-center w-11 h-11 min-w-[44px] min-h-[44px] rounded-lg bg-primary-dark text-on-primary shrink-0"
            >
                <span class="material-symbols-outlined text-[22px]" aria-hidden="true" x-show="!open">menu</span>
                <span class="material-symbols-outlined text-[22px]" aria-hidden="true" x-show="open" x-cloak>close</span>
            </button>
        </div>

        <nav
            id="admin-mobile-drawer"
            x-show="open"
            x-cloak
            x-transition
            aria-label="Navigasi admin mobile"
            class="bg-primary-dark border-t border-primary px-4 py-4 flex flex-col gap-1.5"
        >
            @foreach ($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    @class([
                        'px-3 py-2.5 min-h-[44px] flex items-center gap-3 rounded-lg font-semibold text-sm',
                        'bg-primary text-accent' => $item['active'],
                        'text-on-primary hover:bg-primary' => ! $item['active'],
                    ])
                >
                    <span class="material-symbols-outlined text-[19px]" aria-hidden="true">{{ $item['icon'] }}</span>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach

            <div class="mt-2 pt-2 border-t border-primary flex flex-col gap-1.5">
                <a href="{{ route('home') }}" class="px-3 py-2.5 min-h-[44px] flex items-center gap-3 rounded-lg text-primary-container font-semibold text-sm">
                    <span class="material-symbols-outlined text-[19px]" aria-hidden="true">open_in_new</span>
                    <span>Lihat Portal Publik</span>
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full px-3 py-2.5 min-h-[44px] flex items-center gap-3 rounded-lg border border-primary text-primary-container font-semibold text-sm">
                        <span class="material-symbols-outlined text-[19px]" aria-hidden="true">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </nav>
    </header>

    {{-- Main Area --}}
    <div class="flex-1 flex flex-col min-h-0 lg:min-h-screen min-w-0">
        <header class="hidden lg:flex bg-surface-container-lowest border-b border-outline-variant px-8 py-4 items-center justify-between gap-4">
            <h1 class="font-headline font-semibold text-lg text-on-surface">{{ $title }}</h1>
            <span class="text-sm text-on-surface-variant">{{ auth()->user()?->name }} • Admin</span>
        </header>

        <main class="flex-1 p-4 md:p-6 lg:p-8 flex flex-col gap-6 min-w-0">
            <h1 class="lg:hidden font-headline font-bold text-2xl text-on-surface">{{ $title }}</h1>

            <x-flash-message />

            {{ $slot }}
        </main>
    </div>
</body>
</html>
