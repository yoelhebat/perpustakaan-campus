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
            <p class="text-sm font-semibold">Mohon periksa kembali isian formulir:</p>
            <ul class="list-disc list-inside text-xs md:text-sm space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
