<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::with('kategori')->orderByDesc('id');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('kode_buku', 'like', "%{$q}%")
                    ->orWhere('judul', 'like', "%{$q}%")
                    ->orWhere('pengarang', 'like', "%{$q}%")
                    ->orWhere('penerbit', 'like', "%{$q}%");
            });
        }

        $buku = $query->paginate(10)->withQueryString();

        return view('buku.index', compact('buku'));
    }

    public function create()
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();
        return view('buku.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_buku'    => ['required', 'string', 'max:30', 'unique:buku,kode_buku'],
            'judul'        => ['required', 'string', 'max:150'],
            'pengarang'    => ['required', 'string', 'max:100'],
            'penerbit'     => ['required', 'string', 'max:100'],
            'tahun_terbit' => ['required', 'digits:4', 'integer', 'min:1901', 'max:2155'],
            'kategori_id'  => ['required', 'exists:kategori,id'],
            'stok'         => ['required', 'integer', 'min:0'],
        ], [
            'kode_buku.max'       => 'Kode buku maksimal 30 karakter.',
            'kode_buku.unique'    => 'Kode buku sudah digunakan.',
            'tahun_terbit.digits' => 'Tahun terbit harus 4 digit (contoh: 2024).',
        ]);

        Buku::create($validated);

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Buku $buku)
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();
        return view('buku.edit', compact('buku', 'kategori'));
    }

    public function update(Request $request, Buku $buku)
    {
        $validated = $request->validate([
            'kode_buku'    => ['required', 'string', 'max:30', 'unique:buku,kode_buku,' . $buku->id],
            'judul'        => ['required', 'string', 'max:150'],
            'pengarang'    => ['required', 'string', 'max:100'],
            'penerbit'     => ['required', 'string', 'max:100'],
            'tahun_terbit' => ['required', 'digits:4', 'integer', 'min:1901', 'max:2155'],
            'kategori_id'  => ['required', 'exists:kategori,id'],
            'stok'         => ['required', 'integer', 'min:0'],
        ], [
            'kode_buku.max'       => 'Kode buku maksimal 30 karakter.',
            'kode_buku.unique'    => 'Kode buku sudah digunakan.',
            'tahun_terbit.digits' => 'Tahun terbit harus 4 digit (contoh: 2024).',
        ]);

        $buku->update($validated);

        return redirect()->route('buku.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        if ($buku->detailPeminjaman()->exists()) {
            return redirect()->route('buku.index')
                ->with('error', 'Buku tidak bisa dihapus karena masih tercatat di transaksi peminjaman.');
        }

        $buku->delete();

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil dihapus.');
    }
}
