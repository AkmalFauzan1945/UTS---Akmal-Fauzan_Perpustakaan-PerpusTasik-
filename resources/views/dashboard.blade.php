@extends('layouts.app')

@section('title', 'Dashboard - Perpustasik')

@section('content')
<div class="table-panel" style="margin-bottom: 20px;">
    <div class="table-panel-header">
        <div>
            <h1 class="page-heading">Dashboard</h1>
            <p class="page-sub">Ringkasan data koleksi, anggota, dan transaksi perpustakaan</p>
        </div>
    </div>

    <div class="table-toolbar" style="justify-content: flex-start; gap: 12px; flex-wrap: wrap;">
        <div style="flex: 1 1 160px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 16px;">
            <div class="page-sub">Anggota</div>
            <div style="font-size: 22px; font-weight: 700; color: #0f172a; margin-top: 4px;">{{ $totalAnggota ?? 0 }}</div>
        </div>
        <div style="flex: 1 1 160px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 16px;">
            <div class="page-sub">Kategori</div>
            <div style="font-size: 22px; font-weight: 700; color: #0f172a; margin-top: 4px;">{{ $totalKategori ?? 0 }}</div>
        </div>
        <div style="flex: 1 1 160px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 16px;">
            <div class="page-sub">Judul Buku</div>
            <div style="font-size: 22px; font-weight: 700; color: #0f172a; margin-top: 4px;">{{ $totalBuku ?? 0 }}</div>
        </div>
        <div style="flex: 1 1 160px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 16px;">
            <div class="page-sub">Total Stok</div>
            <div style="font-size: 22px; font-weight: 700; color: #0f172a; margin-top: 4px;">{{ $totalStok ?? 0 }}</div>
        </div>
        <div style="flex: 1 1 160px; background: #fffbeb; border: 1px solid #fde68a; border-radius: 8px; padding: 14px 16px;">
            <div class="page-sub" style="color: #92400e;">Dipinjam</div>
            <div style="font-size: 22px; font-weight: 700; color: #b45309; margin-top: 4px;">{{ $pinjamAktif ?? 0 }}</div>
        </div>
    </div>
</div>

<div class="table-panel">
    <div class="table-panel-header">
        <div>
            <h2 class="page-heading" style="font-size: 16px;">Peminjaman Terbaru</h2>
            <p class="page-sub">Daftar transaksi peminjaman yang baru masuk</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Anggota</th>
                    <th>Petugas</th>
                    <th>Tgl Pinjam</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamanTerbaru ?? [] as $p)
                    <tr>
                        <td class="col-name">{{ $p->anggota->nama ?? '-' }}</td>
                        <td>{{ $p->user->nama ?? $p->user->name ?? '-' }}</td>
                        <td>{{ $p->tanggal_pinjam ?? '-' }}</td>
                        <td>{{ $p->status ?? '-' }}</td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="4">Belum ada transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
