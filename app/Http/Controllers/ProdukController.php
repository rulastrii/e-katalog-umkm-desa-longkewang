<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Umkm;
use App\Models\KategoriProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index()
{
    $produk = Produk::with(['umkm', 'kategori'])
        ->orderBy('created_at', 'asc')
        ->paginate(10);

    $kategori = KategoriProduk::orderBy('nama_kategori', 'asc')->get();
    $umkm = Umkm::orderBy('nama_umkm', 'asc')->get();

    return view('admin.produk.index', compact('produk', 'kategori', 'umkm'));
}

public function show($id)
{
    $produk = Produk::with(['umkm', 'kategori'])->findOrFail($id);
    return view('admin.produk.show', compact('produk'));
}

public function show_public($id)
{
    $produk = Produk::with(['umkm', 'kategori'])->findOrFail($id);
    return view('produk.show', compact('produk'));
}

    public function create()
    {
        $umkm = Umkm::orderBy('nama_umkm', 'asc')->get();
        $kategori = KategoriProduk::orderBy('nama_kategori', 'asc')->get();

        return view('admin.produk.create', compact('umkm', 'kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'umkm_id'       => 'nullable|exists:umkm,id',
            'kategori_id'   => 'nullable|exists:kategori_produk,id',
            'nama_produk'   => 'required|max:100',
            'deskripsi'     => 'nullable',
            'harga'         => 'required|integer|min:0',
            'stok'          => 'required|integer|min:0',
            'foto_produk'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        // Upload foto produk
        if ($request->hasFile('foto_produk')) {
            $data['foto_produk'] = $request->file('foto_produk')->store('produk', 'public');
        }

        Produk::create($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        $umkm = Umkm::orderBy('nama_umkm', 'asc')->get();
        $kategori = KategoriProduk::orderBy('nama_kategori', 'asc')->get();

        return view('admin.produk.edit', compact('produk', 'umkm', 'kategori'));
    }

    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'umkm_id'       => 'nullable|exists:umkm,id',
            'kategori_id'   => 'nullable|exists:kategori_produk,id',
            'nama_produk'   => 'required|max:100',
            'deskripsi'     => 'nullable',
            'harga'         => 'required|integer|min:0',
            'stok'          => 'required|integer|min:0',
            'foto_produk'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        // Upload foto baru jika ada
        if ($request->hasFile('foto_produk')) {
            // Hapus foto lama jika ada
            if ($produk->foto_produk && Storage::disk('public')->exists($produk->foto_produk)) {
                Storage::disk('public')->delete($produk->foto_produk);
            }
            $data['foto_produk'] = $request->file('foto_produk')->store('produk', 'public');
        }

        $produk->update($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        // Hapus foto jika ada
        if ($produk->foto_produk && Storage::disk('public')->exists($produk->foto_produk)) {
            Storage::disk('public')->delete($produk->foto_produk);
        }

        $produk->delete();
        return back()->with('success', 'Produk berhasil dihapus.');
    }
}
