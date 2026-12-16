@extends('layouts.app')
@section('judul', 'Laporan Sewa')

@section('isi')
@php $qs = ['dari' => $dari, 'sampai' => $sampai, 'status' => $status]; @endphp
<div class="kepala">
    <div><h1>Laporan Sewa</h1><p>Rekap transaksi berdasarkan tanggal sewa.</p></div>
    <div class="kepala-aksi">
        <a href="{{ route('laporan.csv', $qs) }}" class="btn"><x-icon name="download"/> Unduh CSV</a>
        <a href="{{ route('laporan.cetak', $qs) }}" target="_blank" class="btn btn-utama"><x-icon name="printer"/> Cetak laporan</a>
    </div>
</div>

<form class="kartu" method="GET" action="{{ route('laporan.index') }}" style="margin-bottom:18px">
    <div class="filter" style="border-bottom:0">
        <div style="width:180px" class="{{ $errors->has('dari') ? 'ada-galat' : '' }}">
            <label for="dari">Dari tanggal</label>
            <input type="date" id="dari" name="dari" value="{{ $dari }}">
        </div>
        <div style="width:180px" class="{{ $errors->has('sampai') ? 'ada-galat' : '' }}">
            <label for="sampai">Sampai tanggal</label>
            <input type="date" id="sampai" name="sampai" value="{{ $sampai }}">
            @error('sampai') <div class="galat">{{ $message }}</div> @enderror
        </div>
        <div style="width:170px">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">Semua status</option>
                @foreach (['berjalan' => 'Berjalan', 'selesai' => 'Selesai', 'batal' => 'Batal'] as $k => $v)
                    <option value="{{ $k }}" @selected($status === $k)>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-utama" type="submit">Tampilkan</button>
        <a href="{{ route('laporan.index') }}" class="btn">Bulan ini</a>
    </div>
</form>

<div class="stat-baris">
    <div class="stat"><small>Jumlah transaksi</small><strong>{{ $ringkasan['jumlah'] }}</strong><span>{{ $ringkasan['selesai'] }} selesai · {{ $ringkasan['berjalan'] }} berjalan · {{ $ringkasan['batal'] }} batal</span></div>
    <div class="stat"><small>Pendapatan sewa</small><strong class="uang">{{ rupiah($ringkasan['sewa']) }}</strong><span>tanpa transaksi batal</span></div>
    <div class="stat"><small>Pendapatan denda</small><strong class="uang">{{ rupiah($ringkasan['denda']) }}</strong><span>keterlambatan</span></div>
    <div class="stat"><small>Total pendapatan</small><strong class="uang">{{ rupiah($ringkasan['total']) }}</strong><span>{{ tgl($dari, 'd M') }} – {{ tgl($sampai, 'd M Y') }}</span></div>
</div>

<div class="kartu">
    <div class="tabel-bungkus">
        <table class="tabel">
            <thead><tr><th>Tgl sewa</th><th>No. transaksi</th><th>Pelanggan</th><th>Kendaraan</th><th class="tengah">Lama</th><th class="kanan">Sewa</th><th class="kanan">Denda</th><th class="kanan">Total</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($transaksi as $t)
                <tr>
                    <td class="nowrap">{{ tgl($t->tgl_sewa, 'd M Y') }}</td>
                    <td class="mono kecil nowrap"><a href="{{ route('transaksi.show', $t) }}">{{ $t->no_transaksi }}</a></td>
                    <td>{{ $t->pelanggan->nama }}</td>
                    <td class="sel-utama"><b>{{ $t->kendaraan->nama_lengkap }}</b><span class="plat">{{ $t->kendaraan->plat_nomor }}</span></td>
                    <td class="tengah">{{ $t->lama_hari }} hr</td>
                    <td class="kanan nowrap">{{ $t->status === 'batal' ? '-' : rupiah($t->total_sewa) }}</td>
                    <td class="kanan nowrap">{{ $t->denda ? rupiah($t->denda) : '-' }}</td>
                    <td class="kanan nowrap"><b>{{ $t->status === 'batal' ? '-' : rupiah($t->total_akhir) }}</b></td>
                    <td><x-status :nilai="$t->status"/></td>
                </tr>
            @empty
                <tr><td colspan="9" class="kosong"><x-icon name="chart-column"/><br>Tidak ada transaksi pada rentang tanggal ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @include('partials.paging', ['data' => $transaksi])
</div>
<p class="muted kecil" style="margin-top:12px">Pendapatan = total sewa + denda, dicatat pada tanggal sewa. Transaksi berstatus batal tidak dihitung.</p>
@endsection
