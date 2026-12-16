@extends('layouts.app')
@section('judul', 'Struk ' . $transaksi->no_transaksi)

@section('isi')
@php $t = $transaksi; @endphp
<div class="kepala">
    <div><h1>Struk sewa</h1><p class="mono">{{ $t->no_transaksi }}</p></div>
    <div class="kepala-aksi">
        <a href="{{ route('transaksi.index') }}" class="btn"><x-icon name="arrow-left"/> Daftar transaksi</a>
        <button type="button" class="btn" onclick="window.print()"><x-icon name="printer"/> Cetak struk</button>
    </div>
</div>

<div class="struk-bungkus">
    <div class="struk">
        <h3>LAJU RENTAL</h3>
        <div class="alamat">Jl. Raya Contoh No. 10 · Telp 021-5550-1234</div>
        <hr>
        <div class="r"><span>No. transaksi</span><span>{{ $t->no_transaksi }}</span></div>
        <div class="r"><span>Tanggal</span><span>{{ tgl($t->created_at, 'd/m/Y H:i') }}</span></div>
        <div class="r"><span>Petugas</span><span>{{ $t->user->name }}</span></div>
        <hr>
        <div class="r"><span>Pelanggan</span><span>{{ $t->pelanggan->nama }}</span></div>
        <div class="r"><span>No. SIM</span><span>{{ $t->pelanggan->no_sim }}</span></div>
        <div class="r"><span>Telepon</span><span>{{ $t->pelanggan->telepon }}</span></div>
        <hr>
        <div class="r"><span>Kendaraan</span><span>{{ $t->kendaraan->nama_lengkap }}</span></div>
        <div class="r"><span>Plat nomor</span><span>{{ $t->kendaraan->plat_nomor }}</span></div>
        <div class="r"><span>Tgl sewa</span><span>{{ tgl($t->tgl_sewa, 'd/m/Y') }}</span></div>
        <div class="r"><span>Rencana kembali</span><span>{{ tgl($t->tgl_kembali_rencana, 'd/m/Y') }}</span></div>
        @if ($t->tgl_kembali_aktual)
            <div class="r"><span>Dikembalikan</span><span>{{ tgl($t->tgl_kembali_aktual, 'd/m/Y') }}</span></div>
        @endif
        <hr>
        <div class="r"><span>Tarif / hari</span><span>{{ rupiah($t->tarif_harian) }}</span></div>
        <div class="r"><span>Lama sewa</span><span>{{ $t->lama_hari }} hari</span></div>
        <div class="r tebal"><span>Total sewa</span><span>{{ rupiah($t->total_sewa) }}</span></div>
        <div class="r"><span>Dibayar</span><span>{{ rupiah($t->dibayar) }}</span></div>
        <div class="r"><span>Kembalian</span><span>{{ rupiah($t->kembalian) }}</span></div>
        @if ($t->status === 'selesai' && $t->denda > 0)
            <hr>
            <div class="r"><span>Terlambat</span><span>{{ $t->hari_terlambat }} hari</span></div>
            <div class="r tebal"><span>Denda</span><span>{{ rupiah($t->denda) }}</span></div>
            <div class="r"><span>Dibayar</span><span>{{ rupiah($t->bayar_denda) }}</span></div>
            @if ($t->bayar_denda > $t->denda)
                <div class="r"><span>Kembalian</span><span>{{ rupiah($t->bayar_denda - $t->denda) }}</span></div>
            @endif
        @endif
        @if ($t->status !== 'batal')
            <hr>
            <div class="r tebal"><span>TOTAL AKHIR</span><span>{{ rupiah($t->total_akhir) }}</span></div>
        @endif
        <div class="stempel stempel-{{ $t->status }}">{{ strtoupper($t->status === 'berjalan' ? 'sedang disewa' : $t->status) }}</div>
        <div class="penutup">Terima kasih telah menyewa di Laju Rental.<br>Simpan struk ini sebagai bukti sewa.</div>
    </div>

    <div style="display:grid;gap:18px" class="tanpa-cetak">
        <div class="kartu">
            <div class="kartu-kepala"><h2>Status transaksi</h2><x-status :nilai="$t->status"/></div>
            <div class="kartu-isi">
                <dl class="daftar-rinci">
                    <dt>Pelanggan</dt><dd>{{ $t->pelanggan->nama }}</dd>
                    <dt>Kendaraan</dt><dd>{{ $t->kendaraan->nama_lengkap }} <span class="plat">{{ $t->kendaraan->plat_nomor }}</span></dd>
                    <dt>Periode</dt><dd>{{ tgl($t->tgl_sewa) }} – {{ tgl($t->tgl_kembali_aktual ?? $t->tgl_kembali_rencana) }}</dd>
                    <dt>Catatan</dt><dd>{{ $t->catatan ?: '-' }}</dd>
                </dl>
                @if ($t->terlambat)
                    <div class="notif notif-galat" style="margin:16px 0 0"><x-icon name="triangle-alert"/> <div>Kendaraan belum dikembalikan dan sudah melewati jatuh tempo.</div></div>
                @endif
            </div>
            @if ($t->status === 'berjalan')
                <div class="form-aksi">
                    <a href="{{ route('transaksi.kembali', $t) }}" class="btn btn-utama"><x-icon name="undo-2"/> Proses pengembalian</a>
                    @if (auth()->user()->isAdmin() && $t->tgl_sewa->isToday())
                        <form method="POST" action="{{ route('transaksi.batal', $t) }}" data-konfirm="Batalkan transaksi {{ $t->no_transaksi }}? Kendaraan akan kembali tersedia.">
                            @csrf
                            <button type="submit" class="btn btn-bahaya"><x-icon name="circle-x"/> Batalkan</button>
                        </form>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
