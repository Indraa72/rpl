<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · Laju Rental</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@include('partials.icons')
<div class="masuk">
    <section class="masuk-kiri">
        <div class="merk">
            <div class="merk-tanda">LR</div>
            <div><b>Laju Rental</b><small>Sistem rental kendaraan</small></div>
        </div>
        <div style="position:relative;z-index:1">
            <h1>Satu tempat untuk armada, penyewa, dan kasnya.</h1>
            <p>Catat penyewaan, hitung denda keterlambatan, dan lihat laporan harian tanpa buku catatan.</p>
        </div>
        <ul class="masuk-poin">
            <li><x-icon name="check"/> Status kendaraan selalu diperbarui otomatis</li>
            <li><x-icon name="check"/> Struk sewa siap cetak</li>
            <li><x-icon name="check"/> Laporan berdasarkan rentang tanggal</li>
        </ul>
    </section>

    <section class="masuk-kanan">
        <form class="masuk-form" method="POST" action="{{ route('login.proses') }}">
            @csrf
            <h2>Masuk ke sistem</h2>
            <p class="sub">Gunakan akun admin atau petugas Anda.</p>

            @if (session('sukses'))
                <div class="notif notif-sukses">{{ session('sukses') }}</div>
            @endif

            <div class="grup {{ $errors->has('username') ? 'ada-galat' : '' }}">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" autocomplete="username" autofocus>
                @error('username') <div class="galat">{{ $message }}</div> @enderror
            </div>

            <div class="grup {{ $errors->has('password') ? 'ada-galat' : '' }}">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" autocomplete="current-password">
                @error('password') <div class="galat">{{ $message }}</div> @enderror
            </div>

            <div class="grup">
                <label class="ceklis"><input type="checkbox" name="ingat" value="1"> Ingat saya di perangkat ini</label>
            </div>

            <button type="submit" class="btn btn-utama btn-blok">Masuk</button>

            <div class="contoh-akun">
                Akun contoh<br>
                Admin: <b class="mono">admin</b> / <b class="mono">admin123</b><br>
                Petugas: <b class="mono">dewi</b> / <b class="mono">petugas123</b>
            </div>
        </form>
    </section>
</div>
</body>
</html>
