<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookRequest;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $totalBooks = Book::query()->count();
        $totalCopies = (int) Book::query()->sum('stock');

        $statusCounts = BookRequest::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $pendingCount = (int) ($statusCounts[BookRequest::STATUS_PENDING] ?? 0);
        $approvedCount = (int) ($statusCounts[BookRequest::STATUS_APPROVED] ?? 0);
        $rejectedCount = (int) ($statusCounts[BookRequest::STATUS_REJECTED] ?? 0);
        $totalRequests = $pendingCount + $approvedCount + $rejectedCount;

        $latestRequests = BookRequest::query()
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'totalBooks' => $totalBooks,
            'totalCopies' => $totalCopies,
            'totalRequests' => $totalRequests,
            'pendingCount' => $pendingCount,
            'approvedCount' => $approvedCount,
            'rejectedCount' => $rejectedCount,
            'latestRequests' => $latestRequests,
        ]);
    }
}
