<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index () {
        //get data book
        $books = Book::latest()->take(5)->get();
        return view('welcome', compact('books'));
    }
}
