<?php

namespace App\Http\Controllers;

use App\Models\Kontak;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function index()
    {
        $kontak = Kontak::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.kontak.index', compact('kontak'));
    }

    public function create()
    {
        return view('admin.kontak.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'  => 'required|max:100',
            'email' => 'nullable|email|max:100',
            'pesan' => 'required',
        ]);

        Kontak::create($request->only(['nama', 'email', 'pesan']));

        return redirect()->route('admin.kontak.index')
            ->with('success', 'Pesan kontak berhasil dikirim.');
    }

    public function show(Kontak $kontak)
    {
        return view('admin.kontak.show', compact('kontak'));
    }

    public function edit(Kontak $kontak)
    {
        return view('admin.kontak.edit', compact('kontak'));
    }

    public function update(Request $request, Kontak $kontak)
    {
        $request->validate([
            'nama'  => 'required|max:100',
            'email' => 'nullable|email|max:100',
            'pesan' => 'required',
        ]);

        $kontak->update($request->only(['nama', 'email', 'pesan']));

        return redirect()->route('admin.kontak.index')
            ->with('success', 'Pesan kontak berhasil diperbarui.');
    }

    public function destroy(Kontak $kontak)
    {
        $kontak->delete();
        return back()->with('success', 'Pesan kontak berhasil dihapus.');
    }
}
