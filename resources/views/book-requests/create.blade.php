<x-layouts.public title="Form Usulan Buku">
    <div class="max-w-4xl w-full mx-auto px-4 md:px-6 py-6 md:py-10 flex flex-col gap-5 md:gap-6">
        <div class="flex flex-col gap-2">
            <h1 class="font-headline font-bold text-2xl md:text-[32px] md:leading-[40px] text-on-surface">
                Form Usulan Pengadaan Buku
            </h1>
            <p class="text-sm md:text-base text-on-surface-variant max-w-prose leading-relaxed">
                Ajukan judul buku referensi yang belum tersedia di perpustakaan. Tim pengadaan akan meninjau usulan Anda secara berkala.
            </p>
        </div>

        @if (session('success'))
            <div role="status" class="bg-success-container border border-success/30 text-on-success-container rounded-xl p-4 flex items-start gap-3">
                <span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                <p class="text-sm font-medium">{{ session('success') }}</p>
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="bg-error-container border border-error/30 text-on-error-container rounded-xl p-4 flex items-start gap-3">
                <span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5" aria-hidden="true">error</span>
                <div class="flex flex-col gap-1">
                    <p class="text-sm font-semibold">Mohon periksa kembali isian formulir Anda:</p>
                    <ul class="list-disc list-inside text-xs md:text-sm space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('book-requests.store') }}" method="POST" novalidate class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 md:p-8 flex flex-col gap-5 md:gap-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                <div class="flex flex-col gap-1.5">
                    <label for="requester_name" class="font-semibold text-xs text-on-surface">
                        Nama Lengkap <span class="text-error">*</span>
                    </label>
                    <input
                        id="requester_name"
                        name="requester_name"
                        type="text"
                        required
                        value="{{ old('requester_name') }}"
                        placeholder="Contoh: Nadia Kusuma"
                        @class([
                            'w-full min-h-[44px] rounded-lg border bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:ring-2 focus:ring-primary/20',
                            'border-error focus:border-error' => $errors->has('requester_name'),
                            'border-outline-variant focus:border-primary' => ! $errors->has('requester_name'),
                        ])
                    >
                    @error('requester_name')
                        <p class="text-xs text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="nim" class="font-semibold text-xs text-on-surface">
                        NIM <span class="text-on-surface-variant font-normal">(opsional)</span>
                    </label>
                    <input
                        id="nim"
                        name="nim"
                        type="text"
                        value="{{ old('nim') }}"
                        placeholder="Contoh: C030325105"
                        @class([
                            'w-full min-h-[44px] rounded-lg border bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface placeholder:text-on-surface-variant tabular-nums focus:outline-none focus:ring-2 focus:ring-primary/20',
                            'border-error focus:border-error' => $errors->has('nim'),
                            'border-outline-variant focus:border-primary' => ! $errors->has('nim'),
                        ])
                    >
                    @error('nim')
                        <p class="text-xs text-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="email" class="font-semibold text-xs text-on-surface">
                    Email <span class="text-error">*</span>
                </label>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined absolute left-3 text-on-surface-variant text-[18px] pointer-events-none" aria-hidden="true">mail</span>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        required
                        value="{{ old('email') }}"
                        placeholder="nadia.kusuma@kampus.ac.id"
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

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                <div class="flex flex-col gap-1.5">
                    <label for="title" class="font-semibold text-xs text-on-surface">
                        Judul Buku <span class="text-error">*</span>
                    </label>
                    <input
                        id="title"
                        name="title"
                        type="text"
                        required
                        value="{{ old('title') }}"
                        placeholder="Contoh: Designing Data-Intensive Applications"
                        @class([
                            'w-full min-h-[44px] rounded-lg border bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:ring-2 focus:ring-primary/20',
                            'border-error focus:border-error' => $errors->has('title'),
                            'border-outline-variant focus:border-primary' => ! $errors->has('title'),
                        ])
                    >
                    @error('title')
                        <p class="text-xs text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="author" class="font-semibold text-xs text-on-surface">
                        Penulis <span class="text-error">*</span>
                    </label>
                    <input
                        id="author"
                        name="author"
                        type="text"
                        required
                        value="{{ old('author') }}"
                        placeholder="Contoh: Martin Kleppmann"
                        @class([
                            'w-full min-h-[44px] rounded-lg border bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:ring-2 focus:ring-primary/20',
                            'border-error focus:border-error' => $errors->has('author'),
                            'border-outline-variant focus:border-primary' => ! $errors->has('author'),
                        ])
                    >
                    @error('author')
                        <p class="text-xs text-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="reason" class="font-semibold text-xs text-on-surface">
                    Alasan Pengusulan <span class="text-error">*</span>
                </label>
                <textarea
                    id="reason"
                    name="reason"
                    rows="4"
                    required
                    placeholder="Jelaskan relevansi buku ini dengan mata kuliah atau penelitian Anda..."
                    @class([
                        'w-full rounded-lg border bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:ring-2 focus:ring-primary/20',
                        'border-error focus:border-error' => $errors->has('reason'),
                        'border-outline-variant focus:border-primary' => ! $errors->has('reason'),
                    ])
                >{{ old('reason') }}</textarea>
                @error('reason')
                    <p class="text-xs text-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-3 pt-3 border-t border-outline-variant">
                <a href="{{ route('books.index') }}" class="min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 rounded-lg border border-outline-variant bg-surface-container-lowest hover:bg-surface-container-low text-primary font-semibold text-sm transition-colors">
                    Batal
                </a>
                <button type="submit" class="min-h-[44px] inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-dark text-on-primary px-6 py-2.5 rounded-lg font-semibold text-sm transition-colors">
                    Kirim
                </button>
            </div>
        </form>
    </div>
</x-layouts.public>
