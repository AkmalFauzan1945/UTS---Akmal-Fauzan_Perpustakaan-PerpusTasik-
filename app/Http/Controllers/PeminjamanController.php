<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\DetailPeminjaman;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['anggota', 'user', 'detailPeminjaman.buku'])
            ->orderByDesc('id');

        if ($request->filled('status') && in_array($request->status, ['dipinjam', 'dikembalikan'], true)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->whereHas('anggota', function ($sub) use ($q) {
                $sub->where('nama', 'like', "%{$q}%")
                    ->orWhere('kode_anggota', 'like', "%{$q}%");
            });
        }

        $peminjaman = $query->paginate(10)->withQueryString();

        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        $anggota = Anggota::orderBy('nama')->get();
        $buku = Buku::where('stok', '>', 0)->orderBy('judul')->get();

        return view('peminjaman.create', compact('anggota', 'buku'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'anggota_id'      => ['required', 'exists:anggota,id'],
            'tanggal_pinjam'  => ['required', 'date'],
            'tanggal_kembali' => ['nullable', 'date', 'after_or_equal:tanggal_pinjam'],
            'buku_id'         => ['required', 'exists:buku,id'],
            'jumlah'          => ['required', 'integer', 'min:1'],
        ]);

        try {
            DB::transaction(function () use ($validated) {
                $buku = Buku::lockForUpdate()->findOrFail($validated['buku_id']);

                if ($buku->stok < $validated['jumlah']) {
                    throw new \RuntimeException("Stok buku \"{$buku->judul}\" tidak mencukupi (tersedia: {$buku->stok}).");
                }

                $peminjaman = Peminjaman::create([
                    'anggota_id'      => $validated['anggota_id'],
                    'user_id'         => Auth::id(),
                    'tanggal_pinjam'  => $validated['tanggal_pinjam'],
                    'tanggal_kembali' => $validated['tanggal_kembali'] ?? null,
                    'status'          => 'dipinjam',
                ]);

                DetailPeminjaman::create([
                    'peminjaman_id' => $peminjaman->id,
                    'buku_id'       => $buku->id,
                    'jumlah'        => $validated['jumlah'],
                ]);

                $buku->decrement('stok', $validated['jumlah']);
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('peminjaman.index')
            ->with('success', 'Transaksi peminjaman berhasil disimpan.');
    }

    public function edit(Peminjaman $peminjaman)
    {
        $peminjaman->load(['anggota', 'detailPeminjaman.buku']);
        $anggota = Anggota::orderBy('nama')->get();

        return view('peminjaman.edit', compact('peminjaman', 'anggota'));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $validated = $request->validate([
            'anggota_id'      => ['required', 'exists:anggota,id'],
            'tanggal_pinjam'  => ['required', 'date'],
            'tanggal_kembali' => ['nullable', 'date', 'after_or_equal:tanggal_pinjam'],
            'status'          => ['required', 'in:dipinjam,dikembalikan'],
        ]);

        DB::transaction(function () use ($validated, $peminjaman) {
            $statusLama = $peminjaman->status;
            $statusBaru = $validated['status'];

            $peminjaman->load('detailPeminjaman');

            if ($statusLama === 'dipinjam' && $statusBaru === 'dikembalikan') {
                foreach ($peminjaman->detailPeminjaman as $detail) {
                    $buku = Buku::lockForUpdate()->find($detail->buku_id);
                    if ($buku) {
                        $buku->increment('stok', $detail->jumlah);
                    }
                }
                if (empty($validated['tanggal_kembali'])) {
                    $validated['tanggal_kembali'] = now()->toDateString();
                }
            } elseif ($statusLama === 'dikembalikan' && $statusBaru === 'dipinjam') {
                foreach ($peminjaman->detailPeminjaman as $detail) {
                    $buku = Buku::lockForUpdate()->find($detail->buku_id);
                    if ($buku) {
                        if ($buku->stok < $detail->jumlah) {
                            throw new \RuntimeException("Stok buku \"{$buku->judul}\" tidak cukup untuk mengembalikan status ke dipinjam.");
                        }
                        $buku->decrement('stok', $detail->jumlah);
                    }
                }
            }

            $peminjaman->update([
                'anggota_id'      => $validated['anggota_id'],
                'tanggal_pinjam'  => $validated['tanggal_pinjam'],
                'tanggal_kembali' => $validated['tanggal_kembali'] ?? null,
                'status'          => $statusBaru,
            ]);
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil diperbarui.');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        DB::transaction(function () use ($peminjaman) {
            $peminjaman->load('detailPeminjaman');

            if ($peminjaman->status === 'dipinjam') {
                foreach ($peminjaman->detailPeminjaman as $detail) {
                    $buku = Buku::lockForUpdate()->find($detail->buku_id);
                    if ($buku) {
                        $buku->increment('stok', $detail->jumlah);
                    }
                }
            }

            $peminjaman->detailPeminjaman()->delete();
            $peminjaman->delete();
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Transaksi peminjaman berhasil dihapus.');
    }
}
