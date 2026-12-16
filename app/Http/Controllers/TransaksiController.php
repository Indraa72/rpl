<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Services\RentalService;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function __construct(private RentalService $rental)
    {
    }

    public function index(Request $request)
    {
        $transaksi = Transaksi::with(['pelanggan', 'kendaraan', 'user'])
            ->cari($request->q)
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->orderByDesc('id')
            ->paginate(10)->withQueryString();

        return view('transaksi.index', compact('transaksi'));
    }

    public function create(Request $request)
    {
        return view('transaksi.create', [
            'pelanggan' => Pelanggan::orderBy('nama')->get(),
            'kendaraan' => Kendaraan::where('status', 'tersedia')->orderBy('merek')->orderBy('model')->get(),
            'pilihPelanggan' => $request->query('pelanggan_id'),
            'pilihKendaraan' => $request->query('kendaraan_id'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pelanggan_id' => ['required', 'exists:pelanggans,id'],
            'kendaraan_id' => ['required', 'exists:kendaraans,id'],
            'lama_hari' => ['required', 'integer', 'between:1,' . Transaksi::MAKS_HARI],
            'dibayar' => ['required', 'integer', 'min:0'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ], [
            'pelanggan_id.required' => 'Pilih pelanggan terlebih dahulu.',
            'kendaraan_id.required' => 'Pilih kendaraan terlebih dahulu.',
            'lama_hari.between' => 'Lama sewa harus antara 1 sampai ' . Transaksi::MAKS_HARI . ' hari.',
        ]);

        $transaksi = $this->rental->buat($data, $request->user()->id);

        return redirect()->route('transaksi.show', $transaksi)
            ->with('sukses', 'Transaksi ' . $transaksi->no_transaksi . ' berhasil disimpan.');
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load(['pelanggan', 'kendaraan', 'user']);

        return view('transaksi.show', compact('transaksi'));
    }

    public function formKembali(Transaksi $transaksi)
    {
        if ($transaksi->status !== 'berjalan') {
            return redirect()->route('transaksi.show', $transaksi)
                ->with('galat', 'Transaksi ini sudah ' . $transaksi->status . '.');
        }

        $transaksi->load(['pelanggan', 'kendaraan']);

        return view('transaksi.kembali', [
            'transaksi' => $transaksi,
            'hitung' => $this->rental->hitungDenda($transaksi),
        ]);
    }

    public function kembalikan(Request $request, Transaksi $transaksi)
    {
        $data = $request->validate([
            'bayar_denda' => ['nullable', 'integer', 'min:0'],
        ]);

        $transaksi = $this->rental->kembalikan($transaksi, (int) ($data['bayar_denda'] ?? 0));

        return redirect()->route('transaksi.show', $transaksi)
            ->with('sukses', 'Kendaraan telah dikembalikan. Transaksi selesai.');
    }

    public function batalkan(Transaksi $transaksi)
    {
        $transaksi = $this->rental->batalkan($transaksi);

        return redirect()->route('transaksi.show', $transaksi)
            ->with('sukses', 'Transaksi ' . $transaksi->no_transaksi . ' dibatalkan.');
    }
}
