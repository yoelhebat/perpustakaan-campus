<x-layouts.admin title="Proses Usulan Buku">
    <div class="max-w-3xl flex flex-col gap-5">
        <a href="{{ route('admin.book-requests.index') }}" class="min-h-[44px] inline-flex items-center gap-1.5 font-semibold text-xs text-primary hover:underline self-start">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar Usulan</span>
        </a>

        <form action="{{ route('admin.book-requests.update', $bookRequest) }}" method="POST" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 md:p-8 flex flex-col gap-6">
            @csrf
            @method('PUT')
            @include('admin.book-requests._form', ['bookRequest' => $bookRequest])

            <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-3 pt-3 border-t border-outline-variant">
                <a href="{{ route('admin.book-requests.index') }}" class="min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 rounded-lg border border-outline-variant text-primary font-semibold text-sm">Batal</a>
                <button type="submit" class="min-h-[44px] inline-flex items-center justify-center bg-primary hover:bg-primary-dark text-on-primary px-6 py-2.5 rounded-lg font-semibold text-sm">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</x-layouts.admin>
