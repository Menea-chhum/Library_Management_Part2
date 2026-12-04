<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        // Get all book categories for the dropdown
        $categories = Book::select('Category')
            ->distinct()
            ->orderBy('Category')
            ->pluck('Category');

        // Start book query
        $query = Book::query();

        // Search by title or author
        if ($request->filled('q')) {
            $search = $request->q;

            $query->where(function ($q) use ($search) {
                $q->where('Title', 'ILIKE', "%{$search}%")
                  ->orWhere('Author', 'ILIKE', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('Category', $request->category);
        }

        // Get books with pagination
        $books = $query->orderBy('ISBN', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('books.index', compact('books', 'categories'));
    }

    public function create()
    {
        return view('books.create');
    }

    public function show($id)
    {
        $book = Book::where('book_id', $id)->firstOrFail();

        return view('books.show', compact('book'));
    }

    public function edit($id)
    {
        $book = Book::where('book_id', $id)->firstOrFail();

        return view('books.edit', compact('book'));
    }

    public function store(Request $request)
    {
        $validationData = $request->validate([
            'ISBN' => 'required|string|max:20|unique:books,ISBN',
            'Category' => 'required|string|max:100',
            'Title' => 'required|string|max:255',
            'Author' => 'required|string|max:100',
            'year' => 'required|integer|min:1000|max:9999',
            'quantity' => 'required|integer|min:0',
            'shelf' => 'required|string|max:50',
        ]);

        Book::create($validationData);

        return redirect()->route('books.index')
            ->with('status', 'Book created successfully.');
    }

    public function update(Request $request, $id)
    {
        $book = Book::where('book_id', $id)->firstOrFail();

        $validationData = $request->validate([
            'ISBN' => 'required|string|max:20|unique:books,ISBN,' . $book->book_id . ',book_id',
            'Category' => 'required|string|max:100',
            'Title' => 'required|string|max:255',
            'Author' => 'required|string|max:100',
            'year' => 'required|integer|min:1000|max:9999',
            'quantity' => 'required|integer|min:0',
            'shelf' => 'required|string|max:50',
        ]);

        $book->update($validationData);

        return redirect()->route('books.index')
            ->with('status', 'Book updated successfully.');
    }

    public function destroy($id)
    {
        $book = Book::where('book_id', $id)->firstOrFail();

        $book->delete();

        return redirect()->route('books.index')
            ->with('status', 'Book deleted successfully.');
    }
}
