<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $query = Anggota::orderByDesc('id');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('kode_anggota', 'like', "%{$q}%")
                    ->orWhere('nama', 'like', "%{$q}%")
                    ->orWhere('no_hp', 'like', "%{$q}%")
                    ->orWhere('alamat', 'like', "%{$q}%");
            });
        }

        $anggota = $query->paginate(10)->withQueryString();

        return view('anggota.index', compact('anggota'));
    }

    public function create()
    {
        return view('anggota.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_anggota'  => ['required', 'string', 'max:50', 'unique:anggota,kode_anggota'],
            'nama'          => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'no_hp'         => ['nullable', 'string', 'max:20'],
            'alamat'        => ['nullable', 'string'],
        ]);

        $validated['created_at'] = now();

        Anggota::create($validated);

        return redirect()->route('anggota.index')
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function edit(Anggota $anggota)
    {
        return view('anggota.edit', compact('anggota'));
    }

    public function update(Request $request, Anggota $anggota)
    {
$validated = $request->validate([
    'kode_anggota'  => ['required', 'string', 'max:50', 'unique:anggota,kode_anggota,' . $anggota->id],
    'nama'          => ['required', 'string', 'max:100'],
    'jenis_kelamin' => ['required', 'in:L,P'],
    'no_hp'         => ['nullable', 'regex:/^[0-9+\-\s]+$/', 'max:15'],
    'alamat'        => ['nullable', 'string'],
], [
    'no_hp.max'   => 'Nomor HP terlalu panjang! Maksimal :max karakter.',
    'no_hp.regex' => 'Nomor HP hanya boleh berisi angka, spasi, tanda +, atau -.',
]);


        $anggota->update($validated);

        return redirect()->route('anggota.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Anggota $anggota)
    {
        if ($anggota->peminjaman()->exists()) {
            return redirect()->route('anggota.index')
                ->with('error', 'Anggota masih memiliki data peminjaman.');
        }

        $anggota->delete();

        return redirect()->route('anggota.index')
            ->with('success', 'Anggota berhasil dihapus.');
    }
}
