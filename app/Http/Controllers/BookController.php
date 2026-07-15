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
        $categories = Category::all();

        return view('Book.index', [
            'books' => $books,
            'categories' => $categories, 
        ]);
    }

    public function create()
    {
         $categories = Category::all();
         

    return view('Book.create', compact('categories'));
    }
    
    public function store(Request $request)
    {
    
        
       $request->validate([
    'book_name' => 'required|string|max:255',
    'author' => 'required|string|max:255',
    'date_of_publish' => 'required|date',
    'category_id' => 'required|exists:categories,id',
    'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    'pdf' => 'required|mimes:pdf|max:10240',
]);

        $imagePath = $request->file('image')->store('books/images', 'public');
        $pdfPath = $request->file('pdf')->store('books/pdfs', 'public');

    Book::create([
    'book_name' => $request->book_name,
    'author' => $request->author,
    'date_of_publish' => $request->date_of_publish,
    'category_id' => $request->category_id,
    'image' => $imagePath,
    'pdf' => $pdfPath,
]);

        return redirect()->route('books.index')->with('success', 'Book created successfully!');
    }
    public function edit($id)
{
    $book = Book::findOrFail($id);
    $categories = Category::all();
    return view('Book.edit', compact('book', 'categories'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'book_name' => 'required|string|max:255',
        'author' => 'required|string|max:255',
        'date_of_publish' => 'required|date',
        'category_id' => 'required|exists:categories,id',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'pdf' => 'nullable|mimes:pdf|max:10240',
    ]);

    $book = Book::findOrFail($id);
    
    $book->book_name = $request->book_name;
    $book->author = $request->author;
    $book->date_of_publish = $request->date_of_publish;
    $book->category_id = $request->category_id;
    
    if ($request->hasFile('image')) {
        $book->image = $request->file('image')->store('books/images', 'public');
    }
    
    if ($request->hasFile('pdf')) {
        $book->pdf = $request->file('pdf')->store('books/pdfs', 'public');
    }
    
    $book->save();
    
    return redirect()->route('books.index')->with('success', 'Book updated successfully!');
}

public function destroy($id)
{
    $book = Book::findOrFail($id);
    $book->delete();
    return redirect()->route('books.index')->with('success', 'Book deleted successfully!');
}
}