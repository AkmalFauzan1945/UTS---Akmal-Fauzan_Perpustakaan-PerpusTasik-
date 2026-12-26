<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalAnggota' => Anggota::count(),
            'totalKategori' => Kategori::count(),
            'totalBuku' => Buku::count(),
            'totalStok' => Buku::sum('stok'),
            'pinjamAktif' => Peminjaman::where('status', 'dipinjam')->count(),
            'peminjamanTerbaru' => Peminjaman::with(['anggota', 'user', 'details.buku'])
                ->latest('id')
                ->take(5)
                ->get(),
        ]);
    }
}
