<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanController extends Controller
{
    public function index () {
        $data = Loan::with('book')->with('user')->latest()->get();

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    public function show ($id) {
        $data = Loan::with('book')->with('user')->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    public function loan (Request $request) {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id'
        ]);

        $loan = DB::transaction(function () use ($validated) {        
            $book = Book::lockForUpdate()->findOrFail($validated['book_id']);

            $already = Loan::whereIn('status', ['pending', 'approved'])->where('book_id', $book->id)->where('user_id', auth()->id())->exists();

            if ($already) {
                throw ValidationException::withMessages([
                    'message' => 'Kamu masih memiliki peminjaman buku ini'
                ]);
            }

            if ($book->stock < 1) {
                throw ValidationException::withMessages([
                    'message' => 'Stok buku habis'
                ]);
            }

            $loan = Loan::create([
                'user_id' => auth()->id(),
                'book_id' => $book->id,
                'status' => 'pending'
            ]);

            return $loan;
        });

        return response()->json([
            'message' => 'The loan has been successfully processed',
            'data' => $loan->load('book'),
        ], 201);
    }

    public function updateStatus (Request $request, $id) {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,completed,rejected',
            'loan_date' => 'nullable',
            'due_date' => 'nullable',
            'returned_at' => 'nullable',
        ]);

        DB::transaction(function () use ($validated, $id) {
            $loan = Loan::whereKey($id)->lockForUpdate()->firstOrFail();
            $book = Book::whereKey($loan->book_id)->lockForUpdate()->firstOrFail();

            $oldStatus = $loan->status;
            $newStatus = $validated['status'];

            if ($oldStatus == $newStatus) {
                // throw ValidationException::withMessages([
                //     'message' => 'Status tidak berubah'
                // ]);
            } else if (in_array($oldStatus, ['completed', 'rejected', 'canceled'])) {
                throw ValidationException::withMessages([
                    'message' => 'Peminjaman ini sudah berakhir'
                ]);
            } else if ($oldStatus === 'pending' && $newStatus === 'approved') {
                if ($book->stock < 1) {
                    throw ValidationException::withMessages([
                        'message' => 'Stok buku habis'
                    ]);
                }

                $book->decrement('stock');  
            } elseif ($oldStatus === 'pending' && $newStatus === 'rejected') {

            } elseif ($oldStatus === 'approved' && $newStatus === 'completed') {
                $book->increment('stock');
            } else {
                throw ValidationException::withMessages([
                    'message' => 'Perubahan tidak valid'
                ]);
            }

            $loan->update($validated);
        });

        return response()->json([
            'success' => true,
            'message' => 'Loan status successfully updated'
        ]);
    }

    public function myloans () {
        $data = Loan::where('user_id', auth()->id())->with('book.category')-> latest()->get();
        $total = Loan::where('user_id', auth()->id())->count();

        return response()->json([
            'success' => true,
            'total' => $total,
            'data' => $data,
        ]);
    }

    public function cancelLoan ($id) {
        $loan = Loan::findOrFail($id);
        
        if ($loan->user_id !== auth()->user()->id) {
            abort(403, 'Forbidden access');
        }

        if ($loan->status !== 'pending') {
            throw ValidationException::withMessages([
                'message' => 'Peminjaman tidak bisa dibatalkan'
            ]);
        }

        $loan->update([
            'status' => 'canceled'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Loan successfully canceled'
        ]);
    }
}
