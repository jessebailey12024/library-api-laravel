<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Book API Controller. Adapted from StudentController.
 * The controller does not check tokens; routes/api.php does.
 * Reading is public. Writing sits behind auth:sanctum.
 *
 * Project 1 index.php          -> here
 * GET/POST/PUT/PATCH/DELETE    -> index, store, update, patch, destroy
 * GET /summary, GET /lookup    -> summary(), lookup()
 */
class BookController extends Controller
{
    // GET /api/books (public)
    public function index()
    {
        $books = Book::all();

        return response()->json([
            'success' => true,
            'message' => 'Books retrieved successfully',
            'data' => $books,
            'total' => $books->count(),
        ]);
    }

    // GET /api/books/{book} (public). Missing id -> automatic 404 JSON
    public function show(Book $book)
    {
        return response()->json([
            'success' => true,
            'message' => 'Book retrieved successfully',
            'data' => $book,
        ]);
    }

    // POST /api/books (protected)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'nullable|string|max:50|unique:books,isbn',
            'quantity' => 'sometimes|integer|min:0',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Book created successfully',
            'data' => Book::create($validated),
        ], 201);
    }

    // PUT /api/books/{book} (protected): full replacement, so every field is required
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => ['nullable', 'string', 'max:50', Rule::unique('books', 'isbn')->ignore($book->id)],
            'quantity' => 'required|integer|min:0',
        ]);

        $book->update([
            'title' => $validated['title'],
            'author' => $validated['author'],
            'isbn' => $validated['isbn'] ?? null, // replacement: a missing isbn becomes NULL
            'quantity' => $validated['quantity'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Book fully replaced',
            'data' => $book->fresh(),
        ]);
    }

    // PATCH /api/books/{book} (protected): change only the fields that were sent
    public function patch(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'author' => 'sometimes|required|string|max:255',
            'isbn' => ['sometimes', 'nullable', 'string', 'max:50', Rule::unique('books', 'isbn')->ignore($book->id)],
            'quantity' => 'sometimes|required|integer|min:0',
        ]);

        if (empty($validated)) {
            return response()->json([
                'message' => 'No modifications sent',
                'errors' => ['body' => ['Send at least one of: title, author, isbn, quantity']],
            ], 422);
        }

        $book->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Book updated successfully',
            'data' => $book->fresh(),
        ]);
    }

    // DELETE /api/books/{book} (protected). Its loans are deleted too (cascade)
    public function destroy(Book $book)
    {
        $book->delete();

        return response()->json([
            'success' => true,
            'message' => 'Book deleted successfully',
        ]);
    }

    // GET /api/summary (public)
    public function summary()
    {
        return response()->json([
            'total_books' => Book::count(),
            'total_inventory' => (int) Book::sum('quantity'),
            'active_loans' => Loan::whereNull('returned_at')->count(),
        ]);
    }

    // GET /api/lookup?isbn=... (public)
    public function lookup(Request $request)
    {
        // Project 1 returned 400 here; Laravel validation returns 422
        $validated = $request->validate(['isbn' => 'required|string|max:50']);

        $book = Book::where('isbn', $validated['isbn'])->first();

        if (! $book) {
            return response()->json(['message' => 'Book not found'], 404);
        }

        return response()->json(['success' => true, 'data' => $book]);
    }
}
