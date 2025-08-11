<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UmkmController extends Controller
{
    public function index()
    {
        $umkm = Umkm::orderBy('created_at', 'asc')->paginate(10);
        return view('admin.umkm.index', compact('umkm'));
    }

    public function create()
    {
        return view('admin.umkm.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_umkm' => 'required|max:100',
            'pemilik' => 'required|max:100',
            'deskripsi' => 'nullable',
            'alamat' => 'nullable',
            'no_wa' => 'nullable|max:20',
            'email' => 'nullable|email|max:100',
            'foto_logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        // Upload foto logo
        if ($request->hasFile('foto_logo')) {
            $data['foto_logo'] = $request->file('foto_logo')->store('umkm_logo', 'public');
        }

        Umkm::create($data);

        return redirect()->route('admin.umkm.index')->with('success', 'UMKM berhasil ditambahkan.');
    }

    public function edit(Umkm $umkm)
    {
        return view('admin.umkm.edit', compact('umkm'));
    }

    public function update(Request $request, Umkm $umkm)
    {
        $request->validate([
            'nama_umkm' => 'required|max:100',
            'pemilik' => 'required|max:100',
            'deskripsi' => 'nullable',
            'alamat' => 'nullable',
            'no_wa' => 'nullable|max:20',
            'email' => 'nullable|email|max:100',
            'foto_logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        // Upload foto baru jika ada
        if ($request->hasFile('foto_logo')) {
            // Hapus foto lama jika ada
            if ($umkm->foto_logo && Storage::disk('public')->exists($umkm->foto_logo)) {
                Storage::disk('public')->delete($umkm->foto_logo);
            }
            $data['foto_logo'] = $request->file('foto_logo')->store('umkm_logo', 'public');
        }

        $umkm->update($data);

        return redirect()->route('admin.umkm.index')->with('success', 'UMKM berhasil diperbarui.');
    }

    public function destroy(Umkm $umkm)
    {
        // Hapus foto logo jika ada
        if ($umkm->foto_logo && Storage::disk('public')->exists($umkm->foto_logo)) {
            Storage::disk('public')->delete($umkm->foto_logo);
        }

        $umkm->delete();
        return back()->with('success', 'UMKM berhasil dihapus.');
    }
}
