<?php

namespace App\Http\Controllers;

abstract class Controller
{
}
// namespace App\Http\Controllers;

// use App\Models\Book;
// use App\Models\Category;
// use Illuminate\Http\Request;

// class BookController extends Controller
// {
//     // Display the book list with filtering
//     public function index(Request $request)
//     {
//         $query = Book::with('category');

//         // Search functionality
//         if ($request->filled('search')) {
//             $search = $request->search;
//             $query->where(function($q) use ($search) {
//                 $q->where('book_name', 'LIKE', "%{$search}%")
//                   ->orWhere('author', 'LIKE', "%{$search}%");
//             });
//         }

//         // Category filter
//         if ($request->filled('category')) {
//             $query->where('category_id', $request->category);
//         }

//         $books = $query->latest()->paginate(10);
//         $categories = Category::all();

//         return view('books.index', compact('books', 'categories'));
//     }

//     // Show create book form
//     public function create()
//     {
//         $categories = Category::all();
//         return view('books.create', compact('categories'));
//     }

//     // Store new book
//     public function store(Request $request)
//     {
//         $request->validate([
//             'book_name' => 'required|string|max:255',
//             'author' => 'required|string|max:255',
//             'date_of_publish' => 'required|date',
//             'category_id' => 'required|exists:categories,id'
//         ]);

//         Book::create($request->all());

//         return redirect('/')->with('success', 'Book added successfully!');
//     }

//     // Show edit form
//     public function edit($id)
//     {
//         $book = Book::findOrFail($id);
//         $categories = Category::all();
//         return view('books.edit', compact('book', 'categories'));
//     }

//     // Update book
//     public function update(Request $request, $id)
//     {
//         $request->validate([
//             'book_name' => 'required|string|max:255',
//             'author' => 'required|string|max:255',
//             'date_of_publish' => 'required|date',
//             'category_id' => 'required|exists:categories,id'
//         ]);

//         $book = Book::findOrFail($id);
//         $book->update($request->all());

//         return redirect('/')->with('success', 'Book updated successfully!');
//     }

//     // Delete book
//     public function destroy($id)
//     {
//         $book = Book::findOrFail($id);
//         $book->delete();

//         return redirect('/')->with('success', 'Book deleted successfully!');
//     }
// }