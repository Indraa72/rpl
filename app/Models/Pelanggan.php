<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $fillable = ['kode', 'nama', 'nik', 'no_sim', 'telepon', 'alamat'];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }

    public static function kodeBerikutnya(): string
    {
        $terakhir = static::max('id') ?? 0;

        do {
            $terakhir++;
            $kode = 'PLG-' . str_pad($terakhir, 4, '0', STR_PAD_LEFT);
        } while (static::where('kode', $kode)->exists());

        return $kode;
    }

    public function scopeCari($query, ?string $kata)
    {
        if ($kata) {
            $query->where(function ($q) use ($kata) {
                $q->where('nama', 'like', "%{$kata}%")
                    ->orWhere('nik', 'like', "%{$kata}%")
                    ->orWhere('telepon', 'like', "%{$kata}%")
                    ->orWhere('kode', 'like', "%{$kata}%");
            });
        }

        return $query;
    }
}
