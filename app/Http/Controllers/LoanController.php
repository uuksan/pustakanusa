<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public const FINE_PER_DAY = 1000;

    /** POST /api/borrow {book_id} */
    public function borrow(Request $request)
    {
        $data = $request->validate(['book_id' => 'required|integer']);
        $user = $request->user();

        $loan = DB::transaction(function () use ($user, $data) {
            $book = Book::lockForUpdate()->find($data['book_id']);
            if (! $book) {
                abort(404, 'buku tidak ditemukan');
            }
            if ($book->stock <= 0) {
                abort(400, 'stok habis, masuk wishlist dulu');
            }
            $dup = Loan::where('user_id', $user->id)
                ->where('book_id', $book->id)
                ->where('status', 'active')
                ->exists();
            if ($dup) {
                abort(400, 'kamu sudah meminjam buku ini (masih aktif)');
            }

            $minutes = Book::borrowMinutes($book->type);
            $borrowed = now();
            $due = $borrowed->copy()->addMinutes($minutes);

            $loan = Loan::create([
                'user_id' => $user->id,
                'book_id' => $book->id,
                'borrowed_at' => $borrowed,
                'due_at' => $due,
                'status' => 'active',
            ]);
            $book->decrement('stock');

            return [$loan, $book, $minutes, $borrowed, $due];
        });

        [$loan, $book, $minutes, $borrowed, $due] = $loan;

        return response()->json(['loan' => [
            'id' => $loan->id,
            'book_id' => $book->id,
            'title' => $book->title,
            'borrowed_at' => $borrowed->toIso8601String(),
            'due_at' => $due->toIso8601String(),
            'duration_minutes' => $minutes,
            'status' => 'active',
        ]], 201);
    }

    /** POST /api/return {loan_id} — juga dipakai /api/loans/{id}/return */
    public function returnBook(Request $request, ?Loan $loan = null)
    {
        $loan ??= Loan::find($request->input('loan_id'));
        if (! $loan) {
            return response()->json(['error' => 'peminjaman tidak ditemukan'], 404);
        }

        $user = $request->user();
        if ($loan->user_id !== $user->id && $user->role !== 'admin') {
            return response()->json(['error' => 'bukan peminjamanmu'], 403);
        }
        if ($loan->status !== 'active') {
            return response()->json(['error' => 'peminjaman sudah dikembalikan'], 400);
        }

        $now = now();
        $fine = 0;
        if ($now->greaterThan($loan->due_at)) {
            $days = (int) ceil($now->diffInSeconds($loan->due_at) / 86400);
            $fine = $days * self::FINE_PER_DAY;
        }

        DB::transaction(function () use ($loan, $now, $fine) {
            $loan->update(['returned_at' => $now, 'fine' => $fine, 'status' => 'returned']);
            $loan->book()->increment('stock');
        });

        return response()->json([
            'loan_id' => $loan->id,
            'fine' => $fine,
            'message' => 'buku dikembalikan'.($fine ? " — denda Rp ".number_format($fine, 0, ',', '.') : ''),
        ]);
    }

    /** GET /api/my-borrows — aktif; GET /api/history — semua (riwayat). */
    public function myBorrows(Request $request)
    {
        $loans = $request->user()->loans()->with('book')
            ->where('status', 'active')
            ->orderByDesc('borrowed_at')->get();

        return response()->json(['loans' => $loans->map->toApiArray()]);
    }

    public function history(Request $request)
    {
        $loans = $request->user()->loans()->with('book')
            ->orderByDesc('borrowed_at')->get();

        return response()->json(['loans' => $loans->map->toApiArray()]);
    }

    /** GET /api/loans?status=active|returned (alias, seperti versi Python). */
    public function loans(Request $request)
    {
        $query = $request->user()->loans()->with('book');
        if (in_array($request->query('status'), ['active', 'returned'], true)) {
            $query->where('status', $request->query('status'));
        }

        return response()->json([
            'loans' => $query->orderByDesc('borrowed_at')->get()->map->toApiArray(),
        ]);
    }
}
