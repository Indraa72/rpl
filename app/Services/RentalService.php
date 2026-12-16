<?php

namespace App\Services;

use App\Models\Kendaraan;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Seluruh aturan transaksi rental ada di kelas ini:
 *  1. Tanggal sewa selalu hari ini (walk-in), lama sewa 1 - 30 hari.
 *  2. Kendaraan harus berstatus "tersedia".
 *  3. Satu pelanggan hanya boleh memiliki satu sewa berjalan.
 *  4. Pembayaran sewa lunas di muka; kembalian dihitung otomatis.
 *  5. Terlambat mengembalikan dikenakan denda 150% tarif harian per hari.
 *  6. Transaksi yang sudah selesai atau batal tidak dapat diubah.
 *  7. Pembatalan hanya untuk transaksi berjalan yang dibuat hari ini.
 */
class RentalService
{
    public function buat(array $data, int $userId): Transaksi
    {
        return DB::transaction(function () use ($data, $userId) {
            $kendaraan = Kendaraan::lockForUpdate()->findOrFail($data['kendaraan_id']);
            $pelanggan = Pelanggan::findOrFail($data['pelanggan_id']);

            if ($kendaraan->status !== 'tersedia') {
                throw ValidationException::withMessages([
                    'kendaraan_id' => 'Kendaraan ' . $kendaraan->plat_nomor . ' sedang ' . $kendaraan->status . ' dan tidak dapat disewa.',
                ]);
            }

            $masihSewa = Transaksi::where('pelanggan_id', $pelanggan->id)
                ->where('status', 'berjalan')->exists();

            if ($masihSewa) {
                throw ValidationException::withMessages([
                    'pelanggan_id' => $pelanggan->nama . ' masih memiliki sewa yang belum dikembalikan.',
                ]);
            }

            $lama = (int) $data['lama_hari'];
            $total = $kendaraan->tarif_harian * $lama;
            $dibayar = (int) $data['dibayar'];

            if ($dibayar < $total) {
                throw ValidationException::withMessages([
                    'dibayar' => 'Pembayaran kurang. Total sewa ' . rupiah($total) . ', pembayaran harus lunas.',
                ]);
            }

            $transaksi = Transaksi::create([
                'no_transaksi' => $this->nomorBaru(),
                'user_id' => $userId,
                'pelanggan_id' => $pelanggan->id,
                'kendaraan_id' => $kendaraan->id,
                'tgl_sewa' => today(),
                'tgl_kembali_rencana' => today()->addDays($lama),
                'lama_hari' => $lama,
                'tarif_harian' => $kendaraan->tarif_harian,
                'total_sewa' => $total,
                'dibayar' => $dibayar,
                'kembalian' => $dibayar - $total,
                'status' => 'berjalan',
                'catatan' => $data['catatan'] ?? null,
            ]);

            $kendaraan->update(['status' => 'disewa']);

            return $transaksi;
        });
    }

    /** Hitung hari terlambat dan denda bila kendaraan dikembalikan hari ini. */
    public function hitungDenda(Transaksi $transaksi): array
    {
        $terlambat = max(0, $transaksi->tgl_kembali_rencana->diffInDays(today(), false));
        $denda = (int) round($terlambat * $transaksi->tarif_harian * Transaksi::FAKTOR_DENDA);

        return ['hari_terlambat' => (int) $terlambat, 'denda' => $denda];
    }

    public function kembalikan(Transaksi $transaksi, int $bayarDenda): Transaksi
    {
        return DB::transaction(function () use ($transaksi, $bayarDenda) {
            $transaksi = Transaksi::lockForUpdate()->findOrFail($transaksi->id);

            if ($transaksi->status !== 'berjalan') {
                throw ValidationException::withMessages([
                    'bayar_denda' => 'Transaksi ini sudah ' . $transaksi->status . ' dan tidak dapat diproses lagi.',
                ]);
            }

            $hitung = $this->hitungDenda($transaksi);

            if ($bayarDenda < $hitung['denda']) {
                throw ValidationException::withMessages([
                    'bayar_denda' => 'Pembayaran denda kurang. Denda yang harus dibayar ' . rupiah($hitung['denda']) . '.',
                ]);
            }

            $transaksi->update([
                'tgl_kembali_aktual' => today(),
                'hari_terlambat' => $hitung['hari_terlambat'],
                'denda' => $hitung['denda'],
                'bayar_denda' => $hitung['denda'] > 0 ? $bayarDenda : 0,
                'status' => 'selesai',
            ]);

            $transaksi->kendaraan()->update(['status' => 'tersedia']);

            return $transaksi;
        });
    }

    public function batalkan(Transaksi $transaksi): Transaksi
    {
        return DB::transaction(function () use ($transaksi) {
            $transaksi = Transaksi::lockForUpdate()->findOrFail($transaksi->id);

            if ($transaksi->status !== 'berjalan') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya transaksi berjalan yang dapat dibatalkan.',
                ]);
            }

            if (! $transaksi->tgl_sewa->isToday()) {
                throw ValidationException::withMessages([
                    'status' => 'Pembatalan hanya dapat dilakukan pada hari transaksi dibuat.',
                ]);
            }

            $transaksi->update(['status' => 'batal']);
            $transaksi->kendaraan()->update(['status' => 'tersedia']);

            return $transaksi;
        });
    }

    private function nomorBaru(): string
    {
        $awal = 'RNT-' . now()->format('Ymd') . '-';

        $terakhir = Transaksi::where('no_transaksi', 'like', $awal . '%')
            ->orderByDesc('no_transaksi')->value('no_transaksi');

        $urut = $terakhir ? ((int) substr($terakhir, -3)) + 1 : 1;

        return $awal . str_pad($urut, 3, '0', STR_PAD_LEFT);
    }
}
