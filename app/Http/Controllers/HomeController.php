<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil buku terbaru
        $books = Book::latest()->take(6)->get();
        
        // Ambil genre unik dari kolom 'genre' di tabel books
        $genres = Book::select('genre', \DB::raw('COUNT(*) as book_count'))
                    ->whereNotNull('genre')
                    ->groupBy('genre')
                    ->orderBy('book_count', 'desc')
                    ->limit(5)
                    ->pluck('genre');
        
        return view('index', compact('books', 'genres'));
    }
}