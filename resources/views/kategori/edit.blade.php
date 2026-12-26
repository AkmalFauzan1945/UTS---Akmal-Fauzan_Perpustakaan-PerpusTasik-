@extends('layouts.app')

@section('title', 'Edit Kategori - Perpustasik')

@section('content')
<div class="table-panel">
    <div class="table-panel-header">
        <div>
            <h1 class="page-heading">Edit Kategori</h1>
            <p class="page-sub">Perbarui data kategori</p>
        </div>
        <a href="{{ route('kategori.index') }}" class="btn btn-light">Kembali</a>
    </div>

    <form action="{{ route('kategori.update', $kategori) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group" style="margin-bottom: 14px;">
            <label for="nama_kategori">Nama Kategori</label>
            <input type="text" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" class="form-control" required autofocus>
            @error('nama_kategori')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
