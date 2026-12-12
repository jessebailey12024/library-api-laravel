<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Book model. Adapted from Student.php.
 * 'available' is no longer set by clients: it is recalculated from quantity
 * every time a book is saved.
 */
class Book extends Model
{
    protected $fillable = ['title', 'author', 'isbn', 'quantity'];

    // Default used before the first save (matches the DB default)
    protected $attributes = ['quantity' => 5];

    protected $casts = [
        'quantity' => 'integer',
        'available' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (Book $book) {
            $book->available = $book->quantity > 0;
        });
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }
}
