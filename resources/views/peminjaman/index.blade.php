@extends('layouts.app')

@section('title', 'Peminjaman - Perpustasik')

@section('content')
<div class="table-panel">
    <div class="table-panel-header">
        <div>
            <h1 class="page-heading">Data Peminjaman</h1>
            <p class="page-sub">Kelola transaksi peminjaman dan pengembalian buku</p>
        </div>
        <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">+ Transaksi Baru</a>
    </div>

    <div class="table-toolbar">
        <form method="GET" action="{{ route('peminjaman.index') }}" style="display: flex; gap: 8px; flex-wrap: wrap;">
            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari kode / nama anggota..."
                class="form-control"
                style="width: 240px;"
            >
            <select name="status" class="form-control" style="width: 170px;">
                <option value="">Semua Status</option>
                <option value="dipinjam" {{ request('status') === 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                <option value="dikembalikan" {{ request('status') === 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
            </select>
            <button type="submit" class="btn btn-secondary">Filter</button>
            @if (request()->filled('q') || request()->filled('status'))
                <a href="{{ route('peminjaman.index') }}" class="btn btn-light">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 55px;">No</th>
                    <th>Anggota</th>
                    <th>Petugas</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($peminjaman as $item)
                    <tr>
                        <td>{{ method_exists($peminjaman, 'firstItem') ? ($peminjaman->firstItem() + $loop->index) : $loop->iteration }}</td>
                        <td class="col-name">{{ $item->anggota->nama ?? '-' }}</td>
                        <td>{{ $item->user->nama ?? $item->user->name ?? '-' }}</td>
                        <td>
                            @forelse ($item->detailPeminjaman as $d)
                                <div>{{ $d->buku->judul ?? '-' }} ({{ $d->jumlah }})</div>
                            @empty
                                -
                            @endforelse
                        </td>
                        <td>{{ $item->tanggal_pinjam }}</td>
                        <td>{{ $item->tanggal_kembali ?? '-' }}</td>
                        <td>{{ ucfirst($item->status) }}</td>
                        <td>
                            <a href="{{ route('peminjaman.edit', ['peminjaman' => $item->id]) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form
                                action="{{ route('peminjaman.destroy', ['peminjaman' => $item->id]) }}"
                                method="POST"
                                style="display: inline-block;"
                                onsubmit="return confirm('Hapus transaksi peminjaman ini?');"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="8">Belum ada data peminjaman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if (method_exists($peminjaman, 'links'))
        <div style="margin-top: 14px;">
            {{ $peminjaman->links() }}
        </div>
    @endif
</div>
@endsection
