<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('category')->get();

        return view('book/index', [
            'books' => $books, 
        ]);
    }

    public function create()
    {
        return view('book.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'book_name' => 'required|string|max:255',
            'author_name' => 'required|string|max:255',
            'publish_date' => 'required|date',
            'category_name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'pdf' => 'required|mimes:pdf|max:10240',
        ]);

        $category = Category::create([
            'category_name' => $request->category_name,
        ]);

        $imagePath = $request->file('image')->store('books/images', 'public');
        $pdfPath = $request->file('pdf')->store('books/pdfs', 'public');

        Book::create([
            'book_name' => $request->book_name,
            'author_name' => $request->author_name,
            'publish_date' => $request->publish_date,
            'category_id' => $category->id,
            'image' => $imagePath,
            'pdf' => $pdfPath,
        ]);

        return redirect()->route('books.index')->with('success', 'Book created successfully!');
    }
}