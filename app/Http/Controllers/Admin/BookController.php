<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::latest()->paginate(15);

        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        return view('admin.books.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'cover' => ['required', 'image', 'max:4096'],
            'file' => ['required', 'file', 'mimes:pdf', 'max:51200'],
        ], [
            'required' => 'Ин майдон ҳатмист.',
            'image' => 'Сурат бояд файли расм бошад.',
            'mimes' => 'Файли китоб бояд PDF бошад.',
        ]);

        // Сурати муқова — диски "public" (кушода барои ҳама)
        $coverPath = $request->file('cover')->store('covers', 'public');
        // Файли китоб — диски "local" (ХУСУСӢ, то харид дастрас нест)
        $filePath = $request->file('file')->store('books', 'local');

        Book::create([
            'title' => $validated['title'],
            'author' => $validated['author'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'cover_path' => $coverPath,
            'file_path' => $filePath,
            'is_active' => true,
        ]);

        return redirect()->route('admin.books.index')->with('status', 'Китоб илова карда шуд.');
    }

    public function edit(Book $book)
    {
        return view('admin.books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'cover' => ['nullable', 'image', 'max:4096'],
            'file' => ['nullable', 'file', 'mimes:pdf', 'max:51200'],
        ]);

        if ($request->hasFile('cover')) {
            if ($book->cover_path) {
                Storage::disk('public')->delete($book->cover_path);
            }
            $validated['cover_path'] = $request->file('cover')->store('covers', 'public');
        }

        if ($request->hasFile('file')) {
            if ($book->file_path) {
                Storage::disk('local')->delete($book->file_path);
            }
            $validated['file_path'] = $request->file('file')->store('books', 'local');
        }

        $validated['is_active'] = $request->boolean('is_active');

        $book->update($validated);

        return redirect()->route('admin.books.index')->with('status', 'Китоб бо муваффақият тағйир ёфт.');
    }

    public function destroy(Book $book)
    {
        if ($book->cover_path) {
            Storage::disk('public')->delete($book->cover_path);
        }
        if ($book->file_path) {
            Storage::disk('local')->delete($book->file_path);
        }

        $book->delete();

        return back()->with('status', 'Китоб нест карда шуд.');
    }
}
