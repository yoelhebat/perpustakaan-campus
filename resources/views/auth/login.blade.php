<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Portal Perpustakaan Kampus</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-on-background font-body antialiased min-h-screen flex flex-col justify-center items-center px-4 py-8 overflow-x-hidden">
    <main class="w-full max-w-md flex flex-col gap-6">
        <div class="flex flex-col items-center gap-3 text-center">
            <span class="w-12 h-12 rounded-xl bg-primary text-accent flex items-center justify-center">
                <span class="material-symbols-outlined text-[26px]" aria-hidden="true">local_library</span>
            </span>
            <div class="flex flex-col gap-1">
                <h1 class="font-headline font-bold text-xl md:text-2xl text-on-surface">Masuk Panel Admin</h1>
                <p class="text-sm text-on-surface-variant">Portal Pengelola Perpustakaan Kampus</p>
            </div>
        </div>

        <x-flash-message />

        <form action="{{ route('login.store') }}" method="POST" novalidate class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 md:p-8 flex flex-col gap-4 md:gap-5">
            @csrf

            <div class="flex flex-col gap-1.5">
                <label for="email" class="font-semibold text-xs text-on-surface">Email Pustakawan</label>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined absolute left-3 text-on-surface-variant text-[18px] pointer-events-none" aria-hidden="true">person</span>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        required
                        autofocus
                        autocomplete="email"
                        value="{{ old('email') }}"
                        placeholder="admin@kampus.ac.id"
                        @class([
                            'w-full min-h-[44px] rounded-lg border bg-surface-container-lowest pl-10 pr-3.5 py-2.5 text-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:ring-2 focus:ring-primary/20',
                            'border-error focus:border-error' => $errors->has('email'),
                            'border-outline-variant focus:border-primary' => ! $errors->has('email'),
                        ])
                    >
                </div>
                @error('email')
                    <p class="text-xs text-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="password" class="font-semibold text-xs text-on-surface">Kata Sandi</label>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined absolute left-3 text-on-surface-variant text-[18px] pointer-events-none" aria-hidden="true">lock</span>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan kata sandi"
                        @class([
                            'w-full min-h-[44px] rounded-lg border bg-surface-container-lowest pl-10 pr-3.5 py-2.5 text-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:ring-2 focus:ring-primary/20',
                            'border-error focus:border-error' => $errors->has('password'),
                            'border-outline-variant focus:border-primary' => ! $errors->has('password'),
                        ])
                    >
                </div>
                @error('password')
                    <p class="text-xs text-error">{{ $message }}</p>
                @enderror
            </div>

            <label class="inline-flex items-center gap-2 cursor-pointer min-h-[44px] md:min-h-0">
                <input type="checkbox" name="remember" value="1" class="rounded border-outline-variant text-primary focus:ring-primary">
                <span class="text-xs text-on-surface-variant">Ingat sesi saya</span>
            </label>

            <button type="submit" class="w-full min-h-[44px] inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-dark text-on-primary px-5 py-3 rounded-lg font-semibold text-sm transition-colors">
                Masuk ke Dashboard
            </button>
        </form>

        <div class="text-center">
            <a href="{{ route('home') }}" class="min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 font-semibold text-xs text-primary hover:underline">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Beranda Portal</span>
            </a>
        </div>
    </main>
</body>
</html>
