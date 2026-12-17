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
        $total = Loan::count();
        $totalPending = Loan::where('status', 'pending')->count();
        $totalApprove = Loan::where('status', 'approved')->count();
        $totalComplete = Loan::where('status', 'completed')->count();
        $totalReject = Loan::where('status', 'rejected')->count();
        $totalCancel = Loan::where('status', 'canceled')->count();

        return response()->json([
            'success' => true,
            'total' => [
                'total' => $total,
                'pending' => $totalPending,
                'approved' => $totalApprove,
                'completed' => $totalComplete,
                'rejected' => $totalReject,
                'canceled' => $totalCancel,
            ],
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

    public function handleApprove (Request $request, $id) {
        $validated = $request->validate([
            'loan_date' => 'required|date|before_or_equal:due_date',
            'due_date' => 'required|date|after_or_equal:loan_date'
        ]);

        DB::transaction(function () use ($validated, $id) {
            $loan = Loan::whereKey($id)->with('book')->first();
            $book = Book::where('id', $loan->book_id)->lockForUpdate()->firstOrFail();

            if (!$loan) {
                abort(404, 'Peminjaman tidak ditemukan');
            }

            if (in_array($loan->status, ['completed', 'rejected', 'canceled'])) {
                throw ValidationException::withMessages([
                    'Peminjaman ini sudah berakhir'
                ]);
            }

            if ($loan->loan_date && $loan->due_date) {
                throw ValidationException::withMessages([
                    'Tanggal peminjaman dan pengembalian sudah ditetapkan'
                ]);
            }
            
            if ($book->stock < 1) {
                abort(422, 'Stok buku habis');
            }

            $loan->update([
                'status' => 'approved',
                'loan_date' => $validated['loan_date'],
                'due_date' => $validated['due_date']
            ]);

            $book->decrement('stock');
        });

        return response()->json([
            'success' => true,
            'message' => 'Berhasil disetujui'
        ]);
    }

    public function handleReject ($id) {
        DB::transaction(function () use ($id) {
            $loan = Loan::whereKey($id)->first();

            if (in_array($loan->status, ['completed', 'rejected', 'canceled'])) {
                throw ValidationException::withMessages([
                    'Peminjaman sudah berakhir'
                ]);
            };

            if ($loan->status === 'approved') {
                throw ValidationException::withMessages([
                    'Peminjaman sudah disetujui'
                ]);
            };

            $loan->update([
                'status' => 'rejected'
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Peminjaman berhasil ditolak'
        ]);
    }

    public function handleComplete (Request $request, $id) {
        $validated = $request->validate([
            'returned_at' => 'required|date'
        ]);

        DB::transaction(function () use ($validated, $id) {
            $loan = Loan::whereKey($id)->first();
            $book = Book::where('id', $loan->book_id)->lockForUpdate()->firstOrFail();

            if (in_array($loan->status, ['completed', 'rejected', 'canceled'])) {
                throw ValidationException::withMessages([
                    'Peminjaman sudah berakhir'
                ]);
            }

            if ($loan->status === 'pending' ) {
                throw ValidationException::withMessages([
                    'Peminjaman belum disetujui'
                ]);
            }

            $loan->update([
                'status' => 'completed',
                'returned_at' => $validated['returned_at']
            ]);

            $book->increment('stock');
        });

        return response()->json([
            'success' => true,
            'message' => 'Peminjaman berhasil dikembalikan dan diselesaikan'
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
