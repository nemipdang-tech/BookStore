<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

// Display all books
Route::get('/', [BookController::class, 'index'])->name('books.index');

// Create
Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
Route::post('/books', [BookController::class, 'store'])->name('books.store');

// Edit
Route::get('/books/{id}/edit', [BookController::class, 'edit'])->name('books.edit');
Route::put('/books/{id}', [BookController::class, 'update'])->name('books.update');

// Delete
Route::delete('/books/{id}', [BookController::class, 'destroy'])->name('books.destroy');