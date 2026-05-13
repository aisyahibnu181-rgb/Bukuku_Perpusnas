<?php

namespace App\Http\Controllers;

use App\Models\categories;
use App\Models\Categories as ModelsCategories;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    // Menamilkan data
    public function index() {
        $categories = Categories::all();
        return view('admin.category.index', compact('categories'));
    }

    // Menambahkan data kategori
    public function store(Request $request) {
        // dd($request->all());

        // validasi apakah datanya benar dan sesuai harapan
        $request->validate([
            'name' =>'required|string|max:225',
        ],[
            'name.required' => 'Nama Kategori Wajib Diisi'
        ]);

        // proses menyimpan dalam data base
        Categories::create([
            'id' => $request->id,
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);


        return back()->with('success', 'kategori berhasil ditambahkan');
    }

    // Update data
    public function update(Request $request, $id) {
        // validasi apakah datanya benar dan sesuai harapan
        $request->validate([
            'name' =>'required|string|max:225',
        ],[
            'name.required' => 'Nama Kategori Wajib Diisi'
        ]);

        // pengecekan id, apakah datanya ada atau tida
        $categori = Categories::findOrFail($id);
        // proses update dalam data base
        $categori->update([
            'id' => $request->id,
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);


        return back()->with('success', 'kategori berhasil diperbarui');
    }

    // Hapus kategori
    public function destroy($id) {
        // cek data
        $category = Categories::findOrFail($id);
        //menghapus data
        $category->delete();

        return back()->with('success', 'kategori berhasil dihapus');
    }
}