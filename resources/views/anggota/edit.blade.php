@extends('layouts.app')

@section('title', 'Edit Anggota - Perpustasik')

@section('content')
<div class="table-panel">
    <div class="table-panel-header">
        <div>
            <h1 class="page-heading">Edit Anggota</h1>
            <p class="page-sub">Perbarui data anggota</p>
        </div>
        <a href="{{ route('anggota.index') }}" class="btn btn-light">Kembali</a>
    </div>

    <form action="{{ route('anggota.update', ['anggota' => $anggota->id]) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group" style="margin-bottom: 14px;">
            <label for="kode_anggota">Kode Anggota</label>
            <input type="text" id="kode_anggota" name="kode_anggota" value="{{ old('kode_anggota', $anggota->kode_anggota) }}" class="form-control" required autofocus>
            @error('kode_anggota')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group" style="margin-bottom: 14px;">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama', $anggota->nama) }}" class="form-control" required>
            @error('nama')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group" style="margin-bottom: 14px;">
            <label for="jenis_kelamin">Jenis Kelamin</label>
            <select id="jenis_kelamin" name="jenis_kelamin" class="form-control" required>
                <option value="L" {{ old('jenis_kelamin', $anggota->jenis_kelamin) === 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                <option value="P" {{ old('jenis_kelamin', $anggota->jenis_kelamin) === 'P' ? 'selected' : '' }}>Perempuan (P)</option>
            </select>
            @error('jenis_kelamin')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group" style="margin-bottom: 14px;">
            <label for="no_hp">No. HP</label>
            <input
                type="text"
                id="no_hp"
                name="no_hp"
                value="{{ old('no_hp', $anggota->no_hp) }}"
                class="form-control"
                maxlength="15"
                inputmode="numeric"
                oninput="cekPanjangHp(this)"
                placeholder="Contoh: 081234567890"
            >
            <small id="no_hp_info" class="page-sub" style="display: block; margin-top: 4px;">
                Maksimal 15 karakter.
            </small>
            @error('no_hp')
                <small class="text-danger" style="display: block; margin-top: 4px;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group" style="margin-bottom: 18px;">
            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" rows="3" class="form-control">{{ old('alamat', $anggota->alamat) }}</textarea>
            @error('alamat')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
function cekPanjangHp(el) {
    const max = 15;
    const len = el.value.length;
    const info = document.getElementById('no_hp_info');
    if (!info) return;
    if (len >= max) {
        info.textContent = `Sudah mencapai batas maksimal (${len}/${max} karakter).`;
        info.style.color = '#b45309';
    } else {
        info.textContent = `${len}/${max} karakter.`;
        info.style.color = '';
    }
}
document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('no_hp');
    if (input && input.value) cekPanjangHp(input);
});
</script>
@endpush
