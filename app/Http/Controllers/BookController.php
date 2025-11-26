<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
public function index(Request $request)
{
    $query = Book::query();

    // Search
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('title', 'like', '%' . $search . '%')
              ->orWhere('author', 'like', '%' . $search . '%');
        });
    }

    // Filter by genre
    if ($request->filled('genre')) {
        $query->where('genre', $request->genre);
    }

    // Filter by author
    if ($request->filled('author')) {
        $query->where('author', $request->author);
    }

    // Filter by price range
    if ($request->filled('price_min')) {
        $query->where('price', '>=', $request->price_min);
    }
    if ($request->filled('price_max')) {
        $query->where('price', '<=', $request->price_max);
    }

    $books = $query->paginate(12);
    $genres = Book::select('genre')->distinct()->get();
    $authors = Book::select('author')->distinct()->get();

    return view('books.index', compact('books', 'genres', 'authors'));
}}
