<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PetugasController extends Controller
{
    public function index()
    {
        $petugas = User::withCount('transaksis')->orderBy('role')->orderBy('name')->paginate(10);

        return view('petugas.index', compact('petugas'));
    }

    public function create()
    {
        return view('petugas.form', ['petugas' => new User(['role' => 'petugas'])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(), $this->pesan());

        User::create($data);

        return redirect()->route('petugas.index')->with('sukses', 'Akun ' . $data['name'] . ' berhasil dibuat.');
    }

    public function edit(User $petugas)
    {
        return view('petugas.form', compact('petugas'));
    }

    public function update(Request $request, User $petugas)
    {
        $data = $request->validate($this->aturan($petugas), $this->pesan());

        // Admin tidak boleh menurunkan perannya sendiri agar sistem tidak kehilangan admin.
        if ($petugas->id === $request->user()->id) {
            $data['role'] = 'admin';
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $petugas->update($data);

        return redirect()->route('petugas.index')->with('sukses', 'Akun ' . $petugas->name . ' berhasil diperbarui.');
    }

    public function destroy(Request $request, User $petugas)
    {
        if ($petugas->id === $request->user()->id) {
            return back()->with('galat', 'Anda tidak dapat menghapus akun yang sedang dipakai.');
        }

        if ($petugas->transaksis()->exists()) {
            return back()->with('galat', 'Akun ' . $petugas->name . ' tidak dapat dihapus karena tercatat pada transaksi.');
        }

        $petugas->delete();

        return redirect()->route('petugas.index')->with('sukses', 'Akun berhasil dihapus.');
    }

    private function aturan(?User $petugas = null): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'alpha_dash', 'min:4', 'max:30', Rule::unique('users', 'username')->ignore($petugas)],
            'role' => ['required', Rule::in(['admin', 'petugas'])],
            'password' => [$petugas ? 'nullable' : 'required', 'string', 'min:6', 'confirmed'],
        ];
    }

    private function pesan(): array
    {
        return ['username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, strip, dan garis bawah.'];
    }
}
