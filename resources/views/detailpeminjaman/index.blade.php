<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Peminjaman - Perpustasik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('access/style.css') }}">
    <style>
        .dp-header-row { display:flex; justify-content:space-between; align-items:baseline; margin-bottom:16px; gap:12px; flex-wrap:wrap; }
        .dp-title { margin:0; font-size:1.5rem; font-weight:600; color:#1f2937; }
        .dp-breadcrumb { font-size:.85rem; color:#6b7280; }
        .dp-card { background:#fff; border:1px solid #e5e7eb; border-radius:6px; padding:16px; }
        .dp-card-title { margin:0 0 14px; font-size:1rem; font-weight:600; color:#1f2937; }
        .dp-form-grid { display:grid; grid-template-columns:repeat(3, minmax(0, 1fr)); gap:12px; align-items:end; }
        @media (max-width:900px) { .dp-form-grid { grid-template-columns:minmax(0,1fr); } }
        .dp-table-wrap { width:100%; overflow-x:auto; }
        .dp-table { width:100%; border-collapse:collapse; font-size:.9rem; }
        .dp-table th, .dp-table td { padding:10px 12px; border-bottom:1px solid #e5e7eb; text-align:left; color:#1f2937; white-space:nowrap; }
        .dp-btn-del { background:#fee2e2; color:#b91c1c; border:0; border-radius:4px; padding:4px 8px; font-size:.8rem; cursor:pointer; }
        .dp-btn-del:hover { background:#fecaca; }
        .dp-pagination { margin-top:12px; }
    </style>
</head>
<body>
    @php include public_path('access/navbar.html'); @endphp

    <div class="container">
        <aside class="sidebar">
            @php include public_path('access/sidebar.html'); @endphp
        </aside>

        <main class="content">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-error">
                    <ul style="margin:0; padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="dp-header-row">
                <h1 class="dp-title">Detail Peminjaman</h1>
                <div class="dp-breadcrumb">Home / Detail Peminjaman</div>
            </div>

            <div class="dp-card">
                <h2 class="dp-card-title">Tambah Detail Peminjaman</h2>

                <form action="{{ route('detail-peminjaman.store') }}" method="POST">
                    @csrf
                    <div class="dp-form-grid">
                        <div class="form-group" style="margin-bottom:0; max-width:none;">
                            <label for="peminjaman_id">Peminjaman (peminjaman_id)</label>
                            <select id="peminjaman_id" name="peminjaman_id" class="form-control" required>
                                <option value="">-- Pilih Peminjaman --</option>
                                @foreach ($peminjaman ?? [] as $p)
                                    @php
                                        $namaAnggota = $p->anggota->nama ?? $p->anggota->nama_anggota ?? 'Anggota';
                                    @endphp
                                    <option value="{{ $p->id }}" {{ old('peminjaman_id') == $p->id ? 'selected' : '' }}>
                                        #{{ $p->id }} - {{ $namaAnggota }} ({{ $p->status }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group" style="margin-bottom:0; max-width:none;">
                            <label for="buku_id">Buku (buku_id)</label>
                            <select id="buku_id" name="buku_id" class="form-control" required>
                                <option value="">-- Pilih Buku --</option>
                                @foreach ($buku ?? [] as $b)
                                    <option value="{{ $b->id }}" {{ old('buku_id') == $b->id ? 'selected' : '' }}>
                                        {{ $b->kode_buku }} - {{ $b->judul }} (Stok: {{ $b->stok }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group" style="margin-bottom:0; max-width:none;">
                            <label for="jumlah">Jumlah (jumlah)</label>
                            <input type="number" id="jumlah" name="jumlah" class="form-control" min="1" value="{{ old('jumlah', 1) }}" required>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-create">Simpan</button>
                        <a href="{{ route('peminjaman.index') }}" class="btn-cancel">Ke Peminjaman</a>
                    </div>
                </form>
            </div>

            <div class="dp-card" style="margin-top:18px;">
                <h2 class="dp-card-title">Data Detail Peminjaman</h2>
                <div class="dp-table-wrap">
                    <table class="dp-table">
                        <thead>
                            <tr>
                                <th>id</th>
                                <th>peminjaman_id</th>
                                <th>buku_id</th>
                                <th>jumlah</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($riwayat ?? [] as $row)
                                <tr>
                                    <td>{{ $row->id }}</td>
                                    <td>#{{ $row->peminjaman_id }} - {{ $row->peminjaman->anggota->nama ?? $row->peminjaman->anggota->nama_anggota ?? '-' }}</td>
                                    <td>{{ $row->buku->judul ?? ('Buku #' . $row->buku_id) }}</td>
                                    <td>{{ $row->jumlah }}</td>
                                    <td>
                                        <form action="{{ route('detail-peminjaman.destroy', $row->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus detail peminjaman ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dp-btn-del">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="text-align:center; color:#6b7280;">Belum ada data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if (method_exists($riwayat ?? null, 'links'))
                    <div class="dp-pagination">
                        {{ $riwayat->links() }}
                    </div>
                @endif
            </div>
        </main>
    </div>

    @php include public_path('access/footer.html'); @endphp
</body>
</html>
