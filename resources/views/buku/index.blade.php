@extends('layouts.app')

@section('title', 'Buku - Perpustasik')

@section('content')
<div class="table-panel">
    <div class="table-panel-header">
        <div>
            <h1 class="page-heading">Data Buku</h1>
            <p class="page-sub">Kelola koleksi buku perpustakaan</p>
        </div>
        <a href="{{ route('buku.create') }}" class="btn btn-primary">+ Tambah Buku</a>
    </div>

    <div class="table-toolbar">
        <form method="GET" action="{{ route('buku.index') }}" style="display: flex; gap: 8px; flex-wrap: wrap;">
            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari kode / judul / pengarang..."
                class="form-control"
                style="width: 260px;"
            >
            <button type="submit" class="btn btn-secondary">Cari</button>
            @if (request()->filled('q'))
                <a href="{{ route('buku.index') }}" class="btn btn-light">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 55px;">No</th>
                    <th>Kode</th>
                    <th>Judul</th>
                    <th>Pengarang</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Kategori</th>
                    <th style="width: 80px;">Stok</th>
                    <th style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($buku as $item)
                    <tr>
                        <td>{{ method_exists($buku, 'firstItem') ? ($buku->firstItem() + $loop->index) : $loop->iteration }}</td>
                        <td>{{ $item->kode_buku }}</td>
                        <td class="col-name">{{ $item->judul }}</td>
                        <td>{{ $item->pengarang }}</td>
                        <td>{{ $item->penerbit }}</td>
                        <td>{{ $item->tahun_terbit }}</td>
                        <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                        <td>{{ $item->stok }}</td>
                        <td>
                            <a href="{{ route('buku.edit', ['buku' => $item->id]) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form
                                action="{{ route('buku.destroy', ['buku' => $item->id]) }}"
                                method="POST"
                                style="display: inline-block;"
                                onsubmit="return confirm('Hapus buku ini?');"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="9">Belum ada data buku.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if (method_exists($buku, 'links'))
        <div style="margin-top: 14px;">
            {{ $buku->links() }}
        </div>
    @endif
</div>
@endsection
