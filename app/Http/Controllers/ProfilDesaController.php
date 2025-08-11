<?php

namespace App\Http\Controllers;

use App\Models\ProfilDesa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilDesaController extends Controller
{
    public function index()
    {
        $profilDesa = ProfilDesa::orderBy('updated_at', 'desc')->paginate(10);
        return view('admin.profile_desa.index', compact('profilDesa'));
    }

    public function create()
    {
        return view('admin.profile_desa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_desa'    => 'required|max:100',
            'kepala_desa'  => 'nullable|max:100',
            'deskripsi'    => 'nullable',
            'foto_desa'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        // Upload foto desa
        if ($request->hasFile('foto_desa')) {
            $data['foto_desa'] = $request->file('foto_desa')->store('foto_desa', 'public');
        }

        ProfilDesa::create($data);

        return redirect()->route('admin.profile_desa.index')
            ->with('success', 'Profil desa berhasil ditambahkan.');
    }

    public function edit(ProfilDesa $profilDesa)
    {
        return view('admin.profile_desa.edit', compact('profilDesa'));
    }

    public function update(Request $request, ProfilDesa $profilDesa)
    {
        $request->validate([
            'nama_desa'    => 'required|max:100',
            'kepala_desa'  => 'nullable|max:100',
            'deskripsi'    => 'nullable',
            'foto_desa'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        // Upload foto baru jika ada
        if ($request->hasFile('foto_desa')) {
            // Hapus foto lama jika ada
            if ($profilDesa->foto_desa && Storage::disk('public')->exists($profilDesa->foto_desa)) {
                Storage::disk('public')->delete($profilDesa->foto_desa);
            }
            $data['foto_desa'] = $request->file('foto_desa')->store('foto_desa', 'public');
        }

        $profilDesa->update($data);

        return redirect()->route('admin.profile_desa.index')
            ->with('success', 'Profil desa berhasil diperbarui.');
    }

    public function destroy(ProfilDesa $profilDesa)
    {
        // Hapus foto jika ada
        if ($profilDesa->foto_desa && Storage::disk('public')->exists($profilDesa->foto_desa)) {
            Storage::disk('public')->delete($profilDesa->foto_desa);
        }

        $profilDesa->delete();

        return back()->with('success', 'Profil desa berhasil dihapus.');
    }
}
