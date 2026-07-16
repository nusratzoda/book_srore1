<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::where('is_active', true)->latest()->paginate(12);

        return view('books.index', compact('books'));
    }

    public function show(Book $book)
    {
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
