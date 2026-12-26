<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\DetailPeminjaman;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DetailPeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with('anggota')->orderByDesc('id')->get();
        $buku = Buku::orderBy('judul')->get();
        $riwayat = DetailPeminjaman::with(['peminjaman.anggota', 'buku'])
            ->orderByDesc('id')
            ->paginate(10);

        return view('detailpeminjaman.index', compact('peminjaman', 'buku', 'riwayat'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'peminjaman_id' => ['required', 'exists:peminjaman,id'],
            'buku_id'       => ['required', 'exists:buku,id'],
            'jumlah'        => ['required', 'integer', 'min:1'],
        ]);

        try {
            DB::transaction(function () use ($validated) {
                $peminjaman = Peminjaman::findOrFail($validated['peminjaman_id']);
                $buku = Buku::lockForUpdate()->findOrFail($validated['buku_id']);

                if ($peminjaman->status === 'dipinjam' && $buku->stok < $validated['jumlah']) {
                    throw new \RuntimeException("Stok \"{$buku->judul}\" kurang (tersedia: {$buku->stok}).");
                }

                $existing = DetailPeminjaman::where('peminjaman_id', $peminjaman->id)
                    ->where('buku_id', $buku->id)
                    ->first();

                if ($existing) {
                    $existing->increment('jumlah', $validated['jumlah']);
                } else {
                    DetailPeminjaman::create([
                        'peminjaman_id' => $peminjaman->id,
                        'buku_id'       => $buku->id,
                        'jumlah'        => $validated['jumlah'],
                    ]);
                }

                if ($peminjaman->status === 'dipinjam') {
                    $buku->decrement('stok', $validated['jumlah']);
                }
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('detail-peminjaman.index')
            ->with('success', 'Detail peminjaman berhasil disimpan.');
    }

    public function destroy(DetailPeminjaman $detailPeminjaman)
    {
        DB::transaction(function () use ($detailPeminjaman) {
            $peminjaman = $detailPeminjaman->peminjaman;

            if ($peminjaman && $peminjaman->status === 'dipinjam') {
                $buku = Buku::lockForUpdate()->find($detailPeminjaman->buku_id);
                if ($buku) {
                    $buku->increment('stok', $detailPeminjaman->jumlah);
                }
            }

            $detailPeminjaman->delete();
        });

        return redirect()->route('detail-peminjaman.index')
            ->with('success', 'Item detail peminjaman dihapus.');
    }
}
