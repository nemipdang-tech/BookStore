<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        Book::create([
            'title' => 'The Great Gatsby',
            'author' => 'F. Scott Fitzgerald',
            'category' => 'Fiction',
        ]);

        Book::create([
            'title' => '1984',
            'author' => 'George Orwell',
            'category' => 'Dystopian',
        ]);
    }
}