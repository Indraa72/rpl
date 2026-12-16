@extends('layouts.app')
@section('judul', 'Pengembalian Kendaraan')

@section('isi')
@php $t = $transaksi; @endphp
<div class="kepala">
    <div><h1>Pengembalian kendaraan</h1><p class="mono">{{ $t->no_transaksi }}</p></div>
    <div class="kepala-aksi"><a href="{{ route('transaksi.show', $t) }}" class="btn"><x-icon name="arrow-left"/> Kembali</a></div>
</div>

<div class="dua-kolom" style="grid-template-columns:1fr 1fr">
    <div class="kartu">
        <div class="kartu-kepala"><h2>Data sewa</h2><x-status :nilai="$t->status"/></div>
        <div class="kartu-isi">
            <dl class="daftar-rinci">
                <dt>Pelanggan</dt><dd>{{ $t->pelanggan->nama }}</dd>
                <dt>Kendaraan</dt><dd>{{ $t->kendaraan->nama_lengkap }} <span class="plat">{{ $t->kendaraan->plat_nomor }}</span></dd>
                <dt>Tanggal sewa</dt><dd>{{ tgl($t->tgl_sewa) }}</dd>
                <dt>Rencana kembali</dt><dd>{{ tgl($t->tgl_kembali_rencana) }}</dd>
                <dt>Dikembalikan</dt><dd>{{ tgl(today()) }} (hari ini)</dd>
                <dt>Tarif / hari</dt><dd>{{ rupiah($t->tarif_harian) }}</dd>
            </dl>
        </div>
    </div>

    <form method="POST" action="{{ route('transaksi.kembalikan', $t) }}" class="kartu">
        @csrf
        <div class="kartu-kepala"><h2>Denda keterlambatan</h2></div>
        <div class="kartu-isi">
            <div class="panel-hitung">
                <div class="baris"><span>Hari terlambat</span><b>{{ $hitung['hari_terlambat'] }} hari</b></div>
                <div class="baris"><span>Denda per hari</span><b>{{ rupiah($t->tarif_harian * \App\Models\Transaksi::FAKTOR_DENDA) }}</b></div>
                <div class="baris jumlah"><span>Total denda</span><b id="k-denda" data-nilai="{{ $hitung['denda'] }}">{{ rupiah($hitung['denda']) }}</b></div>
                @if ($hitung['denda'] > 0)
                    <div class="baris" id="k-selisih"><span>Kembalian</span><b id="k-kembali">Rp 0</b></div>
                @endif
            </div>

            @if ($hitung['denda'] > 0)
                <div style="margin-top:16px" class="{{ $errors->has('bayar_denda') ? 'ada-galat' : '' }}">
                    <label for="bayar_denda">Uang denda diterima</label>
                    <div style="display:flex;gap:8px">
                        <div class="dengan-awalan" style="flex:1"><span>Rp</span><input type="number" id="bayar_denda" name="bayar_denda" min="0" step="1000" value="{{ old('bayar_denda') }}"></div>
                        <button type="button" class="btn" id="denda-pas">Uang pas</button>
                    </div>
                    @error('bayar_denda') <div class="galat">{{ $message }}</div> @enderror
                </div>
            @else
                <p class="muted kecil" style="margin-top:14px">Kendaraan dikembalikan tepat waktu, tidak ada denda.</p>
            @endif
        </div>
        <div class="form-aksi">
            <button type="submit" class="btn btn-utama">Selesaikan pengembalian</button>
            <a href="{{ route('transaksi.show', $t) }}" class="btn">Batal</a>
        </div>
    </form>
</div>
@endsection

@push('skrip')
@if ($hitung['denda'] > 0)
<script>
(function () {
    var denda = parseInt(document.getElementById('k-denda').dataset.nilai, 10);
    var input = document.getElementById('bayar_denda');
    var baris = document.getElementById('k-selisih');
    function ubah() {
        var uang = parseInt(input.value, 10) || 0;
        var label = baris.querySelector('span');
        var nilai = document.getElementById('k-kembali');
        if (uang < denda) {
            baris.className = 'baris kurang';
            label.textContent = 'Kurang';
            nilai.textContent = rupiah(denda - uang);
        } else {
            baris.className = 'baris kembali';
            label.textContent = 'Kembalian';
            nilai.textContent = rupiah(uang - denda);
        }
    }
    document.getElementById('denda-pas').addEventListener('click', function () { input.value = denda; ubah(); });
    input.addEventListener('input', ubah);
    ubah();
})();
</script>
@endif
@endpush
