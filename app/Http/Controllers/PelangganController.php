<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $pelanggan = Pelanggan::cari($request->q)
            ->withCount('transaksis')
            ->orderBy('nama')
            ->paginate(10)->withQueryString();

        return view('pelanggan.index', compact('pelanggan'));
    }

    public function create(Request $request)
    {
        return view('pelanggan.form', [
            'pelanggan' => new Pelanggan(),
            'kode' => Pelanggan::kodeBerikutnya(),
            'kembali' => $request->query('kembali'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['kode'] = Pelanggan::kodeBerikutnya();

        $pelanggan = Pelanggan::create($data);

        if ($request->input('kembali') === 'transaksi') {
            return redirect()->route('transaksi.create', ['pelanggan_id' => $pelanggan->id])
                ->with('sukses', 'Pelanggan ' . $pelanggan->nama . ' berhasil didaftarkan. Lanjutkan transaksi.');
        }

        return redirect()->route('pelanggan.index')->with('sukses', 'Pelanggan ' . $pelanggan->nama . ' berhasil ditambahkan.');
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.form', ['pelanggan' => $pelanggan, 'kode' => $pelanggan->kode, 'kembali' => null]);
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $pelanggan->update($this->validasi($request, $pelanggan));

        return redirect()->route('pelanggan.index')->with('sukses', 'Data pelanggan ' . $pelanggan->nama . ' berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        if ($pelanggan->transaksis()->exists()) {
            return back()->with('galat', $pelanggan->nama . ' tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
        }

        $pelanggan->delete();

        return redirect()->route('pelanggan.index')->with('sukses', 'Pelanggan berhasil dihapus.');
    }

    private function validasi(Request $request, ?Pelanggan $pelanggan = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'nik' => ['required', 'digits:16', Rule::unique('pelanggans', 'nik')->ignore($pelanggan)],
            'no_sim' => ['required', 'digits_between:12,14'],
            'telepon' => ['required', 'regex:/^08\d{8,11}$/'],
            'alamat' => ['required', 'string', 'max:255'],
        ], [
            'telepon.regex' => 'Nomor telepon harus diawali 08 dan terdiri dari 10 sampai 13 digit.',
            'no_sim.digits_between' => 'Nomor SIM harus berupa 12 sampai 14 digit angka.',
        ]);
    }
}
