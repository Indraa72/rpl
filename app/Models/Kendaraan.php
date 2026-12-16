<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    public const JENIS = ['Mobil', 'Minibus', 'Pick-up', 'Motor'];
    public const TRANSMISI = ['Manual', 'Matic'];
    public const STATUS = ['tersedia' => 'Tersedia', 'disewa' => 'Disewa', 'perawatan' => 'Perawatan'];

    protected $fillable = [
        'kode', 'merek', 'model', 'plat_nomor', 'jenis', 'tahun',
        'warna', 'transmisi', 'kapasitas', 'tarif_harian', 'status',
    ];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }

    public function getNamaLengkapAttribute(): string
    {
        return $this->merek . ' ' . $this->model;
    }

    public static function kodeBerikutnya(): string
    {
        $terakhir = static::max('id') ?? 0;

        do {
            $terakhir++;
            $kode = 'KDR-' . str_pad($terakhir, 3, '0', STR_PAD_LEFT);
        } while (static::where('kode', $kode)->exists());

        return $kode;
    }

    public function scopeCari($query, ?string $kata)
    {
        if ($kata) {
            $query->where(function ($q) use ($kata) {
                $q->where('merek', 'like', "%{$kata}%")
                    ->orWhere('model', 'like', "%{$kata}%")
                    ->orWhere('plat_nomor', 'like', "%{$kata}%")
                    ->orWhere('kode', 'like', "%{$kata}%");
            });
        }

        return $query;
    }
}
