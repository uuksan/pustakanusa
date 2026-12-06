<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    /** GET /api/wishlist */
    public function index(Request $request)
    {
        $books = $request->user()->wishlistItems()->with('book')
            ->get()->map(fn (Wishlist $w) => $w->book->toApiArray($request->user()->id));

        return response()->json(['wishlist' => $books]);
    }

    /** POST /api/wishlist {book_id} */
    public function store(Request $request)
    {
        $data = $request->validate(['book_id' => 'required|integer']);
        $book = Book::find($data['book_id']);
        if (! $book) {
            return response()->json(['error' => 'buku tidak ditemukan'], 404);
        }

        Wishlist::firstOrCreate([
            'user_id' => $request->user()->id,
            'book_id' => $book->id,
        ]);

        return response()->json(['message' => 'ditambahkan ke wishlist'], 201);
    }

    /** DELETE /api/wishlist/{book_id} */
    public function destroy(Request $request, int $bookId)
    {
        Wishlist::where('user_id', $request->user()->id)
            ->where('book_id', $bookId)->delete();

        return response()->json(['message' => 'dihapus dari wishlist']);
    }
}
