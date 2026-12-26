@extends('layouts.app')

@section('title', 'Edit Buku - Perpustasik')

@section('content')
<div class="table-panel">
    <div class="table-panel-header">
        <div>
            <h1 class="page-heading">Edit Buku</h1>
            <p class="page-sub">Perbarui data koleksi buku</p>
        </div>
        <a href="{{ route('buku.index') }}" class="btn btn-light">Kembali</a>
    </div>

    <form action="{{ route('buku.update', ['buku' => $buku->id]) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group" style="margin-bottom: 14px;">
            <label for="kode_buku">Kode Buku</label>
            <input type="text" id="kode_buku" name="kode_buku" value="{{ old('kode_buku', $buku->kode_buku) }}" class="form-control" maxlength="30" required autofocus>
            @error('kode_buku')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group" style="margin-bottom: 14px;">
            <label for="judul">Judul Buku</label>
            <input type="text" id="judul" name="judul" value="{{ old('judul', $buku->judul) }}" class="form-control" maxlength="150" required>
            @error('judul')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group" style="margin-bottom: 14px;">
            <label for="pengarang">Pengarang</label>
            <input type="text" id="pengarang" name="pengarang" value="{{ old('pengarang', $buku->pengarang) }}" class="form-control" maxlength="100" required>
            @error('pengarang')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group" style="margin-bottom: 14px;">
            <label for="penerbit">Penerbit</label>
            <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}" class="form-control" maxlength="100" required>
            @error('penerbit')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group" style="margin-bottom: 14px;">
            <label for="tahun_terbit">Tahun Terbit</label>
            <input type="number" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" class="form-control" min="1901" max="2155" required>
            @error('tahun_terbit')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group" style="margin-bottom: 14px;">
            <label for="kategori_id">Kategori</label>
            <select id="kategori_id" name="kategori_id" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach ($kategori as $k)
                    <option value="{{ $k->id }}" {{ old('kategori_id', $buku->kategori_id) == $k->id ? 'selected' : '' }}>
                        {{ $k->nama_kategori }}
                    </option>
                @endforeach
            </select>
            @error('kategori_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group" style="margin-bottom: 18px;">
            <label for="stok">Stok</label>
            <input type="number" id="stok" name="stok" value="{{ old('stok', $buku->stok) }}" class="form-control" min="0" required>
            @error('stok')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
