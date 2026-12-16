@extends('layouts.app')
@section('judul', 'Data Pelanggan')

@section('isi')
<div class="kepala">
    <div><h1>Data Pelanggan</h1><p>Daftar penyewa yang pernah terdaftar.</p></div>
    <div class="kepala-aksi"><a href="{{ route('pelanggan.create') }}" class="btn btn-utama"><x-icon name="plus"/> Tambah pelanggan</a></div>
</div>

<div class="kartu">
    <form class="filter" method="GET" action="{{ route('pelanggan.index') }}">
        <div class="cari"><x-icon name="search"/><input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, NIK, atau nomor telepon"></div>
        <button class="btn" type="submit">Cari</button>
        @if (request('q')) <a href="{{ route('pelanggan.index') }}" class="btn">Atur ulang</a> @endif
    </form>
    <div class="tabel-bungkus">
        <table class="tabel">
            <thead><tr><th>Kode</th><th>Nama</th><th>NIK</th><th>No. SIM</th><th>Telepon</th><th class="tengah">Sewa</th>@if (auth()->user()->isAdmin())<th></th>@endif</tr></thead>
            <tbody>
            @forelse ($pelanggan as $p)
                <tr>
                    <td class="mono kecil">{{ $p->kode }}</td>
                    <td class="sel-utama"><b>{{ $p->nama }}</b><small>{{ \Illuminate\Support\Str::limit($p->alamat, 42) }}</small></td>
                    <td class="mono kecil">{{ $p->nik }}</td>
                    <td class="mono kecil">{{ $p->no_sim }}</td>
                    <td class="nowrap">{{ $p->telepon }}</td>
                    <td class="tengah">{{ $p->transaksis_count }}x</td>
                    @if (auth()->user()->isAdmin())
                    <td class="aksi">
                        <a href="{{ route('pelanggan.edit', $p) }}" class="btn btn-kecil btn-ikon" title="Ubah"><x-icon name="pencil"/></a>
                        <form method="POST" action="{{ route('pelanggan.destroy', $p) }}" data-konfirm="Hapus pelanggan {{ $p->nama }}?">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-kecil btn-ikon btn-bahaya" title="Hapus"><x-icon name="trash-2"/></button>
                        </form>
                    </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="7" class="kosong"><x-icon name="users"/><br>Belum ada pelanggan yang cocok.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @include('partials.paging', ['data' => $pelanggan])
</div>
@endsection
