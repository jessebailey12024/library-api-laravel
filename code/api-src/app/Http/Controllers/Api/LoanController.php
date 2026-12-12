<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Loan API Controller (new in Project 2).
 * checkout() is Project 1's POST /checkout/{id}; it now also records a loan.
 * Both writes use a transaction and a row lock so two requests cannot take the last copy.
 */
class LoanController extends Controller
{
    // GET /api/loans (protected). Optional ?active=1 shows only books still out
    public function index(Request $request)
    {
        $query = Loan::with('book')->latest('checked_out_at');

        if ($request->boolean('active')) {
            $query->whereNull('returned_at');
        }

        $loans = $query->get();

        return response()->json([
            'success' => true,
            'message' => 'Loans retrieved successfully',
            'data' => $loans,
            'total' => $loans->count(),
        ]);
    }

    // POST /api/checkout/{book} (protected)
    public function checkout(Request $request, Book $book)
    {
        $validated = $request->validate([
            'borrower_name' => 'nullable|string|max:100',
        ]);

        $loan = DB::transaction(function () use ($book, $request, $validated) {
            $locked = Book::lockForUpdate()->find($book->id);

            if (! $locked || $locked->quantity <= 0) {
                return null;
            }

            $locked->quantity -= 1; // save() also refreshes 'available'
            $locked->save();

            return Loan::create([
                'book_id' => $locked->id,
                'user_id' => $request->user()->id,
                'borrower_name' => $validated['borrower_name'] ?? null,
                'checked_out_at' => now(),
            ]);
        });

        if (! $loan) {
            return response()->json(['message' => 'Book out of stock'], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Checkout complete.',
            'data' => $loan->load('book'),
        ], 201);
    }

    // POST /api/books/{book}/return (protected)
    public function returnBook(Book $book)
    {
        $loan = DB::transaction(function () use ($book) {
            $loan = Loan::where('book_id', $book->id)
                ->whereNull('returned_at')
                ->oldest('checked_out_at')
                ->lockForUpdate()
                ->first();

            if (! $loan) {
                return null;
            }

            $loan->update(['returned_at' => now()]);

            $locked = Book::lockForUpdate()->find($book->id);
            $locked->quantity += 1;
            $locked->save();

            return $loan;
        });

        if (! $loan) {
            return response()->json(['message' => 'No active loan for this book'], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Book returned.',
            'data' => $loan->load('book'),
        ]);
    }
}
