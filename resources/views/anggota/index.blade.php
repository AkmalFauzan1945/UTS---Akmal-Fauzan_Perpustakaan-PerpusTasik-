@extends('layouts.app')

@section('title', 'Anggota - Perpustasik')

@section('content')
<div class="table-panel">
    <div class="table-panel-header">
        <div>
            <h1 class="page-heading">Data Anggota</h1>
            <p class="page-sub">Kelola data anggota perpustakaan</p>
        </div>
        <a href="{{ route('anggota.create') }}" class="btn btn-primary">+ Tambah Anggota</a>
    </div>

    <div class="table-toolbar">
        <form method="GET" action="{{ route('anggota.index') }}" style="display: flex; gap: 8px; flex-wrap: wrap;">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode / nama / no HP..." class="form-control" style="width: 240px;">
            <button type="submit" class="btn btn-secondary">Cari</button>
            @if (request()->filled('q'))
                <a href="{{ route('anggota.index') }}" class="btn btn-light">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>JK</th>
                    <th>No. HP</th>
                    <th>Alamat</th>
                    <th style="width: 160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($anggota as $item)
                    <tr>
                        <td>{{ $anggota->firstItem() + $loop->index }}</td>
                        <td>{{ $item->kode_anggota }}</td>
                        <td class="col-name">{{ $item->nama }}</td>
                        <td>{{ $item->jenis_kelamin }}</td>
                        <td>{{ $item->no_hp ?? '-' }}</td>
                        <td>{{ $item->alamat ?? '-' }}</td>
                        <td>
                            <a href="{{ route('anggota.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('anggota.destroy', $item) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Hapus anggota ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="7">Belum ada data anggota.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 14px;">
        {{ $anggota->links() }}
    </div>
</div>
@endsection
