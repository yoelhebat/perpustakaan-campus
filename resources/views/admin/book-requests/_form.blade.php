@props(['bookRequest' => null])

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="flex flex-col gap-1.5">
        <label for="requester_name" class="font-semibold text-xs text-on-surface">Nama Pengusul <span class="text-error">*</span></label>
        <input id="requester_name" name="requester_name" type="text" required value="{{ old('requester_name', $bookRequest?->requester_name) }}" class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="nim" class="font-semibold text-xs text-on-surface">NIM <span class="text-on-surface-variant font-normal">(opsional)</span></label>
        <input id="nim" name="nim" type="text" value="{{ old('nim', $bookRequest?->nim) }}" class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface tabular-nums focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
    </div>

    <div class="flex flex-col gap-1.5 md:col-span-2">
        <label for="email" class="font-semibold text-xs text-on-surface">Email <span class="text-error">*</span></label>
        <input id="email" name="email" type="email" required value="{{ old('email', $bookRequest?->email) }}" class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="title" class="font-semibold text-xs text-on-surface">Judul Buku <span class="text-error">*</span></label>
        <input id="title" name="title" type="text" required value="{{ old('title', $bookRequest?->title) }}" class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="author" class="font-semibold text-xs text-on-surface">Penulis <span class="text-error">*</span></label>
        <input id="author" name="author" type="text" required value="{{ old('author', $bookRequest?->author) }}" class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
    </div>

    <div class="flex flex-col gap-1.5 md:col-span-2">
        <label for="reason" class="font-semibold text-xs text-on-surface">Alasan Pengusulan <span class="text-error">*</span></label>
        <textarea id="reason" name="reason" rows="3" required class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">{{ old('reason', $bookRequest?->reason) }}</textarea>
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="status" class="font-semibold text-xs text-on-surface">Status Usulan <span class="text-error">*</span></label>
        @php $selectedStatus = old('status', $bookRequest?->status ?? 'menunggu'); @endphp
        <select id="status" name="status" required class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
            <option value="menunggu" @selected($selectedStatus === 'menunggu')>Menunggu</option>
            <option value="disetujui" @selected($selectedStatus === 'disetujui')>Disetujui</option>
            <option value="ditolak" @selected($selectedStatus === 'ditolak')>Ditolak</option>
        </select>
    </div>

    <div class="flex flex-col gap-1.5 md:col-span-2">
        <label for="admin_note" class="font-semibold text-xs text-on-surface">Catatan Admin <span class="text-on-surface-variant font-normal">(opsional)</span></label>
        <textarea id="admin_note" name="admin_note" rows="3" placeholder="Contoh: Masuk dalam rencana pengadaan semester genap." class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">{{ old('admin_note', $bookRequest?->admin_note) }}</textarea>
    </div>
</div>
