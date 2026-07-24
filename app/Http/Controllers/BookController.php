<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->integer('category');

        $books = Book::query()
            ->with('category')
            ->where('is_active', true)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('books.index', compact('books', 'categories', 'search', 'categoryId'));
    }

    public function show(Book $book)
    {
        abort_unless($book->is_active || (auth()->check() && auth()->user()->is_admin), 404);

        $book->load('category');
        $hasPurchased = auth()->check() && auth()->user()->hasPurchased($book);

        return view('books.show', compact('book', 'hasPurchased'));
    }

    /**
     * Боргирии файли китоб — ТАНҲО барои онҳое,
     * ки китобро харидаанд. Файл дар диски "local" аст,
     * бинобар ин аз URL-и оддӣ дастрас нест.
     */
    public function download(Book $book)
    {
        abort_unless(auth()->check(), 403);

        if (! auth()->user()->hasPurchased($book)) {
            abort(403, 'Шумо ин китобро харидорӣ накардаед.');
        }

        abort_unless(Storage::disk('local')->exists($book->file_path), 404, 'Файли китоб ёфт нашуд.');

        return Storage::disk('local')->download($book->file_path, $book->title.'.pdf');
    }
}
