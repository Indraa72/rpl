<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        [$dari, $sampai, $status] = $this->filter($request);

        $query = $this->query($dari, $sampai, $status);

        return view('laporan.index', [
            'dari' => $dari,
            'sampai' => $sampai,
            'status' => $status,
            'transaksi' => (clone $query)->orderBy('tgl_sewa')->orderBy('id')->paginate(15)->withQueryString(),
            'ringkasan' => $this->ringkasan($dari, $sampai, $status),
        ]);
    }

    public function cetak(Request $request)
    {
        [$dari, $sampai, $status] = $this->filter($request);

        return view('laporan.cetak', [
            'dari' => $dari,
            'sampai' => $sampai,
            'status' => $status,
            'transaksi' => $this->query($dari, $sampai, $status)->orderBy('tgl_sewa')->orderBy('id')->get(),
            'ringkasan' => $this->ringkasan($dari, $sampai, $status),
        ]);
    }

    public function csv(Request $request)
    {
        [$dari, $sampai, $status] = $this->filter($request);
        $baris = $this->query($dari, $sampai, $status)->orderBy('tgl_sewa')->orderBy('id')->get();

        $nama = 'laporan-rental-' . $dari . '_' . $sampai . '.csv';

        return response()->streamDownload(function () use ($baris) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar terbaca benar di Excel
            fputcsv($out, ['No Transaksi', 'Tgl Sewa', 'Pelanggan', 'Kendaraan', 'Plat', 'Lama (hari)', 'Tgl Kembali', 'Total Sewa', 'Denda', 'Total', 'Status', 'Petugas'], ';');

            foreach ($baris as $t) {
                fputcsv($out, [
                    $t->no_transaksi, $t->tgl_sewa->format('Y-m-d'), $t->pelanggan->nama,
                    $t->kendaraan->nama_lengkap, $t->kendaraan->plat_nomor, $t->lama_hari,
                    optional($t->tgl_kembali_aktual)->format('Y-m-d'), $t->total_sewa, $t->denda,
                    $t->total_akhir, $t->status, $t->user->name,
                ], ';');
            }

            fclose($out);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filter(Request $request): array
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
            'status' => ['nullable', 'in:berjalan,selesai,batal'],
        ], [
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal awal.',
        ]);

        return [
            $request->input('dari', today()->startOfMonth()->toDateString()),
            $request->input('sampai', today()->toDateString()),
            $request->input('status'),
        ];
    }

    private function query(string $dari, string $sampai, ?string $status)
    {
        return Transaksi::with(['pelanggan', 'kendaraan', 'user'])
            ->whereBetween('tgl_sewa', [$dari, $sampai])
            ->when($status, fn ($q, $s) => $q->where('status', $s));
    }

    private function ringkasan(string $dari, string $sampai, ?string $status): array
    {
        $semua = $this->query($dari, $sampai, $status);
        $aktif = (clone $semua)->where('status', '!=', 'batal');

        $sewa = (int) (clone $aktif)->sum('total_sewa');
        $denda = (int) (clone $aktif)->sum('denda');

        return [
            'jumlah' => (clone $semua)->count(),
            'berjalan' => (clone $semua)->where('status', 'berjalan')->count(),
            'selesai' => (clone $semua)->where('status', 'selesai')->count(),
            'batal' => (clone $semua)->where('status', 'batal')->count(),
            'sewa' => $sewa,
            'denda' => $denda,
            'total' => $sewa + $denda,
        ];
    }
}
