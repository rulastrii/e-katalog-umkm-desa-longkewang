<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kontak;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama'  => 'required|max:100',
            'email' => 'nullable|email|max:100',
            'pesan' => 'required',
        ]);

        Kontak::create($request->only(['nama', 'email', 'pesan']));

        return back()->with('success', 'Pesan Anda berhasil dikirim!');
    }
}