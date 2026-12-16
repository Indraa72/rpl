@extends('layouts.app')
@section('judul', 'Data Kendaraan')

@section('isi')
<div class="kepala">
    <div><h1>Data Kendaraan</h1><p>Kelola armada yang tersedia untuk disewakan.</p></div>
    <div class="kepala-aksi"><a href="{{ route('kendaraan.create') }}" class="btn btn-utama"><x-icon name="plus"/> Tambah kendaraan</a></div>
</div>

<div class="kartu">
    <form class="filter" method="GET" action="{{ route('kendaraan.index') }}">
        <div class="cari"><x-icon name="search"/><input type="text" name="q" value="{{ request('q') }}" placeholder="Cari merek, model, atau plat nomor"></div>
        <div style="width:150px">
            <select name="jenis">
                <option value="">Semua jenis</option>
                @foreach (\App\Models\Kendaraan::JENIS as $j)
                    <option value="{{ $j }}" @selected(request('jenis') === $j)>{{ $j }}</option>
                @endforeach
            </select>
        </div>
        <div style="width:150px">
            <select name="status">
                <option value="">Semua status</option>
                @foreach (\App\Models\Kendaraan::STATUS as $k => $v)
                    <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn" type="submit">Terapkan</button>
        @if (request()->hasAny(['q', 'jenis', 'status']))
            <a href="{{ route('kendaraan.index') }}" class="btn">Atur ulang</a>
        @endif
    </form>

    <div class="tabel-bungkus">
        <table class="tabel">
            <thead>
            <tr><th>Kode</th><th>Kendaraan</th><th>Plat</th><th>Jenis</th><th>Spesifikasi</th><th class="kanan">Tarif / hari</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
            @forelse ($kendaraan as $k)
                <tr>
                    <td class="mono kecil">{{ $k->kode }}</td>
                    <td class="sel-utama"><b>{{ $k->nama_lengkap }}</b><small>{{ $k->tahun }} · {{ $k->warna }}</small></td>
                    <td><span class="plat">{{ $k->plat_nomor }}</span></td>
                    <td>{{ $k->jenis }}</td>
                    <td class="kecil">{{ $k->transmisi }} · {{ $k->kapasitas }} penumpang</td>
                    <td class="kanan nowrap">{{ rupiah($k->tarif_harian) }}</td>
                    <td><x-status :nilai="$k->status"/></td>
                    <td class="aksi">
                        <a href="{{ route('kendaraan.edit', $k) }}" class="btn btn-kecil btn-ikon" title="Ubah"><x-icon name="pencil"/></a>
                        <form method="POST" action="{{ route('kendaraan.destroy', $k) }}" data-konfirm="Hapus kendaraan {{ $k->plat_nomor }}? Tindakan ini tidak dapat dibatalkan.">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-kecil btn-ikon btn-bahaya" title="Hapus"><x-icon name="trash-2"/></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="kosong"><x-icon name="car"/><br>Belum ada kendaraan yang cocok.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @include('partials.paging', ['data' => $kendaraan])
</div>
@endsection
