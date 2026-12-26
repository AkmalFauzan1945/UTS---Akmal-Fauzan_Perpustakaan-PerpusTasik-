@extends('layouts.app')

@section('title', 'Tambah Peminjaman - Perpustasik')

@section('content')
<div class="table-panel">
    <div class="table-panel-header">
        <div>
            <h1 class="page-heading">Tambah Peminjaman</h1>
            <p class="page-sub">Catat transaksi peminjaman buku baru</p>
        </div>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-light">Kembali</a>
    </div>

    <form action="{{ route('peminjaman.store') }}" method="POST">
        @csrf

        <div class="form-group" style="margin-bottom: 14px;">
            <label for="anggota_id">Anggota</label>
            <select id="anggota_id" name="anggota_id" class="form-control" required>
                <option value="">-- Pilih Anggota --</option>
                @foreach ($anggota as $a)
                    <option value="{{ $a->id }}" {{ old('anggota_id') == $a->id ? 'selected' : '' }}>
                        {{ $a->kode_anggota }} - {{ $a->nama }}
                    </option>
                @endforeach
            </select>
            @error('anggota_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group" style="margin-bottom: 14px;">
            <label for="buku_id">Buku (Stok Tersedia)</label>
            <select id="buku_id" name="buku_id" class="form-control" required>
                <option value="">-- Pilih Buku --</option>
                @foreach ($buku as $b)
                    <option value="{{ $b->id }}" {{ old('buku_id') == $b->id ? 'selected' : '' }}>
                        {{ $b->kode_buku }} - {{ $b->judul }} (Stok: {{ $b->stok }})
                    </option>
                @endforeach
            </select>
            @error('buku_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group" style="margin-bottom: 14px;">
            <label for="jumlah">Jumlah Pinjam</label>
            <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah', 1) }}" class="form-control" min="1" required>
            @error('jumlah')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group" style="margin-bottom: 14px;">
            <label for="tanggal_pinjam">Tanggal Pinjam</label>
            <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" class="form-control" required>
            @error('tanggal_pinjam')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group" style="margin-bottom: 18px;">
            <label for="tanggal_kembali">Tanggal Kembali (Opsional)</label>
            <input type="date" id="tanggal_kembali" name="tanggal_kembali" value="{{ old('tanggal_kembali') }}" class="form-control">
            @error('tanggal_kembali')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
    </form>
</div>
@endsection
