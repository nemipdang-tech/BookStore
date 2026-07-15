<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Category;

class BooksFromFoldersSeeder extends Seeder
{
    public function run()
    {
        // Get category IDs
        $categories = Category::all()->keyBy('category_name');
        
        // ADD YOUR BOOKS HERE - You can copy from your PDF
        $books = [
            // ALTERNATIVE THERAPY  Books
            ['book_name' => 'Mindfulness and Meditation', 'author' => ' Mike Sandbothe and Reyk Albrecht', 'date_of_publish' => '2021-01-01', 'category' => 'Alternative Therapy Book'],
            ['book_name' => 'Mindfulness & Nature ', 'author' => 'Viaje a la Sostenibilidad, Vulcanicamente, and HYP (Hellenic Youth Participation)', 'date_of_publish' => '2018-01-01', 'category' => 'Alternative Therapy Book'],
            ['book_name' => 'The Karma of mindfulness', 'author' => 'Ṭhānissaro Bhikkhu', 'date_of_publish' => '2015-10-01', 'category' => 'Alternative Therapy Book'],
            
            // Animal Books
            ['book_name' => 'Cattle Management manual ', 'author' => 'Douglas Reynolds, James Waggoner, and Michael Smith', 'date_of_publish' => '2000-11-15', 'category' => 'Animal Book'],
            ['book_name' => 'Dairy Cattle Feeding and Nutrition management', 'author' => 'SNV', 'date_of_publish' => '2017-08-01', 'category' => 'Animal Book'],
            ['book_name' => 'World of Dairy Cattle Nutrition', 'author' => 'Holtein Foundation', 'date_of_publish' => '1989-08-17', 'category' => 'Animal Book'],
            
            //  // Business Books
            // ['book_name' => 'The Prince', 'author' => 'Niccolò Machiavelli', 'date_of_publish' => '1513-01-01', 'category' => 'Business Book'],
            // ['book_name' => 'The Wealth of nations ', 'author' => '', 'date_of_publish' => '2017-08-01', 'category' => 'Business Book'],
            // ['book_name' => 'World of Dairy Cattle Nutrition', 'author' => 'Holtein Foundation', 'date_of_publish' => '1989-08-17', 'category' => 'Business Book'],
            
            // Children Books
            ['book_name' => 'Alice Advanture of wonderland', 'author' => 'LEWIS CARROLL', 'date_of_publish' => '1998-06-26', 'category' => 'Children Books'],
            ['book_name' => 'The Fairy Tales', 'author' => ' Charles Perrault', 'date_of_publish' => '2009-06-01', 'category' => 'Children Books'],
            ['book_name' => 'The four million', 'author' => 'O. Henry', 'date_of_publish' => '1910-01-01', 'category' => 'Children Books'],
            ['book_name' => 'Treasure Island', 'author' => 'Robert Louis Stevenson', 'date_of_publish' => '1883-12-14', 'category' => 'Children Books'],
            
            // // Computer science Books
            ['book_name' => 'Algorithmic and Programming', 'author' => 'Maria Christodoulou, Elżbieta Szczygieł, Łukasz Kłapa, Wojciech Kolarz', 'date_of_publish' => '2018-01-01', 'category' => 'Computer science Book'],
            ['book_name' => 'Design and Analysis of Algorithms', 'author' => 'Herbert Edelsbrunner', 'date_of_publish' => '2008-01-01', 'category' => 'Computer science Book'],
            ['book_name' => ' Introduction to Probability', 'author' => 'Grinstead and Snell', 'date_of_publish' => '2006-07-04', 'category' => 'Computer science Book'],
            ['book_name' => 'Algorithm Analysis and Design', 'author' => 'Sandeep Sen1', 'date_of_publish' => '2013-11-06', 'category' => 'Computer science Book'],
            
            // Detective Books
            ['book_name' => 'Crime and Punishment', 'author' => 'Fedor M.Dostoïevski', 'date_of_publish' => '1866-01-01', 'category' => 'Detective Book'],
            ['book_name' => 'The Mysterious Affair at Styles', 'author' => 'Agatha Christie', 'date_of_publish' => '2005-08-01', 'category' => 'Detective Book'],
            // ['book_name' => 'Gone Girl', 'author' => 'Gillian Flynn', 'date_of_publish' => '2012-06-05', 'category' => 'Detective Book'],
            ['book_name' => 'The Hound of the Baskervilles', 'author' => 'Arthur Conan Doyle', 'date_of_publish' => '1902-01-01', 'category' => 'Detective Book'],
            
            // Horror Books
            ['book_name' => 'The Call Of Cthulhu', 'author' => 'H. P. Lovecraft', 'date_of_publish' => '1928-01-01', 'category' => 'Horror Book'],
            ['book_name' => 'The legend of sleepy hollow', 'author' => 'WASHINGTON IRVING', 'date_of_publish' => '1819-01-01', 'category' => 'Horror Book'],
            ['book_name' => 'The Portrait Of Dorian Gray', 'author' => 'Oscar Wilde', 'date_of_publish' => '1890-01-01', 'category' => 'Horror Book'],
            ['book_name' => 'Another Turn Of the Screw', 'author' => 'Henry James', 'date_of_publish' => '1898-01-01', 'category' => 'Horror Book'],
            
            // Religion Books
            ['book_name' => 'Biblical Theology of prayer in the new Testament', 'author' => 'Francois P Viljoen & Albert Coetsee', 'date_of_publish' => '2023-01-01', 'category' => 'Religion Book'],
            ['book_name' => 'How to Pray', 'author' => 'R.A Torrey', 'date_of_publish' => '1856-01-01', 'category' => 'Religion Book'],
            ['book_name' => 'Living Well Children WorkBook', 'author' => 'Mariette Martineau', 'date_of_publish' => '2009-01-01', 'category' => 'Religion Book'],
        ];
        
        $count = 0;
        foreach ($books as $book) {
            // Check if book already exists
            if (!Book::where('book_name', $book['book_name'])->where('author', $book['author'])->exists()) {
                Book::create([
                    'book_name' => $book['book_name'],
                    'author' => $book['author'],
                    'date_of_publish' => $book['date_of_publish'],
                    'category_id' => $categories[$book['category']]->id,
                ]);
                $count++;
            }
        }
        
        $this->command->info("✅ $count books added successfully!");
    }
}