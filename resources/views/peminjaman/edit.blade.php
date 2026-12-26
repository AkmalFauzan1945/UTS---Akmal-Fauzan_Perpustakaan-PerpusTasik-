@extends('layouts.app')

@section('title', 'Edit Peminjaman - Perpustasik')

@section('content')
<div class="table-panel">
    <div class="table-panel-header">
        <div>
            <h1 class="page-heading">Edit Peminjaman</h1>
            <p class="page-sub">Perbarui status atau tanggal transaksi peminjaman</p>
        </div>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-light">Kembali</a>
    </div>

    <form action="{{ route('peminjaman.update', ['peminjaman' => $peminjaman->id]) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group" style="margin-bottom: 14px;">
            <label for="anggota_id">Anggota</label>
            <select id="anggota_id" name="anggota_id" class="form-control" required>
                @foreach ($anggota as $a)
                    <option value="{{ $a->id }}" {{ old('anggota_id', $peminjaman->anggota_id) == $a->id ? 'selected' : '' }}>
                        {{ $a->kode_anggota }} - {{ $a->nama }}
                    </option>
                @endforeach
            </select>
            @error('anggota_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group" style="margin-bottom: 14px;">
            <label>Daftar Buku Dipinjam</label>
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px;">
                @forelse ($peminjaman->detailPeminjaman as $d)
                    <div>{{ $d->buku->kode_buku ?? '-' }} - {{ $d->buku->judul ?? '-' }} (Jumlah: {{ $d->jumlah }})</div>
                @empty
                    <div class="page-sub">Tidak ada detail buku.</div>
                @endforelse
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 14px;">
            <label for="tanggal_pinjam">Tanggal Pinjam</label>
            <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', $peminjaman->tanggal_pinjam) }}" class="form-control" required>
            @error('tanggal_pinjam')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group" style="margin-bottom: 14px;">
            <label for="tanggal_kembali">Tanggal Kembali</label>
            <input type="date" id="tanggal_kembali" name="tanggal_kembali" value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali) }}" class="form-control">
            @error('tanggal_kembali')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group" style="margin-bottom: 18px;">
            <label for="status">Status</label>
            <select id="status" name="status" class="form-control" required>
                <option value="dipinjam" {{ old('status', $peminjaman->status) === 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                <option value="dikembalikan" {{ old('status', $peminjaman->status) === 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
            </select>
            @error('status')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Update Transaksi</button>
    </form>
</div>
@endsection
