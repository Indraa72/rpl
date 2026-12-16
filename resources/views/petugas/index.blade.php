@extends('layouts.app')
@section('judul', 'Akun Petugas')

@section('isi')
<div class="kepala">
    <div><h1>Akun Petugas</h1><p>Kelola siapa saja yang dapat masuk ke sistem.</p></div>
    <div class="kepala-aksi"><a href="{{ route('petugas.create') }}" class="btn btn-utama"><x-icon name="plus"/> Tambah akun</a></div>
</div>

<div class="kartu">
    <div class="tabel-bungkus">
        <table class="tabel">
            <thead><tr><th>Nama</th><th>Username</th><th>Hak akses</th><th class="tengah">Transaksi dicatat</th><th></th></tr></thead>
            <tbody>
            @foreach ($petugas as $u)
                <tr>
                    <td class="sel-utama"><b>{{ $u->name }}</b>@if ($u->id === auth()->id())<small>Akun Anda</small>@endif</td>
                    <td class="mono kecil">{{ $u->username }}</td>
                    <td><x-status :nilai="$u->role"/></td>
                    <td class="tengah">{{ $u->transaksis_count }}</td>
                    <td class="aksi">
                        <a href="{{ route('petugas.edit', $u) }}" class="btn btn-kecil btn-ikon" title="Ubah"><x-icon name="pencil"/></a>
                        @if ($u->id !== auth()->id())
                        <form method="POST" action="{{ route('petugas.destroy', $u) }}" data-konfirm="Hapus akun {{ $u->name }}?">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-kecil btn-ikon btn-bahaya" title="Hapus"><x-icon name="trash-2"/></button>
                        </form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @include('partials.paging', ['data' => $petugas])
</div>
@endsection
