@extends('layouts.app')
@section('judul', 'Transaksi Sewa')

@section('isi')
<div class="kepala">
    <div><h1>Transaksi Sewa</h1><p>Riwayat seluruh penyewaan kendaraan.</p></div>
    <div class="kepala-aksi"><a href="{{ route('transaksi.create') }}" class="btn btn-utama"><x-icon name="plus"/> Transaksi baru</a></div>
</div>

<div class="kartu">
    <form class="filter" method="GET" action="{{ route('transaksi.index') }}">
        <div class="cari"><x-icon name="search"/><input type="text" name="q" value="{{ request('q') }}" placeholder="Cari no. transaksi, pelanggan, atau plat nomor"></div>
        <div style="width:160px">
            <select name="status">
                <option value="">Semua status</option>
                @foreach (['berjalan' => 'Berjalan', 'selesai' => 'Selesai', 'batal' => 'Batal'] as $k => $v)
                    <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn" type="submit">Terapkan</button>
        @if (request()->hasAny(['q', 'status'])) <a href="{{ route('transaksi.index') }}" class="btn">Atur ulang</a> @endif
    </form>
    <div class="tabel-bungkus">
        <table class="tabel">
            <thead><tr><th>No. transaksi</th><th>Pelanggan</th><th>Kendaraan</th><th>Periode sewa</th><th class="kanan">Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($transaksi as $t)
                <tr>
                    <td class="mono kecil nowrap">{{ $t->no_transaksi }}</td>
                    <td>{{ $t->pelanggan->nama }}</td>
                    <td class="sel-utama"><b>{{ $t->kendaraan->nama_lengkap }}</b><span class="plat">{{ $t->kendaraan->plat_nomor }}</span></td>
                    <td class="kecil nowrap">{{ tgl($t->tgl_sewa, 'd M') }} – {{ tgl($t->tgl_kembali_aktual ?? $t->tgl_kembali_rencana, 'd M Y') }}<br><span class="muted">{{ $t->lama_hari }} hari</span></td>
                    <td class="kanan nowrap">{{ rupiah($t->total_akhir) }}</td>
                    <td>
                        <x-status :nilai="$t->status"/>
                        @if ($t->terlambat) <span class="lencana lencana-merah">Terlambat</span> @endif
                    </td>
                    <td class="aksi">
                        @if ($t->status === 'berjalan')
                            <a href="{{ route('transaksi.kembali', $t) }}" class="btn btn-kecil">Kembalikan</a>
                        @endif
                        <a href="{{ route('transaksi.show', $t) }}" class="btn btn-kecil btn-ikon" title="Lihat struk"><x-icon name="file-text"/></a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="kosong"><x-icon name="receipt"/><br>Belum ada transaksi yang cocok.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @include('partials.paging', ['data' => $transaksi])
</div>
@endsection
