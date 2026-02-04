<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book; // Import the Book model

class BookController extends Controller
{
    // Show all books
    public function index() {
        $books = Book::all(); // Get all books from the database
        return view('books.index', compact('books')); // Pass books to the view
    }

    // Show form to create a new book
    public function create() {
        return view('books.create');
    }

    // Save new book to database
    public function store(Request $request) {
        // Optional: validate input
        $request->validate([
            'title' => 'required',
            'author' => 'required',
        ]);

        Book::create($request->all()); // Save the new book
        return redirect()->route('books.index'); // Go back to book list
    }

    // Show details of a single book
    public function show(Book $book) {
        return view('books.show', compact('book'));
    }

    // Show form to edit a book
    public function edit(Book $book) {
        return view('books.edit', compact('book'));
    }

    // Update book in database
    public function update(Request $request, Book $book) {
        $request->validate([
            'title' => 'required',
            'author' => 'required',
        ]);

        $book->update($request->all()); // Update the book
        return redirect()->route('books.index');
    }

    // Delete a book
    public function destroy(Book $book) {
        $book->delete(); // Delete the book
        return redirect()->route('books.index');
    }
}
