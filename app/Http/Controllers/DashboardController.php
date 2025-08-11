<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\About;
use App\Models\ProfilDesa; // tambahkan
use App\Models\Produk;
use App\Models\KategoriProduk;
use App\Models\Umkm;
use App\Models\Visitor;
use App\Models\Team;
use App\Models\Kontak; // tambahkan di atas
use App\Models\Dokumentasi; // tambahkan di atas

class DashboardController extends Controller
{
    public function index(Request $request)
    {
		$ip = $request->ip();

    // Simpan jika IP belum tercatat hari ini
    if (!Visitor::where('ip', $ip)->whereDate('created_at', today())->exists()) {
        Visitor::create(['ip' => $ip]);
    }

    $totalVisitors = Visitor::count();
		
		
        $profile = ProfilDesa::first(); // ambil satu data profil desa
        // Ambil data about pertama atau sesuai kebutuhan
        $about = About::first(); 
        $umkm = Umkm::first(); 
 $kategori = KategoriProduk::all();
    $produk = Produk::with('kategori')->get();
	 $kontak = Kontak::latest()->get(); // ambil semua kontak, urut terbaru
 $dokumentasi = Dokumentasi::latest()->get();
    $teams = Team::all();
        return view('admin.dashboard', compact('about', 'totalVisitors', 'umkm', 'profile', 'kategori', 'produk', 'teams', 'kontak', 'dokumentasi'));
    }
}
