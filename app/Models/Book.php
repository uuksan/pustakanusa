<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $fillable = [
        'title', 'author', 'synopsis', 'publisher', 'isbn', 'category',
        'type', 'stock', 'total_stock', 'cover_color', 'sample_content',
        'file_path', 'file_name', 'file_type', 'file_size',
    ];

    protected $casts = [
        'sample_content' => 'array',
    ];

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    /** Durasi pinjam (menit): buku 4320 (3 hari), majalah/koran 720 (12 jam). */
    public static function borrowMinutes(string $type): int
    {
        return in_array($type, ['majalah', 'koran'], true) ? 720 : 4320;
    }

    public function durationMinutes(): int
    {
        return self::borrowMinutes($this->type);
    }

    public function toApiArray(?int $userId = null): array
    {
        $data = $this->toArray();
        unset($data['sample_content'], $data['file_path']);
        $data['has_file'] = ! empty($this->file_path);
        $data['duration_minutes'] = $this->durationMinutes();
        $data['borrowed_by_me'] = $userId
            ? $this->loans()->where('user_id', $userId)->where('status', 'active')->exists()
            : false;
        return $data;
    }
}
