<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BookRequestSaveRequest;
use App\Models\BookRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookRequestController extends Controller
{
    public function index(Request $request): View
    {
        $status = trim((string) $request->query('status', ''));

        $counts = BookRequest::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusCounts = [
            'semua' => (int) $counts->sum(),
            BookRequest::STATUS_PENDING => (int) ($counts[BookRequest::STATUS_PENDING] ?? 0),
            BookRequest::STATUS_APPROVED => (int) ($counts[BookRequest::STATUS_APPROVED] ?? 0),
            BookRequest::STATUS_REJECTED => (int) ($counts[BookRequest::STATUS_REJECTED] ?? 0),
        ];

        $bookRequests = BookRequest::query()
            ->when(in_array($status, BookRequest::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.book-requests.index', [
            'bookRequests' => $bookRequests,
            'statusCounts' => $statusCounts,
            'activeStatus' => in_array($status, BookRequest::STATUSES, true) ? $status : '',
        ]);
    }

    public function create(): View
    {
        return view('admin.book-requests.create');
    }

    public function store(BookRequestSaveRequest $request): RedirectResponse
    {
        BookRequest::query()->create($request->validated());

        return redirect()
            ->route('admin.book-requests.index')
            ->with('success', 'Usulan buku berhasil ditambahkan.');
    }

    public function edit(BookRequest $bookRequest): View
    {
        return view('admin.book-requests.edit', [
            'bookRequest' => $bookRequest,
        ]);
    }

    public function update(BookRequestSaveRequest $request, BookRequest $bookRequest): RedirectResponse
    {
        $bookRequest->update($request->validated());

        return redirect()
            ->route('admin.book-requests.index')
            ->with('success', 'Usulan buku berhasil diperbarui.');
    }

    public function updateStatus(Request $request, BookRequest $bookRequest): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'string', Rule::in(BookRequest::STATUSES)],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ], [
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
        ]);

        $bookRequest->update([
            'status' => $data['status'],
            'admin_note' => $data['admin_note'] ?? $bookRequest->admin_note,
        ]);

        return back()->with('success', 'Status usulan berhasil diperbarui.');
    }

    public function destroy(BookRequest $bookRequest): RedirectResponse
    {
        $bookRequest->delete();

        return redirect()
            ->route('admin.book-requests.index')
            ->with('success', 'Usulan buku berhasil dihapus.');
    }
}
