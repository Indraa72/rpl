@extends('layouts.app')
@php $ubah = $petugas->exists; @endphp
@section('judul', $ubah ? 'Ubah Akun' : 'Tambah Akun')

@section('isi')
<div class="kepala">
    <div><h1>{{ $ubah ? 'Ubah akun' : 'Tambah akun' }}</h1><p>{{ $ubah ? $petugas->name : 'Buat akun baru untuk admin atau petugas.' }}</p></div>
    <div class="kepala-aksi"><a href="{{ route('petugas.index') }}" class="btn"><x-icon name="arrow-left"/> Kembali</a></div>
</div>

<form method="POST" action="{{ $ubah ? route('petugas.update', $petugas) : route('petugas.store') }}" class="kartu" style="max-width:720px">
    @csrf
    @if ($ubah) @method('PUT') @endif
    <div class="kartu-isi">
        <div class="grid-form">
            <div class="{{ $errors->has('name') ? 'ada-galat' : '' }}">
                <label for="name">Nama lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name', $petugas->name) }}">
                @error('name') <div class="galat">{{ $message }}</div> @enderror
            </div>
            <div class="{{ $errors->has('username') ? 'ada-galat' : '' }}">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username', $petugas->username) }}" autocomplete="off">
                @error('username') <div class="galat">{{ $message }}</div> @enderror
            </div>
            <div class="penuh {{ $errors->has('role') ? 'ada-galat' : '' }}">
                <label for="role">Hak akses</label>
                @if ($ubah && $petugas->id === auth()->id())
                    <input type="hidden" name="role" value="admin">
                    <input type="text" value="Admin" readonly>
                    <div class="bantuan">Anda tidak dapat mengubah hak akses akun sendiri.</div>
                @else
                    <select id="role" name="role">
                        <option value="petugas" @selected(old('role', $petugas->role) === 'petugas')>Petugas — mencatat transaksi dan pelanggan</option>
                        <option value="admin" @selected(old('role', $petugas->role) === 'admin')>Admin — akses penuh termasuk data master dan laporan</option>
                    </select>
                @endif
                @error('role') <div class="galat">{{ $message }}</div> @enderror
            </div>
            <div class="{{ $errors->has('password') ? 'ada-galat' : '' }}">
                <label for="password">Password {{ $ubah ? 'baru' : '' }}</label>
                <input type="password" id="password" name="password" autocomplete="new-password">
                <div class="bantuan">{{ $ubah ? 'Kosongkan bila tidak ingin mengubah.' : 'Minimal 6 karakter.' }}</div>
                @error('password') <div class="galat">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="password_confirmation">Ulangi password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password">
            </div>
        </div>
    </div>
    <div class="form-aksi">
        <button type="submit" class="btn btn-utama">{{ $ubah ? 'Simpan perubahan' : 'Buat akun' }}</button>
        <a href="{{ route('petugas.index') }}" class="btn">Batal</a>
    </div>
</form>
@endsection
