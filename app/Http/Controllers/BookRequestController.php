<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Models\BookRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BookRequestController extends Controller
{
    public function create(): View
    {
        return view('book-requests.create');
    }

    public function store(StoreBookRequest $request): RedirectResponse
    {
        BookRequest::query()->create([
            ...$request->validated(),
            'status' => BookRequest::STATUS_PENDING,
        ]);

        return redirect()
            ->route('book-requests.create')
            ->with('success', 'Terima kasih! Usulan buku Anda telah berhasil dikirim dan menunggu peninjauan pustakawan.');
    }
}
