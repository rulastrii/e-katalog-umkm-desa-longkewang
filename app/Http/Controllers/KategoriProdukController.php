<?php

namespace App\Http\Controllers;

use App\Models\KategoriProduk;
use Illuminate\Http\Request;

class KategoriProdukController extends Controller
{
    public function index()
    {
        $kategori = KategoriProduk::orderBy('created_at', 'asc')->paginate(10); // 10 per halaman

        return view('admin.kategori.index', compact('kategori'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nama_kategori' => 'required|max:100']);
        KategoriProduk::create($request->all());
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

   
public function edit(KategoriProduk $kategori)
{
    return view('admin.kategori.edit', compact('kategori'));
}

public function update(Request $request, KategoriProduk $kategori)
{
    $request->validate(['nama_kategori' => 'required|max:100']);
    $kategori->update($request->all());
    return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil diperbarui.');
}

public function destroy(KategoriProduk $kategori)
{
    $kategori->delete();
    return back()->with('success', 'Kategori berhasil dihapus.');
}

}
