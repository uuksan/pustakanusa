<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Loan extends Model
{
    protected $fillable = [
        'user_id', 'book_id', 'borrowed_at', 'due_at', 'returned_at', 'fine', 'status',
    ];

    protected $casts = [
        'borrowed_at' => 'datetime',
        'due_at' => 'datetime',
        'returned_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function toApiArray(): array
    {
        $data = $this->toArray();
        $data['book_title'] = $this->book?->title;
        $data['book_author'] = $this->book?->author;
        if ($this->relationLoaded('book') && $this->book) {
            $data['book'] = $this->book->toApiArray($this->user_id);
        }
        return $data;
    }
}
