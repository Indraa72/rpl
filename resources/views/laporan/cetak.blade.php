<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Sewa {{ $dari }} sampai {{ $sampai }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>@page { size: A4 landscape; margin: 14mm; } .tabel td, .tabel th { padding: 7px 9px; font-size: .82rem; }</style>
</head>
<body>
<div class="bar-cetak tanpa-cetak">
    <a href="{{ route('laporan.index', ['dari' => $dari, 'sampai' => $sampai, 'status' => $status]) }}" class="btn" style="display:inline-flex">&larr; Kembali</a>
    <button type="button" class="btn btn-utama" style="display:inline-flex" onclick="window.print()">Cetak</button>
</div>
<div class="cetak-lembar">
    <div class="cetak-kop">
        <div>
            <h1>Laporan Penyewaan Kendaraan</h1>
            <div class="muted">Laju Rental · Periode {{ tgl($dari, 'd F Y') }} sampai {{ tgl($sampai, 'd F Y') }}@if ($status) · Status {{ $status }}@endif</div>
        </div>
        <div class="kecil muted kanan">Dicetak {{ tgl(now(), 'd F Y H:i') }}<br>oleh {{ auth()->user()->name }}</div>
    </div>

    <div class="cetak-ringkas">
        <div><small>Jumlah transaksi</small><b>{{ $ringkasan['jumlah'] }}</b></div>
        <div><small>Pendapatan sewa</small><b>{{ rupiah($ringkasan['sewa']) }}</b></div>
        <div><small>Pendapatan denda</small><b>{{ rupiah($ringkasan['denda']) }}</b></div>
        <div><small>Total pendapatan</small><b>{{ rupiah($ringkasan['total']) }}</b></div>
    </div>

    <table class="tabel" style="border:1px solid var(--garis)">
        <thead><tr><th>No</th><th>Tgl sewa</th><th>No. transaksi</th><th>Pelanggan</th><th>Kendaraan</th><th class="tengah">Lama</th><th class="kanan">Sewa</th><th class="kanan">Denda</th><th class="kanan">Total</th><th>Status</th></tr></thead>
        <tbody>
        @forelse ($transaksi as $i => $t)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td class="nowrap">{{ tgl($t->tgl_sewa, 'd/m/Y') }}</td>
                <td class="mono nowrap">{{ $t->no_transaksi }}</td>
                <td>{{ $t->pelanggan->nama }}</td>
                <td>{{ $t->kendaraan->nama_lengkap }} ({{ $t->kendaraan->plat_nomor }})</td>
                <td class="tengah">{{ $t->lama_hari }}</td>
                <td class="kanan nowrap">{{ $t->status === 'batal' ? '-' : rupiah($t->total_sewa) }}</td>
                <td class="kanan nowrap">{{ $t->denda ? rupiah($t->denda) : '-' }}</td>
                <td class="kanan nowrap">{{ $t->status === 'batal' ? '-' : rupiah($t->total_akhir) }}</td>
                <td>{{ ucfirst($t->status) }}</td>
            </tr>
        @empty
            <tr><td colspan="10" class="kosong">Tidak ada transaksi pada periode ini.</td></tr>
        @endforelse
        </tbody>
        <tfoot><tr><td colspan="6" class="kanan">Jumlah</td><td class="kanan nowrap">{{ rupiah($ringkasan['sewa']) }}</td><td class="kanan nowrap">{{ rupiah($ringkasan['denda']) }}</td><td class="kanan nowrap">{{ rupiah($ringkasan['total']) }}</td><td></td></tr></tfoot>
    </table>

    <div class="cetak-ttd">
        <div>
            <div class="kecil">Mengetahui,<br>Admin</div>
            <div class="garis"></div>
            <b>{{ auth()->user()->name }}</b>
        </div>
    </div>
</div>
</body>
</html>
