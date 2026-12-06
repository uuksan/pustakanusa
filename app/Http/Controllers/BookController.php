<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /** GET /api/books?search=&category=&type= */
    public function index(Request $request)
    {
        $query = Book::query();

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%")
                    ->orWhere('synopsis', 'like', "%{$search}%");
            });
        }
        if ($category = trim((string) $request->query('category', ''))) {
            $query->where('category', $category);
        }
        if ($type = trim((string) $request->query('type', ''))) {
            $query->where('type', $type);
        }

        $userId = $request->user()?->id;

        return response()->json([
            'books' => $query->orderBy('title')->get()
                ->map(fn (Book $b) => $b->toApiArray($userId)),
        ]);
    }

    /** GET /api/books/{id} */
    public function show(Request $request, Book $book)
    {
        return response()->json(['book' => $book->toApiArray($request->user()?->id)]);
    }

    /** GET /api/categories */
    public function categories()
    {
        return response()->json([
            'categories' => Book::query()->distinct()->orderBy('category')->pluck('category'),
        ]);
    }

    /**
     * GET /api/read/{id} — isi buku hanya untuk peminjam aktif (atau admin).
     * Replika bersih: tidak ada endpoint unduh file mentah.
     */
    public function read(Request $request, Book $book)
    {
        $user = $request->user();
        $active = $book->loans()
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->exists();

        if (! $active && $user->role !== 'admin') {
            return response()->json(
                ['error' => 'pinjam dulu untuk membaca buku ini di aplikasi'], 403
            );
        }

        return response()->json([
            'book_id' => $book->id,
            'title' => $book->title,
            'content' => $book->sample_content ?? [],
            'has_file' => ! empty($book->file_path),
            'file_name' => $book->file_name,
            'file_type' => $book->file_type,
            'note' => 'Isi contoh — baca di aplikasi selama masa pinjam.',
        ]);
    }

    /**
     * GET /api/books/{id}/file — file buku untuk dibaca DI DALAM aplikasi.
     * Hanya admin atau peminjam aktif. Disajikan inline (bukan attachment),
     * jadi browser menampilkannya di viewer, bukan mengunduh ke Downloads.
     * Tidak ada endpoint unduh file mentah.
     */
    public function file(Request $request, Book $book)
    {
        $user = $request->user();

        if (! $book->file_path || ! Storage::disk('local')->exists($book->file_path)) {
            return response()->json(['error' => 'buku ini belum punya file'], 404);
        }

        $active = $book->loans()
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->exists();

        if (! $active && $user->role !== 'admin') {
            return response()->json(
                ['error' => 'pinjam dulu untuk membaca buku ini di aplikasi'], 403
            );
        }

        $mime = $book->file_type === 'epub' ? 'application/epub+zip' : 'application/pdf';
        $path = Storage::disk('local')->path($book->file_path);

        return response()->file($path, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . addslashes($book->file_name ?? 'buku') . '"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
