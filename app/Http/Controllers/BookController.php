<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use App\Http\Requests\BookRequest;
use App\Models\Book;
use App\Models\Categories;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index() {
        $books = Book::with('category')->latest()->get();
        return view('admin.book.index', compact('books'));
    }

    public function create() {
        $categories = Categories::all();
        return view('admin.book.create', compact('categories'));
    }

    public function upload(BookRequest $request) {
        // dd($request->all());

        // $request->validate([
        //     'category_id'  => 'required',
        //     'title'        => 'required', 
        //     'author'       => 'required',
        //     'publisher'    => 'required',
        //     'year'         => 'required|integer',
        //     'stock'        => 'required|integer',
        //     'cover'        => 'required|image|mimes:jpg,jpeg,png|max:2048',
        //     'description'  => 'required',
        // ]);

        // data cover berupa image
        $coverPath = null;
        // cek apakah data
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('cover', 'public');
        } 
        Book::create([
            'category_id'=> $request->category_id,
            'title' => $request->title,
            'author' => $request->author,
            'publisher' => $request->publisher,
            'year' => $request->year,
            'stock' => $request->stock,
            'cover' => $coverPath,
            'description' => $request->description,
        ]);

        return redirect(route('admin.book.index'))->with('berhasil ditambahkan');
    }

    public function detail ($id) {
        $book = Book::with('category')->findOrFail($id);
        return view('admin.book.detail', compact('book'));
    }

    public function edit($id) {
        $categories = Categories::all();
        $book = Book::with('category')->findOrFail($id);
        return view('admin.book.edit', compact('categories', 'book'));
    }

    public function update(BookRequest $request, $id) {
        $book = Book::findOrFail($id);

        // Handle Cover
        if($request->hasFile('cover')) {
            // menghapus cover yang lama
            if($book->cover && Storage::disk('public')->exists($book->cover)) {
                Storage::disk('public')->delete($book->cover);
            }

            // upload cover baru
            $coverPath = $request->file('cover')->store('cover', 'public');
        } else {
            // kalau tidak upload cover baru
            $coverPath = $book->cover;
        }

        // update data book
        $book->update([
            'category_id'=> $request->category_id,
            'title' => $request->title,
            'author' => $request->author,
            'publisher' => $request->publisher,
            'year' => $request->year,
            'stock' => $request->stock,
            'cover' => $coverPath,
            'description' => $request->description,
        ]);
        return redirect(route('admin.book.index'))->with('buku berhasil di update');
    }

    public function destroy($id) {
        $book = Book::findOrFail($id);
        $book->delete();
        if($book->cover && Storage::disk('public')->exists($book->cover)) {
            Storage::disk('public')->delete($book->cover);
        } $book->delete();
        

        return back()->with('success', 'Buku berhasil dihapus');
    }

    
 }

