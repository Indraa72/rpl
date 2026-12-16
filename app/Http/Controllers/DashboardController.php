<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Pelanggan;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        $status = Kendaraan::selectRaw('status, count(*) as jumlah')
            ->groupBy('status')->pluck('jumlah', 'status');

        $pendapatan = function ($dari, $sampai) {
            $q = Transaksi::where('status', '!=', 'batal')
                ->whereBetween('tgl_sewa', [$dari->toDateString(), $sampai->toDateString()]);

            return (int) $q->sum('total_sewa') + (int) (clone $q)->sum('denda');
        };

        $statistik = [
            'tersedia' => $status['tersedia'] ?? 0,
            'disewa' => $status['disewa'] ?? 0,
            'perawatan' => $status['perawatan'] ?? 0,
            'armada' => $status->sum(),
            'pelanggan' => Pelanggan::count(),
            'hari_ini' => $pendapatan(today(), today()),
            'bulan_ini' => $pendapatan(today()->startOfMonth(), today()),
        ];

        $berjalan = Transaksi::with(['pelanggan', 'kendaraan'])
            ->where('status', 'berjalan')
            ->orderBy('tgl_kembali_rencana')
            ->limit(8)->get();

        $grafik = collect(range(6, 0))->map(function ($mundur) use ($pendapatan) {
            $hari = today()->subDays($mundur);

            return ['label' => $hari->translatedFormat('D'), 'tanggal' => $hari->translatedFormat('d M'), 'nilai' => $pendapatan($hari, $hari)];
        });

        return view('dashboard.index', [
            'stat' => $statistik,
            'berjalan' => $berjalan,
            'grafik' => $grafik,
            'maks' => max(1, $grafik->max('nilai')),
        ]);
    }
}
