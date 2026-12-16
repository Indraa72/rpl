<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    public const MAKS_HARI = 30;
    /** Denda per hari terlambat = tarif harian x faktor ini */
    public const FAKTOR_DENDA = 1.5;

    protected $fillable = [
        'no_transaksi', 'user_id', 'pelanggan_id', 'kendaraan_id', 'tgl_sewa',
        'tgl_kembali_rencana', 'tgl_kembali_aktual', 'lama_hari', 'tarif_harian',
        'total_sewa', 'dibayar', 'kembalian', 'hari_terlambat', 'denda',
        'bayar_denda', 'status', 'catatan',
    ];

    protected $casts = [
        'tgl_sewa' => 'date',
        'tgl_kembali_rencana' => 'date',
        'tgl_kembali_aktual' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class);
    }

    public function getTotalAkhirAttribute(): int
    {
        return $this->status === 'batal' ? 0 : $this->total_sewa + $this->denda;
    }

    public function getTerlambatAttribute(): bool
    {
        return $this->status === 'berjalan'
            && $this->tgl_kembali_rencana->lt(today());
    }

    public function scopeCari($query, ?string $kata)
    {
        if ($kata) {
            $query->where(function ($q) use ($kata) {
                $q->where('no_transaksi', 'like', "%{$kata}%")
                    ->orWhereHas('pelanggan', fn ($p) => $p->where('nama', 'like', "%{$kata}%"))
                    ->orWhereHas('kendaraan', fn ($k) => $k->where('plat_nomor', 'like', "%{$kata}%")
                        ->orWhere('merek', 'like', "%{$kata}%")
                        ->orWhere('model', 'like', "%{$kata}%"));
            });
        }

        return $query;
    }
}
