@extends('layouts.app')

@section('title', 'Kategori - Perpustasik')

@section('content')
<div class="table-panel">
    <div class="table-panel-header">
        <div>
            <h1 class="page-heading">Data Kategori</h1>
            <p class="page-sub">Kelola kategori koleksi buku perpustakaan</p>
        </div>
        <a href="{{ route('kategori.create') }}" class="btn btn-primary">+ Tambah Kategori</a>
    </div>

    <div class="table-toolbar">
        <form method="GET" action="{{ route('kategori.index') }}" style="display: flex; gap: 8px; flex-wrap: wrap;">
            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari nama kategori..."
                class="form-control"
                style="width: 240px;"
            >
            <button type="submit" class="btn btn-secondary">Cari</button>
            @if (request()->filled('q'))
                <a href="{{ route('kategori.index') }}" class="btn btn-light">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama Kategori</th>
                    <th style="width: 120px;">Jumlah Buku</th>
                    <th style="width: 160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategori as $item)
                    <tr>
                        <td>{{ method_exists($kategori, 'firstItem') ? ($kategori->firstItem() + $loop->index) : $loop->iteration }}</td>
                        <td class="col-name">{{ $item->nama_kategori }}</td>
                        <td>{{ $item->buku_count ?? 0 }}</td>
                        <td>
                            <a href="{{ route('kategori.edit', ['kategori' => $item->id]) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form
                                action="{{ route('kategori.destroy', ['kategori' => $item->id]) }}"
                                method="POST"
                                style="display: inline-block;"
                                onsubmit="return confirm('Hapus kategori ini?');"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="4">Belum ada data kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if (method_exists($kategori, 'links'))
        <div style="margin-top: 14px;">
            {{ $kategori->links() }}
        </div>
    @endif
</div>
@endsection
