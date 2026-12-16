@extends('layouts.app')
@php $ubah = $pelanggan->exists; @endphp
@section('judul', $ubah ? 'Ubah Pelanggan' : 'Tambah Pelanggan')

@section('isi')
<div class="kepala">
    <div><h1>{{ $ubah ? 'Ubah pelanggan' : 'Tambah pelanggan' }}</h1><p>{{ $ubah ? $pelanggan->nama : 'Data identitas penyewa wajib lengkap sebelum bertransaksi.' }}</p></div>
    <div class="kepala-aksi"><a href="{{ route('pelanggan.index') }}" class="btn"><x-icon name="arrow-left"/> Kembali</a></div>
</div>

<form method="POST" action="{{ $ubah ? route('pelanggan.update', $pelanggan) : route('pelanggan.store') }}" class="kartu" style="max-width:820px">
    @csrf
    @if ($ubah) @method('PUT') @endif
    @if (! empty($kembali)) <input type="hidden" name="kembali" value="{{ $kembali }}"> @endif
    <div class="kartu-isi">
        <div class="grid-form">
            <div>
                <label>Kode</label>
                <input type="text" value="{{ $kode }}" readonly>
            </div>
            <div class="{{ $errors->has('nama') ? 'ada-galat' : '' }}">
                <label for="nama">Nama lengkap</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $pelanggan->nama) }}">
                @error('nama') <div class="galat">{{ $message }}</div> @enderror
            </div>
            <div class="{{ $errors->has('nik') ? 'ada-galat' : '' }}">
                <label for="nik">NIK</label>
                <input type="text" id="nik" name="nik" value="{{ old('nik', $pelanggan->nik) }}" maxlength="16" inputmode="numeric">
                <div class="bantuan">16 digit sesuai KTP.</div>
                @error('nik') <div class="galat">{{ $message }}</div> @enderror
            </div>
            <div class="{{ $errors->has('no_sim') ? 'ada-galat' : '' }}">
                <label for="no_sim">Nomor SIM</label>
                <input type="text" id="no_sim" name="no_sim" value="{{ old('no_sim', $pelanggan->no_sim) }}" maxlength="14" inputmode="numeric">
                <div class="bantuan">12 sampai 14 digit.</div>
                @error('no_sim') <div class="galat">{{ $message }}</div> @enderror
            </div>
            <div class="{{ $errors->has('telepon') ? 'ada-galat' : '' }}">
                <label for="telepon">Nomor telepon</label>
                <input type="text" id="telepon" name="telepon" value="{{ old('telepon', $pelanggan->telepon) }}" placeholder="08xxxxxxxxxx" inputmode="tel">
                @error('telepon') <div class="galat">{{ $message }}</div> @enderror
            </div>
            <div class="penuh {{ $errors->has('alamat') ? 'ada-galat' : '' }}">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat" rows="2">{{ old('alamat', $pelanggan->alamat) }}</textarea>
                @error('alamat') <div class="galat">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
    <div class="form-aksi">
        <button type="submit" class="btn btn-utama">{{ $ubah ? 'Simpan perubahan' : (! empty($kembali) ? 'Simpan dan lanjut transaksi' : 'Simpan pelanggan') }}</button>
        <a href="{{ ! empty($kembali) ? route('transaksi.create') : route('pelanggan.index') }}" class="btn">Batal</a>
    </div>
</form>
@endsection
