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

    public function store(Request $request)
    {
        $request->validate([
            'nama_desa'   => 'required|max:100',
            'kepala_desa' => 'nullable|max:100',
            'deskripsi'   => 'nullable',
            'foto_desa'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['nama_desa', 'kepala_desa', 'deskripsi']);

        if ($request->hasFile('foto_desa')) {
            $data['foto_desa'] = $request->file('foto_desa')->store('foto_desa', 'public');
        }

        ProfilDesa::create($data);

        return redirect()->route('admin.profile_desa.index')->with('success', 'Profil desa berhasil ditambahkan.');
    }

    public function update(Request $request, ProfilDesa $profile_desa)
    {
        $request->validate([
            'nama_desa'   => 'required|max:100',
            'kepala_desa' => 'nullable|max:100',
            'deskripsi'   => 'nullable',
            'foto_desa'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['nama_desa', 'kepala_desa', 'deskripsi']);

        if ($request->hasFile('foto_desa')) {
            if ($profile_desa->foto_desa && Storage::disk('public')->exists($profile_desa->foto_desa)) {
                Storage::disk('public')->delete($profile_desa->foto_desa);
            }
            $data['foto_desa'] = $request->file('foto_desa')->store('foto_desa', 'public');
        }

        $profile_desa->update($data);

        return redirect()->route('admin.profile_desa.index')->with('success', 'Profil desa berhasil diperbarui.');
    }

    public function destroy(ProfilDesa $profile_desa)
    {
        if ($profile_desa->foto_desa && Storage::disk('public')->exists($profile_desa->foto_desa)) {
            Storage::disk('public')->delete($profile_desa->foto_desa);
        }

        $profile_desa->delete();

        return back()->with('success', 'Profil desa berhasil dihapus.');
    }
}
