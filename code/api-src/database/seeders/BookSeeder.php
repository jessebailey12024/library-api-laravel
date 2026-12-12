<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

/**
 * Sample books. firstOrCreate() skips ISBNs that already exist, so rerunning is safe.
 * (Project 1 gave The Hobbit the ISBN of Dune; fixed here.)
 */
class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['title' => 'The Hobbit',       'author' => 'J.R.R. Tolkien',  'isbn' => '9780547928227', 'quantity' => 5],
            ['title' => 'Neuromancer',      'author' => 'William Gibson',  'isbn' => '9780441569595', 'quantity' => 3],
            ['title' => 'Brave New World',  'author' => 'Aldous Huxley',   'isbn' => '9780060850524', 'quantity' => 4],
        ];

        foreach ($books as $book) {
            Book::firstOrCreate(['isbn' => $book['isbn']], $book);
        }

        echo "Sample books ready: " . count($books) . "\n";
    }
}
