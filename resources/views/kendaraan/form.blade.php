@extends('layouts.app')
@php $ubah = $kendaraan->exists; @endphp
@section('judul', $ubah ? 'Ubah Kendaraan' : 'Tambah Kendaraan')

@section('isi')
<div class="kepala">
    <div><h1>{{ $ubah ? 'Ubah kendaraan' : 'Tambah kendaraan' }}</h1><p>{{ $ubah ? $kendaraan->nama_lengkap . ' · ' . $kendaraan->plat_nomor : 'Isi data kendaraan baru.' }}</p></div>
    <div class="kepala-aksi"><a href="{{ route('kendaraan.index') }}" class="btn"><x-icon name="arrow-left"/> Kembali</a></div>
</div>

<form method="POST" action="{{ $ubah ? route('kendaraan.update', $kendaraan) : route('kendaraan.store') }}" class="kartu" style="max-width:820px">
    @csrf
    @if ($ubah) @method('PUT') @endif
    <div class="kartu-isi">
        <div class="grid-form">
            <div>
                <label>Kode</label>
                <input type="text" value="{{ $kode }}" readonly>
                <div class="bantuan">Dibuat otomatis oleh sistem.</div>
            </div>
            <div class="{{ $errors->has('plat_nomor') ? 'ada-galat' : '' }}">
                <label for="plat_nomor">Plat nomor</label>
                <input type="text" id="plat_nomor" name="plat_nomor" value="{{ old('plat_nomor', $kendaraan->plat_nomor) }}" placeholder="B 1234 XYZ" style="text-transform:uppercase">
                @error('plat_nomor') <div class="galat">{{ $message }}</div> @enderror
            </div>

            <div class="{{ $errors->has('merek') ? 'ada-galat' : '' }}">
                <label for="merek">Merek</label>
                <input type="text" id="merek" name="merek" value="{{ old('merek', $kendaraan->merek) }}" placeholder="Toyota">
                @error('merek') <div class="galat">{{ $message }}</div> @enderror
            </div>
            <div class="{{ $errors->has('model') ? 'ada-galat' : '' }}">
                <label for="model">Model</label>
                <input type="text" id="model" name="model" value="{{ old('model', $kendaraan->model) }}" placeholder="Avanza">
                @error('model') <div class="galat">{{ $message }}</div> @enderror
            </div>

            <div class="{{ $errors->has('jenis') ? 'ada-galat' : '' }}">
                <label for="jenis">Jenis</label>
                <select id="jenis" name="jenis">
                    <option value="">Pilih jenis</option>
                    @foreach (\App\Models\Kendaraan::JENIS as $j)
                        <option value="{{ $j }}" @selected(old('jenis', $kendaraan->jenis) === $j)>{{ $j }}</option>
                    @endforeach
                </select>
                @error('jenis') <div class="galat">{{ $message }}</div> @enderror
            </div>
            <div class="{{ $errors->has('tahun') ? 'ada-galat' : '' }}">
                <label for="tahun">Tahun</label>
                <input type="number" id="tahun" name="tahun" value="{{ old('tahun', $kendaraan->tahun) }}">
                @error('tahun') <div class="galat">{{ $message }}</div> @enderror
            </div>

            <div class="{{ $errors->has('warna') ? 'ada-galat' : '' }}">
                <label for="warna">Warna</label>
                <input type="text" id="warna" name="warna" value="{{ old('warna', $kendaraan->warna) }}">
                @error('warna') <div class="galat">{{ $message }}</div> @enderror
            </div>
            <div class="{{ $errors->has('transmisi') ? 'ada-galat' : '' }}">
                <label for="transmisi">Transmisi</label>
                <select id="transmisi" name="transmisi">
                    @foreach (\App\Models\Kendaraan::TRANSMISI as $t)
                        <option value="{{ $t }}" @selected(old('transmisi', $kendaraan->transmisi) === $t)>{{ $t }}</option>
                    @endforeach
                </select>
                @error('transmisi') <div class="galat">{{ $message }}</div> @enderror
            </div>

            <div class="{{ $errors->has('kapasitas') ? 'ada-galat' : '' }}">
                <label for="kapasitas">Kapasitas penumpang</label>
                <input type="number" id="kapasitas" name="kapasitas" value="{{ old('kapasitas', $kendaraan->kapasitas) }}">
                @error('kapasitas') <div class="galat">{{ $message }}</div> @enderror
            </div>
            <div class="{{ $errors->has('tarif_harian') ? 'ada-galat' : '' }}">
                <label for="tarif_harian">Tarif per hari</label>
                <div class="dengan-awalan"><span>Rp</span><input type="number" id="tarif_harian" name="tarif_harian" value="{{ old('tarif_harian', $kendaraan->tarif_harian) }}" step="1000"></div>
                @error('tarif_harian') <div class="galat">{{ $message }}</div> @enderror
            </div>

            <div class="penuh {{ $errors->has('status') ? 'ada-galat' : '' }}">
                <label for="status">Status</label>
                @if ($kendaraan->status === 'disewa')
                    <input type="text" value="Sedang disewa" readonly>
                    <div class="bantuan">Status berubah otomatis saat kendaraan dikembalikan.</div>
                @else
                    <select id="status" name="status">
                        <option value="tersedia" @selected(old('status', $kendaraan->status) === 'tersedia')>Tersedia</option>
                        <option value="perawatan" @selected(old('status', $kendaraan->status) === 'perawatan')>Perawatan</option>
                    </select>
                    <div class="bantuan">Kendaraan berstatus perawatan tidak muncul pada pilihan transaksi.</div>
                @endif
                @error('status') <div class="galat">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
    <div class="form-aksi">
        <button type="submit" class="btn btn-utama">{{ $ubah ? 'Simpan perubahan' : 'Simpan kendaraan' }}</button>
        <a href="{{ route('kendaraan.index') }}" class="btn">Batal</a>
    </div>
</form>
@endsection
