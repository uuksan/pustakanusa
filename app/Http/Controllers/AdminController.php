<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Simpan file buku upload (PDF/EPUB, maks 50 MB) ke storage privat
     * storage/app/books dengan nama acak. Kembalikan info file-nya.
     */
    protected function storeBookFile(Request $request, ?Book $book = null): ?array
    {
        $file = $request->file('book_file');
        if (! $file || ! $file->isValid()) {
            return null;
        }

        $ext = strtolower($file->getClientOriginalExtension());
        if (! in_array($ext, ['pdf', 'epub'], true)) {
            abort(422, 'Format file harus PDF atau EPUB.');
        }
        if ($file->getSize() > 50 * 1024 * 1024) {
            abort(422, 'Ukuran file maksimal 50 MB.');
        }

        // Hapus file lama bila diganti.
        if ($book && $book->file_path) {
            Storage::disk('local')->delete($book->file_path);
        }

        $path = $file->store('books', 'local'); // nama file acak, di storage/app/books

        return [
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
            'file_type' => $ext,
            'file_size' => $file->getSize(),
        ];
    }
    /** POST /api/admin/books */
    public function storeBook(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'synopsis' => 'nullable|string',
            'publisher' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'type' => 'nullable|in:buku,majalah,koran',
            'stock' => 'nullable|integer|min:0',
            'cover_color' => 'nullable|string|max:20',
            'sample_content' => 'nullable|array',
            'book_file' => 'nullable|file|max:51200',
        ]);

        $stock = (int) ($data['stock'] ?? 1);
        $book = Book::create(array_merge([
            'title' => $data['title'],
            'author' => $data['author'],
            'synopsis' => $data['synopsis'] ?? '',
            'publisher' => $data['publisher'] ?? '',
            'isbn' => $data['isbn'] ?? '',
            'category' => $data['category'] ?? 'Umum',
            'type' => $data['type'] ?? 'buku',
            'stock' => $stock,
            'total_stock' => $stock,
            'cover_color' => $data['cover_color'] ?? '#3b6ea5',
            'sample_content' => $data['sample_content'] ?? [],
        ], $this->storeBookFile($request) ?? []));

        return response()->json(['book' => $book->toApiArray()], 201);
    }

    /** PUT /api/admin/books/{id} */
    public function updateBook(Request $request, Book $book)
    {
        $data = $request->validate([
            'title' => 'sometimes|string|max:255',
            'author' => 'sometimes|string|max:255',
            'synopsis' => 'sometimes|nullable|string',
            'publisher' => 'sometimes|nullable|string|max:255',
            'isbn' => 'sometimes|nullable|string|max:255',
            'category' => 'sometimes|nullable|string|max:255',
            'type' => 'sometimes|in:buku,majalah,koran',
            'stock' => 'sometimes|integer|min:0',
            'cover_color' => 'sometimes|nullable|string|max:20',
            'sample_content' => 'sometimes|nullable|array',
            'book_file' => 'sometimes|nullable|file|max:51200',
        ]);

        if (isset($data['stock'])) {
            $data['total_stock'] = (int) $data['stock'];
        }
        unset($data['book_file']);

        // File baru menggantikan file lama; tanpa file baru, file lama tetap.
        $book->update(array_merge($data, $this->storeBookFile($request, $book) ?? []));

        return response()->json(['book' => $book->fresh()->toApiArray()]);
    }

    /** DELETE /api/admin/books/{id} */
    public function destroyBook(Book $book)
    {
        if ($book->file_path) {
            Storage::disk('local')->delete($book->file_path);
        }
        $book->delete();

        return response()->json(['message' => 'buku dihapus']);
    }

    /** GET /api/admin/loans */
    public function loans()
    {
        $loans = Loan::with(['book', 'user'])->orderByDesc('borrowed_at')->get()
            ->map(function (Loan $l) {
                $d = $l->toApiArray();
                $d['user_name'] = $l->user?->name;
                $d['user_email'] = $l->user?->email;
                return $d;
            });

        return response()->json(['loans' => $loans]);
    }

    /** GET /api/admin/users */
    public function users()
    {
        return response()->json(['users' => User::orderBy('id')->get()->map(
            fn (User $u) => AuthController::userArray($u)
        )]);
    }
}
