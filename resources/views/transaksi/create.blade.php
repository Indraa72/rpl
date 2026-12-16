@extends('layouts.app')
@section('judul', 'Transaksi Baru')

@section('isi')
<div class="kepala">
    <div><h1>Transaksi sewa baru</h1><p>Tanggal sewa otomatis hari ini, {{ tgl(today(), 'd F Y') }}.</p></div>
    <div class="kepala-aksi"><a href="{{ route('transaksi.index') }}" class="btn"><x-icon name="arrow-left"/> Kembali</a></div>
</div>

<form method="POST" action="{{ route('transaksi.store') }}" id="form-sewa">
    @csrf
    <div class="dua-kolom" style="grid-template-columns:1.4fr 1fr">
        <div class="kartu">
            <div class="kartu-isi">
                <div class="grid-form">
                    <div class="penuh {{ $errors->has('pelanggan_id') ? 'ada-galat' : '' }}">
                        <label for="pelanggan_id">Pelanggan</label>
                        <select id="pelanggan_id" name="pelanggan_id">
                            <option value="">Pilih pelanggan</option>
                            @foreach ($pelanggan as $p)
                                <option value="{{ $p->id }}" @selected(old('pelanggan_id', $pilihPelanggan) == $p->id)>{{ $p->nama }} — {{ $p->kode }}</option>
                            @endforeach
                        </select>
                        <div class="bantuan">Belum terdaftar? <a href="{{ route('pelanggan.create', ['kembali' => 'transaksi']) }}">Daftarkan pelanggan baru</a>.</div>
                        @error('pelanggan_id') <div class="galat">{{ $message }}</div> @enderror
                    </div>

                    <div class="penuh {{ $errors->has('kendaraan_id') ? 'ada-galat' : '' }}">
                        <label for="kendaraan_id">Kendaraan</label>
                        <select id="kendaraan_id" name="kendaraan_id">
                            <option value="">Pilih kendaraan yang tersedia</option>
                            @foreach ($kendaraan as $k)
                                <option value="{{ $k->id }}" data-tarif="{{ $k->tarif_harian }}" @selected(old('kendaraan_id', $pilihKendaraan) == $k->id)>
                                    {{ $k->nama_lengkap }} · {{ $k->plat_nomor }} · {{ rupiah($k->tarif_harian) }}/hari
                                </option>
                            @endforeach
                        </select>
                        @if ($kendaraan->isEmpty()) <div class="bantuan">Tidak ada kendaraan yang tersedia saat ini.</div> @endif
                        @error('kendaraan_id') <div class="galat">{{ $message }}</div> @enderror
                    </div>

                    <div class="{{ $errors->has('lama_hari') ? 'ada-galat' : '' }}">
                        <label for="lama_hari">Lama sewa (hari)</label>
                        <input type="number" id="lama_hari" name="lama_hari" min="1" max="{{ \App\Models\Transaksi::MAKS_HARI }}" value="{{ old('lama_hari', 1) }}">
                        <div class="bantuan">Minimal 1 hari, maksimal {{ \App\Models\Transaksi::MAKS_HARI }} hari.</div>
                        @error('lama_hari') <div class="galat">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label>Tanggal kembali</label>
                        <input type="text" id="tgl-kembali" value="-" readonly>
                    </div>

                    <div class="penuh {{ $errors->has('dibayar') ? 'ada-galat' : '' }}">
                        <label for="dibayar">Uang diterima</label>
                        <div style="display:flex;gap:8px">
                            <div class="dengan-awalan" style="flex:1"><span>Rp</span><input type="number" id="dibayar" name="dibayar" min="0" step="1000" value="{{ old('dibayar') }}"></div>
                            <button type="button" class="btn" id="uang-pas">Uang pas</button>
                        </div>
                        @error('dibayar') <div class="galat">{{ $message }}</div> @enderror
                    </div>

                    <div class="penuh">
                        <label for="catatan">Catatan <span class="muted">(opsional)</span></label>
                        <input type="text" id="catatan" name="catatan" value="{{ old('catatan') }}" maxlength="255" placeholder="Contoh: jaminan KTP asli, tujuan ke Bandung">
                    </div>
                </div>
            </div>
            <div class="form-aksi">
                <button type="submit" class="btn btn-utama">Simpan dan cetak struk</button>
                <a href="{{ route('transaksi.index') }}" class="btn">Batal</a>
            </div>
        </div>

        <div style="display:grid;gap:18px">
            <div class="kartu">
                <div class="kartu-kepala"><h2>Rincian pembayaran</h2></div>
                <div class="kartu-isi">
                    <div class="panel-hitung">
                        <div class="baris"><span>Tarif per hari</span><b id="r-tarif">-</b></div>
                        <div class="baris"><span>Lama sewa</span><b id="r-lama">-</b></div>
                        <div class="baris jumlah"><span>Total sewa</span><b id="r-total">Rp 0</b></div>
                        <div class="baris"><span>Uang diterima</span><b id="r-bayar">Rp 0</b></div>
                        <div class="baris" id="r-selisih"><span>Kembalian</span><b id="r-kembali">Rp 0</b></div>
                    </div>
                </div>
            </div>
            <div class="kartu">
                <div class="kartu-kepala"><h2>Aturan transaksi</h2></div>
                <div class="kartu-isi kecil muted">
                    <ol style="margin:0;padding-left:18px;display:grid;gap:5px">
                        <li>Hanya kendaraan berstatus tersedia yang dapat disewa.</li>
                        <li>Satu pelanggan hanya boleh memiliki satu sewa berjalan.</li>
                        <li>Lama sewa 1 sampai {{ \App\Models\Transaksi::MAKS_HARI }} hari.</li>
                        <li>Sewa dibayar lunas di muka, kembalian dihitung otomatis.</li>
                        <li>Terlambat kembali dikenai denda {{ \App\Models\Transaksi::FAKTOR_DENDA * 100 }}% tarif harian per hari.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('skrip')
<script>
(function () {
    var kend = document.getElementById('kendaraan_id');
    var lama = document.getElementById('lama_hari');
    var bayar = document.getElementById('dibayar');
    var bulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

    function hitung() {
        var opt = kend.options[kend.selectedIndex];
        var tarif = opt && opt.dataset.tarif ? parseInt(opt.dataset.tarif, 10) : 0;
        var hari = parseInt(lama.value, 10) || 0;
        var total = tarif * hari;
        var uang = parseInt(bayar.value, 10) || 0;

        document.getElementById('r-tarif').textContent = tarif ? rupiah(tarif) : '-';
        document.getElementById('r-lama').textContent = hari ? hari + ' hari' : '-';
        document.getElementById('r-total').textContent = rupiah(total);
        document.getElementById('r-bayar').textContent = rupiah(uang);

        var baris = document.getElementById('r-selisih');
        var label = baris.querySelector('span');
        var nilai = document.getElementById('r-kembali');
        if (total > 0 && uang < total) {
            baris.className = 'baris kurang';
            label.textContent = 'Kurang';
            nilai.textContent = rupiah(total - uang);
        } else {
            baris.className = 'baris kembali';
            label.textContent = 'Kembalian';
            nilai.textContent = rupiah(Math.max(0, uang - total));
        }

        var kembali = document.getElementById('tgl-kembali');
        if (hari > 0) {
            var d = new Date();
            d.setDate(d.getDate() + hari);
            kembali.value = d.getDate() + ' ' + bulan[d.getMonth()] + ' ' + d.getFullYear();
        } else {
            kembali.value = '-';
        }
        return total;
    }

    document.getElementById('uang-pas').addEventListener('click', function () {
        bayar.value = hitung();
        hitung();
    });
    [kend, lama, bayar].forEach(function (el) { el.addEventListener('input', hitung); });
    hitung();
})();
</script>
@endpush
