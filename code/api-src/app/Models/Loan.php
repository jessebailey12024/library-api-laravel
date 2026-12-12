<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** One checkout of one book. returned_at is NULL while the book is out. */
class Loan extends Model
{
    protected $fillable = ['book_id', 'user_id', 'borrower_name', 'checked_out_at', 'returned_at'];

    protected $casts = [
        'checked_out_at' => 'datetime',
        'returned_at' => 'datetime',
    ];

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
