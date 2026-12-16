<?php

namespace Database\Seeders;

use App\Models\Kendaraan;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (User::exists()) {
            return;
        }

        $admin = User::create(['name' => 'Administrator', 'username' => 'admin', 'password' => 'admin123', 'role' => 'admin']);
        $dewi = User::create(['name' => 'Dewi Lestari', 'username' => 'dewi', 'password' => 'petugas123', 'role' => 'petugas']);
        $raka = User::create(['name' => 'Raka Pratama', 'username' => 'raka', 'password' => 'petugas123', 'role' => 'petugas']);
        $petugas = [$admin, $dewi, $raka];

        // merek, model, plat, jenis, tahun, warna, transmisi, kapasitas, tarif
        $armada = [
            ['Toyota', 'Avanza', 'B 1234 KJA', 'Mobil', 2022, 'Putih', 'Manual', 7, 350000],
            ['Toyota', 'Innova Reborn', 'B 2210 TRX', 'Mobil', 2021, 'Hitam', 'Matic', 7, 550000],
            ['Honda', 'Brio RS', 'D 1456 ABC', 'Mobil', 2023, 'Merah', 'Matic', 5, 300000],
            ['Daihatsu', 'Xenia', 'B 8821 FRT', 'Mobil', 2021, 'Silver', 'Manual', 7, 330000],
            ['Suzuki', 'Ertiga', 'F 1902 HJK', 'Mobil', 2022, 'Abu-abu', 'Matic', 7, 380000],
            ['Mitsubishi', 'Xpander', 'B 1747 XPD', 'Mobil', 2023, 'Putih', 'Matic', 7, 450000],
            ['Toyota', 'Hiace Commuter', 'B 7011 KRN', 'Minibus', 2020, 'Putih', 'Manual', 14, 900000],
            ['Mitsubishi', 'L300', 'B 9120 PUK', 'Pick-up', 2019, 'Hitam', 'Manual', 3, 400000],
            ['Honda', 'Vario 160', 'B 3345 UWA', 'Motor', 2023, 'Hitam', 'Matic', 2, 100000],
            ['Yamaha', 'NMAX', 'B 4478 NMX', 'Motor', 2022, 'Biru', 'Matic', 2, 120000],
            ['Honda', 'Beat', 'B 5532 BET', 'Motor', 2022, 'Putih', 'Matic', 2, 75000],
            ['Toyota', 'Fortuner VRZ', 'B 6001 FTR', 'Mobil', 2022, 'Hitam', 'Matic', 7, 850000],
        ];

        $kendaraan = [];
        foreach ($armada as $i => $a) {
            $kendaraan[] = Kendaraan::create([
                'kode' => 'KDR-' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
                'merek' => $a[0], 'model' => $a[1], 'plat_nomor' => $a[2], 'jenis' => $a[3],
                'tahun' => $a[4], 'warna' => $a[5], 'transmisi' => $a[6], 'kapasitas' => $a[7],
                'tarif_harian' => $a[8],
                'status' => $i === 11 ? 'perawatan' : 'tersedia',
            ]);
        }

        $orang = [
            ['Budi Santoso', '3174052108900001', '900812345678', '081234567801', 'Jl. Kemang Raya No. 12, Jakarta Selatan'],
            ['Siti Rahmawati', '3273014503920002', '920323456789', '081234567802', 'Jl. Dago Atas No. 45, Bandung'],
            ['Agus Hermawan', '3578012707880003', '880734567890', '082134567803', 'Jl. Darmo Permai III No. 8, Surabaya'],
            ['Ratna Kusumawati', '3471026112950004', '951145678901', '085234567804', 'Jl. Kaliurang Km 7, Sleman, Yogyakarta'],
            ['Hendra Wijaya', '1271010305870005', '870356789012', '081334567805', 'Jl. Gatot Subroto No. 90, Medan'],
            ['Maya Anggraini', '3374014409930006', '931467890123', '087834567806', 'Jl. Pandanaran No. 21, Semarang'],
            ['Fajar Nugroho', '3175031702910007', '910278901234', '081934567807', 'Jl. Raya Bekasi Km 18, Jakarta Timur'],
            ['Lina Marlina', '3204075208960008', '960889012345', '081534567808', 'Jl. Raya Soreang No. 5, Kab. Bandung'],
            ['Dedi Firmansyah', '3671012409850009', '850990123456', '081634567809', 'Jl. Imam Bonjol No. 33, Tangerang'],
            ['Nurul Hidayah', '3578064107970010', '971201234567', '082234567810', 'Jl. Ahmad Yani No. 102, Surabaya'],
            ['Yoga Pratama', '3171021510940011', '941012345670', '081734567811', 'Jl. Tebet Barat Dalam No. 7, Jakarta Selatan'],
            ['Intan Permata', '3276025506980012', '980523456781', '085634567812', 'Jl. Margonda Raya No. 60, Depok'],
        ];

        $pelanggan = [];
        foreach ($orang as $i => $o) {
            $pelanggan[] = Pelanggan::create([
                'kode' => 'PLG-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'nama' => $o[0], 'nik' => $o[1], 'no_sim' => $o[2], 'telepon' => $o[3], 'alamat' => $o[4],
            ]);
        }

        // [pelanggan, kendaraan, mulai (hari lalu), lama, hari terlambat, status]
        $riwayat = [
            [0, 1, 29, 3, 0], [1, 2, 27, 2, 1], [2, 5, 25, 4, 0], [3, 6, 24, 1, 0],
            [4, 7, 22, 3, 2], [5, 9, 21, 5, 0], [6, 10, 20, 2, 0], [7, 0, 18, 3, 0],
            [0, 4, 16, 2, 0], [1, 3, 15, 4, 1], [2, 8, 13, 2, 0], [3, 1, 12, 3, 0],
            [4, 2, 10, 5, 3], [5, 5, 9, 2, 0], [6, 9, 8, 3, 0], [7, 10, 7, 1, 0],
            [0, 4, 6, 2, 0],
            // masih berjalan
            [8, 0, 5, 3, 0, 'berjalan'],   // terlambat
            [9, 3, 2, 2, 0, 'berjalan'],   // jatuh tempo hari ini
            [10, 8, 0, 3, 0, 'berjalan'],  // baru dibuat
            // dibatalkan
            [11, 7, 0, 2, 0, 'batal'],
        ];

        $urut = [];
        foreach ($riwayat as $n => $r) {
            [$p, $k, $mulai, $lama, $telat] = $r;
            $status = $r[5] ?? 'selesai';
            $mulaiTgl = today()->subDays($mulai);
            $tarif = $kendaraan[$k]->tarif_harian;
            $total = $tarif * $lama;
            $dibayar = (int) (ceil($total / 50000) * 50000);
            $denda = $status === 'selesai' ? (int) round($telat * $tarif * Transaksi::FAKTOR_DENDA) : 0;
            $kunci = $mulaiTgl->format('Ymd');
            $urut[$kunci] = ($urut[$kunci] ?? 0) + 1;

            (new Transaksi)->forceFill([
                'no_transaksi' => 'RNT-' . $kunci . '-' . str_pad($urut[$kunci], 3, '0', STR_PAD_LEFT),
                'user_id' => $petugas[$n % 3]->id,
                'pelanggan_id' => $pelanggan[$p]->id,
                'kendaraan_id' => $kendaraan[$k]->id,
                'tgl_sewa' => $mulaiTgl,
                'tgl_kembali_rencana' => $mulaiTgl->copy()->addDays($lama),
                'tgl_kembali_aktual' => $status === 'selesai' ? $mulaiTgl->copy()->addDays($lama + $telat) : null,
                'lama_hari' => $lama,
                'tarif_harian' => $tarif,
                'total_sewa' => $total,
                'dibayar' => $dibayar,
                'kembalian' => $dibayar - $total,
                'hari_terlambat' => $status === 'selesai' ? $telat : 0,
                'denda' => $denda,
                'bayar_denda' => $denda,
                'status' => $status,
                'created_at' => $mulaiTgl->copy()->setTime(9, 15),
                'updated_at' => $mulaiTgl->copy()->setTime(9, 15),
            ])->save();

            if ($status === 'berjalan') {
                $kendaraan[$k]->update(['status' => 'disewa']);
            }
        }
    }
}
