@extends('layouts.app')
@section('judul', 'Dashboard')

@section('isi')
<div class="kepala">
    <div>
        <h1>Dashboard</h1>
        <p>{{ tgl(today(), 'l, d F Y') }}</p>
    </div>
    <div class="kepala-aksi">
        <a href="{{ route('transaksi.create') }}" class="btn btn-utama"><x-icon name="plus"/> Transaksi baru</a>
    </div>
</div>

<div class="stat-baris">
    <div class="stat"><small>Kendaraan tersedia</small><strong>{{ $stat['tersedia'] }}</strong><span>dari {{ $stat['armada'] }} unit armada</span></div>
    <div class="stat"><small>Sedang disewa</small><strong>{{ $stat['disewa'] }}</strong><span>belum dikembalikan</span></div>
    @if (auth()->user()->isAdmin())
        <div class="stat"><small>Pendapatan hari ini</small><strong class="uang">{{ rupiah($stat['hari_ini']) }}</strong><span>sewa + denda</span></div>
        <div class="stat"><small>Pendapatan bulan ini</small><strong class="uang">{{ rupiah($stat['bulan_ini']) }}</strong><span>{{ tgl(today(), 'F Y') }}</span></div>
    @else
        <div class="stat"><small>Dalam perawatan</small><strong>{{ $stat['perawatan'] }}</strong><span>tidak dapat disewa</span></div>
        <div class="stat"><small>Pelanggan terdaftar</small><strong>{{ $stat['pelanggan'] }}</strong><span>orang</span></div>
    @endif
</div>

<div class="dua-kolom">
    <div class="kartu">
        <div class="kartu-kepala">
            <h2>Sewa yang sedang berjalan</h2>
            <a href="{{ route('transaksi.index', ['status' => 'berjalan']) }}" class="kecil">Lihat semua</a>
        </div>
        <div class="tabel-bungkus">
            <table class="tabel">
                <thead><tr><th>Kendaraan</th><th>Penyewa</th><th>Kembali</th><th></th></tr></thead>
                <tbody>
                @forelse ($berjalan as $t)
                    <tr>
                        <td class="sel-utama"><b>{{ $t->kendaraan->nama_lengkap }}</b><span class="plat">{{ $t->kendaraan->plat_nomor }}</span></td>
                        <td>{{ $t->pelanggan->nama }}</td>
                        <td class="nowrap">
                            {{ tgl($t->tgl_kembali_rencana, 'd M') }}
                            @if ($t->tgl_kembali_rencana->isToday())
                                <span class="lencana lencana-kuning">Hari ini</span>
                            @elseif ($t->terlambat)
                                <span class="lencana lencana-merah">Terlambat {{ $t->tgl_kembali_rencana->diffInDays(today()) }} hari</span>
                            @endif
                        </td>
                        <td class="aksi"><a class="btn btn-kecil" href="{{ route('transaksi.kembali', $t) }}">Kembalikan</a></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="kosong">Tidak ada sewa yang sedang berjalan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div style="display:grid;gap:18px">
        <div class="kartu">
            <div class="kartu-kepala"><h2>Kondisi armada</h2></div>
            <div class="kartu-isi">
                @php $total = max(1, $stat['armada']); @endphp
                <div class="armada-bar">
                    <i style="width:{{ $stat['tersedia'] / $total * 100 }}%;background:var(--hijau)"></i>
                    <i style="width:{{ $stat['disewa'] / $total * 100 }}%;background:var(--biru)"></i>
                    <i style="width:{{ $stat['perawatan'] / $total * 100 }}%;background:var(--kuning)"></i>
                </div>
                <ul class="legenda">
                    <li><span class="titik" style="background:var(--hijau)"></span> Tersedia <b>{{ $stat['tersedia'] }}</b></li>
                    <li><span class="titik" style="background:var(--biru)"></span> Disewa <b>{{ $stat['disewa'] }}</b></li>
                    <li><span class="titik" style="background:var(--kuning)"></span> Perawatan <b>{{ $stat['perawatan'] }}</b></li>
                </ul>
            </div>
        </div>

        @if (auth()->user()->isAdmin())
        <div class="kartu">
            <div class="kartu-kepala"><h2>Pendapatan 7 hari terakhir</h2></div>
            <div class="kartu-isi">
                <div class="grafik">
                    @foreach ($grafik as $g)
                        <div class="kolom" title="{{ $g['tanggal'] }}: {{ rupiah($g['nilai']) }}">
                            <span class="nilai">{{ $g['nilai'] > 0 ? round($g['nilai'] / 1000) . 'k' : '' }}</span>
                            <div class="batang" style="height:{{ max(1, $g['nilai'] / $maks * 100) }}%"></div>
                            <span class="hari">{{ $g['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
