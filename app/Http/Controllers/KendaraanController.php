<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KendaraanController extends Controller
{
    public function index(Request $request)
    {
        $kendaraan = Kendaraan::cari($request->q)
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->jenis, fn ($q, $j) => $q->where('jenis', $j))
            ->orderBy('kode')
            ->paginate(10)->withQueryString();

        return view('kendaraan.index', compact('kendaraan'));
    }

    public function create()
    {
        return view('kendaraan.form', [
            'kendaraan' => new Kendaraan(['status' => 'tersedia', 'transmisi' => 'Manual', 'kapasitas' => 5, 'tahun' => date('Y')]),
            'kode' => Kendaraan::kodeBerikutnya(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['kode'] = Kendaraan::kodeBerikutnya();

        Kendaraan::create($data);

        return redirect()->route('kendaraan.index')->with('sukses', 'Kendaraan ' . $data['plat_nomor'] . ' berhasil ditambahkan.');
    }

    public function edit(Kendaraan $kendaraan)
    {
        return view('kendaraan.form', ['kendaraan' => $kendaraan, 'kode' => $kendaraan->kode]);
    }

    public function update(Request $request, Kendaraan $kendaraan)
    {
        $data = $this->validasi($request, $kendaraan);

        // Status "disewa" hanya diatur oleh transaksi, tidak boleh diubah manual.
        if ($kendaraan->status === 'disewa') {
            unset($data['status']);
        }

        $kendaraan->update($data);

        return redirect()->route('kendaraan.index')->with('sukses', 'Data kendaraan ' . $kendaraan->plat_nomor . ' berhasil diperbarui.');
    }

    public function destroy(Kendaraan $kendaraan)
    {
        if ($kendaraan->transaksis()->exists()) {
            return back()->with('galat', 'Kendaraan ' . $kendaraan->plat_nomor . ' tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
        }

        $kendaraan->delete();

        return redirect()->route('kendaraan.index')->with('sukses', 'Kendaraan berhasil dihapus.');
    }

    private function validasi(Request $request, ?Kendaraan $kendaraan = null): array
    {
        $request->merge(['plat_nomor' => strtoupper(preg_replace('/\s+/', ' ', trim((string) $request->plat_nomor)))]);

        $sedangDisewa = $kendaraan && $kendaraan->status === 'disewa';
        if ($sedangDisewa) {
            $request->merge(['status' => 'disewa']);
        }

        return $request->validate([
            'merek' => ['required', 'string', 'max:50'],
            'model' => ['required', 'string', 'max:60'],
            'plat_nomor' => ['required', 'regex:/^[A-Z]{1,2} \d{1,4} [A-Z]{1,3}$/', Rule::unique('kendaraans', 'plat_nomor')->ignore($kendaraan)],
            'jenis' => ['required', Rule::in(Kendaraan::JENIS)],
            'tahun' => ['required', 'integer', 'between:2000,' . ((int) date('Y') + 1)],
            'warna' => ['required', 'string', 'max:30'],
            'transmisi' => ['required', Rule::in(Kendaraan::TRANSMISI)],
            'kapasitas' => ['required', 'integer', 'between:1,20'],
            'tarif_harian' => ['required', 'integer', 'between:50000,10000000'],
            'status' => ['required', Rule::in($sedangDisewa ? ['disewa'] : ['tersedia', 'perawatan'])],
        ], [
            'plat_nomor.regex' => 'Format plat nomor tidak valid. Contoh: B 1234 XYZ.',
        ]);
    }
}
