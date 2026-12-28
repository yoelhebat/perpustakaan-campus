<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $selectedCategory = trim((string) $request->query('kategori', ''));

        $categories = Book::query()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $totalBooks = Book::query()->count();

        $books = Book::query()
            ->search($search)
            ->category($selectedCategory)
            ->orderBy('title')
            ->paginate(9)
            ->withQueryString();

        return view('books.index', [
            'books' => $books,
            'categories' => $categories,
            'totalBooks' => $totalBooks,
            'search' => $search,
            'selectedCategory' => $selectedCategory,
        ]);
    }

    public function show(Book $book): View
    {
        return view('books.show', [
            'book' => $book,
        ]);
    }
}
